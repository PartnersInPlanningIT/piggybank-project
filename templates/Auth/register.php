<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var array{id: string, question: string, expires_at: int} $captcha
 */

use App\Security\NumericCaptcha;

$this->assign('title', 'Create an account');
$this->Html->css('auth', ['block' => true]);
?>

<section class="auth-page" aria-labelledby="register-heading">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <div class="auth-card">
                    <?= $this->Form->create($user, [
                        'class' => 'auth-form',
                    ]) ?>

                    <fieldset>
                        <legend id="register-heading">
                            Create an account
                        </legend>

                        <p class="auth-intro">
                            Register as a learner and start building
                            money skills for life.
                        </p>

                        <?= $this->Form->control('email', [
                            'type' => 'email',
                            'label' => [
                                'text' => 'Email address',
                                'class' => 'form-label',
                            ],
                            'class' => 'form-control',
                            'required' => true,
                            'autofocus' => true,
                            'autocomplete' => 'email',
                        ]) ?>

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <?= $this->Form->control('first_name', [
                                    'label' => [
                                        'text' => 'First name',
                                        'class' => 'form-label',
                                    ],
                                    'class' => 'form-control',
                                    'required' => true,
                                    'autocomplete' => 'given-name',
                                ]) ?>
                            </div>

                            <div class="col-12 col-md-6">
                                <?= $this->Form->control('last_name', [
                                    'label' => [
                                        'text' => 'Last name',
                                        'class' => 'form-label',
                                    ],
                                    'class' => 'form-control',
                                    'required' => true,
                                    'autocomplete' => 'family-name',
                                ]) ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="password-wrapper">
                                    <?= $this->Form->control('password', [
                                        'type' => 'password',
                                        'id' => 'register-password',
                                        'label' => [
                                            'text' => 'Password',
                                            'class' => 'form-label',
                                        ],
                                        'class' => 'form-control',
                                        'required' => true,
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
                                            'Use at least 8 characters ' .
                                            'with an uppercase letter, ' .
                                            'lowercase letter, number and ' .
                                            'special character.',
                                        'aria-describedby' =>
                                            'password-requirements',
                                    ]) ?>

                                    <button
                                        type="button"
                                        class="password-toggle"
                                        data-password-toggle
                                        data-show-label="Show password"
                                        data-hide-label="Hide password"
                                        aria-controls="register-password"
                                        aria-label="Show password"
                                        aria-pressed="false"
                                    >
                                        <i
                                            class="fas fa-eye-slash"
                                            aria-hidden="true"
                                        ></i>
                                    </button>
                                </div>

                            </div>

                            <div class="col-12 col-md-6">
                                <div class="password-wrapper">
                                    <?= $this->Form->control(
                                        'password_confirm',
                                        [
                                            'type' => 'password',
                                            'id' =>
                                                'register-password-confirm',
                                            'label' => [
                                                'text' =>
                                                    'Confirm password',
                                                'class' => 'form-label',
                                            ],
                                            'class' => 'form-control',
                                            'required' => true,
                                            'autocomplete' =>
                                                'new-password',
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
                                        aria-controls=
                                        "register-password-confirm"
                                        aria-label=
                                        "Show password confirmation"
                                        aria-pressed="false"
                                    >
                                        <i
                                            class="fas fa-eye-slash"
                                            aria-hidden="true"
                                        ></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <p
                            id="password-requirements"
                            class="password-requirements"
                        >
                            Use at least 8 characters, including an uppercase
                            letter, lowercase letter, number and special
                            character.
                        </p>

                        <?= $this->Form->hidden(
                            NumericCaptcha::ID_FIELD,
                            [
                                'value' => $captcha['id'],
                            ]
                        ) ?>

                        <?= $this->Form->control(
                            NumericCaptcha::ANSWER_FIELD,
                            [
                                'type' => 'text',
                                'label' => [
                                    'text' =>
                                        'Security check: ' .
                                        $captcha['question'],
                                    'class' => 'form-label',
                                ],
                                'class' => 'form-control',
                                'required' => true,
                                'inputmode' => 'numeric',
                                'pattern' => '[0-9]{1,2}',
                                'maxlength' => 2,
                                'autocomplete' => 'off',
                                'value' => '',
                            ]
                        ) ?>
                    </fieldset>

                    <?= $this->Form->button('Create account', [
                        'class' => 'btn btn-info auth-submit',
                        'type' => 'submit',
                    ]) ?>

                    <?= $this->Form->end() ?>

                    <div class="auth-links">
                        <p>
                            Already have an account?

                            <?= $this->Html->link('Log in', [
                                'controller' => 'Auth',
                                'action' => 'login',
                            ]) ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
