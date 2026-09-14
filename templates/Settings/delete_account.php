<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $learner
 */

$this->assign('title', 'Delete account');
$this->Html->css('settings', ['block' => true]);
?>

<section class="settings-page" aria-labelledby="delete-account-page-title">
    <header class="settings-heading">
        <?= $this->Html->link('← Account settings', '/settings', [
            'class' => 'settings-back-link',
        ]) ?>
        <p class="settings-eyebrow settings-danger-kicker">Danger zone</p>
        <h1 id="delete-account-page-title">Delete your account</h1>
        <p>This action is permanent and cannot be undone.</p>
    </header>

    <section class="settings-panel settings-danger-panel" aria-labelledby="deletion-warning-title">
        <div class="settings-panel-heading settings-danger-heading">
            <div>
                <p class="settings-section-kicker settings-danger-kicker">Before you continue</p>
                <h2 id="deletion-warning-title">You will lose access to your account</h2>
            </div>
            <i class="fa-solid fa-triangle-exclamation settings-danger-icon" aria-hidden="true"></i>
        </div>

        <div class="settings-deletion-body">
            <p>Deleting your account will permanently remove:</p>
            <ul>
                <li>Access to your personal learner account and enrolled courses.</li>
                <li>Your login credentials and personal information.</li>
                <li>Your progress, enquiries, bookmarks and reviews.</li>
            </ul>
            <p>
                Anonymous course completion information may remain for reporting,
                but it will no longer identify you.
            </p>

            <?= $this->Form->create($learner, [
                'url' => '/settings/delete-account',
                'class' => 'settings-form settings-delete-form',
            ]) ?>

            <div class="settings-password-wrapper">
                <?= $this->Form->control('current_password', [
                    'type' => 'password',
                    'id' => 'delete-current-password',
                    'label' => 'Current password',
                    'class' => 'form-control',
                    'required' => true,
                    'autocomplete' => 'current-password',
                    'value' => '',
                ]) ?>
                <button
                    type="button"
                    class="settings-password-toggle"
                    data-password-toggle
                    data-show-label="Show current password"
                    data-hide-label="Hide current password"
                    aria-controls="delete-current-password"
                    aria-label="Show current password"
                    aria-pressed="false"
                >
                    <i class="fas fa-eye-slash" aria-hidden="true"></i>
                </button>
            </div>

            <?= $this->Form->control('delete_confirmation', [
                'type' => 'text',
                'label' => 'Type DELETE to confirm',
                'class' => 'form-control',
                'required' => true,
                'autocomplete' => 'off',
                'value' => '',
            ]) ?>

            <div class="settings-actions settings-danger-actions">
                <?= $this->Html->link('Cancel', '/settings', [
                    'class' => 'btn btn-outline-primary',
                ]) ?>
                <?= $this->Form->button(
                    '<i class="fa-solid fa-trash-can" aria-hidden="true"></i> Permanently delete account',
                    [
                        'type' => 'submit',
                        'class' => 'btn btn-danger',
                        'escapeTitle' => false,
                    ],
                ) ?>
            </div>

            <?= $this->Form->end() ?>
        </div>
    </section>
</section>
