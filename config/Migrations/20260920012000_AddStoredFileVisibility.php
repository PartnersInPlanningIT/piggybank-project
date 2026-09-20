<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Separate private learner photos from publicly rendered CMS images.
 */
class AddStoredFileVisibility extends BaseMigration
{
    /**
     * Mark existing files private and support explicitly public CMS images.
     */
    public function up(): void
    {
        $storedFiles = $this->table('stored_files');

        if (!$storedFiles->hasColumn('is_public')) {
            $storedFiles
                ->addColumn('is_public', 'boolean', [
                    'default' => false,
                    'null' => false,
                ])
                ->addIndex(['is_public'], [
                    'name' => 'idx_stored_files_public',
                ])
                ->update();
        }
    }

    /**
     * Remove the stored-file visibility marker.
     */
    public function down(): void
    {
        $storedFiles = $this->table('stored_files');

        if ($storedFiles->hasColumn('is_public')) {
            $storedFiles
                ->removeIndexByName('idx_stored_files_public')
                ->removeColumn('is_public')
                ->update();
        }
    }
}
