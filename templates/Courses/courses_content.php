<?php
/**
 * Course Content
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var iterable<\App\Model\Entity\Lesson> $lessons
 * @var \App\Model\Entity\Lesson $currentLesson
 * @var \App\Model\Entity\Enrolment $enrolment
 * @var array $progressByLesson
 * @var int $completedLessonCount
 * @var int $lessonCount
 * @var bool $allLessonsCompleted
 * @var \Cake\Datasource\EntityInterface|null $quiz
 * @var \Cake\Datasource\EntityInterface|null $latestQuizAttempt
 */


$this->Html->css('course-content', ['block' => true]);

// Use the immersive course-content layout without the normal site header/footer.
$this->set('courseContentLayout', true);

$currentIndex = null;

foreach ($lessons as $index => $lesson) {
    if ($lesson->id === $currentLesson->id) {
        $currentIndex = $index;
        break;
    }
}

$previousLesson = (
    $currentIndex !== null &&
    $currentIndex > 0
)
    ? $lessons[$currentIndex - 1]
    : null;

$nextLesson = (
    $currentIndex !== null
)
    ? ($lessons[$currentIndex + 1] ?? null)
    : null;

$quizLabel = 'Final quiz';
$quizUrl = null;
$quizCompleted = false;

if ($quiz && $allLessonsCompleted) {
    if (
        $latestQuizAttempt &&
        $latestQuizAttempt->status === 'submitted'
    ) {
        $quizCompleted = (bool)$latestQuizAttempt->passed;

        $quizLabel = $quizCompleted
            ? 'View quiz results'
            : 'Review quiz attempt';

        $quizUrl = [
            'controller' => 'Courses',
            'action' => 'quizResult',
            $course->slug,
            $latestQuizAttempt->id,
        ];
    } else {
        $quizLabel = $latestQuizAttempt
            ? 'Continue quiz'
            : 'Attempt quiz';

        $quizUrl = [
            'controller' => 'Courses',
            'action' => 'quiz',
            $course->slug,
        ];
    }
}

$supportedBlockTypes = [
    'text',
    'key_concept',
    'list',
    'steps',
    'comparison',
    'example',
    'callout',
    'table',
];
?>

<div class="course-content-page">

    <!-- ============================================
         COURSE APPLICATION HEADER
    ============================================= -->

    <header class="course-content-header">

        <div class="course-header-brand">

            <a
                href="<?= h($this->Url->build('/')) ?>"
                class="course-header-logo"
                aria-label="The Piggy Bank Project home"
            >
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
                aria-hidden="true"
            ></span>

            <span class="course-header-breadcrumb">
    Courses
</span>

            <span
                class="course-header-chevron"
                aria-hidden="true"
            >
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
                aria-label="Course progress"
            >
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

    </header>


    <!-- ============================================
         COURSE LAYOUT
    ============================================= -->

    <div class="course-content-layout">

        <!-- ========================================
             LESSON NAVIGATION
        ========================================= -->

        <aside class="course-content-sidebar">

            <?= $this->Html->link(
                '← All courses',
                [
                    'controller' => 'Courses',
                    'action' => 'index',
                ],
                [
                    'class' => 'course-sidebar-back',
                ]
            ) ?>

            <div class="course-sidebar-summary">

                <h2>
                    <?= h($course->title) ?>
                </h2>

                <div class="course-sidebar-progress">

                    <span>
                        <?= h((string)$completedLessonCount) ?>
                        of
                        <?= h((string)$lessonCount) ?>
                        lessons complete
                    </span>

                    <progress
                        class="course-sidebar-progress-bar"
                        value="<?= h((string)$completedLessonCount) ?>"
                        max="<?= h((string)$lessonCount) ?>"
                        aria-label="Course lesson progress"
                    >
                        <?= h((string)$completedLessonCount) ?>
                        of
                        <?= h((string)$lessonCount) ?>
                    </progress>

                </div>

            </div>


            <nav
                class="course-lessons-nav"
                aria-label="Course lessons"
            >

                <ul>

                    <?php foreach ($lessons as $lesson): ?>

                        <?php
                        $progress = $progressByLesson[$lesson->id] ?? null;
                        $status = $progress?->status ?? 'not_started';

                        $isCurrent = (
                            $lesson->id === $currentLesson->id
                        );
                        ?>

                        <li
                            class="
                                course-content-lesson
                                <?= $isCurrent ? 'active' : '' ?>
                                <?= $status === 'completed' ? 'completed' : '' ?>
                            "
                        >

                            <span
                                class="course-lesson-status"
                                aria-hidden="true"
                            >
                                <?php if ($status === 'completed'): ?>

                                    ✓

                                <?php elseif ($isCurrent): ?>

                                    •

                                <?php else: ?>

                                    <?= h((string)$lesson->display_order) ?>

                                <?php endif; ?>
                            </span>

                            <?= $this->Html->link(
                                $lesson->title,
                                [
                                    'controller' => 'Courses',
                                    'action' => 'content',
                                    $course->slug,
                                    $lesson->slug,
                                ]
                            ) ?>

                        </li>

                    <?php endforeach; ?>


                    <li class="
    course-content-lesson
    course-content-quiz
    <?= $quizCompleted ? 'completed' : '' ?>
    <?= !$quizUrl ? 'locked' : '' ?>
">
    <span
        class="course-lesson-status"
        aria-hidden="true"
    >
        <?= $quizCompleted ? '✓' : '?' ?>
    </span>

                        <?php if ($quizUrl): ?>

                            <?= $this->Html->link(
                                $quizLabel,
                                $quizUrl
                            ) ?>

                        <?php else: ?>

                            <span
                                title="<?= h(
                                    $quiz
                                        ? 'Complete every lesson to unlock the final quiz.'
                                        : 'No final quiz is currently available.'
                                ) ?>"
                            >
            <?= h($quizLabel) ?>
        </span>

                        <?php endif; ?>
                    </li>

                </ul>

            </nav>

        </aside>


        <!-- ========================================
             MAIN LESSON
        ========================================= -->

        <main class="course-content-main">

            <header class="course-lesson-header">

                <span class="course-lesson-type">
                    Reading
                </span>

                <h1>
                    <?= h($currentLesson->title) ?>
                </h1>

                <div class="course-lesson-meta">

                    <span>
                        📖 Read
                    </span>

                    <span aria-hidden="true">
                        •
                    </span>

                    <span>
                        <?= h((string)$currentLesson->estimated_minutes) ?>
                        min
                    </span>

                    <span aria-hidden="true">
                        •
                    </span>

                    <span>
                        Lesson
                        <?= h((string)($currentIndex + 1)) ?>
                        of
                        <?= h((string)$lessonCount) ?>
                    </span>

                </div>

            </header>


            <!-- ====================================
                 LESSON BLOCKS
            ===================================== -->

            <div class="course-lesson-blocks">

                <?php if (empty($currentLesson->lesson_blocks)): ?>

                    <div class="course-content-empty">

                        <span aria-hidden="true">
                            📖
                        </span>

                        <p>
                            No lesson content is available yet.
                        </p>

                    </div>

                <?php else: ?>

                    <?php foreach ($currentLesson->lesson_blocks as $block): ?>

                        <?php if (in_array(
                            $block->block_type,
                            $supportedBlockTypes,
                            true
                        )): ?>

                            <?= $this->element(
                                'course_blocks/' . $block->block_type,
                                [
                                    'block' => $block,
                                ]
                            ) ?>

                        <?php else: ?>

                            <!-- Safe fallback for unsupported block types. -->

                            <section class="course-block">

                                <?php if (!empty($block->title)): ?>

                                    <h2 class="course-block-title">
                                        <?= h($block->title) ?>
                                    </h2>

                                <?php endif; ?>

                                <?php if (!empty($block->body)): ?>

                                    <p class="course-block-body">
                                        <?= h(strip_tags($block->body)) ?>
                                    </p>

                                <?php endif; ?>

                            </section>

                        <?php endif; ?>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>


            <!-- ====================================
                 LESSON NAVIGATION
            ===================================== -->

            <footer class="course-content-footer">

                <?php if ($previousLesson): ?>

                    <?= $this->Html->link(
                        '← Previous',
                        [
                            'controller' => 'Courses',
                            'action' => 'content',
                            $course->slug,
                            $previousLesson->slug,
                        ],
                        [
                            'class' => 'course-content-previous',
                        ]
                    ) ?>

                <?php else: ?>

                    <span></span>

                <?php endif; ?>


                <?php if ($nextLesson): ?>

                    <?= $this->Form->postLink(
                        'Next lesson →',
                        [
                            'controller' => 'Courses',
                            'action' => 'completeLesson',
                            $course->slug,
                            $currentLesson->slug,
                        ],
                        [
                            'class' => 'course-content-next',
                        ]
                    ) ?>

                <?php else: ?>

                    <?php if ($allLessonsCompleted && $quizUrl): ?>

                        <?= $this->Html->link(
                            $quizLabel . ' →',
                            $quizUrl,
                            [
                                'class' => 'course-content-next',
                            ]
                        ) ?>

                    <?php else: ?>

                        <?= $this->Form->postLink(
                            $quiz
                                ? 'Attempt quiz →'
                                : 'Complete lesson',
                            [
                                'controller' => 'Courses',
                                'action' => 'completeLesson',
                                $course->slug,
                                $currentLesson->slug,
                            ],
                            [
                                'class' => 'course-content-next',
                            ]
                        ) ?>

                    <?php endif; ?>

                <?php endif; ?>

            </footer>

        </main>

    </div>

</div>
