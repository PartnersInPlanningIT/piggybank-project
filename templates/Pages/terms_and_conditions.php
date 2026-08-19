<?php

/**
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Terms and Conditions');

?>

<div class="container">
    <div class="section-heading text-center mt-5">
        <h1>Terms and Conditions</h1>
    </div>
    <section class="section-padding">
        <?= $this->ContentBlock->html('terms-and-conditions-content'); ?>
    </section>
</div>