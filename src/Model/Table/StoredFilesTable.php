<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Database-backed PNG and JPEG files.
 */
class StoredFilesTable extends Table
{
    public const MAX_FILE_BYTES = 2097152;

    /**
     * Configure the stored_files table.
     *
     * @param array<string, mixed> $config Table configuration.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('stored_files');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
    }

    /**
     * Validate trusted, processed image data before persistence.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('mime_type')
            ->maxLength('mime_type', 50)
            ->inList('mime_type', ['image/jpeg', 'image/png'])
            ->requirePresence('mime_type', 'create')
            ->notEmptyString('mime_type');

        $validator
            ->integer('byte_size')
            ->range('byte_size', [1, self::MAX_FILE_BYTES])
            ->requirePresence('byte_size', 'create')
            ->notEmptyString('byte_size');

        $validator
            ->scalar('file_data')
            ->requirePresence('file_data', 'create')
            ->notEmptyString('file_data');

        $validator
            ->boolean('is_public')
            ->requirePresence('is_public', 'create');

        return $validator;
    }
}
