<?php
declare(strict_types=1);

namespace App\Test\TestCase\Command;

use Cake\Console\TestSuite\ConsoleIntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * Legacy CMS image migration command tests.
 */
class MigrateLegacyCmsImagesCommandTest extends TestCase
{
    use ConsoleIntegrationTestTrait;

    private const LEGACY_FILENAME = 'phase-four-test.png';

    /**
     * @var array<string>
     */
    protected array $fixtures = [
        'app.StoredFiles',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=',
            true,
        );
        $this->assertIsString($png);
        file_put_contents($this->legacyFilePath(), $png);

        $contentBlocks = $this->fetchTable('ContentBlocks.ContentBlocks');
        $this->assertTrue($contentBlocks->getSchema()->hasColumn('image_file_id'));
        $contentBlocks->deleteAll([
            'slug IN' => ['legacy-test-image', 'legacy-test-html', 'static-test-image'],
        ]);
        $imageBlock = $contentBlocks->newEntity([
            'parent' => 'Global Website Content',
            'slug' => 'legacy-test-image',
            'label' => 'Legacy test image',
            'type' => 'image',
            'value' => '/content-blocks/uploads/' . self::LEGACY_FILENAME,
        ]);
        $imageBlock->set('description', 'Test image block');
        $contentBlocks->saveOrFail($imageBlock);

        $htmlBlock = $contentBlocks->newEntity([
            'parent' => 'Global Website Content',
            'slug' => 'legacy-test-html',
            'label' => 'Legacy test HTML',
            'type' => 'html',
            'value' => '<p><img src="/content-blocks/uploads/' . self::LEGACY_FILENAME . '"></p>',
        ]);
        $htmlBlock->set('description', 'Test rich text block');
        $contentBlocks->saveOrFail($htmlBlock);

        $staticBlock = $contentBlocks->newEntity([
            'parent' => 'Global Website Content',
            'slug' => 'static-test-image',
            'label' => 'Static test image',
            'type' => 'image',
            'value' => '/img/piggyBankProjectLogo.png',
        ]);
        $staticBlock->set('description', 'Repository asset that must remain unchanged');
        $contentBlocks->saveOrFail($staticBlock);
    }

    protected function tearDown(): void
    {
        $this->fetchTable('ContentBlocks.ContentBlocks')->deleteAll([
            'slug IN' => ['legacy-test-image', 'legacy-test-html', 'static-test-image'],
        ]);

        if (is_file($this->legacyFilePath())) {
            unlink($this->legacyFilePath());
        }

        parent::tearDown();
    }

    public function testCommandMigratesImageAndHtmlReferencesAndCanBeRerun(): void
    {
        $this->exec('cms-images migrate-legacy');

        $this->assertExitSuccess();
        $this->assertOutputContains('1 image file(s) stored and 2 content block(s) updated');

        $storedFile = $this->fetchTable('StoredFiles')->find()
            ->select(['id', 'is_public'])
            ->firstOrFail();
        $this->assertTrue($storedFile->is_public);

        $contentBlocks = $this->fetchTable('ContentBlocks.ContentBlocks');
        $imageBlock = $contentBlocks->find()->where(['slug' => 'legacy-test-image'])->firstOrFail();
        $htmlBlock = $contentBlocks->find()->where(['slug' => 'legacy-test-html'])->firstOrFail();
        $staticBlock = $contentBlocks->find()->where(['slug' => 'static-test-image'])->firstOrFail();
        $expectedUrl = '/media/cms/' . $storedFile->id;

        $this->assertSame($expectedUrl, $imageBlock->value);
        $this->assertSame($storedFile->id, $imageBlock->image_file_id);
        $this->assertStringContainsString($expectedUrl, $htmlBlock->value);
        $this->assertSame('/img/piggyBankProjectLogo.png', $staticBlock->value);
        $this->assertNull($staticBlock->image_file_id);

        $this->exec('cms-images migrate-legacy');

        $this->assertExitSuccess();
        $this->assertOutputContains('0 image file(s) stored and 0 content block(s) updated');
        $this->assertSame(1, $this->fetchTable('StoredFiles')->find()->count());
    }

    public function testMissingLegacyFileRollsBackWithoutChangingContent(): void
    {
        unlink($this->legacyFilePath());

        $this->exec('cms-images migrate-legacy');

        $this->assertExitError();
        $this->assertErrorContains('Legacy CMS image is missing or unreadable');
        $this->assertErrorContains('No changes were saved');
        $this->assertSame(0, $this->fetchTable('StoredFiles')->find()->count());

        $contentBlocks = $this->fetchTable('ContentBlocks.ContentBlocks');
        $imageBlock = $contentBlocks->find()->where(['slug' => 'legacy-test-image'])->firstOrFail();
        $this->assertSame(
            '/content-blocks/uploads/' . self::LEGACY_FILENAME,
            $imageBlock->value,
        );
        $this->assertNull($imageBlock->image_file_id);
    }

    private function legacyFilePath(): string
    {
        return WWW_ROOT . 'content-blocks' . DS . 'uploads' . DS . self::LEGACY_FILENAME;
    }
}
