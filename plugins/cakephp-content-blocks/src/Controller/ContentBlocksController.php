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

        if ($this->request->is(['patch', 'post', 'put'])) {
            if ($contentBlock->type === 'image') {

                $file = $this->request->getUploadedFile('value');
                $uploadedPath = $this->uploadFile($file, $contentBlock->slug);

                if (!$uploadedPath) {
                    $this->Flash->error('Your image could not be uploaded. Please try again, or select a different image.');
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
                        'message' => 'Your image could not be uploaded. Please try again, or select a different image.',
                    ]
                ]));
        }

        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode([
                'url' => $uploadedPath,
            ]));
    }

    private function uploadFile(UploadedFileInterface $file, ?string $filenamePrefix = null)
    {


        $redirect = $this->requireRole('admin');
        if ($redirect !== null) {
            return $redirect;
        }

        if ($file->getError() !== 0) {

            if ($file->getError() == 1) {
                $this->Flash->error(__('The file you uploaded is too big'));
            }

            return false;
        }

        $prefix = $filenamePrefix ? $filenamePrefix . '.' : '';

        // Don't use the filename from the end user. It could include unsafe characters such as '../../../../etc/passwd'.
        // But we still want the extension from the client - so lets make that super safe by excluding everything except
        // alphanumeric characters.
        $extension = preg_replace(
            "/[^a-z0-9]/",
            '',
            strtolower((new \SplFileInfo($file->getClientFilename()))->getExtension())
        );

        $newFilename =  $prefix . md5(random_bytes(10)) . '.' . $extension;

        $destDir = new \SplFileInfo(WWW_ROOT . 'content-blocks' . DIRECTORY_SEPARATOR . 'uploads');
        if (!$destDir->isDir()) {
            mkdir($destDir->getPathname(), 0777, true);
        }

        $file->moveTo($destDir->getPathname() . DIRECTORY_SEPARATOR . $newFilename);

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
