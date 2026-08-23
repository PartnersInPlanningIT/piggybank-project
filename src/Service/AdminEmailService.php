<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\Locator\LocatorInterface;
use RuntimeException;

class AdminEmailService
{
    private const CONTENT_BLOCK_SLUG = 'footer-email-address';

    /**
     * @param \Cake\ORM\Locator\LocatorInterface $tableLocator Application table locator.
     */
    public function __construct(private readonly LocatorInterface $tableLocator)
    {
    }

    /**
     * Read and validate the administrator address maintained in Manage Content.
     *
     * @throws \RuntimeException When the content block is missing or invalid.
     */
    public function getEmail(): string
    {
        $contentBlock = $this->tableLocator
            ->get('ContentBlocks.ContentBlocks')
            ->find()
            ->select(['value'])
            ->where(['slug' => self::CONTENT_BLOCK_SLUG])
            ->first();

        if ($contentBlock === null) {
            throw new RuntimeException(
                sprintf('Administrator email content block "%s" was not found.', self::CONTENT_BLOCK_SLUG),
            );
        }

        $email = trim(html_entity_decode(
            (string)$contentBlock->get('value'),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8',
        ));

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new RuntimeException(
                sprintf(
                    'Administrator email content block "%s" does not contain a valid email address.',
                    self::CONTENT_BLOCK_SLUG,
                ),
            );
        }

        return $email;
    }
}
