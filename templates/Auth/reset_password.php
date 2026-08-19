<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */

$this->assign('title', 'Reset password');
$this->Html->css('auth', ['block' => true]);
?>

<section
    class="auth-page"
    aria-labelledby="reset-password-heading"
>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-9 col-lg-6">
                <div class="auth-card">
                    <?= $this->Form->create($user, [
                        'class' => 'auth-form',
                    ]) ?>

                    <fieldset>
                        <legend id="reset-password-heading">
                            Reset your password
                        </legend>

                        <p class="auth-intro">
                            Choose a new password for your account.
                        </p>

                        <div class="password-wrapper">
                            <?= $this->Form->control('password', [
                                'type' => 'password',
                                'id' => 'reset-password',
                                'label' => [
                                    'text' => 'New password',
                                    'class' => 'form-label',
                                ],
                                'class' => 'form-control',
                                'required' => true,
                                'autofocus' => true,
                                'autocomplete' => 'new-password',
                                'value' => '',
                                'minlength' => 8,
                                'pattern' =>
                                    '(?=.*[a-z])' .
                                    '(?=.*[A-Z])' .
                                    '(?=.*[0-9])' .
                                    '(?=.*[^A-Za-z0-9])' .
                                    '.{8,}',
                                'title' =>
                                    'Use at least 8 characters with an ' .
                                    'uppercase letter, lowercase letter, ' .
                                    'number and special character.',
                                'aria-describedby' =>
                                    'reset-password-requirements',
                            ]) ?>

                            <button
                                type="button"
                                class="password-toggle"
                                data-password-toggle
                                data-show-label="Show password"
                                data-hide-label="Hide password"
                                aria-controls="reset-password"
                                aria-label="Show password"
                                aria-pressed="false"
                            >
                                <i
                                    class="fas fa-eye-slash"
                                    aria-hidden="true"
                                ></i>
                            </button>
                        </div>

                        <p
                            id="reset-password-requirements"
                            class="password-requirements"
                        >
                            Use at least 8 characters, including an uppercase
                            letter, lowercase letter, number and special
                            character.
                        </p>

                        <div class="password-wrapper">
                            <?= $this->Form->control(
                                'password_confirm',
                                [
                                    'type' => 'password',
                                    'id' => 'reset-password-confirm',
                                    'label' => [
                                        'text' => 'Confirm new password',
                                        'class' => 'form-label',
                                    ],
                                    'class' => 'form-control',
                                    'required' => true,
                                    'autocomplete' => 'new-password',
                                    'value' => '',
                                ]
                            ) ?>

                            <button
                                type="button"
                                class="password-toggle"
                                data-password-toggle
                                data-show-label=
                                "Show password confirmation"
                                data-hide-label=
                                "Hide password confirmation"
                                aria-controls="reset-password-confirm"
                                aria-label="Show password confirmation"
                                aria-pressed="false"
                            >
                                <i
                                    class="fas fa-eye-slash"
                                    aria-hidden="true"
                                ></i>
                            </button>
                        </div>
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
