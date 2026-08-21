<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Lesson $lesson
 * @var array<int, string> $positionOptions
 * @var int $selectedPosition
 * @var string $submitLabel
 */
?>

<?= $this->Form->create($lesson, [
    'class' => 'course-management-form',
]) ?>

    <section class="admin-panel course-management-section">
        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title">
                    Lesson information
                </h2>

                <p class="admin-panel-description">
                    Fields marked with an asterisk (*) are required.
                    The lesson URL is generated automatically from its title.
                </p>
            </div>
        </div>

        <div class="admin-panel-body">
            <div class="course-management-form-grid">
                <div class="course-management-field is-full-width">
                    <?= $this->Form->control('title', [
                        'label' => 'Lesson title *',
                        'class' => 'form-control',
                        'required' => true,
                        'maxlength' => 180,
                    ]) ?>
                </div>

                <div class="course-management-field is-full-width">
                    <?= $this->Form->control('summary', [
                        'label' => 'Lesson summary',
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'maxlength' => 500,
                        'rows' => 3,
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('position', [
                        'label' => 'Lesson position *',
                        'class' => 'form-select',
                        'options' => $positionOptions,
                        'value' => $selectedPosition,
                        'required' => true,
                        'help' =>
                            'This controls the order shown in the course.',
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('estimated_minutes', [
                        'label' => 'Estimated minutes *',
                        'type' => 'number',
                        'class' => 'form-control',
                        'required' => true,
                        'min' => 1,
                        'max' => 1440,
                        'step' => 1,
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('status', [
                        'label' => 'Lesson status *',
                        'class' => 'form-select',
                        'options' => [
                            'draft' => 'Draft',
                            'published' => 'Published',
                            'archived' => 'Archived',
                        ],
                        'required' => true,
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
                'controller' => 'Lessons',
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
