<?php
/**
 * @var \App\View\AppView $this
 */

$this->assign('title', 'Account deleted');
$this->Html->css('settings', ['block' => true]);
?>

<main class="settings-deleted-page" aria-labelledby="account-deleted-title">
    <section class="settings-deleted-card">
        <span class="settings-deleted-icon" aria-hidden="true">
            <i class="fa-solid fa-check"></i>
        </span>
        <p class="settings-eyebrow">Account deleted</p>
        <h1 id="account-deleted-title">Your account has been deleted</h1>
        <p>
            Your personal account information has been removed and you have been securely logged out.
        </p>
        <?= $this->Html->link('Return to homepage', '/', [
            'class' => 'btn btn-primary',
        ]) ?>
    </section>
</main>
