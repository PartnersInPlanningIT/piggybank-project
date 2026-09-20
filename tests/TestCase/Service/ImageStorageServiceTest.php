<?php
declare(strict_types=1);

namespace App\Test\TestCase\Service;

use App\Service\ImageStorageService;
use Cake\TestSuite\TestCase;
use Laminas\Diactoros\UploadedFile;

/**
 * Database image validation and persistence tests.
 */
class ImageStorageServiceTest extends TestCase
{
    /**
     * @var array<string>
     */
    protected array $fixtures = [
        'app.StoredFiles',
    ];

    public function testCmsImageIsStoredAsPublicWithValidatedMimeType(): void
    {
        $temporaryFile = tempnam(sys_get_temp_dir(), 'cms-image-test-');
        $this->assertNotFalse($temporaryFile);
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=',
            true,
        );
        $this->assertIsString($png);
        file_put_contents($temporaryFile, $png);

        try {
            $storedFile = (new ImageStorageService())->storeCmsImage(new UploadedFile(
                $temporaryFile,
                strlen($png),
                UPLOAD_ERR_OK,
                'untrusted-name.png',
                'application/octet-stream',
            ));

            $this->assertSame('image/png', $storedFile->mime_type);
            $this->assertSame(strlen($png), $storedFile->byte_size);
            $this->assertTrue($storedFile->is_public);
        } finally {
            unlink($temporaryFile);
        }
    }
}
