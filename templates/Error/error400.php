<?php

/**
 * @var \App\View\AppView $this
 * @var string $message
 * @var string $url
 */

use Cake\Core\Configure;

$this->setLayout('default');

if (Configure::read('debug')) :
    $this->setLayout('dev_error');

    $this->assign('title', $message);
    $this->assign('templateName', 'error400.php');

    $this->start('file');
    echo $this->element('auto_table_warning');
    $this->end();
endif;
?>
<section class="hero-section container">
    <!-- <div class="error-container"> -->

    <div class="error-container">
        <?= $this->ContentBlock->image('header-logo', ['alt' => 'Logo for the Piggy Bank Project']); ?>

        <p class="title-secondary">
            This page doesn't exist (or has moved). Click the button below to return to the homepage.
        </p>

        <div class="hero-actions">
            <?= $this->Html->link('Return to home page', '/', ['class' => 'btn btn-primary btn-lg']) ?>
        </div>

    </div>




    <!-- </div> -->
</section>