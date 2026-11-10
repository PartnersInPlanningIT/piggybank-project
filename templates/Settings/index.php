<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $learner
 */

$this->assign('title', 'Account settings');
$this->Html->css('settings', ['block' => true]);

$profileName = trim((string)$learner->full_name);
$profileName = $profileName !== '' ? $profileName : 'Learner';
$avatarPath = trim((string)($learner->avatar_path ?? ''));
$profilePhotoUrl = $learner->profile_photo_file_id !== null
    ? $this->Url->build('/settings/profile-photo')
    : $avatarPath;
$nameParts = preg_split('/\s+/u', $profileName) ?: [];
$initials = '';

foreach (array_slice(array_filter($nameParts), 0, 2) as $namePart) {
    $initials .= mb_strtoupper(mb_substr((string)$namePart, 0, 1));
}

$initials = $initials !== '' ? $initials : 'L';
?>

<section class="settings-page" aria-labelledby="settings-title">
    <header class="settings-heading">
        <p class="settings-eyebrow">My account</p>
        <h1 id="settings-title">Account settings</h1>
        <p>Keep your personal details and profile photo up to date.</p>
    </header>

    <section class="settings-panel" aria-labelledby="profile-details-title">
        <div class="settings-panel-heading">
            <div>
                <p class="settings-section-kicker">Profile</p>
                <h2 id="profile-details-title">Personal details</h2>
            </div>
            <span class="settings-saved-note">
                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                Only you can edit these details
            </span>
        </div>

        <?= $this->Form->create($learner, [
            'type' => 'file',
            'class' => 'settings-form',
            'data-profile-form' => true,
        ]) ?>

        <div class="settings-profile-grid">
            <div class="settings-avatar-column" aria-label="Profile photo">
                <div class="settings-avatar">
                    <?php if ($profilePhotoUrl !== '') : ?>
                        <?= $this->Html->image($profilePhotoUrl, [
                            'alt' => $profileName . ' profile photo',
                            'class' => 'settings-avatar-image',
                        ]) ?>
                    <?php else : ?>
                        <span aria-hidden="true"><?= h($initials) ?></span>
                    <?php endif; ?>
                </div>

                <strong><?= h($profileName) ?></strong>
                <span><?= h((string)$learner->email) ?></span>

                <?= $this->Form->control('avatar_upload', [
                    'type' => 'file',
                    'label' => 'Change profile photo',
                    'accept' => 'image/png,image/jpeg',
                    'class' => 'form-control',
                ]) ?>
                <p class="settings-field-help">PNG or JPEG, up to 2 MB.</p>
            </div>

            <div class="settings-fields">
                <div class="settings-form-row">
                    <?= $this->Form->control('first_name', [
                        'label' => 'First name',
                        'class' => 'form-control',
                        'required' => true,
                        'maxlength' => 128,
                        'autocomplete' => 'given-name',
                    ]) ?>

                    <?= $this->Form->control('last_name', [
                        'label' => 'Last name',
                        'class' => 'form-control',
                        'required' => true,
                        'maxlength' => 128,
                        'autocomplete' => 'family-name',
                    ]) ?>
                </div>

                <?= $this->Form->control('display_name', [
                    'label' => 'Display name (optional)',
                    'class' => 'form-control',
                    'maxlength' => 128,
                    'autocomplete' => 'nickname',
                ]) ?>
                <p class="settings-field-help">
                    If provided, this is the name shown around the platform.
                </p>

                <?= $this->Form->control('email', [
                    'type' => 'email',
                    'label' => 'Email address',
                    'class' => 'form-control',
                    'required' => true,
                    'maxlength' => 254,
                    'autocomplete' => 'email',
                ]) ?>

                <?= $this->Form->control('phone', [
                    'type' => 'tel',
                    'label' => 'Phone number (optional)',
                    'class' => 'form-control',
                    'inputmode' => 'numeric',
                    'pattern' => '(?:04[0-9]{8}|0[2378][0-9]{8})',
                    'minlength' => 10,
                    'maxlength' => 10,
                    'autocomplete' => 'tel',
                ]) ?>
                <p class="settings-field-help">
                    Enter a 10-digit Australian mobile or landline number without spaces.
                </p>

                <div class="settings-actions">
                    <?= $this->Html->link('Cancel', '/dashboard', [
                        'class' => 'btn btn-outline-primary',
                    ]) ?>
                    <?= $this->Form->button('Save changes', [
                        'type' => 'submit',
                        'class' => 'btn btn-primary',
                        'disabled' => true,
                        'data-profile-submit' => true,
                    ]) ?>
                </div>
            </div>
        </div>

        <?= $this->Form->end() ?>
    </section>

    <section class="settings-panel settings-notifications-panel" id="notification-preferences" aria-labelledby="notification-preferences-title">
        <div class="settings-panel-heading">
            <div>
                <p class="settings-section-kicker">Stay informed</p>
                <h2 id="notification-preferences-title">Notification preferences</h2>
                <p class="settings-panel-description">Course updates, certificates and replies always appear in your notification bell.</p>
            </div>
        </div>
        <?= $this->Form->create($learner, [
            'type' => 'post',
            'url' => ['action' => 'notifications'],
        ]) ?>
        <div class="settings-panel-body">
            <?= $this->Form->control('notification_emails', ['type' => 'checkbox', 'label' => 'Also email me when I have a new notification']) ?>
            <p>Emails contain a sign-in link only. You can turn them off at any time. Account security emails are unaffected.</p>
            <?= $this->Form->button('Save preferences', ['class' => 'btn btn-primary']) ?>
        </div>
        <?= $this->Form->end() ?>
    </section>

    <section class="settings-panel settings-security-panel" aria-labelledby="account-security-title">
        <div class="settings-panel-heading">
            <div>
                <p class="settings-section-kicker">Security</p>
                <h2 id="account-security-title">Password</h2>
                <p class="settings-panel-description">
                    Update your password to keep your account secure.
                </p>
            </div>

            <?= $this->Html->link(
                '<i class="fa-solid fa-key" aria-hidden="true"></i><span>Change password</span>',
                '/settings/password',
                [
                    'class' => 'btn btn-outline-primary settings-security-action',
                    'escape' => false,
                ],
            ) ?>
        </div>
    </section>

    <section class="settings-panel settings-danger-panel" aria-labelledby="delete-account-title">
        <div class="settings-panel-heading">
            <div>
                <p class="settings-section-kicker settings-danger-kicker">Danger zone</p>
                <h2 id="delete-account-title">Delete account</h2>
                <p class="settings-panel-description">
                    Permanently remove your personal account information and course access.
                </p>
            </div>

            <?= $this->Html->link(
                '<i class="fa-solid fa-trash-can" aria-hidden="true"></i><span>Delete account</span>',
                '/settings/delete-account',
                [
                    'class' => 'btn btn-outline-danger settings-security-action',
                    'escape' => false,
                ],
            ) ?>
        </div>
    </section>
</section>
