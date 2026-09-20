<?php

declare(strict_types=1);

namespace ContentBlocks\Controller;

use App\Controller\AppController;
use App\Service\ImageStorageService;
use Authorization\AuthorizationService;
use Cake\Core\Configure;
use Cake\Event\EventInterface;
use Cake\Http\Response;
use Cake\I18n\DateTime;
use Cake\Log\Log;
use Cake\Mailer\Mailer;
use HTMLPurifier;
use HTMLPurifier_Config;
use Psr\Http\Message\UploadedFileInterface;
use RuntimeException;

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
            $oldImageFileId = $contentBlock->image_file_id !== null
                ? (int)$contentBlock->image_file_id
                : null;
            $newImageFileId = null;
            $imageStorage = new ImageStorageService();

            if ($contentBlock->type === 'image') {
                $file = $this->request->getUploadedFile('value');

                if ($file instanceof UploadedFileInterface && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                    try {
                        $storedFile = $imageStorage->storeCmsImage($file);
                        $newImageFileId = (int)$storedFile->id;
                        $contentBlock->set('image_file_id', $newImageFileId);
                        $contentBlock->set('value', '/media/cms/' . $newImageFileId);
                    } catch (RuntimeException $exception) {
                        $this->Flash->error($exception->getMessage());

                        return $this->redirect(['action' => 'edit', $id]);
                    }
                }
            } elseif ($contentBlock->type === 'text') {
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
            } elseif ($contentBlock->type === 'html') {
                // Sanitize the input to make it safe from XSS vulnerabilities.
                $config = HTMLPurifier_Config::createDefault();
                $purifier = new HTMLPurifier($config);
                $html = $purifier->purify($this->request->getData('value'));
                $contentBlock->value = $html;
            }

            // Save common fields
            $contentBlock->label = $this->request->getData('label');
            $contentBlock->description = $this->request->getData('description');


            // Update previous_value when value field has been updated
            if ($contentBlock->type === 'image') {
                $contentBlock->previous_value = null;
            } elseif ($contentBlock->isDirty('value')) {
                $contentBlock->previous_value = $contentBlock->getOriginal('value');
            }

            if ($this->ContentBlocks->save($contentBlock)) {
                if ($newImageFileId !== null) {
                    $imageStorage->delete($oldImageFileId);
                }

                $this->Flash->success(__('The content block has been saved.'));

                return $this->redirect(['action' => 'index']);
            }

            if ($newImageFileId !== null) {
                $imageStorage->delete($newImageFileId);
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
        if (!$file instanceof UploadedFileInterface || $file->getError() === UPLOAD_ERR_NO_FILE) {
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

        try {
            $storedFile = (new ImageStorageService())->storeCmsImage($file);
        } catch (RuntimeException $exception) {
            return $this->response
                ->withType('application/json')
                ->withStringBody(json_encode([
                    'error' => ['message' => $exception->getMessage()],
                ]));
        }

        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode([
                'url' => '/media/cms/' . $storedFile->id,
            ]));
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
            $config = HTMLPurifier_Config::createDefault();
            $purifier = new HTMLPurifier($config);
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
        $imageFileId = $contentBlock->image_file_id !== null
            ? (int)$contentBlock->image_file_id
            : null;

        if ($this->ContentBlocks->delete($contentBlock)) {
            (new ImageStorageService())->delete($imageFileId);
            $this->Flash->success(__('Content deleted.'));
        } else {
            $this->Flash->error(__('Unable to delete this content.'));
        }

        return $this->redirect('/admin/manage-content');
    }
}
