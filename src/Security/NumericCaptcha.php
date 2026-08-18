<?php
declare(strict_types=1);

namespace App\Security;

use Cake\Http\Session;
use InvalidArgumentException;

/**
 * Creates and validates short-lived arithmetic challenges stored server-side.
 *
 * The browser receives only a random token and the human-readable question.
 * Expected answers remain in the PHP session and every submitted token is
 * consumed before its answer is checked.
 */
final class NumericCaptcha
{
    public const SESSION_KEY = 'Captcha.challenges';

    public const CONTEXT_LOGIN = 'login';

    public const CONTEXT_REGISTER = 'register';

    public const ID_FIELD = 'captcha_id';

    public const ANSWER_FIELD = 'captcha_answer';

    public const DEFAULT_TTL_SECONDS = 300;

    public const DEFAULT_MAX_ACTIVE = 5;

    /**
     * @param int $ttlSeconds Challenge lifetime in seconds.
     * @param int $maxActive Maximum active challenges retained per context.
     */
    public function __construct(
        private readonly int $ttlSeconds = self::DEFAULT_TTL_SECONDS,
        private readonly int $maxActive = self::DEFAULT_MAX_ACTIVE,
    ) {
        if ($this->ttlSeconds < 1) {
            throw new InvalidArgumentException('Captcha TTL must be at least one second.');
        }
        if ($this->maxActive < 1) {
            throw new InvalidArgumentException('Captcha active-token limit must be at least one.');
        }
    }

    /**
     * Create a challenge and store its answer in the session.
     *
     * @return array{id: string, question: string, expires_at: int}
     */
    public function create(Session $session, string $context): array
    {
        $this->assertContext($context);

        $now = time();
        $store = $this->readStore($session);
        $challenges = $this->activeChallenges($store[$context] ?? [], $now);

        $challengeCount = count($challenges);
        while ($challengeCount >= $this->maxActive) {
            array_shift($challenges);
            $challengeCount--;
        }

        $first = random_int(1, 9);
        $second = random_int(1, 9);
        $answer = $first + $second;
        $token = bin2hex(random_bytes(32));
        $expiresAt = $now + $this->ttlSeconds;

        $challenges[$token] = [
            'answer' => $answer,
            'expires_at' => $expiresAt,
        ];
        $store[$context] = $challenges;
        $this->writeStore($session, $store);

        return [
            'id' => $token,
            'question' => sprintf('What is %d + %d?', $first, $second),
            'expires_at' => $expiresAt,
        ];
    }

    /**
     * Consume and validate one challenge.
     *
     * A syntactically valid token is removed before expiry and answer checks,
     * making both successful and failed submissions non-replayable.
     */
    public function consume(
        Session $session,
        string $context,
        mixed $token,
        mixed $answer,
    ): bool {
        $this->assertContext($context);

        $now = time();
        $store = $this->readStore($session);
        $challenges = $this->activeChallenges($store[$context] ?? [], $now);
        $challenge = null;

        if (
            is_string($token) &&
            preg_match('/\A[a-f0-9]{64}\z/D', $token) === 1 &&
            isset($challenges[$token])
        ) {
            $challenge = $challenges[$token];
            unset($challenges[$token]);
        }

        if ($challenges === []) {
            unset($store[$context]);
        } else {
            $store[$context] = $challenges;
        }
        $this->writeStore($session, $store);

        if (
            !is_array($challenge) ||
            !isset($challenge['answer'], $challenge['expires_at']) ||
            !is_int($challenge['answer']) ||
            !is_int($challenge['expires_at']) ||
            $challenge['expires_at'] <= $now
        ) {
            return false;
        }

        if (
            !is_string($answer) ||
            strlen($answer) > 2 ||
            preg_match('/\A[1-9][0-9]?\z/D', $answer) !== 1
        ) {
            return false;
        }

        return hash_equals((string)$challenge['answer'], $answer);
    }

    /**
     * Remove all challenges, or only those belonging to one context.
     */
    public function clear(Session $session, ?string $context = null): void
    {
        if ($context === null) {
            $session->delete(self::SESSION_KEY);

            return;
        }

        $this->assertContext($context);
        $store = $this->readStore($session);
        unset($store[$context]);
        $this->writeStore($session, $store);
    }

    /**
     * @param array<string, mixed> $challenges
     * @return array<string, array{answer: int, expires_at: int}>
     */
    private function activeChallenges(array $challenges, int $now): array
    {
        $active = [];

        foreach ($challenges as $token => $challenge) {
            if (
                !is_string($token) ||
                preg_match('/\A[a-f0-9]{64}\z/D', $token) !== 1 ||
                !is_array($challenge) ||
                !isset($challenge['answer'], $challenge['expires_at']) ||
                !is_int($challenge['answer']) ||
                !is_int($challenge['expires_at']) ||
                $challenge['expires_at'] <= $now
            ) {
                continue;
            }

            $active[$token] = [
                'answer' => $challenge['answer'],
                'expires_at' => $challenge['expires_at'],
            ];
        }

        return $active;
    }

    /**
     * @return array<string, array<string, array{answer: int, expires_at: int}>>
     */
    private function readStore(Session $session): array
    {
        $store = $session->read(self::SESSION_KEY);

        return is_array($store) ? $store : [];
    }

    /**
     * @param array<string, array<string, array{answer: int, expires_at: int}>> $store
     */
    private function writeStore(Session $session, array $store): void
    {
        if ($store === []) {
            $session->delete(self::SESSION_KEY);

            return;
        }

        $session->write(self::SESSION_KEY, $store);
    }

    /**
     * Reject unsafe context names before using them as Session paths.
     */
    private function assertContext(string $context): void
    {
        if (preg_match('/\A[a-z][a-z0-9_-]{0,31}\z/D', $context) !== 1) {
            throw new InvalidArgumentException('Invalid captcha context.');
        }
    }
}
