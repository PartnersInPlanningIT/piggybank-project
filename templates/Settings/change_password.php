<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $learner
 */

$this->assign('title', 'Change password');
$this->Html->css('settings', ['block' => true]);
?>

<section class="settings-page" aria-labelledby="change-password-title">
    <header class="settings-heading">
        <?= $this->Html->link('← Account settings', '/settings', [
            'class' => 'settings-back-link',
        ]) ?>
        <p class="settings-eyebrow">Account security</p>
        <h1 id="change-password-title">Change password</h1>
        <p>Choose a strong password that you do not use for any other accounts.</p>
    </header>

    <section class="settings-panel" aria-labelledby="password-details-title">
        <div class="settings-panel-heading">
            <div>
                <p class="settings-section-kicker">Security</p>
                <h2 id="password-details-title">Password details</h2>
            </div>
            <span class="settings-saved-note">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
                Your password is never displayed
            </span>
        </div>

        <?= $this->Form->create($learner, [
            'url' => '/settings/password',
            'class' => 'settings-form settings-password-form',
        ]) ?>

        <div class="settings-password-fields">
            <div class="settings-password-wrapper">
                <?= $this->Form->control('current_password', [
                    'type' => 'password',
                    'id' => 'settings-current-password',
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
                    aria-controls="settings-current-password"
                    aria-label="Show current password"
                    aria-pressed="false"
                >
                    <i class="fas fa-eye-slash" aria-hidden="true"></i>
                </button>
            </div>

            <div class="settings-form-row">
                <div>
                    <div class="settings-password-wrapper">
                        <?= $this->Form->control('password', [
                            'type' => 'password',
                            'id' => 'settings-new-password',
                            'label' => 'New password',
                            'class' => 'form-control',
                            'required' => true,
                            'autocomplete' => 'new-password',
                            'value' => '',
                            'minlength' => 8,
                            'pattern' => '(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}',
                            'title' =>
                                'Use at least 8 characters with an uppercase letter, ' .
                                'lowercase letter, number and special character',
                            'aria-describedby' => 'settings-password-requirements',
                        ]) ?>
                        <button
                            type="button"
                            class="settings-password-toggle"
                            data-password-toggle
                            data-show-label="Show new password"
                            data-hide-label="Hide new password"
                            aria-controls="settings-new-password"
                            aria-label="Show new password"
                            aria-pressed="false"
                        >
                            <i class="fas fa-eye-slash" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <div class="settings-password-wrapper">
                        <?= $this->Form->control('password_confirm', [
                            'type' => 'password',
                            'id' => 'settings-password-confirm',
                            'label' => 'Confirm new password',
                            'class' => 'form-control',
                            'required' => true,
                            'autocomplete' => 'new-password',
                            'value' => '',
                        ]) ?>
                        <button
                            type="button"
                            class="settings-password-toggle"
                            data-password-toggle
                            data-show-label="Show password confirmation"
                            data-hide-label="Hide password confirmation"
                            aria-controls="settings-password-confirm"
                            aria-label="Show password confirmation"
                            aria-pressed="false"
                        >
                            <i class="fas fa-eye-slash" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>

            <p id="settings-password-requirements" class="settings-password-requirements">
                Use at least 8 characters, including an uppercase letter,
                lowercase letter, number and special character.
            </p>
        </div>

        <div class="settings-actions">
            <?= $this->Html->link('Cancel', '/settings', [
                'class' => 'btn btn-outline-primary',
            ]) ?>
            <?= $this->Form->button('Update password', [
                'type' => 'submit',
                'class' => 'btn btn-primary',
                'disabled' => true,
                'aria-disabled' => 'true',
                'title' => 'Password updates will be enabled after the secure save process is added.',
                // TODO: Follow up with Liam what the secure save process is and when it will be added. Remove the disabled attribute when that is implemented.
            ]) ?>
        </div>

        <?= $this->Form->end() ?>
    </section>
</section>
