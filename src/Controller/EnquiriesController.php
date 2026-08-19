<?php

declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;
use Cake\Core\Configure;
use Cake\Mailer\Mailer;

class EnquiriesController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('FormProtection');

        $this->viewBuilder()->setLayout('default');

        $currentUser = $this->getCurrentUser();

        $this->set('currentUser', $currentUser);
    }

    public function contact(): ?Response
    {

        $enquiriesTable = $this->fetchTable('Enquiries');
        $enquiry = $enquiriesTable->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            $enquiry = $enquiriesTable->patchEntity($enquiry, $this->request->getData());


            $enquiry->status = 'new';
            $enquiry->email_sent = false;

            if (!$enquiry->hasErrors() && $enquiriesTable->save($enquiry)) {
                $this->request->getSession()->delete('Contact.captcha_answer');

                // Send confirmation email to sender

                $mailer = new Mailer('default');
                $mailer
                    ->setEmailFormat('html')
                    ->setTo($enquiry->email)
                    ->setFrom(Configure::read('EnquiryMail.from'))
                    ->setSubject('Enquiry confirmation: ' . (string)$enquiry->subject)
                    ->viewBuilder()
                    ->disableAutoLayout()
                    ->setTemplate('enquiry_confirmation');

                $mailer->setViewVars([
                    'full_name' => $enquiry->full_name,
                    'subject' => $enquiry->subject,
                    'original_message' => $enquiry->message,
                ]);

                $mailer->deliver();

                // Send alert to admin

                $mailer
                    ->setEmailFormat('html')
                    ->setTo('admin@u26s1151.iedev.org')
                    ->setFrom(Configure::read('EnquiryMail.from'))
                    ->setSubject('New enquiry from ' . (string)$enquiry->full_name)
                    ->viewBuilder()
                    ->disableAutoLayout()
                    ->setTemplate('admin_enquiry_alert');

                $mailer->setViewVars([
                    'sender' => $enquiry->full_name,
                    'subject' => $enquiry->subject,
                    'original_message' => $enquiry->message,
                ]);

                $mailer->deliver();

                return $this->redirect('/contact/success');
            }
        }

        $this->set(compact('enquiry'));

        return null;
    }

    public function success(): void
    {
        $this->set('publicPageTitle', 'Message received');
    }
}
