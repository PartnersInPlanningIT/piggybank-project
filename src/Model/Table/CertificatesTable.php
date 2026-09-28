<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Entity\Certificate;
use App\Model\Entity\Enrolment;
use Cake\Database\Expression\IdentifierExpression;
use Cake\I18n\DateTime;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use InvalidArgumentException;
use Throwable;

/**
 * Certificates Model
 *
 * @property \App\Model\Table\EnrolmentsTable&\Cake\ORM\Association\BelongsTo $Enrolments
 * @method \App\Model\Entity\Certificate newEmptyEntity()
 * @method \App\Model\Entity\Certificate newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Certificate|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Certificate saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 */
class CertificatesTable extends Table
{
    /**
     * Configure the table and its enrolment association.
     *
     * @param array<string, mixed> $config Table configuration.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('certificates');
        $this->setDisplayField('certificate_code');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        $this->addBehavior('LearningNotifications');

        $this->belongsTo('Enrolments', [
            'foreignKey' => 'enrolment_id',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Return the existing certificate for an enrolment or issue one.
     */
    public function issueForEnrolment(
        int $enrolmentId,
        string $learnerId,
        ?DateTime $issuedAt = null,
    ): Certificate {
        $enrolment = $this->Enrolments
            ->find()
            ->where(['Enrolments.id' => $enrolmentId, 'Enrolments.user_id' => $learnerId])
            ->innerJoinWith('Users', fn($query) => $query->where(['Users.role' => 'learner']))
            ->firstOrFail();

        if ($enrolment->status !== Enrolment::STATUS_COMPLETED) {
            throw new InvalidArgumentException(
                'Certificates can only be issued for completed enrolments.',
            );
        }

        /** @var \App\Model\Entity\Certificate|null $existing */
        $existing = $this->find()
            ->where(['Certificates.enrolment_id' => $enrolmentId])
            ->first();

        if ($existing) {
            return $existing;
        }

        $this->assertEligible($enrolment);

        do {
            $certificateCode = 'PBP-' . strtoupper(bin2hex(random_bytes(12)));
        } while ($this->exists(['certificate_code' => $certificateCode]));

        /** @var \App\Model\Entity\Certificate $certificate */
        $certificate = $this->newEntity([
            'enrolment_id' => $enrolmentId,
            'certificate_code' => $certificateCode,
            'issued_at' => $issuedAt ?? DateTime::now(),
        ]);

        try {
            return $this->saveOrFail($certificate);
        } catch (Throwable $exception) {
            /*
             * Another request may have issued the same enrolment's
             * certificate between the lookup and insert. Treat that
             * unique-key race as the same idempotent result.
             */
            /** @var \App\Model\Entity\Certificate|null $concurrentCertificate */
            $concurrentCertificate = $this->find()
                ->where(['Certificates.enrolment_id' => $enrolmentId])
                ->first();

            if ($concurrentCertificate) {
                return $concurrentCertificate;
            }

            throw $exception;
        }
    }

    /** All currently published lessons need explicit completion for this enrolment. */
    public function hasCompletedContent(Enrolment $enrolment): bool
    {
        $lessonIds = $this->Enrolments->Courses->Lessons->find()
            ->select(['id'])
            ->where(['Lessons.course_id' => $enrolment->course_id, 'Lessons.status' => 'published'])
            ->all()->extract('id')->toList();
        if ($lessonIds === []) {
            return false;
        }

        $completed = $this->Enrolments->LessonProgress->find()
            ->where([
                'enrolment_id' => $enrolment->id,
                'course_id' => $enrolment->course_id,
                'lesson_id IN' => $lessonIds,
                'status' => 'completed',
            ])->count();

        return $completed === count($lessonIds);
    }

    /** Validate stored progress and the required final quiz, never request-supplied results. */
    public function assertEligible(Enrolment $enrolment): void
    {
        if (
            $enrolment->status !== Enrolment::STATUS_COMPLETED ||
            !$enrolment->completed_at || !$this->hasCompletedContent($enrolment)
        ) {
            throw new InvalidArgumentException('Complete all course lessons before receiving a certificate.');
        }

        $attempt = $this->Enrolments->QuizAttempts->find()
            ->innerJoinWith('Quizzes', function ($query) use ($enrolment) {
                return $query->where([
                    'Quizzes.course_id' => $enrolment->course_id,
                    'Quizzes.quiz_type' => 'course_final',
                    'Quizzes.status' => 'published',
                ]);
            })
            ->where([
                'QuizAttempts.enrolment_id' => $enrolment->id,
                'QuizAttempts.course_id' => $enrolment->course_id,
                'QuizAttempts.status' => 'submitted',
                'QuizAttempts.passed' => true,
                'QuizAttempts.submitted_at IS NOT' => null,
                'QuizAttempts.question_count >' => 0,
                'QuizAttempts.possible_points >' => 0,
                'QuizAttempts.pass_percentage_snapshot >=' => 0,
                'QuizAttempts.pass_percentage_snapshot <=' => 100,
            ])
            ->where(fn($exp) => $exp->gte('QuizAttempts.score_percentage', new IdentifierExpression(
                'QuizAttempts.pass_percentage_snapshot',
            )))
            ->first();
        if (!$attempt) {
            throw new InvalidArgumentException('Pass the required final quiz before receiving a certificate.');
        }
    }

    /**
     * Default validation rules.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('enrolment_id')
            ->requirePresence('enrolment_id', 'create')
            ->notEmptyString('enrolment_id');

        $validator
            ->scalar('certificate_code')
            ->maxLength('certificate_code', 64)
            ->requirePresence('certificate_code', 'create')
            ->notEmptyString('certificate_code');

        $validator
            ->dateTime('issued_at')
            ->requirePresence('issued_at', 'create')
            ->notEmptyDateTime('issued_at');

        $validator
            ->dateTime('revoked_at')
            ->allowEmptyDateTime('revoked_at');

        return $validator;
    }

    /**
     * Application integrity rules.
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add(
            $rules->isUnique(['enrolment_id']),
            ['errorField' => 'enrolment_id'],
        );
        $rules->add(
            $rules->isUnique(['certificate_code']),
            ['errorField' => 'certificate_code'],
        );
        $rules->add(
            $rules->existsIn(['enrolment_id'], 'Enrolments'),
            ['errorField' => 'enrolment_id'],
        );

        return $rules;
    }
}
