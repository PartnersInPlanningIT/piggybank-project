<?php
/**
 * @var \App\Model\Entity\LessonBlock $block
 */

$table = json_decode($block->body ?? '{}', true);

$headers = $table['headers'] ?? [];
$rows = $table['rows'] ?? [];
?>

<section class="course-block course-block-table">

    <?php if (!empty($block->title)): ?>
        <h3 class="course-block-title">
            <?= h($block->title) ?>
        </h3>
    <?php endif; ?>

    <?php if ($headers && $rows): ?>

        <div class="course-block-table-wrapper">

            <table>

                <thead>
                <tr>
                    <?php foreach ($headers as $header): ?>
                        <th><?= h($header) ?></th>
                    <?php endforeach; ?>
                </tr>
                </thead>

                <tbody>

                <?php foreach ($rows as $row): ?>

                    <tr>
                        <?php foreach ($row as $cell): ?>
                            <td><?= h($cell) ?></td>
                        <?php endforeach; ?>
                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</section>
