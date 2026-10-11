<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var array<int|string, string> $categories
 * @var array<int|string, string> $tags
 * @var array<int, string> $positionOptions
 * @var int $selectedPosition
 */

$this->assign('title', 'Add course');
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'courses');
?>

    <header class="admin-page-heading">
        <div class="admin-page-heading-copy">
            <?= $this->Html->link(
                '← All courses',
                [
                    'prefix' => 'Admin',
                    'controller' => 'Courses',
                    'action' => 'index',
                ],
                [
                    'class' => 'course-management-back-link',
                ]
            ) ?>

            <span class="admin-page-eyebrow">
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            Course management
        </span>

            <h1 class="admin-page-title">
                Add course
            </h1>

            <p class="admin-page-description">
                Create the course first. Lessons, learning blocks and the
                final quiz can be added afterwards.
            </p>
        </div>
    </header>

<?= $this->Form->create($course, [
    'class' => 'course-management-form',
]) ?>

    <section class="admin-panel course-management-section">
        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title">
                    Course information
                </h2>

                <p class="admin-panel-description">
                    Fields marked with an asterisk (*) are required.
                </p>
            </div>
        </div>

        <div class="admin-panel-body">
            <div class="course-management-form-grid">
                <div class="course-management-field is-full-width">
                    <?= $this->Form->control('title', [
                        'label' => 'Course title',
                        'class' => 'form-control',
                        'required' => true,
                        'maxlength' => 180,
                        'placeholder' => 'For example: Building a Budget',
                        'help' =>
                            'The course URL is generated automatically ' .
                            'from this title.',
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('category_id', [
                        'label' => 'Primary topic',
                        'class' => 'form-select',
                        'options' => $categories,
                        'empty' => 'Choose a topic',
                        'required' => true,
                        'help' =>
                            'The main subject area for the course.',
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('difficulty', [
                        'label' => 'Difficulty',
                        'class' => 'form-select',
                        'options' => [
                            'beginner' => 'Beginner',
                            'intermediate' => 'Intermediate',
                            'advanced' => 'Advanced',
                        ],
                        'required' => true,
                    ]) ?>
                </div>

                <div class="course-management-field is-full-width">
                    <?= $this->Form->control('short_description', [
                        'label' => 'Short description',
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'required' => true,
                        'maxlength' => 100,
                        'rows' => 3,
                        'placeholder' =>
                            'Briefly explain what learners will gain.',
                        'help' =>
                            'This summary appears on the course card.',
                    ]) ?>
                </div>

                <div class="course-management-field is-full-width">
                    <?= $this->Form->control('description', [
                        'label' => 'Full description',
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'rows' => 6,
                        'placeholder' =>
                            'Provide a more detailed course overview.',
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('status', [
                        'label' => 'Course status <br> <span class="form-text text-muted">Courses must be in draft status until they have at least one lesson and one quiz question.</span>',
                        'escape' => false,
                        'class' => 'form-select',
                        'options' => [
                            'draft' => 'Draft',
                        ],
                        'required' => true,
                        'help' =>
                            'Courses must be in draft status until they have at least one published lesson and one published quiz question.',
                        'disabled' => true, // Disable status selection on course creation (must be draft initially) - course must have at least one published lesson and one published quiz question before it can be published
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('position', [
                        'label' => 'Course position',
                        'class' => 'form-select',
                        'options' => $positionOptions,
                        'value' => $selectedPosition,
                        'required' => true,
                        'help' =>
    'This controls the order shown on the Manage courses page.',
                    ]) ?>
                </div>

            </div>
        </div>
    </section>

    <section class="admin-panel course-management-section">
        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title">
                    Optional tags
                </h2>

                <p class="admin-panel-description">
                    Tags are additional filters. The primary topic above
                    remains the course’s main category.
                </p>
            </div>
        </div>

        <div class="admin-panel-body">
            <?php if ($tags === []): ?>
                <p class="course-management-form-note">
                    No tags are currently available.
                </p>
            <?php else: ?>
                <div class="course-management-checkbox-grid">
                    <?= $this->Form->control('tags._ids', [
                        'label' => false,
                        'options' => $tags,
                        'multiple' => 'checkbox',
                    ]) ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <div class="course-management-form-actions">
        <?= $this->Html->link(
            'Cancel',
            [
                'prefix' => 'Admin',
                'controller' => 'Courses',
                'action' => 'index',
            ],
            [
                'class' => 'btn btn-outline-secondary',
            ]
        ) ?>

        <?= $this->Form->button(
            '<i class="fa-solid fa-check" aria-hidden="true"></i>' .
            '<span>Save course</span>',
            [
                'type' => 'submit',
                'class' => 'btn btn-info',
                'escapeTitle' => false,
            ]
        ) ?>
    </div>

<?= $this->Form->end() ?>
