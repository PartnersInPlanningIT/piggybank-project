<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Enrolment;
use App\Service\CertificatePdfService;
use App\Service\CertificateTemplateService;
use Cake\Event\EventInterface;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\ORM\Query\SelectQuery;
use InvalidArgumentException;

/** Private learner achievements; identity and results always come from the server. */
class CertificatesController extends AppController
{
    /** Restrict certificate pages to authenticated learners and prevent shared caching. */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        if ($this->request->getAttribute('identity') && !$this->hasRole('learner')) {
            throw new ForbiddenException(__('Certificates are available to learner accounts only.'));
        }
        $this->viewBuilder()->setLayout('learner');
        $this->set('activeLearnerNav', 'certificates');
        $this->response = $this->response->withHeader('Cache-Control', 'private, no-store');
    }

    /** List all active certificates belonging to the signed-in learner, newest first. */
    public function index(): void
    {
        $this->request->allowMethod(['get']);
        $certificates = $this->paginate($this->ownCertificates()->orderBy([
            'Certificates.issued_at' => 'DESC', 'Certificates.id' => 'DESC',
        ]), ['limit' => 12, 'maxLimit' => 12, 'sortableFields' => []]);
        $this->set(compact('certificates'));
    }

    /** Confirm completion without issuing anything on a GET request. */
    public function completion(string $courseSlug): ?Response
    {
        $this->request->allowMethod(['get']);
        $enrolment = $this->ownEnrolment($courseSlug);
        $certificate = $enrolment->certificate;
        if ($certificate?->revoked_at) {
            throw new NotFoundException(__('Certificate unavailable.'));
        }
        if (!$certificate) {
            try {
                $this->fetchTable('Certificates')->assertEligible($enrolment);
            } catch (InvalidArgumentException) {
                $this->Flash->warning(__('Complete all lessons and pass the final quiz to earn your certificate.'));

                return $this->redirect(['controller' => 'Courses', 'action' => 'content', $courseSlug]);
            }
        }
        $hasFeedback = $this->fetchTable('CourseReviews')->exists([
            'user_id' => (string)$this->request->getAttribute('identity')->getIdentifier(),
            'course_id' => (int)$enrolment->course_id,
        ]);
        $this->set(compact('enrolment', 'certificate', 'hasFeedback'));

        return null;
    }

    /** Recover an earned certificate for a completed course predating automatic issuance. */
    public function generate(string $courseSlug): Response
    {
        $this->request->allowMethod(['post']);
        $enrolment = $this->ownEnrolment($courseSlug);
        try {
            $certificate = $this->fetchTable('Certificates')->getConnection()->transactional(
                fn() => $this->fetchTable('Certificates')->issueForEnrolment(
                    (int)$enrolment->id,
                    (string)$this->request->getAttribute('identity')->getIdentifier(),
                ),
            );
        } catch (InvalidArgumentException) {
            throw new ForbiddenException(__('Complete all lessons and pass the final quiz to earn your certificate.'));
        }
        if ($certificate->revoked_at) {
            throw new NotFoundException(__('Certificate unavailable.'));
        }

        return $this->redirect(['action' => 'view', $certificate->id]);
    }

    /** A certificate ID alone grants no access. */
    public function view(string $id): void
    {
        $this->request->allowMethod(['get']);
        $certificate = $this->ownCertificates()->where(['Certificates.id' => $id])->firstOrFail();
        $template = (new CertificateTemplateService())->get();
        $this->set(compact('certificate', 'template'));
    }

    /** Generate the private PDF in memory; never publish a reusable public file URL. */
    public function download(string $id): Response
    {
        $this->request->allowMethod(['get']);
        $certificate = $this->ownCertificates()->where(['Certificates.id' => $id])->firstOrFail();
        $enrolment = $certificate->enrolment;
        $pdf = (new CertificatePdfService())->render(
            trim($enrolment->user->first_name . ' ' . $enrolment->user->last_name),
            $enrolment->course->title,
            $enrolment->completed_at ?? $certificate->issued_at,
            $certificate->certificate_code,
        );

        return $this->response->withType('pdf')
            ->withDownload('certificate-' . $certificate->id . '.pdf')
            ->withHeader('X-Content-Type-Options', 'nosniff')
            ->withStringBody($pdf);
    }

    /** One owner-scoped query for listing, viewing and downloading; select only display fields. */
    private function ownCertificates(): SelectQuery
    {
        $learnerId = (string)$this->request->getAttribute('identity')->getIdentifier();

        return $this->fetchTable('Certificates')->find()
            ->innerJoinWith('Enrolments', fn($query) => $query->where(['Enrolments.user_id' => $learnerId]))
            ->where(['Certificates.revoked_at IS' => null])
            ->contain([
                'Enrolments' => fn($query) => $query->select(['id', 'user_id', 'course_id', 'completed_at']),
                'Enrolments.Courses' => fn($query) => $query->select(['id', 'title', 'slug']),
                'Enrolments.Users' => fn($query) => $query->select(['id', 'first_name', 'last_name']),
            ]);
    }

    /** Resolve the course against the signed-in learner's enrolment. */
    private function ownEnrolment(string $courseSlug): Enrolment
    {
        return $this->fetchTable('Enrolments')->find()
            ->innerJoinWith('Courses', fn($query) => $query->where(['Courses.slug' => $courseSlug]))
            ->where([
                'Enrolments.user_id' => $this->request->getAttribute('identity')->getIdentifier(),
                'Enrolments.status !=' => 'withdrawn',
            ])
            ->contain(['Courses', 'Certificates'])
            ->firstOrFail();
    }
}
