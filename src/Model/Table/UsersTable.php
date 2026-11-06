<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Entity\User;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Users Model
 *
 * @method \App\Model\Entity\User newEmptyEntity()
 * @method \App\Model\Entity\User newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\User patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\User|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class UsersTable extends Table
{
    /**
     * Initialize the users table.
     *
     * @param array<string, mixed> $config Table configuration.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('email');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Enrolments', [
            'dependent' => false,
            'foreignKey' => 'user_id',
        ]);

        $this->hasMany('Enquiries', [
            'dependent' => true,
            'cascadeCallbacks' => false,
            'foreignKey' => 'user_id',
        ]);

        $this->belongsTo('ProfilePhotoFiles', [
            'className' => 'StoredFiles',
            'foreignKey' => 'profile_photo_file_id',
            'joinType' => 'LEFT',
        ]);
    }

    /**
     * Default user validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('first_name')
            ->maxLength('first_name', 128)
            ->requirePresence('first_name', 'create')
            ->notEmptyString('first_name');

        $validator
            ->scalar('last_name')
            ->maxLength('last_name', 128)
            ->requirePresence('last_name', 'create')
            ->notEmptyString('last_name');

        $validator
            ->scalar('display_name')
            ->maxLength('display_name', 128)
            ->allowEmptyString('display_name');

        $validator
            ->email('email')
            ->add('email', 'validDomainStructure', [
                'rule' => static function ($value): bool {
                    $domain = strtolower((string)substr(strrchr((string)$value, '@') ?: '', 1));
                    $labels = explode('.', $domain);

                    if (count($labels) < 2 || count($labels) > 6) {
                        return false;
                    }

                    foreach ($labels as $label) {
                        if (preg_match('/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/', $label) !== 1) {
                            return false;
                        }
                    }

                    return count($labels) === count(array_unique($labels))
                        && preg_match('/^[a-z]{2,24}$/', (string)end($labels)) === 1;
                },
                'message' => 'The provided value must be an e-mail address',
            ])
            ->maxLength('email', 254)
            ->requirePresence('email', 'create')
            ->notEmptyString('email');

        $validator
            ->scalar('phone')
            ->allowEmptyString('phone')
            ->add('phone', 'australianPhone', [
                'rule' => static function ($value): bool {
                    return preg_match('/^(?:04[0-9]{8}|0[2378][0-9]{8})$/', (string)$value) === 1;
                },
                'message' => 'Enter a 10-digit phone number without spaces.',
            ]);

        $validator
            ->scalar('password')
            ->minLength(
                'password',
                8,
                'Password must be at least 8 characters long',
            )
            ->maxLength('password', 255)
            ->requirePresence('password', 'create')
            ->notEmptyString('password')
            ->add('password', 'hasUppercase', [
                'rule' => static function ($value): bool {
                    return preg_match('/[A-Z]/', (string)$value) === 1;
                },
                'message' => 'Password must include an uppercase letter',
            ])
            ->add('password', 'hasLowercase', [
                'rule' => static function ($value): bool {
                    return preg_match('/[a-z]/', (string)$value) === 1;
                },
                'message' => 'Password must include a lowercase letter',
            ])
            ->add('password', 'hasNumber', [
                'rule' => static function ($value): bool {
                    return preg_match('/[0-9]/', (string)$value) === 1;
                },
                'message' => 'Password must include a number',
            ])
            ->add('password', 'hasSpecialCharacter', [
                'rule' => static function ($value): bool {
                    return preg_match('/[^A-Za-z0-9]/', (string)$value) === 1;
                },
                'message' => 'Password must include a special character',
            ]);

        $validator
            ->scalar('password_confirm')
            ->requirePresence('password_confirm', 'create')
            ->notEmptyString('password_confirm')
            ->sameAs('password_confirm', 'password', 'Both passwords must match');

        $validator
            ->scalar('role')
            ->maxLength('role', 20)
            ->inList('role', [User::ROLE_LEARNER, User::ROLE_ADMIN]);

        return $validator;
    }

    /**
     * Validation rules used only when resetting a password.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationResetPassword(Validator $validator): Validator
    {
        $validator
            ->scalar('password')
            ->minLength(
                'password',
                8,
                'Password must be at least 8 characters long',
            )
            ->maxLength('password', 255)
            ->requirePresence('password', 'create')
            ->notEmptyString('password')
            ->add('password', 'hasUppercase', [
                'rule' => static function ($value): bool {
                    return preg_match('/[A-Z]/', (string)$value) === 1;
                },
                'message' => 'Password must include an uppercase letter',
            ])
            ->add('password', 'hasLowercase', [
                'rule' => static function ($value): bool {
                    return preg_match('/[a-z]/', (string)$value) === 1;
                },
                'message' => 'Password must include a lowercase letter',
            ])
            ->add('password', 'hasNumber', [
                'rule' => static function ($value): bool {
                    return preg_match('/[0-9]/', (string)$value) === 1;
                },
                'message' => 'Password must include a number',
            ])
            ->add('password', 'hasSpecialCharacter', [
                'rule' => static function ($value): bool {
                    return preg_match('/[^A-Za-z0-9]/', (string)$value) === 1;
                },
                'message' => 'Password must include a special character',
            ]);

        $validator
            ->scalar('password_confirm')
            ->requirePresence('password_confirm')
            ->notEmptyString('password_confirm')
            ->sameAs('password_confirm', 'password', 'Both passwords must match');

        return $validator;
    }

    /**
     * Application integrity rules.
     *
     * @param \Cake\ORM\RulesChecker $rules Rules checker.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['email']), ['errorField' => 'email']);

        return $rules;
    }
}
