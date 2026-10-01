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

<div class="container" style="margin-top: 5rem; margin-bottom: 10rem;">



        <header class="quiz-result-header">

            <h1>
                Your recommended courses
            </h1>

        </header>

        <div id="course-grid" class="course-grid courses-page-grid">
            <!-- Course grid rendering logic -->


                <?php foreach ($courses as $course): ?>

                    <?= $this->element('course_card', [
                        'course' => $course,
                    ]) ?>

                <?php endforeach; ?>

        </div>

</div>