<?php
/**
 * @var \App\Model\Entity\LessonBlock $block
 */

$tableBody = strip_tags(
    $block->body ?? '',
    '<table><thead><tbody><tr><th><td>'
);
?>

<section class="course-block course-block-table">

    <?php if (!empty($block->title)): ?>
        <h3 class="course-block-title">
            <?= h($block->title) ?>
        </h3>
    <?php endif; ?>

    <?php if (!empty($tableBody)): ?>
        <div class="course-block-table-wrapper">
            <?= $tableBody ?>
        </div>
    <?php endif; ?>

</section>
