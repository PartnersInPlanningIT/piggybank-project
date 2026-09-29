<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Enquiry Entity
 *
 * @property int $id
 * @property string|null $user_id
 * @property string $full_name
 * @property string $email
 * @property string $subject
 * @property string $message
 * @property string $status
 * @property string|null $assigned_admin_id
 * @property \Cake\I18n\DateTime|null $resolved_at
 * @property \Cake\I18n\DateTime|null $confirmation_sent_at
 * @property string|null $reply_subject
 * @property string|null $reply_message
 * @property string|null $reply_from_email
 * @property \Cake\I18n\DateTime|null $replied_at
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\User $assigned_admin
 */
class Enquiry extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'user_id' => true,
        'full_name' => true,
        'email' => true,
        'subject' => true,
        'message' => true,
        'status' => true,
        'assigned_admin_id' => true,
        'resolved_at' => true,
        'confirmation_sent_at' => true,
        'reply_subject' => true,
        'reply_message' => true,
        'reply_from_email' => true,
        'replied_at' => true,
        'created' => true,
        'modified' => true,
        'user' => true,
        'assigned_admin' => true,
    ];
}
