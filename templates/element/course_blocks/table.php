<?php
/**
 * @var \App\Model\Entity\LessonBlock $block
 */

$tableData = json_decode((string)$block->body, true);

$headers = $tableData['headers'] ?? [];
$rows = $tableData['rows'] ?? [];
?>

<section class="course-block course-block-table">

    <?php if (!empty($block->title)): ?>
        <h3 class="course-block-title">
            <?= h($block->title) ?>
        </h3>
    <?php endif; ?>

    <?php if (!empty($headers) && !empty($rows)): ?>

        <div class="course-table-wrapper">
            <table class="course-content-table">

                <thead>
                <tr>
                    <?php foreach ($headers as $header): ?>
                        <th><?= h((string)$header) ?></th>
                    <?php endforeach; ?>
                </tr>
                </thead>

                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <?php foreach ($row as $cell): ?>
                            <td><?= h((string)$cell) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>

            </table>
        </div>

    <?php endif; ?>

</section>
