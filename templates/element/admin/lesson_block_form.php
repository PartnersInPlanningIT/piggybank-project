<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Lesson $lesson
 * @var \App\Model\Entity\LessonBlock $block
 * @var array<string, string> $blockTypes
 * @var array<int, string> $positionOptions
 * @var int $selectedPosition
 * @var array<string, mixed> $formData
 * @var string $submitLabel
 */

$this->Html->script(
    'admin-course-cms',
    [
        'block' => true,
        'defer' => true,
    ]
);
$this->Html->css('course-content', ['block' => true]);

$errors = $block->getErrors();
?>

<?= $this->Form->create($block, [
    'class' => 'course-management-form',
]) ?>

<?php if ($errors !== []): ?>
    <div class="alert alert-danger" role="alert">
        <strong>Please correct the following:</strong>

        <ul class="course-management-error-list">
            <?php foreach ($errors as $fieldErrors): ?>
                <?php foreach ($fieldErrors as $message): ?>
                    <li><?= h((string)$message) ?></li>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

    <section class="admin-panel course-management-section">
        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title">
                    Content block
                </h2>

                <p class="admin-panel-description">
                    Fields marked with an asterisk (*) are required.
                </p>
            </div>
        </div>

        <div class="admin-panel-body">
            <div class="course-management-form-grid">
                <div class="course-management-field">
                    <?= $this->Form->control('block_type', [
                        'label' => 'Block type',
                        'class' => 'form-select',
                        'options' => $blockTypes,
                        'required' => true,
                        'data-block-type-select' => true,
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('position', [
                        'label' => 'Block position',
                        'class' => 'form-select',
                        'options' => $positionOptions,
                        'value' => $selectedPosition,
                        'required' => true,
                        'help' =>
                            'This controls the order shown in the lesson.',
                    ]) ?>
                </div>

                <div class="course-management-field is-full-width">
                    <?= $this->Form->control('title', [
                        'label' => 'Heading',
                        'class' => 'form-control',
                        'maxlength' => 180,
                        'help' =>
                            'Optional for most block types.',
                    ]) ?>
                </div>
            </div>

            <?= $this->element('admin/lesson_block_preview', [
                'selectedType' => (string)($block->block_type ?: 'text'),
            ]) ?>
        </div>
    </section>

    <section
        class="admin-panel course-management-section course-block-fields"
        data-block-fields="simple"
    >
        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title">
                    Block content
                </h2>

                <p class="admin-panel-description">
                    Enter the text displayed to the learner.
                </p>
            </div>
        </div>

        <div class="admin-panel-body">
            <div class="course-management-field">
                <?= $this->Form->control('simple_body', [
                    'label' => 'Content',
                    'type' => 'textarea',
                    'class' => 'form-control',
                    'rows' => 7,
                    'value' => $formData['simple_body'],
                ]) ?>
            </div>
        </div>
    </section>

    <section
        class="admin-panel course-management-section course-block-fields"
        data-block-fields="list"
    >
        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title">
                    List items
                </h2>

                <p class="admin-panel-description">
                    Enter one item or step on each line.
                </p>
            </div>
        </div>

        <div class="admin-panel-body">
            <div class="course-management-field">
                <?= $this->Form->control('list_items', [
                    'label' => 'Items',
                    'type' => 'textarea',
                    'class' => 'form-control',
                    'rows' => 8,
                    'value' => $formData['list_items'],
                    'placeholder' =>
                        "First item\nSecond item\nThird item",
                ]) ?>
            </div>
        </div>
    </section>

    <section
        class="admin-panel course-management-section course-block-fields"
        data-block-fields="comparison"
    >
        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title">
                    Comparison
                </h2>

                <p class="admin-panel-description">
                    Complete both sides of the comparison.
                </p>
            </div>
        </div>

        <div class="admin-panel-body">
            <div class="course-management-form-grid">
                <div class="course-management-field">
                    <?= $this->Form->control('left_title', [
                        'label' => 'Left heading',
                        'class' => 'form-control',
                        'value' => $formData['left_title'],
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('right_title', [
                        'label' => 'Right heading',
                        'class' => 'form-control',
                        'value' => $formData['right_title'],
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('left_body', [
                        'label' => 'Left description',
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'rows' => 5,
                        'value' => $formData['left_body'],
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('right_body', [
                        'label' => 'Right description',
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'rows' => 5,
                        'value' => $formData['right_body'],
                    ]) ?>
                </div>
            </div>
        </div>
    </section>

    <section
        class="admin-panel course-management-section course-block-fields"
        data-block-fields="table"
    >
        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title">
                    Table
                </h2>

                <p class="admin-panel-description">
                    Enter one heading per line. For each row, separate cells
                    using the | character.
                </p>
            </div>
        </div>

        <div class="admin-panel-body">
            <div class="course-management-form-grid">
                <div class="course-management-field">
                    <?= $this->Form->control('table_headers', [
                        'label' => 'Column headings',
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'rows' => 6,
                        'value' => $formData['table_headers'],
                        'placeholder' =>
                            "Goal\nTarget\nTimeframe",
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('table_rows', [
                        'label' => 'Table rows',
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'rows' => 6,
                        'value' => $formData['table_rows'],
                        'placeholder' =>
                            "Emergency fund | $3,000 | 12 months\n" .
                            "Holiday | $1,200 | 6 months",
                    ]) ?>
                </div>
            </div>

            <p class="course-management-form-note">
                Every row must contain the same number of cells as there
                are column headings.
            </p>
        </div>
    </section>

    <div class="course-management-form-actions">
        <?= $this->Html->link(
            'Cancel',
            [
                'prefix' => 'Admin',
                'controller' => 'Lessons',
                'action' => 'edit',
                '#' => 'lesson-content-blocks',
                $course->id,
                $lesson->id,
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
