<?php
declare(strict_types=1);

namespace App\Command;

use App\Service\ImageStorageService;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Laminas\Diactoros\UploadedFile;
use RuntimeException;
use Throwable;

/**
 * Move legacy CMS uploads from the local filesystem into stored_files.
 */
class MigrateLegacyCmsImagesCommand extends Command
{
    private const LEGACY_URL_PATTERN =
        '#/content-blocks/uploads/([A-Za-z0-9][A-Za-z0-9._-]*)#';

    /**
     * @inheritDoc
     */
    public static function defaultName(): string
    {
        return 'cms-images migrate-legacy';
    }

    /**
     * @inheritDoc
     */
    public static function getDescription(): string
    {
        return 'Move legacy CMS uploads into database-backed image storage.';
    }

    /**
     * Migrate every content block in one transaction.
     */
    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $contentBlocks = $this->fetchTable('ContentBlocks.ContentBlocks');
        $connection = $contentBlocks->getConnection();
        $imageStorage = new ImageStorageService();

        $filesStored = 0;
        $blocksUpdated = 0;
        $storedByLegacyUrl = [];

        try {
            $connection->transactional(function () use (
                $contentBlocks,
                $imageStorage,
                &$filesStored,
                &$blocksUpdated,
                &$storedByLegacyUrl,
            ): void {
                $blocks = $contentBlocks->find()
                    ->where(['value LIKE' => '%/content-blocks/uploads/%'])
                    ->all();

                foreach ($blocks as $block) {
                    $value = (string)$block->value;
                    preg_match_all(self::LEGACY_URL_PATTERN, $value, $matches);
                    $legacyUrls = array_values(array_unique($matches[0] ?? []));

                    foreach ($legacyUrls as $legacyUrl) {
                        if (!isset($storedByLegacyUrl[$legacyUrl])) {
                            $filename = basename($legacyUrl);
                            $absolutePath = WWW_ROOT . 'content-blocks' . DS . 'uploads' . DS . $filename;

                            if (!is_file($absolutePath) || !is_readable($absolutePath)) {
                                throw new RuntimeException(
                                    sprintf('Legacy CMS image is missing or unreadable: %s', $legacyUrl),
                                );
                            }

                            $size = filesize($absolutePath);
                            if ($size === false) {
                                throw new RuntimeException(
                                    sprintf('Could not read the size of legacy CMS image: %s', $legacyUrl),
                                );
                            }

                            $storedFile = $imageStorage->storeCmsImage(new UploadedFile(
                                $absolutePath,
                                $size,
                                UPLOAD_ERR_OK,
                                $filename,
                            ));
                            $storedByLegacyUrl[$legacyUrl] = (int)$storedFile->id;
                            $filesStored++;
                        }

                        $storedFileId = $storedByLegacyUrl[$legacyUrl];
                        $value = str_replace($legacyUrl, '/media/cms/' . $storedFileId, $value);

                        if ($block->type === 'image' && trim((string)$block->value) === $legacyUrl) {
                            $block->set('image_file_id', $storedFileId);
                        }
                    }

                    if ($value !== (string)$block->value) {
                        $block->set('value', $value);
                        $block->set('previous_value', null);
                        $contentBlocks->saveOrFail($block);
                        $blocksUpdated++;
                    }
                }
            });
        } catch (Throwable $exception) {
            $io->error($exception->getMessage());
            $io->error('No changes were saved. Fix the issue and run the command again.');

            return static::CODE_ERROR;
        }

        $io->success(sprintf(
            'Migration complete: %d image file(s) stored and %d content block(s) updated.',
            $filesStored,
            $blocksUpdated,
        ));

        return static::CODE_SUCCESS;
    }
}
