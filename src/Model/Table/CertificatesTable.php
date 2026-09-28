<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Entity\Certificate;
use App\Model\Entity\Enrolment;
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
        ?DateTime $issuedAt = null,
    ): Certificate {
        $enrolment = $this->Enrolments
            ->find()
            ->select(['id', 'status'])
            ->where(['Enrolments.id' => $enrolmentId])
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
