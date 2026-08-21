<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Quiz $quiz
 * @var \App\Model\Entity\QuizQuestion $question
 * @var array<int, string> $positionOptions
 * @var int $selectedPosition
 * @var array<int, string> $optionValues
 * @var int $correctOption
 * @var string $submitLabel
 */

$errors = $question->getErrors();
?>

<?= $this->Form->create($question, [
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
                <h2 class="admin-panel-title">Question</h2>

                <p class="admin-panel-description">
                    Fields marked with an asterisk (*) are required.
                </p>
            </div>
        </div>

        <div class="admin-panel-body">
            <div class="course-management-form-grid">
                <div class="course-management-field is-full-width">
                    <?= $this->Form->control('prompt', [
                        'label' => 'Question *',
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'required' => true,
                        'rows' => 4,
                    ]) ?>
                </div>

                <div class="course-management-field">
                    <?= $this->Form->control('position', [
                        'label' => 'Question position *',
                        'class' => 'form-select',
                        'options' => $positionOptions,
                        'value' => $selectedPosition,
                        'required' => true,
                    ]) ?>
                </div>

                <div class="course-management-field is-full-width">
                    <?= $this->Form->control('feedback', [
                        'label' => 'Explanation',
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'rows' => 4,
                        'help' =>
                            'Shown to learners after they submit the quiz.',
                    ]) ?>
                </div>
            </div>
        </div>
    </section>

    <section class="admin-panel course-management-section">
        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title">Answer options</h2>

                <p class="admin-panel-description">
                    Enter four options and select the correct answer.
                </p>
            </div>
        </div>

        <div class="admin-panel-body">
            <div class="quiz-question-option-editor">
                <?php for ($index = 0; $index < 4; $index++): ?>
                    <div class="quiz-question-option-row">
                        <label class="quiz-correct-option">
                            <input
                                type="radio"
                                name="correct_option"
                                value="<?= $index ?>"
                                required
                                <?= $correctOption === $index
                                    ? 'checked'
                                    : '' ?>
                            >

                            <span>Correct</span>
                        </label>

                        <?= $this->Form->control(
                            'options.' . $index . '.option_text',
                            [
                                'label' =>
                                    'Option ' . ($index + 1) . ' *',
                                'class' => 'form-control',
                                'required' => true,
                                'value' => $optionValues[$index] ?? '',
                            ]
                        ) ?>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <div class="course-management-form-actions">
        <?= $this->Html->link(
            'Cancel',
            [
                'prefix' => 'Admin',
                'controller' => 'QuizQuestions',
                'action' => 'index',
                $course->id,
                $quiz->id,
            ],
            ['class' => 'btn btn-outline-secondary']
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
