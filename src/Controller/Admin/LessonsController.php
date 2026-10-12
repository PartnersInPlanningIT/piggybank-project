<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Model\Entity\Lesson;
use Cake\Http\Response;
use Cake\I18n\DateTime;
use Cake\Utility\Text;

/**
 * Administrator lesson management.
 */
class LessonsController extends AppController
{
    /**
     * List lessons belonging to one course.
     *
     * @param int $courseId Course ID.
     * @return void
     */
    public function index(int $courseId): void
    {
        $this->request->allowMethod(['get']);

        $coursesTable = $this->fetchTable('Courses');
        $lessonsTable = $this->fetchTable('Lessons');

        $course = $coursesTable->get($courseId);

        $lessons = $lessonsTable
            ->find()
            ->where([
                'Lessons.course_id' => $courseId,
            ])
            ->contain([
                'LessonBlocks',
                'LessonProgress',
            ])
            ->orderBy([
                'Lessons.display_order' => 'ASC',
                'Lessons.id' => 'ASC',
            ])
            ->all();

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'courses',
            'course' => $course,
            'lessons' => $lessons,
        ]);
    }

    /**
     * Add a lesson to a course.
     *
     * @param int $courseId Course ID.
     * @return \Cake\Http\Response|null|void
     */
    public function add(int $courseId)
    {
        $coursesTable = $this->fetchTable('Courses');
        $lessonsTable = $this->fetchTable('Lessons');

        $course = $coursesTable->get($courseId);
        $orderedLessonIds = $this->orderedLessonIds($courseId);
        $maximumPosition = count($orderedLessonIds) + 1;
        $positionOptions = $this->positionOptions($maximumPosition);
        $selectedPosition = $maximumPosition;

        $lesson = $lessonsTable->newEntity([
            'course_id' => $courseId,
            'estimated_minutes' => 10,
            'display_order' => $maximumPosition,
            'is_preview' => false,
            'status' => Lesson::STATUS_DRAFT,
        ], [
            'validate' => false,
        ]);

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $title = trim((string)($data['title'] ?? ''));

            $data['course_id'] = $courseId;
            $data['slug'] = strtolower(Text::slug($title));
            $data['is_preview'] = false;

            $submittedPosition = filter_var(
                $data['position'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (
                $submittedPosition !== false &&
                $submittedPosition >= 1 &&
                $submittedPosition <= $maximumPosition
            ) {
                $selectedPosition = $submittedPosition;
            }

            /*
             * Save at the available final position first. The complete
             * sequence is normalised after saving.
             */
            $data['display_order'] = $maximumPosition;
            unset($data['position']);

            $data['published_at'] =
                ($data['status'] ?? null) ===
                Lesson::STATUS_PUBLISHED
                    ? DateTime::now()
                    : null;

            $lesson = $lessonsTable->patchEntity($lesson, $data);

            if (
                $submittedPosition === false ||
                $submittedPosition < 1 ||
                $submittedPosition > $maximumPosition
            ) {
                $lesson->setError('position', [
                    'range' =>
                        'Choose a lesson position between 1 and ' .
                        $maximumPosition . '.',
                ]);
            }

            if (
                $data['slug'] !== '' &&
                $lessonsTable->exists([
                    'course_id' => $courseId,
                    'slug' => $data['slug'],
                ])
            ) {
                $lesson->setError('title', [
                    'unique' =>
                        'This course already has a lesson with that title.',
                ]);
            }

            if (!$lesson->hasErrors()) {
                $saved = $lessonsTable
                    ->getConnection()
                    ->transactional(function () use (
                        $lessonsTable,
                        $lesson,
                        $orderedLessonIds,
                        $selectedPosition
                    ): bool {
                        if (!$lessonsTable->save($lesson)) {
                            return false;
                        }

                        array_splice(
                            $orderedLessonIds,
                            $selectedPosition - 1,
                            0,
                            [(int)$lesson->id]
                        );

                        $this->normaliseLessonOrder(
                            $lessonsTable,
                            $orderedLessonIds
                        );

                        return true;
                    });

                if ($saved) {
                    $this->Flash->success(
                        __('The lesson has been created.')
                    );

                    return $this->redirect([
                        'prefix' => 'Admin',
                        'controller' => 'Courses',
                        'action' => 'view',
                        '#' => 'course-lessons',
                        $courseId,
                    ]);
                }
            }

            $this->Flash->error(
                __(
                    'The lesson could not be created. ' .
                    'Please check the form and try again.'
                )
            );
        }

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'courses',
            'course' => $course,
            'lesson' => $lesson,
            'positionOptions' => $positionOptions,
            'selectedPosition' => $selectedPosition,
        ]);
    }

    /**
     * Edit a lesson.
     *
     * @param int $courseId Course ID.
     * @param int $lessonId Lesson ID.
     * @return \Cake\Http\Response|null|void
     */
    public function edit(int $courseId, int $lessonId)
    {
        $coursesTable = $this->fetchTable('Courses');
        $lessonsTable = $this->fetchTable('Lessons');

        $course = $coursesTable->get($courseId);

        $lesson = $lessonsTable
            ->find()
            ->where([
                'Lessons.id' => $lessonId,
                'Lessons.course_id' => $courseId,
            ])
            ->contain([
                'LessonBlocks',
            ])
            ->firstOrFail();

        $orderedLessonIds = $this->orderedLessonIds($courseId);
        $maximumPosition = count($orderedLessonIds);

        $currentIndex = array_search(
            $lessonId,
            $orderedLessonIds,
            true
        );

        $currentPosition = $currentIndex === false
            ? 1
            : $currentIndex + 1;

        $positionOptions = $this->positionOptions($maximumPosition);
        $selectedPosition = $currentPosition;
        $originalDisplayOrder = (int)$lesson->display_order;
        $originalPublishedAt = $lesson->published_at;

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $title = trim((string)($data['title'] ?? ''));

            $data['course_id'] = $courseId;
            $data['slug'] = strtolower(Text::slug($title));
            $data['is_preview'] = false;

            $submittedPosition = filter_var(
                $data['position'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (
                $submittedPosition !== false &&
                $submittedPosition >= 1 &&
                $submittedPosition <= $maximumPosition
            ) {
                $selectedPosition = $submittedPosition;
            }

            /*
             * Keep the existing database order during the initial save.
             */
            $data['display_order'] = $originalDisplayOrder;
            unset($data['position']);

            if (
                ($data['status'] ?? null) ===
                Lesson::STATUS_PUBLISHED
            ) {
                $data['published_at'] =
                    $originalPublishedAt ?? DateTime::now();
            } elseif (
                ($data['status'] ?? null) ===
                Lesson::STATUS_DRAFT
            ) {
                $data['published_at'] = null;
            } else {
                $data['published_at'] = $originalPublishedAt;
            }

            $lesson = $lessonsTable->patchEntity($lesson, $data);

            if (
                $submittedPosition === false ||
                $submittedPosition < 1 ||
                $submittedPosition > $maximumPosition
            ) {
                $lesson->setError('position', [
                    'range' =>
                        'Choose a lesson position between 1 and ' .
                        $maximumPosition . '.',
                ]);
            }

            if (
                $data['slug'] !== '' &&
                $lessonsTable->exists([
                    'course_id' => $courseId,
                    'slug' => $data['slug'],
                    'id !=' => $lessonId,
                ])
            ) {
                $lesson->setError('title', [
                    'unique' =>
                        'This course already has a lesson with that title.',
                ]);
            }

            if (!$lesson->hasErrors()) {
                $saved = $lessonsTable
                    ->getConnection()
                    ->transactional(function () use (
                        $lessonsTable,
                        $lesson,
                        $orderedLessonIds,
                        $selectedPosition,
                        $lessonId
                    ): bool {
                        if (!$lessonsTable->save($lesson)) {
                            return false;
                        }

                        $reorderedIds = array_values(array_filter(
                            $orderedLessonIds,
                            static fn(int $id): bool =>
                                $id !== $lessonId
                        ));

                        array_splice(
                            $reorderedIds,
                            $selectedPosition - 1,
                            0,
                            [$lessonId]
                        );

                        $this->normaliseLessonOrder(
                            $lessonsTable,
                            $reorderedIds
                        );

                        return true;
                    });

                if ($saved) {
                    $this->Flash->success(
                        __('The lesson has been updated.')
                    );

                    return $this->redirect([
                        'prefix' => 'Admin',
                        'controller' => 'Courses',
                        'action' => 'view',
                        '#' => 'course-lessons',
                        $courseId,
                    ]);
                }
            }

            $this->Flash->error(
                __(
                    'The lesson could not be updated. ' .
                    'Please check the form and try again.'
                )
            );
        }

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'courses',
            'course' => $course,
            'lesson' => $lesson,
            'positionOptions' => $positionOptions,
            'selectedPosition' => $selectedPosition,
        ]);
    }

    /**
     * Delete an unused lesson.
     *
     * Lessons with learner progress must be archived instead.
     *
     * @param int $courseId Course ID.
     * @param int $lessonId Lesson ID.
     * @return \Cake\Http\Response
     */
    public function delete(
        int $courseId,
        int $lessonId
    ): Response {
        $this->request->allowMethod(['post']);

        $lessonsTable = $this->fetchTable('Lessons');

        $lesson = $lessonsTable
            ->find()
            ->where([
                'Lessons.id' => $lessonId,
                'Lessons.course_id' => $courseId,
            ])
            ->firstOrFail();

        if ($lessonsTable->LessonProgress->exists([
            'lesson_id' => $lessonId,
        ])) {
            $this->Flash->warning(
                __(
                    'This lesson has learner progress and cannot be ' .
                    'deleted. Archive it instead.'
                )
            );

            return $this->redirect([
                'prefix' => 'Admin',
                'controller' => 'Courses',
                'action' => 'view',
                '#' => 'course-lessons',
                $courseId,
            ]);
        }

        $deleted = $lessonsTable
            ->getConnection()
            ->transactional(function () use (
                $lessonsTable,
                $lesson,
                $lessonId
            ): bool {
                $lessonsTable->LessonBlocks->deleteAll([
                    'lesson_id' => $lessonId,
                ]);

                return $lessonsTable->delete($lesson);
            });

        if ($deleted) {
            $remainingIds = $this->orderedLessonIds($courseId);

            $this->normaliseLessonOrder(
                $lessonsTable,
                $remainingIds
            );

            $this->Flash->success(
                __('The lesson has been deleted.')
            );
        } else {
            $this->Flash->error(
                __('The lesson could not be deleted.')
            );
        }

        return $this->redirect([
            'prefix' => 'Admin',
            'controller' => 'Courses',
            'action' => 'view',
            '#' => 'course-lessons',
            $courseId,
        ]);
    }

    /**
     * Return lesson IDs in their current order.
     *
     * @param int $courseId Course ID.
     * @return array<int>
     */
    private function orderedLessonIds(int $courseId): array
    {
        $lessonsTable = $this->fetchTable('Lessons');

        $lessons = $lessonsTable
            ->find()
            ->select(['id'])
            ->where([
                'Lessons.course_id' => $courseId,
            ])
            ->orderBy([
                'Lessons.display_order' => 'ASC',
                'Lessons.id' => 'ASC',
            ])
            ->toArray();

        return array_map(
            static fn($lesson): int => (int)$lesson->id,
            $lessons
        );
    }

    /**
     * Build position choices.
     *
     * @param int $maximumPosition Maximum position.
     * @return array<int, string>
     */
    private function positionOptions(int $maximumPosition): array
    {
        $options = [];

        for ($position = 1; $position <= $maximumPosition; $position++) {
            $options[$position] = $position === $maximumPosition
                ? $position . ' — Last'
                : (string)$position;
        }

        return $options;
    }

    /**
     * Normalise lesson display order to 1, 2, 3...
     *
     * Temporary high values avoid unique-key collisions while moving
     * existing lessons.
     *
     * @param \Cake\ORM\Table $lessonsTable Lessons table.
     * @param array<int> $orderedIds Ordered lesson IDs.
     * @return void
     */
    private function normaliseLessonOrder(
        \Cake\ORM\Table $lessonsTable,
        array $orderedIds
    ): void {
        foreach ($orderedIds as $index => $lessonId) {
            $lessonsTable->updateAll(
                [
                    'display_order' => 60000 + $index,
                ],
                [
                    'id' => $lessonId,
                ]
            );
        }

        foreach ($orderedIds as $index => $lessonId) {
            $lessonsTable->updateAll(
                [
                    'display_order' => $index + 1,
                ],
                [
                    'id' => $lessonId,
                ]
            );
        }
    }
}
