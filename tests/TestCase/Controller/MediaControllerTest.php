<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * Public CMS image delivery tests.
 */
class MediaControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * @var array<string>
     */
    protected array $fixtures = [
        'app.StoredFiles',
    ];

    public function testPublicCmsImageCanBeViewedWithoutSigningIn(): void
    {
        $imageData = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=',
            true,
        );
        $this->assertIsString($imageData);

        $storedFile = $this->fetchTable('StoredFiles')->newEntity([
            'mime_type' => 'image/png',
            'byte_size' => strlen($imageData),
            'file_data' => $imageData,
            'is_public' => true,
        ]);
        $this->fetchTable('StoredFiles')->saveOrFail($storedFile);
        $this->assertTrue(
            $this->fetchTable('StoredFiles')->exists([
                'id' => $storedFile->id,
                'is_public' => true,
            ]),
        );

        $this->get('/media/cms/' . $storedFile->id);

        $this->assertResponseOk();
        $this->assertHeader('Content-Type', 'image/png');
        $this->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertResponseEquals($imageData);
    }

    public function testPrivateProfilePhotoIsNotAvailableFromCmsEndpoint(): void
    {
        $storedFile = $this->fetchTable('StoredFiles')->newEntity([
            'mime_type' => 'image/png',
            'byte_size' => 3,
            'file_data' => 'png',
            'is_public' => false,
        ]);
        $this->fetchTable('StoredFiles')->saveOrFail($storedFile);

        $this->get('/media/cms/' . $storedFile->id);

        $this->assertResponseCode(404);
    }

    public function testUnknownCmsImageReturnsNotFound(): void
    {
        $this->get('/media/cms/999999');

        $this->assertResponseCode(404);
    }
}
