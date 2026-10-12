<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Add the administrator-managed signature used by enquiry reply emails.
 */
class AddEmailSignatureContentBlock extends BaseMigration
{
    private const SLUG = 'email-signature';

    /**
     * Add the block without replacing any signature already configured.
     */
    public function up(): void
    {
        if (!$this->hasTable('content_blocks')) {
            return;
        }

        $existing = $this->fetchRow(
            "SELECT id FROM content_blocks WHERE slug = 'email-signature' LIMIT 1",
        );
        if ($existing !== false) {
            return;
        }

        $this->table('content_blocks')
            ->insert([[
                'parent' => 'Email Content',
                'slug' => self::SLUG,
                'label' => 'Email Signature',
                'description' => 'Signature appended below administrator replies sent from Enquiry Management.',
                'type' => 'html',
                'value' => '<p>Kind regards,</p><p><strong>Piggy Bank Project Support</strong></p>',
                'previous_value' => null,
                'modified' => date('Y-m-d H:i:s'),
            ]])
            ->save();
    }

    /**
     * Remove only the block introduced by this migration.
     */
    public function down(): void
    {
        if (!$this->hasTable('content_blocks')) {
            return;
        }

        $this->execute(
            'DELETE FROM content_blocks WHERE slug = :slug',
            ['slug' => self::SLUG],
        );
    }
}
