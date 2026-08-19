<?php
/**
 * @var \App\View\AppView $this
 * @var array{id: string, question: string, expires_at: int} $captcha
 */

use App\Security\NumericCaptcha;

$this->assign('title', 'Log in');
$this->Html->css('auth', ['block' => true]);
?>

<section class="auth-page" aria-labelledby="login-heading">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-9 col-lg-6">
                <div class="auth-card">
                    <?= $this->Form->create(null, ['class' => 'auth-form']) ?>
                    <fieldset>
                        <legend id="login-heading">Log in</legend>
                        <p class="auth-intro">
                            Welcome back. Log in to continue learning.
                        </p>

                        <?= $this->Form->control('email', [
                            'type' => 'email',
                            'label' => ['text' => 'Email address', 'class' => 'form-label'],
                            'class' => 'form-control',
                            'required' => true,
                            'autofocus' => true,
                            'autocomplete' => 'email',
                        ]) ?>

                        <div class="password-wrapper">
                            <?= $this->Form->control('password', [
                                'type' => 'password',
                                'id' => 'login-password',
                                'label' => ['text' => 'Password', 'class' => 'form-label'],
                                'class' => 'form-control',
                                'required' => true,
                                'autocomplete' => 'current-password',
                                'value' => '',
                            ]) ?>
                            <button
                                type="button"
                                class="password-toggle"
                                data-password-toggle
                                data-show-label="Show password"
                                data-hide-label="Hide password"
                                aria-controls="login-password"
                                aria-label="Show password"
                                aria-pressed="false"
                            >
                                <i class="fas fa-eye-slash" aria-hidden="true"></i>
                            </button>
                        </div>

                        <?= $this->Form->hidden(NumericCaptcha::ID_FIELD, [
                            'value' => $captcha['id'],
                        ]) ?>
                        <?= $this->Form->control(NumericCaptcha::ANSWER_FIELD, [
                            'type' => 'text',
                            'label' => [
                                'text' => 'Security check: ' . $captcha['question'],
                                'class' => 'form-label',
                            ],
                            'class' => 'form-control',
                            'required' => true,
                            'inputmode' => 'numeric',
                            'pattern' => '[0-9]{1,2}',
                            'maxlength' => 2,
                            'autocomplete' => 'off',
                            'value' => '',
                        ]) ?>

                        <?= $this->Flash->render() ?>
                    </fieldset>

                    <?= $this->Form->button('Log in', [
                        'class' => 'btn btn-info auth-submit',
                        'type' => 'submit',
                    ]) ?>
                    <?= $this->Form->end() ?>

                    <div class="auth-links">
                        <p>
                            <?= $this->Html->link('Forgot password?', [
                                'controller' => 'Auth',
                                'action' => 'forgetPassword',
                            ]) ?>
                        </p>
                        <p>
                            New to The Piggy Bank Project?
                            <?= $this->Html->link('Create an account', [
                                'controller' => 'Auth',
                                'action' => 'register',
                            ]) ?>
                        </p>
                        <?= $this->Html->link('Return to home', [
                            'controller' => 'Pages',
                            'action' => 'home',
                        ], ['class' => 'auth-home-link']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
