<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var int $completedLessonCount
 * @var int $lessonCount
 */



$isLoggedIn = $this->Identity->isLoggedIn();
$welcomeName = trim((string)$this->Identity->get('display_name'));

if ($welcomeName === '') {
    $welcomeName = trim((string)$this->Identity->get('first_name'));
}
?>

<header>
    <nav class="course-content-header site-nav-container nav-layout">

        <div class="course-header-brand">

            <a
                href="<?= h($this->Url->build('/')) ?>"
                class="course-header-logo"
                aria-label="The Piggy Bank Project home">
                <?= $this->Html->image(
                    'piggyBankProjectLogo.png',
                    [
                        'alt' => 'The Piggy Bank Project logo',
                    ]
                ) ?>

                <span class="course-header-brand-name">
                    The Piggy Bank Project
                </span>
            </a>

            <span
                class="course-header-divider"
                aria-hidden="true"></span>

            <?= $this->Html->link(
                'Courses',
                [
                    'controller' => 'Courses',
                    'action' => 'index',
                ],
                [
                    'class' => 'course-sidebar-back',
                    'style' => 'margin: 0;',
                ]
            ) ?>

            <span
                class="course-header-chevron"
                aria-hidden="true">
                ›
            </span>

            <strong class="course-header-course-name">
                <?= h($course->title) ?>
            </strong>

        </div>

        <div class="course-header-progress">


            <progress
                class="course-progress-bar"
                value="<?= h((string)$completedLessonCount) ?>"
                max="<?= h((string)$lessonCount) ?>"
                aria-label="Course lesson progress">
                <?= h((string)$completedLessonCount) ?>
                of
                <?= h((string)$lessonCount) ?>
            </progress>

            <span class="course-header-progress-count">
                <?= h((string)$completedLessonCount) ?>
                /
                <?= h((string)$lessonCount) ?>
            </span>

        </div>

        <div class="nav-auth-panel course-header-auth-panel">
            <?= $this->element('notification_bell') ?>
        </div>

        <!-- TODO: Have notification bell in top right on desktop view, but on mobile, place it in the top "row" of the header with the logo and page title, then the progress bar underneath? -->

    </nav>

</header>