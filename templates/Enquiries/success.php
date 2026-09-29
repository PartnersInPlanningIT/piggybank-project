<?php

/**
 * @var \App\View\AppView $this
 * @var bool $confirmationSent
 */
$this->assign('title', 'Message received');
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
                    <h1 class="title-primary">We're here to help</h1>
                    <p class="body">
                        Have a question about a course or need some help? Reach out to us and we'll get back to you as soon as possible. You can also check out our FAQ page for answers to common questions.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card">
                    <h2 class="title-secondary">Thanks! We have received your enquiry.</h2>
                    <p class="body">
                        We will get back to you within 1-2 business days. In the meantime, check out our courses!
                    </p>
                    <?php if ($confirmationSent) : ?>
                        <p class="body">
                            We have also sent a confirmation email containing a copy of your enquiry.
                        </p>
                    <?php else : ?>
                        <p class="body">
                            Your enquiry was saved, but we could not send the usual confirmation email.
                            There is no need to submit it again.
                        </p>
                    <?php endif; ?>
                    <div class="cta-actions">
                        <?= $this->Html->link('Browse courses', '/courses', ['class' => 'btn btn-primary']) ?>
                        <?= $this->Html->link('Submit another enquiry', '/contact', ['class' => 'btn btn-secondary']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
