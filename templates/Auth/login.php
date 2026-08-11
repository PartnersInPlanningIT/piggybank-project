<?php
/**
 * @var \App\View\AppView $this
 */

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

                        <?= $this->Form->control('password', [
                            'type' => 'password',
                            'label' => ['text' => 'Password', 'class' => 'form-label'],
                            'class' => 'form-control',
                            'required' => true,
                            'autocomplete' => 'current-password',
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
                            'action' => 'display',
                            'home',
                        ], ['class' => 'auth-home-link']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
