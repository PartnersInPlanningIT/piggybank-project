<?php

/**
 * Recommendation quiz result.
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Course> $courses
 */

$courses = $courses ?? [];
$courseCount = $courseCount ?? count($courses);
$lessonCount = $lessonCount ?? 0;

$this->Html->css('course-content', ['block' => true]);
$this->Html->css('course-quiz', ['block' => true]);
$this->Html->css('courses', ['block' => true]);

$this->assign('title', 'Recommendation Quiz Result');
?>

<div class="container recommendation-quiz-result-page">

    <header class="quiz-result-header recommendation-quiz-result-header">

        <div class="recommendation-quiz-result-header-copy">
            <h1>
                Your recommended courses
            </h1>

            <h2>
                Based on your answers, we recommend the following courses for you. You can explore these courses to find the one that best fits your learning goals.
            </h2>
        </div>

        <div class="recommendation-quiz-result-actions">
            <?= $this->Html->link(
                'Browse courses',
                [
                    'controller' => 'Courses',
                    'action' => 'index',
                ],
                [
                    'class' => 'btn btn-primary',
                ]
            ) ?>
        </div>

    </header>

    <div id="course-grid" class="course-grid courses-page-grid">
        <?php foreach ($courses as $course): ?>

            <?= $this->element('course_card', [
                'course' => $course,
            ]) ?>

        <?php endforeach; ?>

    </div>

    <!-- <section class="container cta-section" style="margin-top: 28px;"> -->
    <!-- <div class="cta-banner" style="padding: var(--spacing-4xl) var(--spacing-4xl); margin-top: 28px;">
            <div class="cta-content">
                <h2 class="cta-title">
                    Not quite the right fit?
                </h2>

                <p class="cta-text">
                    Check out our full course catalogue to find the perfect course for you.
                </p>
            </div>

            <div class="cta-actions">

                ?= $this->Html->link(
                    'Browse all',
                    [
                        'controller' => 'Courses',
                        'action' => 'index',
                        'plugin' => null,
                    ],
                    [
                        'class' => 'btn btn-outline-white',
                    ]
                ) ?>
            </div>
        </div> -->
    <!-- </section> -->

</div>