<?php

declare(strict_types=1);

use Cake\I18n\DateTime;
use Migrations\BaseSeed;

/**
 * ContentBlocks seed.
 */
class ContentBlocksSeed extends BaseSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeds is available here:
     * https://book.cakephp.org/phinx/0/en/seeding.html
     *
     * @return void
     */
    public function run(): void
    {
        $data = [
            // Global Website Content
            [
                'parent' => 'Global Website Content',
                'slug' => 'footer-email-address',
                'label' => 'Email Address',
                'description' => 'Email address that appears in the bottom part of the public-facing website.',
                'type' => 'text',
                'value' => 'admin@piggybankproject.com'
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'footer-phone-number',
                'label' => 'Phone Number',
                'description' => 'Phone Number that appears in the bottom part of the public-facing website.',
                'type' => 'text',
                'value' => '+61 3 9234 5678'
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'footer-acknowledgement-of-country',
                'label' => 'Acknowledgement of Country',
                'description' => 'Acknowledgement of Country that appears in the bottom part of the public-facing website.',
                'type' => 'text',
                'value' => 'The Piggy Bank Project acknowledges the traditional custodians of the land and waterways on which our charity operates. We pay respect to them, their culture, their Elders past and present, and uphold their relationship to this land.'
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'header-logo',
                'label' => 'Logo',
                'description' => 'Logo that appears in the top and bottom parts of the public-facing website.',
                'type' => 'image',
                'value' => '/img/piggyBankProjectLogo.png'
            ],
              [
                'parent' => 'Global Website Content',
                'slug' => 'about-us-content',
                'label' => 'About Us content',
                'description' => 'Content that appears in the "About Us" page.',
                'type' => 'html',
                'value' => '<p>
    [About the Piggy Bank Project]
    </p>'
            ],
            // TODO: Adjust these to be links - this needs to be remade
            [
                'parent' => 'Global Website Content',
                'slug' => 'footer-popular-courses',
                'label' => 'Popular Courses Links',
                'description' => 'List of popular courses shown in the footer.',
                'type' => 'html',
                'value' => '<p>
    Budgeting Basics
    Smart Saving Strategies
    Superannuation Explained
    Investing 101
    </p>'
            ],
            // Homepage

        ];

        $modified = DateTime::now()->format('Y-m-d H:i:s');
        foreach ($data as &$contentBlock) {
            $contentBlock['modified'] = $modified;
        }
        unset($contentBlock);

        $table = $this->table('content_blocks');
        $table->insert($data)->save();
    }
}
