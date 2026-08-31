<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Restore the original administrator email Content Block metadata.
 */
class RestoreAdministratorEmailContentBlockMetadata extends BaseMigration
{
    /**
     * Restore the original label and description without changing the value.
     */
    public function up(): void
    {
        if (!$this->hasTable('content_blocks')) {
            return;
        }

        $this->execute(
            'UPDATE content_blocks '
            . 'SET label = :label, description = :description '
            . 'WHERE slug = :slug',
            [
                'label' => 'Administrator Email Address',
                'description' => 'Email shown in the footer and used to send enquiry confirmations and replies.',
                'slug' => 'footer-email-address',
            ],
        );
    }

    /**
     * Restore the metadata from the preceding migration when rolling back.
     */
    public function down(): void
    {
        if (!$this->hasTable('content_blocks')) {
            return;
        }

        $this->execute(
            'UPDATE content_blocks '
            . 'SET label = :label, description = :description '
            . 'WHERE slug = :slug',
            [
                'label' => 'Footer Email Address',
                'description' => 'Email address shown in the footer of the public-facing website.',
                'slug' => 'footer-email-address',
            ],
        );
    }
}
