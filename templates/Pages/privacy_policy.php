<?php

/**
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Privacy Policy');

?>

<div class="container">
    <div class="section-heading text-center mt-5">
        <h1>Privacy Policy</h1>
    </div>
    <section class="section-padding">
        <?= $this->ContentBlock->html('privacy-policy-content'); ?>
    </section>
</div>