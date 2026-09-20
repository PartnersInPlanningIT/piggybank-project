<?php
declare(strict_types=1);

namespace App\Service;

use App\Model\Entity\StoredFile;
use App\Model\Table\StoredFilesTable;
use Cake\Datasource\FactoryLocator;
use finfo;
use Psr\Http\Message\UploadedFileInterface;
use RuntimeException;

/**
 * Validate PNG/JPEG uploads and persist their bytes in the database.
 */
class ImageStorageService
{
    public const PROFILE_MAX_BYTES = 1048576;

    public const PROFILE_MAX_DIMENSION = 2048;

    private StoredFilesTable $storedFiles;

    /**
     * Use the supplied table or resolve the application table.
     */
    public function __construct(?StoredFilesTable $storedFiles = null)
    {
        if ($storedFiles === null) {
            /** @var \App\Model\Table\StoredFilesTable $storedFiles */
            $storedFiles = FactoryLocator::get('Table')->get('StoredFiles');
        }

        $this->storedFiles = $storedFiles;
    }

    /**
     * Validate and store one learner profile photo.
     */
    public function storeProfilePhoto(UploadedFileInterface $upload): StoredFile
    {
        return $this->store(
            $upload,
            self::PROFILE_MAX_BYTES,
            self::PROFILE_MAX_DIMENSION,
            __('Profile photos'),
        );
    }

    /**
     * Remove a stored image after its owner no longer references it.
     */
    public function delete(?int $id): void
    {
        if ($id !== null && $id > 0) {
            $this->storedFiles->deleteAll(['id' => $id]);
        }
    }

    /**
     * Validate actual image contents before saving them.
     */
    private function store(
        UploadedFileInterface $upload,
        int $maximumBytes,
        int $maximumDimension,
        string $label,
    ): StoredFile {
        if ($upload->getError() !== UPLOAD_ERR_OK) {
            throw new RuntimeException(__('The profile photo could not be uploaded.'));
        }

        $size = $upload->getSize();
        if ($size === null || $size < 1 || $size > $maximumBytes) {
            throw new RuntimeException(__('{0} must be no larger than 1 MB.', $label));
        }

        $stream = $upload->getStream();
        if (!$stream->isReadable()) {
            throw new RuntimeException(__('The uploaded profile photo is invalid.'));
        }

        $stream->rewind();
        $contents = $stream->getContents();
        $mimeType = (new finfo(FILEINFO_MIME_TYPE))->buffer($contents);
        $imageDetails = getimagesizefromstring($contents);

        if (!is_string($mimeType) || !in_array($mimeType, ['image/jpeg', 'image/png'], true)) {
            throw new RuntimeException(__('Profile photos must be PNG or JPEG files.'));
        }

        if ($imageDetails === false || ($imageDetails['mime'] ?? null) !== $mimeType) {
            throw new RuntimeException(__('The uploaded profile photo is invalid.'));
        }

        if ((int)$imageDetails[0] > $maximumDimension || (int)$imageDetails[1] > $maximumDimension) {
            throw new RuntimeException(
                __('Profile photos must be no larger than {0} pixels per side.', $maximumDimension),
            );
        }

        $storedFile = $this->storedFiles->newEntity([
            'mime_type' => $mimeType,
            'byte_size' => strlen($contents),
            'file_data' => $contents,
        ]);

        if (!$this->storedFiles->save($storedFile)) {
            throw new RuntimeException(__('The profile photo could not be saved.'));
        }

        return $storedFile;
    }
}
