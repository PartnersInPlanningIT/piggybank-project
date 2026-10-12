<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;

/**
 * Deliver public database-backed CMS images.
 */
class MediaController extends AppController
{
    /**
     * CMS imagery must remain available on signed-out public pages.
     */
    public function initialize(): void
    {
        parent::initialize();
        $this->Authentication->allowUnauthenticated(['cmsImage']);
    }

    /**
     * Stream only images explicitly marked public by the CMS upload flow.
     */
    public function cmsImage(string $id): Response
    {
        $this->request->allowMethod(['get']);

        if (!ctype_digit($id) || (int)$id < 1) {
            throw new NotFoundException(__('Image not found.'));
        }

        $storedFile = $this->fetchTable('StoredFiles')->find()
            ->select(['id', 'mime_type', 'byte_size', 'file_data'])
            ->where([
                'id' => (int)$id,
                'is_public' => true,
            ])
            ->first();

        if ($storedFile === null) {
            throw new NotFoundException(__('Image not found.'));
        }

        $fileData = $storedFile->file_data;
        if (is_resource($fileData)) {
            $fileData = stream_get_contents($fileData);
        }

        if (!is_string($fileData)) {
            throw new NotFoundException(__('Image not found.'));
        }

        return $this->response
            ->withHeader('Content-Type', (string)$storedFile->mime_type)
            ->withHeader('Content-Length', (string)strlen($fileData))
            ->withHeader('X-Content-Type-Options', 'nosniff')
            ->withHeader('Cache-Control', 'public, max-age=86400')
            ->withStringBody($fileData);
    }
}
