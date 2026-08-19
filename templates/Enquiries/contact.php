<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Enquiry $enquiry
 * @var int $num1
 * @var int $num2
 * @var null|array $currentUser
 */
$this->assign('title', 'Contact us');
$this->set('activeNav', 'contact');
$this->Html->css('auth', ['block' => true]); // borrowed from auth pages for form styling

?>

<div class="container">

    <div class="section-padding">
        <div class="row">
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div style="display: block;">
                    <div class="badge badge-teal">
                        CONTACT US
                    </div>
                    <h1 class="title-secondary">We're here to help</h1>
                    <p class="body">
                        Have a question about a course or need some help? Reach out to us and we'll get back to you as soon as possible. You can also check out our FAQ page for answers to common questions.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="feature-card">
                    <?= $this->Form->create($enquiry, ['class' => 'auth-form']) ?>
                    <div class="form-grid">
                        <div class="form-group-block form-span-2">
                            <?= $this->Form->control('full_name', [
                                'label' => ['text' => 'Full name', 'class' => 'form-label'],
                                'class' => 'form-control',
                                'placeholder' => 'Enter your full name',
                                'value' => $enquiry['full_name'],
                                'onInput' => "this.value = this.value.replace(/\d/g, '')" // Regex - prevent typing any numbers
                            ]) ?>
                        </div>
                        <div class="form-group-block">
                            <?= $this->Form->control('email', [
                                'label' => ['text' => 'Email address', 'class' => 'form-label'],
                                'class' => 'form-control',
                                'placeholder' => 'name@example.com',
                                'value' => $enquiry['email'],
                            ]) ?>
                        </div>
                        <div class="form-group-block form-span-2">
                            <?= $this->Form->control('subject', [
                                'label' => ['text' => 'Subject', 'class' => 'form-label'],
                                'class' => 'form-control',
                                'placeholder' => 'What is this enquiry about?',
                            ]) ?>
                        </div>
                        <div class="form-group-block form-span-2">
                            <?= $this->Form->control('message', [
                                'label' => ['text' => 'Message', 'class' => 'form-label'],
                                'class' => 'form-control',
                                'rows' => 6,
                                'placeholder' => 'Tell us about your enquiry',
                            ]) ?>
                        </div>
                    </div>
                    <div class="form-actions">
                        <?= $this->Form->button('Send enquiry', ['class' => 'btn btn-primary btn-lg']) ?>
                    </div>
                    <?= $this->Form->end() ?>
                    <?= $this->Flash->render() ?>
                </div>
            </div>
        </div>
    </div>
</div>