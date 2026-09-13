<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Response;
use finfo;
use Psr\Http\Message\UploadedFileInterface;
use RuntimeException;

/**
 * Learner account settings controller.
 */
class SettingsController extends AppController
{
    private const MAX_AVATAR_BYTES = 2 * 1024 * 1024;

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

            $newAvatarPath = null;
            $avatar = $this->request->getData('avatar_upload');

            if ($avatar instanceof UploadedFileInterface && $avatar->getError() !== UPLOAD_ERR_NO_FILE) {
                try {
                    $newAvatarPath = $this->storeAvatar($avatar);
                    $learner->set('avatar_path', $newAvatarPath);
                } catch (RuntimeException $exception) {
                    $learner->setError('avatar_upload', $exception->getMessage());
                }
            }

            if (!$learner->hasErrors() && $users->save($learner)) {
                if ($newAvatarPath !== null && $oldAvatarPath !== $newAvatarPath) {
                    $this->removeManagedAvatar($oldAvatarPath);
                }

                $this->Authentication->setIdentity($learner);
                $this->Flash->success(__('Your profile has been updated.'));

                return $this->redirect(['action' => 'index']);
            }

            if ($newAvatarPath !== null) {
                $this->removeManagedAvatar($newAvatarPath);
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
     * Display the learner password-change interface.
     *
     * Password processing is added in US8.2 Phase 2.
     */
    public function changePassword(): ?Response
    {
        $this->request->allowMethod(['get']);

        $identity = $this->request->getAttribute('identity');

        if ((string)$identity?->get('role') !== User::ROLE_LEARNER) {
            throw new ForbiddenException(
                __('Account settings are only available to learner accounts.'),
            );
        }

        $learner = $this->fetchTable('Users')->get((string)$identity->getIdentifier());

        $this->viewBuilder()->setLayout('learner');
        $this->set('activeLearnerNav', 'settings');
        $this->set(compact('learner'));

        return null;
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
     * Validate and move an uploaded avatar into the public avatar directory.
     */
    private function storeAvatar(UploadedFileInterface $avatar): string
    {
        if ($avatar->getError() !== UPLOAD_ERR_OK) {
            throw new RuntimeException(__('The profile photo could not be uploaded.'));
        }

        $size = $avatar->getSize();
        if ($size === null || $size < 1 || $size > self::MAX_AVATAR_BYTES) {
            throw new RuntimeException(__('Profile photos must be no larger than 2 MB.'));
        }

        $stream = $avatar->getStream();
        if (!$stream->isReadable()) {
            throw new RuntimeException(__('The uploaded profile photo is invalid.'));
        }

        $stream->rewind();
        $contents = $stream->getContents();
        $mimeType = (new finfo(FILEINFO_MIME_TYPE))->buffer($contents);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
        ];

        if (!is_string($mimeType) || !isset($extensions[$mimeType])) {
            throw new RuntimeException(__('Profile photos must be PNG or JPEG files.'));
        }

        $directory = WWW_ROOT . 'uploads' . DS . 'avatars';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new RuntimeException(__('The profile photo directory is unavailable.'));
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mimeType];
        $avatar->moveTo($directory . DS . $filename);

        return '/uploads/avatars/' . $filename;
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
