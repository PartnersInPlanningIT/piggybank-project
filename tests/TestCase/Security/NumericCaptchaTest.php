<?php
declare(strict_types=1);

namespace App\Test\TestCase\Security;

use App\Security\NumericCaptcha;
use Cake\Http\Session;
use Cake\TestSuite\TestCase;

/**
 * App\Security\NumericCaptcha Test Case.
 */
class NumericCaptchaTest extends TestCase
{
    private Session $session;

    protected function setUp(): void
    {
        parent::setUp();

        $this->session = new Session();
        $this->session->delete(NumericCaptcha::SESSION_KEY);
    }

    protected function tearDown(): void
    {
        $this->session->delete(NumericCaptcha::SESSION_KEY);
        unset($this->session);

        parent::tearDown();
    }

    public function testCorrectAnswerCanBeConsumedOnlyOnce(): void
    {
        $captcha = new NumericCaptcha();
        $challenge = $captcha->create($this->session, NumericCaptcha::CONTEXT_LOGIN);
        $answer = $this->storedAnswer(NumericCaptcha::CONTEXT_LOGIN, $challenge['id']);

        $this->assertTrue($captcha->consume(
            $this->session,
            NumericCaptcha::CONTEXT_LOGIN,
            $challenge['id'],
            (string)$answer,
        ));
        $this->assertFalse($captcha->consume(
            $this->session,
            NumericCaptcha::CONTEXT_LOGIN,
            $challenge['id'],
            (string)$answer,
        ));
    }

    public function testWrongAnswerConsumesChallengeAndPreventsReplay(): void
    {
        $captcha = new NumericCaptcha();
        $challenge = $captcha->create($this->session, NumericCaptcha::CONTEXT_REGISTER);
        $answer = $this->storedAnswer(NumericCaptcha::CONTEXT_REGISTER, $challenge['id']);
        $wrongAnswer = $answer === 18 ? '17' : (string)($answer + 1);

        $this->assertFalse($captcha->consume(
            $this->session,
            NumericCaptcha::CONTEXT_REGISTER,
            $challenge['id'],
            $wrongAnswer,
        ));
        $this->assertFalse($captcha->consume(
            $this->session,
            NumericCaptcha::CONTEXT_REGISTER,
            $challenge['id'],
            (string)$answer,
        ));
    }

    public function testExpiredChallengeIsRejectedAndRemoved(): void
    {
        $captcha = new NumericCaptcha();
        $challenge = $captcha->create($this->session, NumericCaptcha::CONTEXT_LOGIN);
        $answer = $this->storedAnswer(NumericCaptcha::CONTEXT_LOGIN, $challenge['id']);
        $store = $this->session->read(NumericCaptcha::SESSION_KEY);
        $store[NumericCaptcha::CONTEXT_LOGIN][$challenge['id']]['expires_at'] = time() - 1;
        $this->session->write(NumericCaptcha::SESSION_KEY, $store);

        $this->assertFalse($captcha->consume(
            $this->session,
            NumericCaptcha::CONTEXT_LOGIN,
            $challenge['id'],
            (string)$answer,
        ));
        $this->assertFalse($this->session->check(
            NumericCaptcha::SESSION_KEY . '.' . NumericCaptcha::CONTEXT_LOGIN . '.' . $challenge['id'],
        ));
    }

    private function storedAnswer(string $context, string $id): int
    {
        $answer = $this->session->read(
            NumericCaptcha::SESSION_KEY . '.' . $context . '.' . $id . '.answer',
        );

        $this->assertIsInt($answer);

        return $answer;
    }
}
