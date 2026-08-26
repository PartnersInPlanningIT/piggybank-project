<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Datasource\FactoryLocator;
use Cake\Routing\Router;

/**
 * Resolve the administrator-managed signature shared by application emails.
 */
class EmailSignatureService
{
    public const EMAIL_SIGNATURE_SLUG = 'email-signature';

    /**
     * Return HTML and plain-text versions of the managed email signature.
     *
     * A missing or empty block intentionally produces no signature so it never
     * prevents an otherwise valid email from being sent.
     *
     * @return array{id: int|null, html: string, text: string}
     */
    public function getEmailSignature(): array
    {
        $contentBlocks = FactoryLocator::get('Table')->get('ContentBlocks.ContentBlocks');
        $block = $contentBlocks
            ->find()
            ->select(['id', 'value'])
            ->where([
                'slug' => self::EMAIL_SIGNATURE_SLUG,
                'type' => 'html',
            ])
            ->first();

        if ($block === null) {
            return ['id' => null, 'html' => '', 'text' => ''];
        }

        $html = trim((string)$block->get('value'));
        if ($html === '') {
            return ['id' => (int)$block->get('id'), 'html' => '', 'text' => ''];
        }

        return [
            'id' => (int)$block->get('id'),
            'html' => $this->makeLocalUrlsAbsolute($html),
            'text' => $this->convertHtmlToText($html),
        ];
    }

    /**
     * Email clients cannot resolve root-relative links or image paths.
     */
    private function makeLocalUrlsAbsolute(string $html): string
    {
        $rewritten = preg_replace_callback(
            '~\b(src|href)\s*=\s*(["\'])(/(?!/)[^"\']*)\2~i',
            static function (array $matches): string {
                return $matches[1]
                    . '=' . $matches[2]
                    . Router::url($matches[3], true)
                    . $matches[2];
            },
            $html,
        );

        return $rewritten ?? $html;
    }

    /**
     * Produce a readable fallback for multipart plain-text emails.
     */
    private function convertHtmlToText(string $html): string
    {
        $withLineBreaks = preg_replace(
            '~<(?:br\s*/?|/p|/div|/li|/tr|/h[1-6])\s*>~i',
            "\n",
            $html,
        ) ?? $html;
        $text = html_entity_decode(
            strip_tags($withLineBreaks),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8',
        );
        $text = preg_replace('/[ \t]+\n/', "\n", $text) ?? $text;
        $text = preg_replace('/\n{3,}/', "\n\n", $text) ?? $text;

        return trim($text);
    }
}
