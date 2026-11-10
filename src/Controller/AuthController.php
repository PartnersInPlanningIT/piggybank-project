<?php

declare(strict_types=1);

namespace App\Controller;

use App\Authenticator\CaptchaFormAuthenticator;
use App\Model\Entity\User;
use App\Model\Table\UsersTable;
use App\Security\NumericCaptcha;
use App\Service\EmailSignatureService;
use Cake\Http\Response;
use Cake\I18n\DateTime;
use Cake\Mailer\Mailer;
use Cake\Routing\Router;
use Cake\Utility\Security;
use Throwable;

/**
 * Authentication Controller
 *
 * @property \Authentication\Controller\Component\AuthenticationComponent $Authentication
 */
class AuthController extends AppController
{
    /**
     * Users table used for registration.
     *
     * @var \App\Model\Table\UsersTable
     */
    private UsersTable $Users;

    /**
     * Arithmetic captcha challenge service.
     *
     * @var \App\Security\NumericCaptcha
     */
    private NumericCaptcha $captcha;

    /**
     * Controller initialization.
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->Authentication->allowUnauthenticated([
            'login',
            'register',
            'forgetPassword',
            'resetPassword',
        ]);

        $this->Users = $this->fetchTable('Users');
        $this->captcha = new NumericCaptcha();
    }

    /**
     * Register a learner account.
     *
     * The public form cannot create administrator accounts. Administrators will
     * be created later from the protected admin dashboard.
     *
     * @return \Cake\Http\Response|null
     */
    public function register(): ?Response
    {
        $user = $this->Users->newEmptyEntity();
        $user->set('role', User::ROLE_LEARNER);

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            $captchaIsValid = $this->captcha->consume(
                $this->request->getSession(),
                NumericCaptcha::CONTEXT_REGISTER,
                $data[NumericCaptcha::ID_FIELD] ?? null,
                $data[NumericCaptcha::ANSWER_FIELD] ?? null,
            );

            /*
             * Prevent the public registration form from
             * assigning an administrator role or persisting
             * the captcha transport fields.
             */
            unset(
                $data['role'],
                $data[NumericCaptcha::ID_FIELD],
                $data[NumericCaptcha::ANSWER_FIELD],
            );

            $user = $this->Users->patchEntity(
                $user,
                $data,
            );

            $user->set(
                'role',
                User::ROLE_LEARNER,
            );

            if (!$captchaIsValid) {
                $this->Flash->error(
                    'The security answer is incorrect. Please try the new question.',
                );
            } else {
                if ($this->Users->save($user)) {
                    $this->Flash->success(
                        'You have been registered. Please log in.',
                    );

                    return $this->redirect([
                        'action' => 'login',
                    ]);
                }

                $this->Flash->error(
                    'The user could not be registered. Please, try again.',
                );
            }
        }

        $captcha = $this->captcha->create(
            $this->request->getSession(),
            NumericCaptcha::CONTEXT_REGISTER,
        );

        $this->set(compact('user', 'captcha'));

        return null;
    }

    /**
     * Send password reset instructions when an account matches the email.
     *
     * The response is deliberately identical whether an account exists or not,
     * so the form cannot be used to discover registered email addresses.
     *
     * @return \Cake\Http\Response|null
     */
    public function forgetPassword(): ?Response
    {
        $this->request->allowMethod([
            'get',
            'post',
        ]);

        if (!$this->request->is('post')) {
            return null;
        }

        $email = $this->request->getData('email');

        if (is_string($email)) {
            try {
                $email = trim($email);

                $user = $this->Users
                    ->find()
                    ->where([
                        'email' => $email,
                    ])
                    ->first();

                if ($user instanceof User) {
                    $user->set(
                        'nonce',
                        Security::randomString(128)
                    );

                    $user->set(
                        'nonce_expiry',
                        DateTime::now()->addHours(1),
                    );

                    if ($this->Users->save($user)) {
                        $resetUrl = Router::url([
                            'controller' => 'Auth',
                            'action' => 'resetPassword',
                            $user->nonce,
                        ], true);

                        $mailer = new Mailer('default');

                        $mailer
                            ->setEmailFormat('both')
                            ->setTo($user->email)
                            ->setSubject(
                                'Reset your account password'
                            );

                        $mailer
                            ->viewBuilder()
                            ->setTemplate('reset_password');

                        $emailSignature = (new EmailSignatureService())->getEmailSignature();
                        $mailer->setViewVars([
                            'resetUrl' => $resetUrl,
                            'firstName' => $user->first_name,
                            'lastName' => $user->last_name,
                            'signatureHtml' => $emailSignature['html'],
                            'signatureText' => $emailSignature['text'],
                        ]);

                        $mailer->deliver();
                    } else {
                        $this->log(
                            'Unable to save password reset details.',
                            'error'
                        );
                    }
                }
            } catch (Throwable $exception) {
                $this->log(
                    'Unable to process a password reset request: ' .
                        $exception->getMessage(),
                    'error'
                );
            }
        }

        /*
         * Always display the same response regardless
         * of whether the email exists.
         */
        $this->Flash->success(
            'Please check your inbox (or spam folder) for an email regarding ' .
                'how to reset your account password.'
        );

        return $this->redirect([
            'action' => 'login',
        ]);
    }

    /**
     * Replace a password using a valid, unexpired reset nonce.
     *
     * @param string|null $nonce Password reset nonce.
     * @return \Cake\Http\Response|null
     */
    public function resetPassword(
        ?string $nonce = null
    ): ?Response {
        $this->request->allowMethod([
            'get',
            'patch',
            'post',
            'put',
        ]);

        $user = null;

        if (
            $nonce !== null &&
            $nonce !== ''
        ) {
            $user = $this->Users
                ->find()
                ->where([
                    'nonce' => $nonce,
                ])
                ->first();
        }

        /*
         * Reject missing, invalid or expired reset links.
         */
        if (
            !$user instanceof User ||
            $user->nonce_expiry === null ||
            !$user->nonce_expiry->isFuture()
        ) {
            $this->Flash->error(
                'Your link is invalid or expired. Please try again.'
            );

            return $this->redirect([
                'action' => 'forgetPassword',
            ]);
        }

        if (
            $this->request->is([
                'patch',
                'post',
                'put',
            ])
        ) {
            $user = $this->Users->patchEntity(
                $user,
                $this->request->getData(),
                [
                    'validate' => 'resetPassword',
                ]
            );

            if (!$user->hasErrors()) {
                /*
                 * Invalidate the reset link once the password
                 * has successfully been changed.
                 */
                $user->set(
                    'nonce',
                    null
                );

                $user->set(
                    'nonce_expiry',
                    null
                );

                if ($this->Users->save($user)) {
                    $result = $this->Authentication->getResult();

                    /*
                     * If an authenticated user resets their password,
                     * end their existing authenticated session.
                     */
                    if (
                        $result &&
                        $result->isValid()
                    ) {
                        $this->Authentication->logout();
                    }

                    try {
                        $this->sendPasswordChangedEmail($user);
                    } catch (Throwable $exception) {
                        $this->log(
                            'Password reset, but its confirmation email could not be sent: ' .
                                $exception->getMessage(),
                            'error',
                        );
                        $this->Flash->warning(
                            'Your password was reset, but the confirmation email could not be sent.',
                        );
                    }

                    $this->Flash->success(
                        'Your password has been successfully reset. ' .
                            'Please log in with your new password.'
                    );

                    return $this->redirect([
                        'action' => 'login',
                    ]);
                }
            }

            $this->Flash->error(
                'The password cannot be reset. Please try again.'
            );
        }

        $this->set(compact('user'));

        return null;
    }

    /**
     * Send the account owner a password-change confirmation.
     *
     * @param \App\Model\Entity\User $user Updated user.
     * @return void
     */
    private function sendPasswordChangedEmail(User $user): void
    {
        $emailSignature = (new EmailSignatureService())->getEmailSignature();
        $mailer = new Mailer('default');

        $mailer
            ->setEmailFormat('both')
            ->setTo($user->email)
            ->setFrom(['admin@u26s1151.iedev.org' => 'Piggy Bank Project Support']) // TODO - use config value
            ->setSubject('Your account password was changed');

        $mailer
            ->viewBuilder()
            ->setTemplate('password_changed');

        $mailer->setViewVars([
            'firstName' => (string)$user->first_name,
            'displayName' => (string)($user->display_name ?? ''),
            'signatureHtml' => $emailSignature['html'],
            'signatureText' => $emailSignature['text'],
        ]);

        $mailer->deliver();
    }

    /**
     * Log in with an email address and password.
     *
     * @return \Cake\Http\Response|null
     */
    public function login(): ?Response
    {
        $this->request->allowMethod([
            'get',
            'post',
        ]);

        $result = $this->Authentication->getResult();

        if (
            $result &&
            $result->isValid()
        ) {
            if ($this->hasRole(User::ROLE_ADMIN)) {
                return $this->redirect([
                    'prefix' => 'Admin',
                    'controller' => 'Insights',
                    'action' => 'index',
                ]);
            }

            /*
             * If the user clicked a course before being asked
             * to log in, finish enrolment before showing their dashboard.
             *
             * CoursesController::content() will consume the pending course
             * without marking its first lesson as started.
             */
            $session = $this->request->getSession();

            $pendingCourseSlug = $session->read(
                'PendingCourse.slug'
            );

            if (
                is_string($pendingCourseSlug) &&
                $pendingCourseSlug !== ''
            ) {
                return $this->redirect([
                    'controller' => 'Courses',
                    'action' => 'content',
                    $pendingCourseSlug,
                ]);
            }

            /*
             * Preserve the Authentication plugin's intended
             * destination for any other protected page.
             */
            $loginRedirect = $this
                ->Authentication
                ->getLoginRedirect();

            if ($loginRedirect) {
                return $this->redirect(
                    $loginRedirect
                );
            }

            /*
             * Normal login with no pending destination.
             *
             * Keep the updated dev behaviour:
             * PagesController::home(), not display('home').
             */
            return $this->redirect([
                'controller' => 'Pages',
                'action' => 'home',
            ]);
        }

        /*
         * Only show an invalid-credentials message
         * after an actual POST login attempt.
         */
        if (
            $this->request->is('post') &&
            $result &&
            !$result->isValid()
        ) {
            if (
                in_array(
                    CaptchaFormAuthenticator::ERROR_INVALID_CAPTCHA,
                    $result->getErrors(),
                    true,
                )
            ) {
                $this->Flash->error(
                    'The security answer is incorrect. Please try the new question.',
                );
            } else {
                $this->Flash->error(
                    'Email address and/or password is incorrect. Please try again.',
                );
            }
        }

        $captcha = $this->captcha->create(
            $this->request->getSession(),
            NumericCaptcha::CONTEXT_LOGIN,
        );

        $this->set(compact('captcha'));

        return null;
    }

    /**
     * End the authenticated session.
     *
     * @return \Cake\Http\Response
     */
    public function logout(): Response
    {
        $result = $this->Authentication->getResult();

        if (
            $result &&
            $result->isValid()
        ) {
            $this->Authentication->logout();

            $this->Flash->success(
                'You have been logged out successfully.'
            );
        }

        return $this->redirect([
            'controller' => 'Auth',
            'action' => 'login',
        ]);
    }
}
