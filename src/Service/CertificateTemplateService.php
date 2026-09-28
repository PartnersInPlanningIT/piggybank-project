<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\Locator\LocatorAwareTrait;
use InvalidArgumentException;

/** The editable wording shared by the certificate page and PDF. */
class CertificateTemplateService
{
    use LocatorAwareTrait;

    public const SLUG = 'certificate-template';

    public const FIELDS = [
        'brand' => ['label' => 'Organisation name', 'max' => 70, 'default' => 'The Piggy Bank Project'],
        'eyebrow' => ['label' => 'Achievement heading', 'max' => 60, 'default' => 'CELEBRATING YOUR ACHIEVEMENT'],
        'title' => ['label' => 'Certificate title', 'max' => 65, 'default' => 'Certificate of completion'],
        'award_text' => ['label' => 'Award introduction', 'max' => 90, 'default' => 'This certificate is awarded to'],
        'completion_text' => [
            'label' => 'Completion statement', 'max' => 160,
            'default' => 'for completing all course content and successfully passing the final quiz for',
        ],
        'date_label' => ['label' => 'Completion date label', 'max' => 35, 'default' => 'Completion date'],
        'code_label' => ['label' => 'Certificate number label', 'max' => 35, 'default' => 'Certificate code'],
        'footer' => [
            'label' => 'Footer message', 'max' => 100, 'default' => 'Knowledge today. Confidence for tomorrow.',
        ],
    ];

    /** Default wording also supports installations before the content seed is run. */
    public function defaults(): array
    {
        return array_map(fn(array $field) => $field['default'], self::FIELDS);
    }

    /** Read and sanitise saved wording again before either renderer sees it. */
    public function get(): array
    {
        $block = $this->fetchTable('ContentBlocks.ContentBlocks')->find()->where(['slug' => self::SLUG])->first();
        $stored = json_decode((string)$block?->value, true);
        if (!is_array($stored)) {
            return $this->defaults();
        }
        [$values, $errors] = $this->validate($stored);

        return $errors === [] ? $values : $this->defaults();
    }

    /** Return normalised plain text and field-specific errors; HTML is never stored. */
    public function validate(array $input): array
    {
        $values = $errors = [];
        foreach (self::FIELDS as $key => $field) {
            $raw = $input[$key] ?? null;
            if (!is_string($raw) || !mb_check_encoding($raw, 'UTF-8')) {
                $values[$key] = '';
                $errors[$key] = 'Enter plain text for this field.';
                continue;
            }
            $decoded = html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $decoded = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/isu', '', $decoded);
            $value = trim(preg_replace('/[\p{Z}\s\x00-\x1f\x7f]+/u', ' ', strip_tags($decoded)));
            $values[$key] = $value;
            if ($value === '') {
                $errors[$key] = 'This field cannot be empty.';
            } elseif (mb_strlen($value) > $field['max']) {
                $errors[$key] = 'Use no more than ' . $field['max'] . ' characters.';
            }
        }

        return [$values, $errors];
    }

    /** Save all wording together, preserving the previous value and other content blocks. */
    public function save(array $input): void
    {
        [$values, $errors] = $this->validate($input);
        if ($errors !== []) {
            throw new InvalidArgumentException('Invalid certificate wording.');
        }
        $table = $this->fetchTable('ContentBlocks.ContentBlocks');
        $table->getConnection()->transactional(function () use ($table, $values): void {
            $block = $table->find()->where(['slug' => self::SLUG])->first();
            if (!$block) {
                $block = $table->newEmptyEntity();
                $block->set([
                    'parent' => 'Certificate Template', 'slug' => self::SLUG,
                    'label' => 'Course completion certificate', 'type' => 'text',
                    'description' => 'Approved branding and wording used on certificate pages and downloaded PDFs.',
                ]);
            }
            $value = json_encode($values, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            if ($block->value !== $value) {
                $block->previous_value = $block->value;
                $block->value = $value;
                $table->saveOrFail($block);
            }
        });
    }
}
