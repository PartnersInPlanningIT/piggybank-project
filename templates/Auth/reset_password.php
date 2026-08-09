<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */

$this->assign('title', 'Reset password');
$this->Html->css('auth', ['block' => true]);
?>

<section class="auth-page" aria-labelledby="reset-password-heading">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-9 col-lg-6">
                <div class="auth-card">
                    <?= $this->Form->create($user, ['class' => 'auth-form']) ?>
                    <fieldset>
                        <legend id="reset-password-heading">Reset your password</legend>
                        <p class="auth-intro">
                            Choose a new password for your account.
                        </p>

                        <?= $this->Form->control('password', [
                            'type' => 'password',
                            'label' => ['text' => 'New password', 'class' => 'form-label'],
                            'class' => 'form-control',
                            'required' => true,
                            'autofocus' => true,
                            'autocomplete' => 'new-password',
                            'value' => '',
                        ]) ?>

                        <?= $this->Form->control('password_confirm', [
                            'type' => 'password',
                            'label' => ['text' => 'Confirm new password', 'class' => 'form-label'],
                            'class' => 'form-control',
                            'required' => true,
                            'autocomplete' => 'new-password',
                            'value' => '',
                        ]) ?>
                    </fieldset>

                    <?= $this->Form->button('Reset password', [
                        'class' => 'btn btn-info auth-submit',
                        'type' => 'submit',
                    ]) ?>
                    <?= $this->Form->end() ?>

                    <div class="auth-links">
                        <?= $this->Html->link('Back to log in', [
                            'controller' => 'Auth',
                            'action' => 'login',
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
