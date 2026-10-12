<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Clarify that the footer email Content Block is display-only.
 */
class ClarifyFooterEmailContentBlock extends BaseMigration
{
    /**
     * Mark the existing field as footer display content.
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
                'label' => 'Footer Email Address',
                'description' => 'Email address shown in the footer of the public-facing website.',
                'slug' => 'footer-email-address',
            ],
        );
    }

    /**
     * Restore the former metadata when rolling back.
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
                'label' => 'Administrator Email Address',
                'description' => 'Email shown in the footer and used to send enquiry confirmations and replies.',
                'slug' => 'footer-email-address',
            ],
        );
    }
}
