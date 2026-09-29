<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Model\Table\EnquiriesTable;
use App\Service\EmailSignatureService;
use App\Service\EnquiryMailService;
use App\Service\NotificationRateLimiter;
use Cake\Http\Response;
use Cake\I18n\DateTime;
use Cake\Mailer\Mailer;
use RuntimeException;
use Throwable;

/**
 * Administrator enquiry inbox and response workflow.
 */
class EnquiriesController extends AppController
{
    /**
     * Display every submitted enquiry, with optional status and text filters.
     */
    public function index(): void
    {
        $this->request->allowMethod(['get']);

        /** @var \App\Model\Table\EnquiriesTable $enquiriesTable */
        $enquiriesTable = $this->fetchTable('Enquiries');

        $statusQuery = $this->request->getQuery('status');
        $status = is_string($statusQuery) && isset(EnquiriesTable::STATUS_OPTIONS[$statusQuery])
            ? $statusQuery
            : '';

        $searchQuery = $this->request->getQuery('q');
        $search = is_string($searchQuery) ? trim($searchQuery) : '';
        if (mb_strlen($search) > 100) {
            $search = mb_substr($search, 0, 100);
        }

        $query = $enquiriesTable
            ->find()
            ->contain(['AssignedAdmins'])
            ->orderByDesc('Enquiries.created')
            ->orderByDesc('Enquiries.id');

        if ($status !== '') {
            $query->where(['Enquiries.status' => $status]);
        }

        if ($search !== '') {
            $term = '%' . $search . '%';
            $query->where([
                'OR' => [
                    'Enquiries.full_name LIKE' => $term,
                    'Enquiries.email LIKE' => $term,
                    'Enquiries.subject LIKE' => $term,
                    'Enquiries.message LIKE' => $term,
                ],
            ]);
        }

        $summary = [
            'total' => $enquiriesTable->find()->count(),
            EnquiriesTable::STATUS_NEW => $enquiriesTable
                ->find()
                ->where(['status' => EnquiriesTable::STATUS_NEW])
                ->count(),
            EnquiriesTable::STATUS_IN_PROGRESS => $enquiriesTable
                ->find()
                ->where(['status' => EnquiriesTable::STATUS_IN_PROGRESS])
                ->count(),
            EnquiriesTable::STATUS_RESOLVED => $enquiriesTable
                ->find()
                ->where(['status' => EnquiriesTable::STATUS_RESOLVED])
                ->count(),
        ];

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'enquiries',
            'enquiries' => $query->all(),
            'summary' => $summary,
            'filters' => [
                'status' => $status,
                'q' => $search,
            ],
            'statusOptions' => EnquiriesTable::STATUS_OPTIONS,
            'senderEmail' => $this->configuredSenderEmail(),
        ]);
    }

    /**
     * Display an enquiry, its latest recorded reply, and response controls.
     */
    public function view(int $id): void
    {
        $this->request->allowMethod(['get']);

        /** @var \App\Model\Table\EnquiriesTable $enquiriesTable */
        $enquiriesTable = $this->fetchTable('Enquiries');
        $enquiry = $enquiriesTable->get($id, contain: ['AssignedAdmins']);
        $subject = (string)$enquiry->subject;
        $signatureService = new EmailSignatureService();

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'enquiries',
            'enquiry' => $enquiry,
            'statusOptions' => EnquiriesTable::STATUS_OPTIONS,
            'senderEmail' => $this->configuredSenderEmail(),
            'emailSignature' => $signatureService->getEmailSignature(),
            'replySubject' => str_starts_with(strtolower($subject), 're:')
                ? $subject
                : 'Re: ' . $subject,
        ]);
    }

    /**
     * Send a server-side email reply from the configured administrator address.
     */
    public function reply(int $id): Response
    {
        $this->request->allowMethod(['post']);

        /** @var \App\Model\Table\EnquiriesTable $enquiriesTable */
        $enquiriesTable = $this->fetchTable('Enquiries');
        $enquiry = $enquiriesTable->get($id);

        $subject = trim((string)$this->request->getData('reply_subject'));
        $message = trim((string)$this->request->getData('reply_message'));

        if ($subject === '' || mb_strlen($subject) > 255 || preg_match('/[\r\n]/', $subject) === 1) {
            $this->Flash->error(__('Enter a reply subject of no more than 255 characters.'));

            return $this->redirectToEnquiry($id, 'reply');
        }

        if ($message === '' || mb_strlen($message) > 10000) {
            $this->Flash->error(__('Enter a reply message of no more than 10,000 characters.'));

            return $this->redirectToEnquiry($id, 'reply');
        }

        $mailService = new EnquiryMailService();

        if (!(new NotificationRateLimiter())->take('enquiry:' . $this->request->getAttribute('identity')->getIdentifier(), 5, 60)) {
            $this->Flash->error('Reply limit reached. Please wait a minute before replying again.');

            return $this->redirectToEnquiry($id, 'reply');
        }

        try {
            $senderEmail = $mailService->getFromEmail();
        } catch (RuntimeException $exception) {
            $this->log('Unable to resolve EnquiryMail.from: ' . $exception->getMessage(), 'error');
            $this->Flash->error(
                __('Configure a valid EnquiryMail.from address before replying to enquiries.'),
            );

            return $this->redirectToEnquiry($id, 'reply');
        }

        $emailSignature = (new EmailSignatureService())->getEmailSignature();

        try {
            $mailer = new Mailer('default');
            $mailer
                ->setEmailFormat('html')
                ->setTo([(string)$enquiry->email => (string)$enquiry->full_name])
                ->setFrom([$senderEmail => 'Piggy Bank Project Support'])
                ->setReplyTo([$senderEmail => 'Piggy Bank Project Support'])
                ->setSubject($subject)
                ->viewBuilder()
                ->disableAutoLayout()
                ->setTemplate('enquiry_reply');

            $mailer->setViewVars([
                'replyMessage' => $message,
                'signatureHtml' => $emailSignature['html'],
            ]);
            $mailer->deliver();
        } catch (Throwable $exception) {
            $this->log(
                sprintf('Unable to send reply for enquiry %d: %s', $id, $exception->getMessage()),
                'error',
            );
            $this->Flash->error(
                __('The reply could not be sent. Check the email transport configuration and try again.'),
            );

            return $this->redirectToEnquiry($id, 'reply');
        }

        $now = DateTime::now();
        $markResolved = (string)$this->request->getData('mark_resolved') === '1';
        $currentUser = $this->getCurrentUser();

        $enquiry->patch([
            'reply_subject' => $subject,
            'reply_message' => $message,
            'reply_from_email' => $senderEmail,
            'replied_at' => $now,
            'assigned_admin_id' => $currentUser['id'] ?? null,
            'status' => $markResolved
                ? EnquiriesTable::STATUS_RESOLVED
                : EnquiriesTable::STATUS_IN_PROGRESS,
            'resolved_at' => $markResolved ? $now : null,
        ]);

        if (!$enquiriesTable->save($enquiry)) {
            $this->log(sprintf('Reply for enquiry %d was sent but could not be recorded.', $id), 'error');
            $this->Flash->warning(
                __('The reply email was sent, but its tracking details could not be saved.'),
            );

            return $this->redirectToEnquiry($id);
        }

        $this->Flash->success(__('Reply sent to {0}.', (string)$enquiry->email));

        return $this->redirectToEnquiry($id);
    }

    /**
     * Update the workflow status without sending an email.
     */
    public function updateStatus(int $id): Response
    {
        $this->request->allowMethod(['post']);

        $status = (string)$this->request->getData('status');
        if (!isset(EnquiriesTable::STATUS_OPTIONS[$status])) {
            $this->Flash->error(__('Choose a valid enquiry status.'));

            return $this->redirectToEnquiry($id);
        }

        /** @var \App\Model\Table\EnquiriesTable $enquiriesTable */
        $enquiriesTable = $this->fetchTable('Enquiries');
        $enquiry = $enquiriesTable->get($id);
        $currentUser = $this->getCurrentUser();

        $enquiry->status = $status;
        $enquiry->resolved_at = $status === EnquiriesTable::STATUS_RESOLVED
            ? ($enquiry->resolved_at ?? DateTime::now())
            : null;

        if (
            in_array($status, [EnquiriesTable::STATUS_IN_PROGRESS, EnquiriesTable::STATUS_RESOLVED], true)
            && $enquiry->assigned_admin_id === null
        ) {
            $enquiry->assigned_admin_id = $currentUser['id'] ?? null;
        }

        if ($enquiriesTable->save($enquiry)) {
            $this->Flash->success(__('Enquiry status updated.'));
        } else {
            $this->Flash->error(__('The enquiry status could not be updated.'));
        }

        return $this->redirectToEnquiry($id);
    }

    /**
     * Return the fixed enquiry sender, or null for a read-only warning.
     */
    private function configuredSenderEmail(): ?string
    {
        try {
            return (new EnquiryMailService())->getFromEmail();
        } catch (RuntimeException $exception) {
            $this->log('Unable to resolve EnquiryMail.from: ' . $exception->getMessage(), 'error');

            return null;
        }
    }

    /**
     * Redirect to an enquiry detail page, optionally focusing a section.
     */
    private function redirectToEnquiry(int $id, ?string $fragment = null): Response
    {
        $url = [
            'prefix' => 'Admin',
            'plugin' => false,
            'controller' => 'Enquiries',
            'action' => 'view',
            $id,
        ];

        if ($fragment !== null) {
            $url['#'] = $fragment;
        }

        return $this->redirect($url);
    }
}
