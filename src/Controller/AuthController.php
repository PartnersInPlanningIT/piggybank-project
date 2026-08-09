<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;
use App\Model\Table\UsersTable;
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
            unset($data['role']);

            $user = $this->Users->patchEntity($user, $data);
            $user->set('role', User::ROLE_LEARNER);

            if ($this->Users->save($user)) {
                $this->Flash->success('You have been registered. Please log in.');

                return $this->redirect(['action' => 'login']);
            }

            $this->Flash->error('The user could not be registered. Please, try again.');
        }

        $this->set(compact('user'));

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
        $this->request->allowMethod(['get', 'post']);

        if (!$this->request->is('post')) {
            return null;
        }

        $email = $this->request->getData('email');
        if (is_string($email)) {
            try {
                $email = trim($email);
                $user = $this->Users->find()
                    ->where(['email' => $email])
                    ->first();

                if ($user instanceof User) {
                    $user->set('nonce', Security::randomString(128));
                    $user->set('nonce_expiry', DateTime::now()->addDays(7));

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
                            ->setSubject('Reset your account password');
                        $mailer
                            ->viewBuilder()
                            ->setTemplate('reset_password');
                        $mailer->setViewVars([
                            'resetUrl' => $resetUrl,
                            'firstName' => $user->first_name,
                            'lastName' => $user->last_name,
                        ]);
                        $mailer->deliver();
                    } else {
                        $this->log('Unable to save password reset details.', 'error');
                    }
                }
            } catch (Throwable $exception) {
                $this->log(
                    'Unable to process a password reset request: ' . $exception->getMessage(),
                    'error',
                );
            }
        }

        $this->Flash->success(
            'Please check your inbox (or spam folder) for an email regarding ' .
            'how to reset your account password.',
        );

        return $this->redirect(['action' => 'login']);
    }

    /**
     * Replace a password using a valid, unexpired reset nonce.
     *
     * @param string|null $nonce Password reset nonce.
     * @return \Cake\Http\Response|null
     */
    public function resetPassword(?string $nonce = null): ?Response
    {
        $this->request->allowMethod(['get', 'patch', 'post', 'put']);

        $user = null;
        if ($nonce !== null && $nonce !== '') {
            $user = $this->Users->find()
                ->where(['nonce' => $nonce])
                ->first();
        }

        if (
            !$user instanceof User ||
            $user->nonce_expiry === null ||
            !$user->nonce_expiry->isFuture()
        ) {
            $this->Flash->error('Your link is invalid or expired. Please try again.');

            return $this->redirect(['action' => 'forgetPassword']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity(
                $user,
                $this->request->getData(),
                ['validate' => 'resetPassword'],
            );

            if (!$user->hasErrors()) {
                $user->set('nonce', null);
                $user->set('nonce_expiry', null);

                if ($this->Users->save($user)) {
                    $result = $this->Authentication->getResult();
                    if ($result && $result->isValid()) {
                        $this->Authentication->logout();
                    }

                    $this->Flash->success(
                        'Your password has been successfully reset. ' .
                        'Please log in with your new password.',
                    );

                    return $this->redirect(['action' => 'login']);
                }
            }

            $this->Flash->error('The password cannot be reset. Please try again.');
        }

        $this->set(compact('user'));

        return null;
    }

    /**
     * Log in with an email address and password.
     *
     * @return \Cake\Http\Response|null
     */
    public function login(): ?Response
    {
        $this->request->allowMethod(['get', 'post']);
        $result = $this->Authentication->getResult();

        if ($result && $result->isValid()) {
            $fallbackLocation = [
                'controller' => 'Pages',
                'action' => 'display',
                'home',
            ];

            return $this->redirect(
                $this->Authentication->getLoginRedirect() ?? $fallbackLocation,
            );
        }

        if ($this->request->is('post') && $result && !$result->isValid()) {
            $this->Flash->error('Email address and/or password is incorrect. Please try again.');
        }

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

        if ($result && $result->isValid()) {
            $this->Authentication->logout();
            $this->Flash->success('You have been logged out successfully.');
        }

        return $this->redirect(['controller' => 'Auth', 'action' => 'login']);
    }
}
