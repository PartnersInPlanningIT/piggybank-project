<?php

/**
 * Recommendation Quiz page template.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RecommendationQuiz $quiz
 */
$this->Html->css('course-quiz', ['block' => true]);
$this->assign('title', 'Recommendation Quiz');
$this->Html->css('course-content', ['block' => true]);
?>

<div class="course-content-page">

    <div class="quiz-page" style="margin: 0 auto;">
        <header class="quiz-header">

            <h1>
                Recommendation Quiz
            </h1>

            <p>
                Answer a few questions to get a personalised recommendation for your next steps.
            </p>
        </header>

        <?= $this->Form->create(null, [
            'url' => [
                'controller' => 'RecommendationQuiz',
                'action' => 'recommendationQuizResult'
            ],
        ]) ?>

        <?php foreach ($quiz->recommendation_quiz_questions as $index => $question): ?>
            <fieldset class="quiz-question">
                <legend>
                    <span class="quiz-question-number">
                        <?= h((string)($index + 1)) ?>
                    </span>

                    <span>
                        <?= h($question->text) ?>
                    </span>
                </legend>

                <?php foreach ($question->recommendation_quiz_question_options as $option): ?>
                    <div class="quiz-option">
                        <?= $this->Form->radio(
                            $question->id,
                            [
                                [
                                    'value' => $option->option_id,
                                    'text' => $option->option_text,
                                ],
                            ],
                            [
                                'hiddenField' => false,
                                'label' => true,
                            ]
                        ) ?>
                    </div>
                <?php endforeach; ?>
            </fieldset>
        <?php endforeach; ?>

        <div class="quiz-actions">

            <!-- ?= $this->Form->button(
                __('Submit quiz'),
                [
                    'type' => 'submit',
                    'class' => 'button button-primary',
                ]
            ) ?> -->

             <?= $this->Html->link(
                        'Submit quiz',
                        ['controller' => 'RecommendationQuiz', 'action' => 'recommendationQuizResult'],
                        ['class' => 'button button-primary'],
                    ) ?>

        </div>

        <?= $this->Form->end() ?>
    </div>
</div>