<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Store learner and CMS images in the database instead of local files.
 */
class CreateStoredFiles extends BaseMigration
{
    /**
     * Create shared image storage and add nullable references.
     */
    public function up(): void
    {
        $keyType = $this->getAdapter()->getAdapterType() === 'sqlite'
            ? 'integer'
            : 'biginteger';

        if (!$this->hasTable('stored_files')) {
            $this->table('stored_files', [
                'id' => false,
                'engine' => 'InnoDB',
            ])
                ->addColumn('id', $keyType, [
                    'autoIncrement' => true,
                    'null' => false,
                    'signed' => false,
                ])
                ->addPrimaryKey('id')
                ->addColumn('mime_type', 'string', [
                    'limit' => 50,
                    'null' => false,
                ])
                ->addColumn('byte_size', 'integer', [
                    'limit' => 10,
                    'null' => false,
                    'signed' => false,
                ])
                ->addColumn('file_data', 'binary', [
                    'limit' => 16777215,
                    'null' => false,
                ])
                ->addColumn('created', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                ])
                ->create();
        }

        $users = $this->table('users');
        if (!$users->hasColumn('profile_photo_file_id')) {
            $users
                ->addColumn('profile_photo_file_id', $keyType, [
                    'after' => 'avatar_path',
                    'default' => null,
                    'null' => true,
                    'signed' => false,
                ])
                ->addIndex(['profile_photo_file_id'], [
                    'name' => 'idx_users_profile_photo_file',
                ])
                ->addForeignKey('profile_photo_file_id', 'stored_files', 'id', [
                    'constraint' => 'fk_users_profile_photo_file',
                    'delete' => 'SET_NULL',
                    'update' => 'RESTRICT',
                ])
                ->update();
        }

        if ($this->hasTable('content_blocks')) {
            $contentBlocks = $this->table('content_blocks');
            if (!$contentBlocks->hasColumn('image_file_id')) {
                $contentBlocks
                    ->addColumn('image_file_id', $keyType, [
                        'after' => 'previous_value',
                        'default' => null,
                        'null' => true,
                        'signed' => false,
                    ])
                    ->addIndex(['image_file_id'], [
                        'name' => 'idx_content_blocks_image_file',
                    ])
                    ->addForeignKey('image_file_id', 'stored_files', 'id', [
                        'constraint' => 'fk_content_blocks_image_file',
                        'delete' => 'SET_NULL',
                        'update' => 'RESTRICT',
                    ])
                    ->update();
            }
        }
    }

    /**
     * Remove the references before removing shared image storage.
     */
    public function down(): void
    {
        if ($this->hasTable('content_blocks')) {
            $contentBlocks = $this->table('content_blocks');
            if ($contentBlocks->hasColumn('image_file_id')) {
                $contentBlocks
                    ->dropForeignKey('image_file_id')
                    ->removeIndexByName('idx_content_blocks_image_file')
                    ->removeColumn('image_file_id')
                    ->update();
            }
        }

        $users = $this->table('users');
        if ($users->hasColumn('profile_photo_file_id')) {
            $users
                ->dropForeignKey('profile_photo_file_id')
                ->removeIndexByName('idx_users_profile_photo_file')
                ->removeColumn('profile_photo_file_id')
                ->update();
        }

        if ($this->hasTable('stored_files')) {
            $this->table('stored_files')->drop()->save();
        }
    }
}
