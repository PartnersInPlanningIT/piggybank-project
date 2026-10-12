<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Quiz $quiz
 * @var string $submitLabel
 * @var bool $publishDisabled
 */


?>

<?= $this->Form->create($quiz, [
    'class' => 'course-management-form',
]) ?>

    <section class="admin-panel course-management-section">
        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title">Quiz settings</h2>

                <p class="admin-panel-description">
                    Fields marked with an asterisk (*) are required.
                </p>
            </div>
        </div>

        <div class="admin-panel-body">
            <div class="course-management-form-grid">
                <div class="course-management-field is-full-width">
                    <?= $this->Form->control('title', [
                        'label' => 'Quiz title',
                        'class' => 'form-control',
                        'required' => true,
                        'maxlength' => 180,
                    ]) ?>
                </div>

                <div class="course-management-field is-full-width">
                    <?= $this->Form->control('description', [
                        'label' => 'Instructions',
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'maxlength' => 500,
                        'rows' => 4,
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('pass_percentage', [
                        'label' => 'Pass percentage',
                        'type' => 'number',
                        'class' => 'form-control',
                        'required' => true,
                        'min' => 0,
                        'max' => 100,
                        'step' => '0.01',
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('maximum_attempts', [
                        'label' => 'Maximum attempts',
                        'type' => 'number',
                        'class' => 'form-control',
                        'min' => 1,
                        'max' => 65535,
                        'step' => 1,
                        'help' =>
                            'Leave blank to allow unlimited attempts.',
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('status', [
                        'label' => $publishDisabled ? 'Quiz status <br> <span class="form-text text-muted">Quizzes must be in draft status until they have at least one quiz question.</span>' : 'Quiz status',
                        'escape' => false,
                        'class' => 'form-select',
                        'options' => [
                            'draft' => 'Draft',
                            'published' => 'Published',
                            'archived' => 'Archived',
                        ],
                        'required' => true,
                        'disabled' => $publishDisabled,
                    ]) ?>
                </div>
            </div>
        </div>
    </section>

    <div class="course-management-form-actions">
        <?= $this->Html->link(
            'Cancel',
            [
                'prefix' => 'Admin',
                'controller' => 'Quizzes',
                'action' => 'index',
                $course->id,
            ],
            [
                'class' => 'btn btn-outline-secondary',
            ]
        ) ?>

        <?= $this->Form->button(
            '<i class="fa-solid fa-check" aria-hidden="true"></i>' .
            '<span>' . h($submitLabel) . '</span>',
            [
                'type' => 'submit',
                'class' => 'btn btn-info',
                'escapeTitle' => false,
            ]
        ) ?>
    </div>

<?= $this->Form->end() ?>
