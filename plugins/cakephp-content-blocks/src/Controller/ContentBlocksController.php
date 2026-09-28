<?php

declare(strict_types=1);

namespace ContentBlocks\Controller;

use App\Controller\AppController;
use Authorization\AuthorizationService;
use Cake\Core\Configure;
use Cake\Event\EventInterface;
use Cake\Log\Log;
use Psr\Http\Message\UploadedFileInterface;
use Cake\I18n\DateTime;
use Cake\Http\Response;
use Cake\I18n\FrozenTime;
use Cake\Mailer\Mailer;
use HTMLPurifier;
use HTMLPurifier_Config;

/**
 * ContentBlocks Controller
 *
 * @property \ContentBlocks\Model\Table\ContentBlocksTable $ContentBlocks
 * @method \ContentBlocks\Model\Entity\ContentBlock[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class ContentBlocksController extends AppController
{

    /**
     * Before filter handler.
     *
     * @param \Cake\Event\EventInterface $event The event.
     * @return void
     * @throws \Cake\Http\Exception\NotFoundException
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->viewBuilder()->setLayout('admin');
        $this->set('activeNav', 'admin');
        $this->set('activeAdminNav', 'content');

        // If CakePHP Authorization\Authorization plugin is enabled,
        // ignore it, only if `ContentBlocks.ignoreAuthorization` is set to true
        $authorizationService = $this->getRequest()->getAttribute('authorization');
        if ($authorizationService instanceof AuthorizationService) {
            if (Configure::read('ContentBlocks.ignoreAuthorization')) {
                $authorizationService->skipAuthorization();
            } else {
                Log::info(
                    'Cake Authorization plugin is enabled. If you would like ' .
                        'to force ContentBlocks to ignore it, set `ContentBlocks.ignoreAuthorization` ' .
                        ' Configure option to true.'
                );
            }
        }
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {

        $redirect = $this->requireRole('admin');
        if ($redirect !== null) {
            return $redirect;
        }

        $educationalResources = $this->ContentBlocks->find()
            ->where(['parent' => 'Educational Resources'])
            ->orderByAsc('id')
            ->all();

        $this->set(compact('educationalResources'));

        $emailContent = $this->ContentBlocks->find()
            ->where(['parent' => 'Email Content'])
            ->orderByAsc('id')
            ->all();

        $this->set(compact('emailContent'));

        $certificateTemplate = $this->ContentBlocks->find()
            ->select(['id', 'label', 'description', 'modified'])
            ->where(['slug' => \App\Service\CertificateTemplateService::SLUG])
            ->first();

        $this->set(compact('certificateTemplate'));

        $globalWebsiteContent = $this->ContentBlocks->find()
            ->where(['parent' => 'Global Website Content'])
            ->orderByAsc('id')
            ->all();

        $this->set(compact('globalWebsiteContent'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Content Block id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit(?string $id = null)
    {


        $redirect = $this->requireRole('admin');
        if ($redirect !== null) {
            return $redirect;
        }

        $contentBlock = $this->ContentBlocks->get($id, contain: []);

        if ($contentBlock->slug === \App\Service\CertificateTemplateService::SLUG) {
            return $this->redirect('/admin/manage-content/certificate-template');
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            if ($contentBlock->type === 'image') {

                $file = $this->request->getUploadedFile('value');
                $uploadedPath = $this->uploadFile($file, $contentBlock->slug);

                if (!$uploadedPath) {
                    $this->Flash->error(
                        __(
                            'Please upload a valid PNG or JPEG image. ' .
                            'Other file formats are not supported.'
                        )
                    );

                    return $this->redirect(['action' => 'edit', $id]);
                }

                $contentBlock->value = $uploadedPath;
            } else if ($contentBlock->type === 'text') {
                $value = (string)$this->request->getData('value');

                if ($contentBlock->slug === 'footer-email-address') {
                    $value = trim(html_entity_decode(
                        $value,
                        ENT_QUOTES | ENT_HTML5,
                        'UTF-8',
                    ));

                    if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
                        $contentBlock->setError('value', 'Please enter a valid email address.');
                    }
                }

                $contentBlock->value = htmlentities($value);
            } else if ($contentBlock->type === 'html') {
                // Sanitize the input to make it safe from XSS vulnerabilities.
                $config = \HTMLPurifier_Config::createDefault();
                $purifier = new \HTMLPurifier($config);
                $html = $purifier->purify($this->request->getData('value'));
                $contentBlock->value = $html;
            }

            // Save common fields
            $contentBlock->label = $this->request->getData('label');
            $contentBlock->description = $this->request->getData('description');


            // Update previous_value when value field has been updated
            if ($contentBlock->isDirty('value'))
                $contentBlock->previous_value = $contentBlock->getOriginal('value');

            if ($this->ContentBlocks->save($contentBlock)) {
                $this->Flash->success(__('The content block has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The content block could not be saved. Please, try again.'));
        }
        $this->set(compact('contentBlock'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Content Block id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function upload()
    {


        $redirect = $this->requireRole('admin');
        if ($redirect !== null) {
            return $redirect;
        }

        $file = $this->request->getUploadedFile('upload');
        $uploadedPath = $this->uploadFile($file, 'editor');

        if (!$uploadedPath) {
            return $this->response
                ->withType('application/json')
                ->withStringBody(json_encode([
                    'error' => [
                        'message' =>
                            'Please upload a valid PNG or JPEG image. ' .
                            'Other file formats are not supported.',
                    ]
                ]));
        }

        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode([
                'url' => $uploadedPath,
            ]));
    }

    /**
     * Upload a validated PNG or JPEG image.
     *
     * The client filename is not trusted. Both its extension and the
     * detected content type must represent an allowed image format.
     *
     * @param \Psr\Http\Message\UploadedFileInterface|null $file Uploaded file.
     * @param string|null $filenamePrefix Safe filename prefix.
     * @return string|false Public image path or false when invalid.
     */
    private function uploadFile(
        ?UploadedFileInterface $file,
        ?string $filenamePrefix = null
    ): string|false {
        if (
            $file === null ||
            $file->getError() !== UPLOAD_ERR_OK
        ) {
            return false;
        }

        $clientFilename = (string)$file->getClientFilename();

        $clientExtension = strtolower(
            (string)pathinfo($clientFilename, PATHINFO_EXTENSION)
        );

        /*
         * Reject unsupported extensions before inspecting the file.
         */
        if (!in_array(
            $clientExtension,
            ['png', 'jpg', 'jpeg'],
            true
        )) {
            return false;
        }

        /*
         * Inspect the actual temporary file instead of trusting the MIME
         * type supplied by the user's browser.
         */
        $temporaryPath = $file
            ->getStream()
            ->getMetadata('uri');

        if (
            !is_string($temporaryPath) ||
            $temporaryPath === '' ||
            !is_file($temporaryPath)
        ) {
            return false;
        }

        $fileInfo = new \finfo(FILEINFO_MIME_TYPE);
        $detectedMimeType = $fileInfo->file($temporaryPath);

        $allowedMimeTypes = [
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
        ];

        if (
            !is_string($detectedMimeType) ||
            !isset($allowedMimeTypes[$detectedMimeType])
        ) {
            return false;
        }

        /*
         * Ensure the extension also agrees with the detected file type.
         */
        $extensionMatchesMimeType = match ($detectedMimeType) {
            'image/png' => $clientExtension === 'png',
            'image/jpeg' => in_array(
                $clientExtension,
                ['jpg', 'jpeg'],
                true
            ),
            default => false,
        };

        if (!$extensionMatchesMimeType) {
            return false;
        }

        /*
         * Use an application-generated filename and a normalised extension.
         */
        $prefix = $filenamePrefix !== null
            ? preg_replace(
                '/[^a-zA-Z0-9_-]/',
                '',
                $filenamePrefix
            ) . '.'
            : '';

        $safeExtension = $allowedMimeTypes[$detectedMimeType];

        $newFilename =
            $prefix .
            bin2hex(random_bytes(16)) .
            '.' .
            $safeExtension;

        $destinationDirectory =
            WWW_ROOT .
            'content-blocks' .
            DIRECTORY_SEPARATOR .
            'uploads';

        if (
            !is_dir($destinationDirectory) &&
            !mkdir($destinationDirectory, 0777, true) &&
            !is_dir($destinationDirectory)
        ) {
            return false;
        }

        $file->moveTo(
            $destinationDirectory .
            DIRECTORY_SEPARATOR .
            $newFilename
        );

        return '/content-blocks/uploads/' . $newFilename;
    }

    /**
     * Restore method
     *
     * @param string|null $id Content Block id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function restore($id = null)
    {


        $redirect = $this->requireRole('admin');
        if ($redirect !== null) {
            return $redirect;
        }

        $this->request->allowMethod(['post', 'delete']);
        $contentBlock = $this->ContentBlocks->get($id);

        if ($contentBlock->slug === \App\Service\CertificateTemplateService::SLUG) {
            return $this->redirect('/admin/manage-content/certificate-template');
        }

        // Restore previous_value to value, then clear the previous_value field
        $contentBlock->value = $contentBlock->previous_value;
        $contentBlock->previous_value = null;

        if ($this->ContentBlocks->save($contentBlock)) {
            $this->Flash->success(__('The content block has been restored.'));
        } else {
            $this->Flash->error(__('The content block could not be restored. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function create()
    {

        $redirect = $this->requireRole('admin');
        if ($redirect !== null) {
            return $redirect;
        }

        $now = DateTime::now();

        $newContentBlock = $this->ContentBlocks->newEntity([
            // 'id' => 5,
            'parent' => 'Educational Resources',
            'slug' => '',
            'label' => 'New resource created on ' . $now->i18nFormat('dd/MM/yyyy'),
            'description' => '',
            'type' => 'html',
            'value' => '<article>
                            <header>
                                <h2>Insert your title here (this is visible to the visitors to the website)</h2>
                            </header>
                            <br>
                            <p>
                            Insert some content here
                            </p>
                        </article>'

        ]);

        if ($this->request->is(['patch', 'post', 'put'])) {

            // Sanitize the input to make it safe from XSS vulnerabilities.
            $config = \HTMLPurifier_Config::createDefault();
            $purifier = new \HTMLPurifier($config);
            $html = $purifier->purify($this->request->getData('value'));
            $newContentBlock->value = $html;
            $newContentBlock->label = $this->request->getData('label');
            $newContentBlock->description = $this->request->getData('description');
            $newContentBlock->slug = $this->slugify($this->request->getData('label'));


            // Show error if html is dirty, else save to database
            if ($newContentBlock->isDirty($html)) {
                $this->Flash->error(__('The new resource could not be saved. Please, try again.'));
                // TODO: change to Toast once Wei's code is merged
            }
            if ($this->ContentBlocks->save($newContentBlock)) {

                $mailer = new Mailer('default');

                $usersTable = $this->fetchTable('Users');

                foreach ($usersTable->find()->where(['role' => 'patient'])->all() as $patient) {
                    $mailer
                        ->setEmailFormat('html')
                        ->setTo($patient['email'])
                        ->setFrom(Configure::read('EnquiryMail.from'))
                        ->setSubject('New educational resource available from RespiraCare')
                        ->viewBuilder()
                        ->disableAutoLayout()
                        ->setTemplate('new_resource_posted');

                    $mailer->setViewVars([
                        'recipient' => $patient['full_name']
                    ]);

                    $mailer->deliver();
                }

                $this->Flash->success(__('The new resource has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
        }
        $this->set(compact('newContentBlock'));
    }

    public function slugify(string $text)
    {
        return preg_replace('/[^A-Za-z0-9-]+/', '-', $text);
    }

    public function delete(int $id): Response
    {
        $redirect = $this->requireRole('admin');
        if ($redirect !== null) {
            return $redirect;
        }

        $this->request->allowMethod(['post']);

        $contentBlock = $this->ContentBlocks->get($id);

        if ($this->ContentBlocks->delete($contentBlock)) {
            $this->Flash->success(__('Content deleted.'));
        } else {
            $this->Flash->error(__('Unable to delete this content.'));
        }

        return $this->redirect('/admin/manage-content');
    }
}
