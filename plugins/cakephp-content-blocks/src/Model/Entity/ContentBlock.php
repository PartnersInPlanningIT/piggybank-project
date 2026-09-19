<?php

declare(strict_types=1);

namespace ContentBlocks\Model\Entity;

use Cake\ORM\Entity;

/**
 * ContentBlock Entity
 *
 * @property string $id
 * @property string $parent
 * @property string $slug
 * @property string $label
 * @property string $type
 * @property string $value
 * @property string|null $previous_value
 * @property int|null $image_file_id
 * @property \Cake\I18n\FrozenTime $modified
 * @property \App\Model\Entity\StoredFile|null $image_file
 */
class ContentBlock extends Entity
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
        'parent' => true,
        'slug' => true,
        'label' => true,
        'type' => true,
        'value' => true,
        'previous_value' => true,
        'image_file_id' => false,
        'image_file' => false,
    ];

    /**
     * Generate display field for ContentBlock entity
     * @return string Display field
     */
    protected function _getDisplayField()
    {
        return $this->parent . '/' . $this->slug . ' (' . $this->type . ')';
    }
}
