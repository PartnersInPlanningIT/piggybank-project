<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Course> $courses
 */

$this->assign('title', 'Manage courses');
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'courses');

$courseList = is_array($courses)
    ? $courses
    : iterator_to_array($courses);
?>

    <header class="admin-page-heading">
        <div class="admin-page-heading-copy">
        <span class="admin-page-eyebrow">
            <i class="fa-solid fa-book-open" aria-hidden="true"></i>
            Course management
        </span>

            <h1 class="admin-page-title">
                Manage courses
            </h1>

            <p class="admin-page-description">
                Create and maintain courses, lessons, learning blocks and
                final quizzes.
            </p>
        </div>

        <div class="course-management-heading-actions">
        <span
            class="btn btn-info disabled"
            aria-disabled="true"
            title="Course creation will be added in the next step"
        >
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            Add course
        </span>
        </div>
    </header>

<?php if ($courseList === []): ?>
    <section class="admin-state-card">
        <span class="admin-state-icon">
            <i class="fa-solid fa-book" aria-hidden="true"></i>
        </span>

        <h2 class="admin-state-title">
            No courses yet
        </h2>

        <p class="admin-state-copy">
            Courses created through the course-management system will
            appear here.
        </p>
    </section>
<?php else: ?>
    <section class="admin-panel">
        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title">
                    All courses
                </h2>

                <p class="admin-panel-description">
                    Review each course’s publication status, lessons and
                    final quiz.
                </p>
            </div>

            <span class="course-management-count">
                <?= count($courseList) ?>
                <?= count($courseList) === 1 ? 'course' : 'courses' ?>
            </span>
        </div>

        <div class="admin-panel-body admin-panel-body-flush">
            <div class="admin-table-scroll">
                <table class="admin-data-table course-management-table">
                    <thead>
                    <tr>
                        <th scope="col">Course</th>
                        <th scope="col">Topic</th>
                        <th scope="col">Status</th>
                        <th scope="col">Lessons</th>
                        <th scope="col">Final quiz</th>
                        <th scope="col">Display order</th>
                        <th scope="col">Actions</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($courseList as $course): ?>
                        <?php
                        $status = (string)$course->status;
                        $lessonCount = count($course->lessons ?? []);
                        $quiz = $course->quiz ?? null;
                        ?>

                        <tr>
                            <td>
                                <strong class="admin-table-primary">
                                    <?= h($course->title) ?>
                                </strong>

                                <span class="admin-table-secondary">
                                        /courses/<?= h($course->slug) ?>
                                    </span>
                            </td>

                            <td>
                                <?= h(
                                    $course->category?->name ??
                                    'Uncategorised'
                                ) ?>
                            </td>

                            <td>
                                    <span
                                        class="admin-status is-<?= h($status) ?>"
                                    >
                                        <?= h($status) ?>
                                    </span>
                            </td>

                            <td>
                                    <span class="course-management-count-value">
                                        <?= $lessonCount ?>
                                    </span>

                                <?= $lessonCount === 1
                                    ? 'lesson'
                                    : 'lessons' ?>
                            </td>

                            <td>
                                <?php if ($quiz !== null): ?>
                                    <span
                                        class="
                                                admin-status
                                                is-<?= h($quiz->status) ?>
                                            "
                                    >
                                            <?= h($quiz->status) ?>
                                        </span>

                                    <span class="admin-table-secondary">
                                            <?= h($quiz->title) ?>
                                        </span>
                                <?php else: ?>
                                    <span class="admin-status is-draft">
                                            Not created
                                        </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= h((string)$course->display_order) ?>
                            </td>

                            <td>
                                <div class="course-management-actions">
                                    <?php if (
                                        $course->status === 'published'
                                    ): ?>
                                        <?= $this->Html->link(
                                            'View',
                                            [
                                                'prefix' => false,
                                                'controller' => 'Courses',
                                                'action' => 'content',
                                                $course->slug,
                                            ],
                                            [
                                                'class' =>
                                                    'btn btn-sm ' .
                                                    'btn-outline-secondary',
                                            ]
                                        ) ?>
                                    <?php endif; ?>

                                    <span
                                        class="
                                                btn
                                                btn-sm
                                                btn-outline-primary
                                                disabled
                                            "
                                        aria-disabled="true"
                                        title="
                                                Editing will be added in
                                                the next step
                                            "
                                    >
                                            Edit
                                        </span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
<?php endif; ?>
