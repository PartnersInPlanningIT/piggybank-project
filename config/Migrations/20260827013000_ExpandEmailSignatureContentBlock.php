<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Clarify every email flow that uses the managed signature.
 */
class ExpandEmailSignatureContentBlock extends BaseMigration
{
    /**
     * Include password reset emails in the Content Block description.
     */
    public function up(): void
    {
        if (!$this->hasTable('content_blocks')) {
            return;
        }

        $this->execute(
            'UPDATE content_blocks SET description = :description WHERE slug = :slug',
            [
                'description' => 'Signature appended below enquiry replies and password reset emails.',
                'slug' => 'email-signature',
            ],
        );
    }

    /**
     * Restore the original enquiry-only description.
     */
    public function down(): void
    {
        if (!$this->hasTable('content_blocks')) {
            return;
        }

        $this->execute(
            'UPDATE content_blocks SET description = :description WHERE slug = :slug',
            [
                'description' => 'Signature appended below administrator replies sent from Enquiry Management.',
                'slug' => 'email-signature',
            ],
        );
    }
}
