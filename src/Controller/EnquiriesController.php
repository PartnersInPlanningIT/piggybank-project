<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Enquiry;
use App\Model\Table\EnquiriesTable;
use App\Service\EnquiryMailService;
use Cake\Http\Response;
use Cake\I18n\DateTime;
use Cake\Log\Log;
use Cake\Mailer\Mailer;
use Cake\Routing\Router;
use Throwable;

class EnquiriesController extends AppController
{
    /**
     * Configure public access and shared contact-page view data.
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->Authentication->allowUnauthenticated([
            'contact',
            'success',
        ]);
        $this->loadComponent('FormProtection');

        $this->viewBuilder()->setLayout('default');

        $currentUser = $this->getCurrentUser();

        $this->set('currentUser', $currentUser);
    }

    /**
     * Display and process the public contact form.
     */
    public function contact(): ?Response
    {
        $enquiriesTable = $this->fetchTable('Enquiries');
        $enquiry = $enquiriesTable->newEmptyEntity();
        $currentUser = $this->getCurrentUser();

        if (!$this->request->is('post') && $currentUser !== null) {
            $enquiry->patch([
                'full_name' => $currentUser['full_name'],
                'email' => $currentUser['email'],
            ]);
        }

        if ($this->request->is('post')) {
            $enquiry = $enquiriesTable->patchEntity(
                $enquiry,
                $this->request->getData(),
                [
                    'fields' => [
                        'full_name',
                        'email',
                        'subject',
                        'message',
                    ],
                ],
            );

            if ($currentUser !== null) {
                $enquiry->set('user_id', $currentUser['id']);
            }
            $enquiry->set('status', EnquiriesTable::STATUS_NEW);

            $saved = false;
            if (!$enquiry->hasErrors()) {
                try {
                    $saved = $enquiriesTable->save($enquiry) !== false;
                } catch (Throwable $exception) {
                    Log::error('Unable to save enquiry: ' . $exception->getMessage());
                }

                if (!$saved) {
                    $this->Flash->error(
                        __('Your enquiry could not be saved. Please try again.'),
                    );
                }
            }

            if ($saved) {
                $confirmationSent = false;
                $fromEmail = null;
                $adminInboxEmail = null;
                $mailConfig = new EnquiryMailService();

                try {
                    $fromEmail = $mailConfig->getFromEmail();
                } catch (Throwable $exception) {
                    Log::error(sprintf(
                        'Unable to resolve EnquiryMail.from for enquiry %s: %s',
                        (string)$enquiry->id,
                        $exception->getMessage(),
                    ));
                }

                try {
                    $adminInboxEmail = $mailConfig->getToEmail();
                } catch (Throwable $exception) {
                    Log::error(sprintf(
                        'Unable to resolve EnquiryMail.to for enquiry %s: %s',
                        (string)$enquiry->id,
                        $exception->getMessage(),
                    ));
                }

                if ($fromEmail !== null) {
                    try {
                        $this->sendConfirmationEmail($enquiry, $fromEmail);
                        $confirmationSent = true;
                    } catch (Throwable $exception) {
                        Log::error(sprintf(
                            'Unable to send confirmation email for enquiry %s: %s',
                            (string)$enquiry->id,
                            $exception->getMessage(),
                        ));
                    }

                    if ($confirmationSent) {
                        $enquiry->set('confirmation_sent_at', DateTime::now());

                        try {
                            if (!$enquiriesTable->save($enquiry)) {
                                Log::error(sprintf(
                                    'Unable to record confirmation delivery for enquiry %s.',
                                    (string)$enquiry->id,
                                ));
                            }
                        } catch (Throwable $exception) {
                            Log::error(sprintf(
                                'Unable to record confirmation delivery for enquiry %s: %s',
                                (string)$enquiry->id,
                                $exception->getMessage(),
                            ));
                        }
                    }
                }

                if ($fromEmail !== null && $adminInboxEmail !== null) {
                    try {
                        $dashboardUrl = Router::url([
                            'prefix' => 'Admin',
                            'controller' => 'Enquiries',
                            'action' => 'view',
                            $enquiry->id,
                        ], true);
                        $this->sendAdminAlert(
                            $enquiry,
                            $adminInboxEmail,
                            $fromEmail,
                            $dashboardUrl,
                        );
                    } catch (Throwable $exception) {
                        Log::error(sprintf(
                            'Unable to send administrator alert for enquiry %s: %s',
                            (string)$enquiry->id,
                            $exception->getMessage(),
                        ));
                    }
                }

                $this->request->getSession()->write(
                    'Contact.confirmation_sent',
                    $confirmationSent,
                );

                return $this->redirect('/contact/success');
            }
        }

        $this->set(compact('enquiry'));

        return null;
    }

    /**
     * Display the post-submission acknowledgement page.
     */
    public function success(): ?Response
    {
        $session = $this->request->getSession();
        if (!$session->check('Contact.confirmation_sent')) {
            return $this->redirect('/contact');
        }

        $confirmationSent = (bool)$session->consume('Contact.confirmation_sent');

        $this->set('publicPageTitle', 'Message received');
        $this->set(compact('confirmationSent'));

        return null;
    }

    /**
     * Send a copy of the enquiry to its sender.
     */
    private function sendConfirmationEmail(Enquiry $enquiry, string $fromEmail): void
    {
        $mailer = new Mailer('default');
        $mailer
            ->setEmailFormat('html')
            ->setTo((string)$enquiry->email)
            ->setFrom([$fromEmail => 'Piggy Bank Project Support'])
            ->setReplyTo([$fromEmail => 'Piggy Bank Project Support'])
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
    }

    /**
     * Notify the administrator that a new enquiry is ready for review.
     */
    private function sendAdminAlert(
        Enquiry $enquiry,
        string $adminInboxEmail,
        string $fromEmail,
        string $dashboardUrl,
    ): void {
        $mailer = new Mailer('default');
        $mailer
            ->setEmailFormat('html')
            ->setTo($adminInboxEmail)
            ->setFrom([$fromEmail => 'Piggy Bank Project Support'])
            ->setReplyTo((string)$enquiry->email)
            ->setSubject('New enquiry from ' . (string)$enquiry->full_name)
            ->viewBuilder()
            ->disableAutoLayout()
            ->setTemplate('admin_enquiry_alert');

        $mailer->setViewVars([
            'sender' => $enquiry->full_name,
            'subject' => $enquiry->subject,
            'original_message' => $enquiry->message,
            'dashboardUrl' => $dashboardUrl,
        ]);
        $mailer->deliver();
    }
}
