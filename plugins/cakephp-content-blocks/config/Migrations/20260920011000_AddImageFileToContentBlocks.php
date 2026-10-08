<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Ensure fresh plugin installs can reference database-backed CMS images.
 */
class AddImageFileToContentBlocks extends BaseMigration
{
    /**
     * Add the nullable image reference after the plugin table exists.
     */
    public function up(): void
    {
        if (!$this->hasTable('stored_files')) {
            throw new RuntimeException('Run the application migrations before the ContentBlocks migrations.');
        }

        $contentBlocks = $this->table('content_blocks');
        if ($contentBlocks->hasColumn('image_file_id')) {
            return;
        }

        $keyType = $this->getAdapter()->getAdapterType() === 'sqlite'
            ? 'integer'
            : 'biginteger';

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

    /**
     * Remove the plugin-owned stored image reference.
     */
    public function down(): void
    {
        $contentBlocks = $this->table('content_blocks');
        if (!$contentBlocks->hasColumn('image_file_id')) {
            return;
        }

        $contentBlocks
            ->dropForeignKey('image_file_id')
            ->removeIndexByName('idx_content_blocks_image_file')
            ->removeColumn('image_file_id')
            ->update();
    }
}
