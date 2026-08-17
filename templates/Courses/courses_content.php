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
 */

$this->Html->css('course-content', ['block' => true]);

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
?>

<div class="course-content-page">

    <!-- ============================================
         COURSE HEADER
    ============================================= -->

    <header class="course-content-header">

        <p>
            <?= $this->Html->link(
                '← All courses',
                [
                    'controller' => 'Courses',
                    'action' => 'index',
                ]
            ) ?>
        </p>

        <p>
            Courses
            /
            <?= h($course->title) ?>
        </p>

        <h1>
            <?= h($course->title) ?>
        </h1>

        <p>
            <?= h((string)$completedLessonCount) ?>
            /
            <?= h((string)$lessonCount) ?>
            lessons complete
        </p>

    </header>


    <!-- ============================================
         COURSE LAYOUT
    ============================================= -->

    <div class="course-content-layout">

        <!-- ========================================
             LESSON NAVIGATION
        ========================================= -->

        <aside class="course-content-sidebar">

            <h2>
                <?= h($course->title) ?>
            </h2>

            <p>
                <?= h((string)$completedLessonCount) ?>
                of
                <?= h((string)$lessonCount) ?>
                lessons complete
            </p>

            <nav aria-label="Course lessons">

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

                            <?php if ($status === 'completed'): ?>
                                <span aria-hidden="true">
                                    ✓
                                </span>
                            <?php elseif ($isCurrent): ?>
                                <span aria-hidden="true">
                                    →
                                </span>
                            <?php endif; ?>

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

                    <li class="course-content-lesson course-content-quiz">
                        Quiz
                    </li>

                </ul>

            </nav>

        </aside>


        <!-- ========================================
             MAIN LESSON
        ========================================= -->

        <main class="course-content-main">

            <header class="course-lesson-header">

                <span>
                    Read
                </span>

                <h2>
                    <?= h($currentLesson->title) ?>
                </h2>

                <p>
                    <?= h((string)$currentLesson->estimated_minutes) ?>
                    min
                    ·
                    Lesson
                    <?= h((string)($currentIndex + 1)) ?>
                    of
                    <?= h((string)$lessonCount) ?>
                </p>

            </header>


            <!-- ====================================
                 LESSON BLOCKS
            ===================================== -->

            <div class="course-lesson-blocks">

                <?php if (empty($currentLesson->lesson_blocks)): ?>

                    <p>
                        No lesson content is available yet.
                    </p>

                <?php else: ?>

                    <?php foreach ($currentLesson->lesson_blocks as $block): ?>

                        <?php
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

                            <!--
                                Safe fallback for block types that do not yet
                                have a dedicated reusable element.
                            -->

                            <section class="course-block">

                                <?php if (!empty($block->title)): ?>
                                    <h3>
                                        <?= h($block->title) ?>
                                    </h3>
                                <?php endif; ?>

                                <?php if (!empty($block->body)): ?>
                                    <p>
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

                <?php endif; ?>


                <?php if ($nextLesson): ?>

                    <?= $this->Form->postLink(
                        'Next →',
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

                    <?= $this->Form->postLink(
                        'Complete Course',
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

            </footer>

        </main>

    </div>

</div>
