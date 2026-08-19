<?php

/**
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Message received');
$this->set('activeNav', 'contact');
?>

<section class="site-section">
    <div class="container">
        <div class="success-card text-center">
            <div class="success-icon"><i class="fa-solid fa-circle-check"></i></div>
            <h1>Thank you. Your message has been received.</h1>
            <p>The Piggy Bank Project team can now review your enquiry and follow up using the contact details you provided.</p>
            <div class="hero-actions justify-content-center">
                <?= $this->Html->link('Send another message', '/contact', ['class' => 'btn btn-info']) ?>
            </div>
        </div>
    </div>
</section>

<!-- TODO: update to match designs -->