<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Core\Configure;
use RuntimeException;

/**
 * Resolve the fixed email addresses used by the enquiry workflow.
 */
class EnquiryMailService
{
    /**
     * Return the configured address used to send enquiry email.
     */
    public function getFromEmail(): string
    {
        return $this->configuredEmail('EnquiryMail.from');
    }

    /**
     * Return the configured inbox that receives new-enquiry alerts.
     */
    public function getToEmail(): string
    {
        return $this->configuredEmail('EnquiryMail.to');
    }

    /**
     * Read and validate one configured email address.
     *
     * @throws \RuntimeException When the setting is missing or invalid.
     */
    private function configuredEmail(string $key): string
    {
        $value = Configure::read($key);
        $email = is_string($value) ? trim($value) : '';

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new RuntimeException(sprintf('%s must contain a valid email address.', $key));
        }

        return $email;
    }
}
