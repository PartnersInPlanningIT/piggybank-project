<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Stored File Entity
 *
 * @property int $id
 * @property string $mime_type
 * @property int $byte_size
 * @property string $file_data
 * @property bool $is_public
 * @property \Cake\I18n\DateTime $created
 */
class StoredFile extends Entity
{
    /**
     * Fields accepted from trusted application services.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'mime_type' => true,
        'byte_size' => true,
        'file_data' => true,
        'is_public' => true,
        'created' => false,
    ];

    /**
     * Never include binary image contents in serialized entities.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'file_data',
    ];
}
