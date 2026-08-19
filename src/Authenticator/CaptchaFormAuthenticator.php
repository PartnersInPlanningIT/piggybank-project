<?php
declare(strict_types=1);

namespace App\Authenticator;

use App\Security\NumericCaptcha;
use Authentication\Authenticator\FormAuthenticator;
use Authentication\Authenticator\Result;
use Authentication\Authenticator\ResultInterface;
use Authentication\Identifier\IdentifierInterface;
use Cake\Http\Session;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Form authenticator that consumes a valid captcha before checking a password.
 */
final class CaptchaFormAuthenticator extends FormAuthenticator
{
    /**
     * Stable marker controllers can use to distinguish captcha failures.
     */
    public const ERROR_INVALID_CAPTCHA = 'captcha.invalid';

    private NumericCaptcha $captcha;

    /**
     * @param \Authentication\Identifier\IdentifierInterface|null $identifier User identifier.
     * @param array<string, mixed> $config Authenticator configuration.
     */
    public function __construct(?IdentifierInterface $identifier = null, array $config = [])
    {
        $config += [
            'captchaContext' => NumericCaptcha::CONTEXT_LOGIN,
            'captchaIdField' => NumericCaptcha::ID_FIELD,
            'captchaAnswerField' => NumericCaptcha::ANSWER_FIELD,
            'captchaTtl' => NumericCaptcha::DEFAULT_TTL_SECONDS,
            'captchaMaxActive' => NumericCaptcha::DEFAULT_MAX_ACTIVE,
            'captchaService' => null,
        ];

        parent::__construct($identifier, $config);

        $captcha = $this->getConfig('captchaService');
        $this->captcha = $captcha instanceof NumericCaptcha
            ? $captcha
            : new NumericCaptcha(
                (int)$this->getConfig('captchaTtl'),
                (int)$this->getConfig('captchaMaxActive'),
            );
    }

    /**
     * Validate and consume the captcha before performing password lookup.
     */
    public function authenticate(ServerRequestInterface $request): ResultInterface
    {
        if (!$this->_checkUrl($request)) {
            return $this->_buildLoginUrlErrorResult($request);
        }

        if (strtoupper($request->getMethod()) !== 'POST') {
            return parent::authenticate($request);
        }

        $body = $request->getParsedBody();
        $session = $request->getAttribute('session');

        if (!is_array($body) || !$session instanceof Session) {
            return $this->captchaFailure();
        }

        $idField = (string)$this->getConfig('captchaIdField');
        $answerField = (string)$this->getConfig('captchaAnswerField');
        $context = (string)$this->getConfig('captchaContext');

        $captchaIsValid = $this->captcha->consume(
            $session,
            $context,
            $body[$idField] ?? null,
            $body[$answerField] ?? null,
        );

        if (!$captchaIsValid) {
            return $this->captchaFailure();
        }

        return parent::authenticate($request);
    }

    /**
     * Build a result that cannot be persisted as an authenticated identity.
     */
    private function captchaFailure(): ResultInterface
    {
        return new Result(null, Result::FAILURE_OTHER, [self::ERROR_INVALID_CAPTCHA]);
    }
}
