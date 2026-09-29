<?php
/**
 * @var \App\View\AppView $this
 */

$this->assign('title', 'Forgot password');
$this->Html->css('auth', ['block' => true]);
?>

<section class="auth-page" aria-labelledby="forget-password-heading">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-9 col-lg-6">
                <div class="auth-card">
                    <?= $this->Form->create(null, ['class' => 'auth-form']) ?>
                    <fieldset>
                        <legend id="forget-password-heading">Forgot your password?</legend>
                        <p class="auth-intro">
                            Enter the email address registered with your account and we will send you a reset link.
                        </p>

                        <?= $this->Form->control('email', [
                            'type' => 'email',
                            'label' => ['text' => 'Email address', 'class' => 'form-label'],
                            'class' => 'form-control',
                            'required' => true,
                            'autofocus' => true,
                            'autocomplete' => 'email',
                        ]) ?>
                    </fieldset>

                    <?= $this->Form->button('Send reset link', [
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
