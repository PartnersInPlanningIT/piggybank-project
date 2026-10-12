<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;
use App\Service\EmailSignatureService;
use App\Service\ImageStorageService;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\Mailer\Mailer;
use Psr\Http\Message\UploadedFileInterface;
use RuntimeException;
use Throwable;

/**
 * Learner account settings controller.
 */
class SettingsController extends AppController
{
    /** Update only the authenticated learner's notification preference. */
    public function notifications(): Response
    {
        $this->request->allowMethod(['post']);
        $identity = $this->request->getAttribute('identity');
        if ((string)$identity?->get('role') !== User::ROLE_LEARNER) {
            throw new ForbiddenException('Only learners can change notification preferences.');
        }
        $value = $this->request->getData('notification_emails');
        if (!in_array($value, ['0', '1'], true)) {
            throw new BadRequestException('Choose a valid email preference.');
        }
        $users = $this->fetchTable('Users');
        $learner = $users->get($identity->getIdentifier());
        $learner->set('notification_emails', $value === '1');
        $users->saveOrFail($learner);
        $this->Authentication->setIdentity($learner);
        $this->Flash->success('Notification preferences saved.');

        return $this->redirect(['action' => 'index', '#' => 'notification-preferences']);
    }

    private const MAX_AVATAR_BYTES = 2 * 1024 * 1024;

    /**
     * Allow the signed-out deletion confirmation page.
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->Authentication->allowUnauthenticated(['deleted']);
    }

    /**
     * View and update the signed-in learner's profile.
     */
    public function index(): ?Response
    {
        $this->request->allowMethod(['get', 'post', 'put', 'patch']);

        $identity = $this->request->getAttribute('identity');

        if ((string)$identity?->get('role') !== User::ROLE_LEARNER) {
            throw new ForbiddenException(
                __('Account settings are only available to learner accounts.'),
            );
        }

        $users = $this->fetchTable('Users');
        $learner = $users->get((string)$identity->getIdentifier());

        if ($this->request->is(['post', 'put', 'patch'])) {
            $oldAvatarPath = (string)$learner->avatar_path;
            $oldPhotoId = $learner->profile_photo_file_id !== null
                ? (int)$learner->profile_photo_file_id
                : null;
            $data = $this->normaliseProfileData($this->request->getData());
            $learner = $users->patchEntity($learner, $data, [
                'fields' => [
                    'first_name',
                    'last_name',
                    'display_name',
                    'email',
                    'phone',
                ],
            ]);

            $newPhotoId = null;
            $avatar = $this->request->getData('avatar_upload');
            $imageStorage = new ImageStorageService();

            if ($avatar instanceof UploadedFileInterface && $avatar->getError() !== UPLOAD_ERR_NO_FILE) {
                try {
                    $storedFile = $imageStorage->storeProfilePhoto($avatar);
                    $newPhotoId = (int)$storedFile->id;
                    $learner->set('profile_photo_file_id', $newPhotoId);
                    $learner->set('avatar_path', null);
                } catch (RuntimeException $exception) {
                    $learner->setError('avatar_upload', $exception->getMessage());
                }
            }

            $saved = false;
            if (!$learner->hasErrors()) {
                $saved = (bool)$users->save($learner, [
                    'fields' => [
                        'first_name',
                        'last_name',
                        'display_name',
                        'email',
                        'phone',
                        'avatar_path',
                        'profile_photo_file_id',
                    ],
                ]);
            }

            if ($saved) {
                if ($newPhotoId !== null) {
                    $imageStorage->delete($oldPhotoId);
                    $this->removeManagedAvatar($oldAvatarPath);
                }

                $this->Authentication->setIdentity($learner);
                $this->Flash->success(__('Your profile has been updated.'));

                return $this->redirect(['action' => 'index']);
            }

            if ($newPhotoId !== null) {
                $imageStorage->delete($newPhotoId);
                $learner->set('profile_photo_file_id', $oldPhotoId);
                $learner->set('avatar_path', $oldAvatarPath ?: null);
            }

            $this->Flash->error(__('Please correct the highlighted fields.'));
        }

        $this->viewBuilder()->setLayout('learner');
        $this->set('activeLearnerNav', 'settings');
        $this->set(compact('learner'));

        return null;
    }

    /**
     * Return the signed-in learner's own database-backed profile photo.
     */
    public function profilePhoto(): Response
    {
        $this->request->allowMethod(['get']);

        $identity = $this->request->getAttribute('identity');
        if ((string)$identity?->get('role') !== User::ROLE_LEARNER) {
            throw new ForbiddenException(
                __('Profile photos are only available to learner accounts.'),
            );
        }

        $learner = $this->fetchTable('Users')->find()
            ->select(['id', 'profile_photo_file_id'])
            ->where(['id' => (string)$identity->getIdentifier()])
            ->first();

        if ($learner === null || $learner->profile_photo_file_id === null) {
            throw new NotFoundException(__('Profile photo not found.'));
        }

        $storedFile = $this->fetchTable('StoredFiles')->find()
            ->select(['id', 'mime_type', 'byte_size', 'file_data'])
            ->where(['id' => (int)$learner->profile_photo_file_id])
            ->first();

        if ($storedFile === null) {
            throw new NotFoundException(__('Profile photo not found.'));
        }

        $fileData = $storedFile->file_data;
        if (is_resource($fileData)) {
            $fileData = stream_get_contents($fileData);
        }

        if (!is_string($fileData)) {
            throw new NotFoundException(__('Profile photo not found.'));
        }

        return $this->response
            ->withHeader('Content-Type', (string)$storedFile->mime_type)
            ->withHeader('Content-Length', (string)strlen($fileData))
            ->withHeader('X-Content-Type-Options', 'nosniff')
            ->withHeader('Cache-Control', 'private, no-store')
            ->withStringBody($fileData);
    }

    /**
     * Display and process the learner password-change form.
     */
    public function changePassword(): ?Response
    {
        $this->request->allowMethod(['get', 'post', 'put', 'patch']);

        $identity = $this->request->getAttribute('identity');

        if ((string)$identity?->get('role') !== User::ROLE_LEARNER) {
            throw new ForbiddenException(
                __('Account settings are only available to learner accounts.'),
            );
        }

        $learner = $this->fetchTable('Users')->get((string)$identity->getIdentifier());

        if ($this->request->is(['post', 'put', 'patch'])) {
            $currentHash = (string)$learner->password;
            $currentPassword = $this->stringRequestData('current_password');
            $newPassword = $this->stringRequestData('password');
            $passwordConfirm = $this->stringRequestData('password_confirm');
            $hasher = new DefaultPasswordHasher();

            $learner = $this->fetchTable('Users')->patchEntity(
                $learner,
                [
                    'password' => $newPassword,
                    'password_confirm' => $passwordConfirm,
                ],
                [
                    'validate' => 'resetPassword',
                    'fields' => ['password', 'password_confirm'],
                ],
            );

            if ($currentPassword === '' || !$hasher->check($currentPassword, $currentHash)) {
                $learner->setError('current_password', __('The current password is incorrect.'));
            }

            if ($newPassword !== '' && $hasher->check($newPassword, $currentHash)) {
                $learner->setError('password', __('Your new password must be different from your current password.'));
            }

            if (!$learner->hasErrors() && $this->fetchTable('Users')->save($learner)) {
                $this->Authentication->setIdentity($learner);

                try {
                    $this->sendPasswordChangedEmail($learner);
                    $this->Flash->success(__('Your password has been updated. A confirmation email has been sent.'));
                } catch (Throwable $exception) {
                    $this->log(
                        'Password changed, but its confirmation email could not be sent: ' .
                        $exception->getMessage(),
                        'error',
                    );
                    $this->Flash->success(__('Your password has been updated.'));
                    $this->Flash->warning(__('The confirmation email could not be sent.'));
                }

                return $this->redirect('/settings/password');
            }

            $this->Flash->error(__('Please correct the highlighted fields.'));
        }

        $this->viewBuilder()->setLayout('learner');
        $this->set('activeLearnerNav', 'settings');
        $this->set(compact('learner'));

        return null;
    }

    /**
     * Permanently delete the signed-in learner account after re-authentication.
     */
    public function deleteAccount(): ?Response
    {
        $this->request->allowMethod(['get', 'post', 'put', 'patch']);

        $identity = $this->request->getAttribute('identity');

        if ((string)$identity?->get('role') !== User::ROLE_LEARNER) {
            throw new ForbiddenException(
                __('Account deletion is only available to learner accounts.'),
            );
        }

        $users = $this->fetchTable('Users');
        $learner = $users->get((string)$identity->getIdentifier());

        if ((string)$learner->role !== User::ROLE_LEARNER) {
            throw new ForbiddenException(
                __('Account deletion is only available to learner accounts.'),
            );
        }

        if ($this->request->is(['post', 'put', 'patch'])) {
            $currentPassword = $this->stringRequestData('current_password');
            $confirmation = trim($this->stringRequestData('delete_confirmation'));

            if (
                $currentPassword === '' ||
                !(new DefaultPasswordHasher())->check($currentPassword, (string)$learner->password)
            ) {
                $learner->setError('current_password', __('The current password is incorrect.'));
            }

            if ($confirmation !== 'DELETE') {
                $learner->setError(
                    'delete_confirmation',
                    __('Enter DELETE exactly as shown to confirm account deletion.'),
                );
            }

            if (!$learner->hasErrors()) {
                $avatarPath = (string)$learner->avatar_path;
                $profilePhotoId = $learner->profile_photo_file_id !== null
                    ? (int)$learner->profile_photo_file_id
                    : null;
                $email = (string)$learner->email;
                $firstName = (string)$learner->first_name;
                $displayName = (string)($learner->display_name ?? '');

                try {
                    $users->getConnection()->transactional(
                        static function () use ($users, $learner, $profilePhotoId): void {
                            if (!$users->delete($learner)) {
                                throw new RuntimeException('The learner account could not be deleted.');
                            }

                            if ($profilePhotoId !== null) {
                                $users->getConnection()->delete(
                                    'stored_files',
                                    ['id' => $profilePhotoId],
                                );
                            }
                        },
                    );

                    $this->removeManagedAvatar($avatarPath);

                    try {
                        $this->sendAccountDeletedEmail($email, $firstName, $displayName);
                    } catch (Throwable $exception) {
                        $this->log(
                            'Account deleted, but its confirmation email could not be sent: ' .
                            $exception->getMessage(),
                            'error',
                        );
                    }

                    $this->Authentication->logout();
                    $this->request->getSession()->destroy();

                    return $this->redirect('/account-deleted');
                } catch (Throwable $exception) {
                    $this->log(
                        'Unable to delete learner account: ' . $exception->getMessage(),
                        'error',
                    );
                    $this->Flash->error(
                        __('Your account could not be deleted. Please try again.'),
                    );
                }
            } else {
                $this->Flash->error(__('Please correct the highlighted fields.'));
            }
        }

        $this->viewBuilder()->setLayout('learner');
        $this->set('activeLearnerNav', 'settings');
        $this->set(compact('learner'));

        return null;
    }

    /**
     * Display confirmation after an account and its session have been removed.
     */
    public function deleted(): void
    {
        $this->request->allowMethod(['get']);
    }

    /**
     * Send confirmation to the former account email after deletion succeeds.
     */
    private function sendAccountDeletedEmail(
        string $email,
        string $firstName,
        string $displayName,
    ): void {
        $signature = (new EmailSignatureService())->getEmailSignature();
        $mailer = new Mailer('default');

        $mailer
            ->setEmailFormat('both')
            ->setTo($email)
            ->setSubject('Your account has been deleted');

        $mailer
            ->viewBuilder()
            ->setTemplate('account_deleted');

        $mailer->setViewVars([
            'firstName' => $firstName,
            'displayName' => $displayName,
            'signatureHtml' => $signature['html'],
            'signatureText' => $signature['text'],
        ]);

        $mailer->deliver();
    }

    /**
     * Read a string form value without accepting arrays or objects.
     */
    private function stringRequestData(string $field): string
    {
        $value = $this->request->getData($field);

        return is_string($value) ? $value : '';
    }

    /**
     * Send the existing account owner a password-change confirmation.
     */
    private function sendPasswordChangedEmail(User $learner): void
    {
        $signature = (new EmailSignatureService())->getEmailSignature();
        $mailer = new Mailer('default');

        $mailer
            ->setEmailFormat('both')
            ->setTo($learner->email)
            ->setSubject('Your account password was changed');

        $mailer
            ->viewBuilder()
            ->setTemplate('password_changed');

        $mailer->setViewVars([
            'firstName' => (string)$learner->first_name,
            'displayName' => (string)($learner->display_name ?? ''),
            'signatureHtml' => $signature['html'],
            'signatureText' => $signature['text'],
        ]);

        $mailer->deliver();
    }

    /**
     * Keep only editable profile fields and trim submitted text.
     *
     * @param array<string, mixed> $data Submitted request data.
     * @return array<string, string>
     */
    private function normaliseProfileData(array $data): array
    {
        $normalised = [];

        foreach (['first_name', 'last_name', 'display_name', 'email', 'phone'] as $field) {
            if (array_key_exists($field, $data) && is_string($data[$field])) {
                $normalised[$field] = trim($data[$field]);
            }
        }

        return $normalised;
    }

    /**
     * Remove an application-managed avatar without touching unrelated files.
     */
    private function removeManagedAvatar(string $avatarPath): void
    {
        $prefix = '/uploads/avatars/';
        if (!str_starts_with($avatarPath, $prefix)) {
            return;
        }

        $filename = basename($avatarPath);
        $path = WWW_ROOT . 'uploads' . DS . 'avatars' . DS . $filename;

        if (is_file($path)) {
            unlink($path);
        }
    }
}
