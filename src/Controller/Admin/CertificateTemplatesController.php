<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Service\CertificateTemplateService;
use Cake\Http\Response;

/** Manage approved certificate wording within the administrator content workspace. */
class CertificateTemplatesController extends AppController
{
    /** Save only the editable wording; learner achievement data never comes from this form. */
    public function edit(): ?Response
    {
        $this->request->allowMethod(['get', 'post']);
        $this->set('activeAdminNav', 'content');
        $this->response = $this->response->withHeader('Cache-Control', 'private, no-store');
        $service = new CertificateTemplateService();
        $template = $service->get();
        $errors = [];
        if ($this->request->is('post')) {
            $input = $this->request->getData('template');
            [$template, $errors] = $service->validate(is_array($input) ? $input : []);
            if ($errors === []) {
                $service->save($template);
                $this->Flash->success(__(
                    'Certificate template saved. Certificate pages and PDF downloads now use this wording.',
                ));

                return $this->redirect(['action' => 'edit']);
            }
            $this->response = $this->response->withStatus(422);
            $this->Flash->error(__('Please correct the highlighted fields. Your changes have not been saved.'));
        }
        $fields = CertificateTemplateService::FIELDS;
        $this->set(compact('template', 'fields', 'errors'));

        return null;
    }
}
