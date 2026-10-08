<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Entity;

/**
 * User Entity
 *
 * @property string $id
 * @property string $first_name
 * @property string $last_name
 * @property string|null $display_name
 * @property string $email
 * @property string|null $phone
 * @property string $password
 * @property string $role
 * @property string|null $avatar_path
 * @property int|null $profile_photo_file_id
 * @property string|null $nonce
 * @property \Cake\I18n\DateTime|null $nonce_expiry
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property string $full_name
 * @property string|null $password_confirm
 * @property \App\Model\Entity\StoredFile|null $profile_photo_file
 */
class User extends Entity
{
    public const ROLE_LEARNER = 'learner';

    public const ROLE_ADMIN = 'admin';

    /**
     * Fields that can be mass assigned.
     *
     * Role is deliberately excluded so public request data can never promote
     * an account. Trusted admin code must set it explicitly.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'first_name' => true,
        'last_name' => true,
        'display_name' => true,
        'email' => true,
        'phone' => true,
        'password' => true,
        'password_confirm' => true,
        'role' => false,
        'avatar_path' => false,
        'profile_photo_file_id' => false,
        'profile_photo_file' => false,
        'nonce' => false,
        'nonce_expiry' => false,
        'created' => false,
        'modified' => false,
    ];

    /**
     * Fields excluded from serialized output.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'password',
        'password_confirm',
        'nonce',
        'nonce_expiry',
    ];

    /**
     * Build the user's display name.
     *
     * @return string
     */
    protected function _getFullName(): string
    {
        $displayName = trim((string)($this->display_name ?? ''));
        if ($displayName !== '') {
            return $displayName;
        }

        return trim($this->first_name . ' ' . $this->last_name);
    }

    /**
     * Hash a password whenever a new plaintext password is assigned.
     *
     * @param string $password Plaintext password.
     * @return string|null
     */
    protected function _setPassword(string $password): ?string
    {
        if (mb_strlen($password) > 0) {
            return (new DefaultPasswordHasher())->hash($password);
        }

        return null;
    }
}
