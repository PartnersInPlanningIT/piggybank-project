<?php
/**
 * @var \App\Model\Entity\LessonBlock $block
 */

$body = trim(strip_tags(
    $block->body ?? '',
    '<ul><ol><li>'
));
?>

<section class="course-block course-block-list">

    <?php if (!empty($block->title)): ?>
        <h3 class="course-block-title">
            <?= h($block->title) ?>
        </h3>
    <?php endif; ?>

    <?php if ($body !== ''): ?>
        <div class="course-block-list-content">
            <?= $body ?>
        </div>
    <?php endif; ?>

</section>
