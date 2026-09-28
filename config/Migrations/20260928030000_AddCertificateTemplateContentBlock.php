<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/** Add editable certificate wording without replacing an administrator's saved content. */
class AddCertificateTemplateContentBlock extends BaseMigration
{
    /** Install the default wording once for existing databases. */
    public function up(): void
    {
        if (!$this->hasTable('content_blocks')) {
            return;
        }
        $existing = $this->fetchRow("SELECT id FROM content_blocks WHERE slug = 'certificate-template'");
        if ($existing) {
            return;
        }
        $this->table('content_blocks')->insert([
            'parent' => 'Certificate Template',
            'slug' => 'certificate-template',
            'label' => 'Course completion certificate',
            'description' => 'Approved branding and wording used on certificate pages and downloaded PDFs.',
            'type' => 'text',
            'value' => '{"brand":"The Piggy Bank Project","eyebrow":"CELEBRATING YOUR ACHIEVEMENT","title":"Certificate of completion","award_text":"This certificate is awarded to","completion_text":"for completing all course content and successfully passing the final quiz for","date_label":"Completion date","code_label":"Certificate code","footer":"Knowledge today. Confidence for tomorrow."}',
            'modified' => date('Y-m-d H:i:s'),
        ])->save();
    }

    /** Retain customised content when application code is rolled back. */
    public function down(): void
    {
        // Keep approved wording on rollback so an administrator's changes are not lost.
    }
}
