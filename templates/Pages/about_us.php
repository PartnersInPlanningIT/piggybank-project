<?php

/**
 * @var \App\View\AppView $this
 */
$this->assign('title', 'About the Piggy Bank Project');
$this->set('activeNav', 'about-us');

?>

<div class="container">
    <div class="section-heading text-center mt-5">
        <h1>About the Piggy Bank Project</h1>
    </div>
    <section class="section-padding">
        <?= $this->ContentBlock->html('about-us-content'); ?>
    </section>
</div>