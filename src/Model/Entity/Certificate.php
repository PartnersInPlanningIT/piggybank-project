<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Certificate Entity
 *
 * @property int $id
 * @property int $enrolment_id
 * @property string $certificate_code
 * @property \Cake\I18n\DateTime $issued_at
 * @property \Cake\I18n\DateTime|null $revoked_at
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property \App\Model\Entity\Enrolment $enrolment
 */
class Certificate extends Entity
{
    /**
     * Fields that can be mass assigned.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'enrolment_id' => true,
        'certificate_code' => true,
        'issued_at' => true,
        'revoked_at' => true,
        'created' => true,
        'modified' => true,
        'enrolment' => true,
    ];
}
