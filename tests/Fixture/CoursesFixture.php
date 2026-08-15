<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CoursesFixture
 */
class CoursesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'category_id' => 1,
                'title' => 'Lorem ipsum dolor sit amet',
                'slug' => 'Lorem ipsum dolor sit amet',
                'short_description' => 'Lorem ipsum dolor sit amet',
                'description' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'difficulty' => 'Lorem ipsum dolor ',
                'is_free' => 1,
                'status' => 'Lorem ipsum dolor ',
                'thumbnail_path' => 'Lorem ipsum dolor sit amet',
                'icon_name' => 'Lorem ipsum dolor sit amet',
                'theme_colour' => 'Lorem ipsum dolor ',
                'display_order' => 1,
                'published_at' => 1786780295,
                'created_by' => '977ef824-eb14-45c2-9c70-ea3b7ec8376a',
                'created' => 1786780295,
                'modified' => 1786780295,
            ],
        ];
        parent::init();
    }
}
