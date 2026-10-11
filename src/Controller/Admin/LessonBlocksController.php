<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\Http\Response;

/**
 * Administrator lesson-block management.
 */
class LessonBlocksController extends AppController
{
    /**
     * Supported learner-facing block types.
     *
     * @var array<string, string>
     */
    private const BLOCK_TYPES = [
        'text' => 'Text',
        'key_concept' => 'Key concept',
        'list' => 'Bullet list',
        'steps' => 'Numbered steps',
        'comparison' => 'Comparison',
        'example' => 'Real-life example',
        'callout' => 'Callout',
        'table' => 'Table',
    ];

    /**
     * List blocks belonging to one lesson.
     */
    public function index(int $courseId, int $lessonId): void
    {
        $this->request->allowMethod(['get']);

        [$course, $lesson] = $this->courseAndLesson(
            $courseId,
            $lessonId
        );

        $blocks = $this->fetchTable('LessonBlocks')
            ->find()
            ->where([
                'LessonBlocks.lesson_id' => $lessonId,
            ])
            ->orderBy([
                'LessonBlocks.display_order' => 'ASC',
                'LessonBlocks.id' => 'ASC',
            ])
            ->all();

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'courses',
            'course' => $course,
            'lesson' => $lesson,
            'blocks' => $blocks,
            'blockTypes' => self::BLOCK_TYPES,
        ]);
    }

    /**
     * Add a content block.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function add(int $courseId, int $lessonId)
    {
        [$course, $lesson] = $this->courseAndLesson(
            $courseId,
            $lessonId
        );

        $blocksTable = $this->fetchTable('LessonBlocks');
        $orderedBlockIds = $this->orderedBlockIds($lessonId);
        $maximumPosition = count($orderedBlockIds) + 1;
        $selectedPosition = $maximumPosition;

        $block = $blocksTable->newEntity([
            'lesson_id' => $lessonId,
            'block_type' => 'text',
            'display_order' => $maximumPosition,
        ], [
            'validate' => false,
        ]);

        $formData = $this->blockFormData($block);

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $formData = array_replace($formData, $data);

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

            $data['lesson_id'] = $lessonId;
            $data['display_order'] = $maximumPosition;

            $block = $blocksTable->patchEntity($block, [
                'lesson_id' => $data['lesson_id'],
                'block_type' => $data['block_type'] ?? '',
                'title' => trim((string)($data['title'] ?? '')),
                'body' => '',
                'display_order' => $data['display_order'],
            ]);

            $block->body = $this->buildBody($data, $block);

            if (
                $submittedPosition === false ||
                $submittedPosition < 1 ||
                $submittedPosition > $maximumPosition
            ) {
                $block->setError('position', [
                    'range' =>
                        'Choose a block position between 1 and ' .
                        $maximumPosition . '.',
                ]);
            }

            if (!$block->hasErrors()) {
                $saved = $blocksTable
                    ->getConnection()
                    ->transactional(function () use (
                        $blocksTable,
                        $block,
                        $orderedBlockIds,
                        $selectedPosition
                    ): bool {
                        if (!$blocksTable->save($block)) {
                            return false;
                        }

                        array_splice(
                            $orderedBlockIds,
                            $selectedPosition - 1,
                            0,
                            [(int)$block->id]
                        );

                        $this->normaliseBlockOrder(
                            $blocksTable,
                            $orderedBlockIds
                        );

                        return true;
                    });

                if ($saved) {
                    $this->Flash->success(
                        __('The content block has been created.')
                    );

                    return $this->redirect([
                        'prefix' => 'Admin',
                        'controller' => 'Lessons',
                        'action' => 'edit',
                        '#' => 'lesson-content-blocks',
                        $courseId,
                        $lessonId,
                    ]);
                }
            }

            $this->Flash->error(
                __(
                    'The content block could not be created. ' .
                    'Please check the form and try again.'
                )
            );
        }

        $this->setFormVariables(
            $course,
            $lesson,
            $block,
            $maximumPosition,
            $selectedPosition,
            $formData
        );
    }

    /**
     * Edit a content block.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function edit(
        int $courseId,
        int $lessonId,
        int $blockId
    ) {
        [$course, $lesson] = $this->courseAndLesson(
            $courseId,
            $lessonId
        );

        $blocksTable = $this->fetchTable('LessonBlocks');

        $block = $blocksTable
            ->find()
            ->where([
                'LessonBlocks.id' => $blockId,
                'LessonBlocks.lesson_id' => $lessonId,
            ])
            ->firstOrFail();

        $orderedBlockIds = $this->orderedBlockIds($lessonId);
        $maximumPosition = count($orderedBlockIds);

        $currentIndex = array_search(
            $blockId,
            $orderedBlockIds,
            true
        );

        $selectedPosition = $currentIndex === false
            ? 1
            : $currentIndex + 1;

        $originalDisplayOrder = (int)$block->display_order;
        $formData = $this->blockFormData($block);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $formData = array_replace($formData, $data);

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

            $block = $blocksTable->patchEntity($block, [
                'block_type' => $data['block_type'] ?? '',
                'title' => trim((string)($data['title'] ?? '')),
                'body' => '',
                'display_order' => $originalDisplayOrder,
            ]);

            $block->body = $this->buildBody($data, $block);

            if (
                $submittedPosition === false ||
                $submittedPosition < 1 ||
                $submittedPosition > $maximumPosition
            ) {
                $block->setError('position', [
                    'range' =>
                        'Choose a block position between 1 and ' .
                        $maximumPosition . '.',
                ]);
            }

            if (!$block->hasErrors()) {
                $saved = $blocksTable
                    ->getConnection()
                    ->transactional(function () use (
                        $blocksTable,
                        $block,
                        $orderedBlockIds,
                        $selectedPosition,
                        $blockId
                    ): bool {
                        if (!$blocksTable->save($block)) {
                            return false;
                        }

                        $reorderedIds = array_values(array_filter(
                            $orderedBlockIds,
                            static fn(int $id): bool =>
                                $id !== $blockId
                        ));

                        array_splice(
                            $reorderedIds,
                            $selectedPosition - 1,
                            0,
                            [$blockId]
                        );

                        $this->normaliseBlockOrder(
                            $blocksTable,
                            $reorderedIds
                        );

                        return true;
                    });

                if ($saved) {
                    $this->Flash->success(
                        __('The content block has been updated.')
                    );

                    return $this->redirect([
                        'prefix' => 'Admin',
                        'controller' => 'Lessons',
                        'action' => 'edit',
                        '#' => 'lesson-content-blocks',
                        $courseId,
                        $lessonId,
                    ]);
                }
            }

            $this->Flash->error(
                __(
                    'The content block could not be updated. ' .
                    'Please check the form and try again.'
                )
            );
        }

        $this->setFormVariables(
            $course,
            $lesson,
            $block,
            $maximumPosition,
            $selectedPosition,
            $formData
        );
    }

    /**
     * Delete a content block.
     */
    public function delete(
        int $courseId,
        int $lessonId,
        int $blockId
    ): Response {
        $this->request->allowMethod(['post']);

        $this->courseAndLesson($courseId, $lessonId);

        $blocksTable = $this->fetchTable('LessonBlocks');

        $block = $blocksTable
            ->find()
            ->where([
                'LessonBlocks.id' => $blockId,
                'LessonBlocks.lesson_id' => $lessonId,
            ])
            ->firstOrFail();

        if ($blocksTable->delete($block)) {
            $this->normaliseBlockOrder(
                $blocksTable,
                $this->orderedBlockIds($lessonId)
            );

            $this->Flash->success(
                __('The content block has been deleted.')
            );
        } else {
            $this->Flash->error(
                __('The content block could not be deleted.')
            );
        }

        return $this->redirect([
            'prefix' => 'Admin',
            'controller' => 'Lessons',
            'action' => 'edit',
            '#' => 'lesson-content-blocks',
            $courseId,
            $lessonId,
        ]);
    }

    /**
     * Load and verify the course/lesson relationship.
     *
     * @return array{0: object, 1: object}
     */
    private function courseAndLesson(
        int $courseId,
        int $lessonId
    ): array {
        $course = $this->fetchTable('Courses')->get($courseId);

        $lesson = $this->fetchTable('Lessons')
            ->find()
            ->where([
                'Lessons.id' => $lessonId,
                'Lessons.course_id' => $courseId,
            ])
            ->firstOrFail();

        return [$course, $lesson];
    }

    /**
     * Build the stored body according to block type.
     */
    private function buildBody(array $data, object $block): string
    {
        $type = (string)($data['block_type'] ?? '');

        if (!array_key_exists($type, self::BLOCK_TYPES)) {
            $block->setError('block_type', [
                'valid' => 'Choose a valid block type.',
            ]);

            return '';
        }

        if (in_array(
            $type,
            ['text', 'key_concept', 'example', 'callout'],
            true
        )) {
            $body = trim((string)($data['simple_body'] ?? ''));

            if ($body === '') {
                $block->setError('body', [
                    'required' => 'Enter the block content.',
                ]);
            }

            return $body;
        }

        if (in_array($type, ['list', 'steps'], true)) {
            $items = $this->lines(
                (string)($data['list_items'] ?? '')
            );

            if ($items === []) {
                $block->setError('body', [
                    'required' => 'Enter at least one item.',
                ]);
            }

            return (string)json_encode(
                $items,
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES
            );
        }

        if ($type === 'comparison') {
            $comparison = [
                'left' => [
                    'title' => trim(
                        (string)($data['left_title'] ?? '')
                    ),
                    'body' => trim(
                        (string)($data['left_body'] ?? '')
                    ),
                ],
                'right' => [
                    'title' => trim(
                        (string)($data['right_title'] ?? '')
                    ),
                    'body' => trim(
                        (string)($data['right_body'] ?? '')
                    ),
                ],
            ];

            foreach ($comparison as $side) {
                if ($side['title'] === '' || $side['body'] === '') {
                    $block->setError('body', [
                        'required' =>
                            'Complete both sides of the comparison.',
                    ]);

                    break;
                }
            }

            return (string)json_encode(
                $comparison,
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES
            );
        }

        $headers = $this->lines(
            (string)($data['table_headers'] ?? '')
        );

        $rowLines = $this->lines(
            (string)($data['table_rows'] ?? '')
        );

        $rows = array_map(
            static fn(string $row): array =>
            array_map('trim', explode('|', $row)),
            $rowLines
        );

        if ($headers === [] || $rows === []) {
            $block->setError('body', [
                'required' =>
                    'Enter at least one heading and one row.',
            ]);
        }

        foreach ($rows as $row) {
            if (count($row) !== count($headers)) {
                $block->setError('body', [
                    'columns' =>
                        'Every table row must contain the same number ' .
                        'of cells as the headings.',
                ]);

                break;
            }
        }

        return (string)json_encode([
            'headers' => $headers,
            'rows' => $rows,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Convert non-empty lines into clean values.
     *
     * @return array<string>
     */
    private function lines(string $value): array
    {
        $lines = preg_split('/\R/u', $value) ?: [];

        return array_values(array_filter(
            array_map('trim', $lines),
            static fn(string $line): bool => $line !== ''
        ));
    }

    /**
     * Convert stored JSON into friendly form fields.
     *
     * @return array<string, mixed>
     */
    private function blockFormData(object $block): array
    {
        $data = [
            'simple_body' => '',
            'list_items' => '',
            'left_title' => '',
            'left_body' => '',
            'right_title' => '',
            'right_body' => '',
            'table_headers' => '',
            'table_rows' => '',
        ];

        $body = (string)($block->body ?? '');
        $type = (string)($block->block_type ?? 'text');

        if (in_array(
            $type,
            ['text', 'key_concept', 'example', 'callout'],
            true
        )) {
            $data['simple_body'] = $body;

            return $data;
        }

        $decoded = json_decode($body, true);

        if ($type === 'list' || $type === 'steps') {
            if (is_array($decoded)) {
                $data['list_items'] = implode(
                    PHP_EOL,
                    array_map('strval', $decoded)
                );
            }

            return $data;
        }

        if ($type === 'comparison' && is_array($decoded)) {
            $data['left_title'] =
                (string)($decoded['left']['title'] ?? '');
            $data['left_body'] =
                (string)($decoded['left']['body'] ?? '');
            $data['right_title'] =
                (string)($decoded['right']['title'] ?? '');
            $data['right_body'] =
                (string)($decoded['right']['body'] ?? '');

            return $data;
        }

        if ($type === 'table' && is_array($decoded)) {
            $data['table_headers'] = implode(
                PHP_EOL,
                array_map('strval', $decoded['headers'] ?? [])
            );

            $rows = $decoded['rows'] ?? [];

            if (is_array($rows)) {
                $data['table_rows'] = implode(
                    PHP_EOL,
                    array_map(
                        static fn(array $row): string =>
                        implode(' | ', array_map('strval', $row)),
                        $rows
                    )
                );
            }
        }

        return $data;
    }

    /**
     * Set variables shared by add and edit forms.
     */
    private function setFormVariables(
        object $course,
        object $lesson,
        object $block,
        int $maximumPosition,
        int $selectedPosition,
        array $formData
    ): void {
        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'courses',
            'course' => $course,
            'lesson' => $lesson,
            'block' => $block,
            'blockTypes' => self::BLOCK_TYPES,
            'positionOptions' =>
                $this->positionOptions($maximumPosition),
            'selectedPosition' => $selectedPosition,
            'formData' => $formData,
        ]);
    }

    /**
     * Return ordered block IDs.
     *
     * @return array<int>
     */
    private function orderedBlockIds(int $lessonId): array
    {
        $blocks = $this->fetchTable('LessonBlocks')
            ->find()
            ->select(['id'])
            ->where([
                'LessonBlocks.lesson_id' => $lessonId,
            ])
            ->orderBy([
                'LessonBlocks.display_order' => 'ASC',
                'LessonBlocks.id' => 'ASC',
            ])
            ->toArray();

        return array_map(
            static fn($block): int => (int)$block->id,
            $blocks
        );
    }

    /**
     * Build position choices.
     *
     * @return array<int, string>
     */
    private function positionOptions(int $maximum): array
    {
        $options = [];

        for ($position = 1; $position <= $maximum; $position++) {
            $options[$position] = $position === $maximum
                ? $position . ' — Last'
                : (string)$position;
        }

        return $options;
    }

    /**
     * Normalise block order without unique-key collisions.
     *
     * @param \Cake\ORM\Table $blocksTable Blocks table.
     * @param array<int> $orderedIds Ordered block IDs.
     */
    private function normaliseBlockOrder(
        \Cake\ORM\Table $blocksTable,
        array $orderedIds
    ): void {
        foreach ($orderedIds as $index => $blockId) {
            $blocksTable->updateAll(
                ['display_order' => 60000 + $index],
                ['id' => $blockId]
            );
        }

        foreach ($orderedIds as $index => $blockId) {
            $blocksTable->updateAll(
                ['display_order' => $index + 1],
                ['id' => $blockId]
            );
        }
    }
}
