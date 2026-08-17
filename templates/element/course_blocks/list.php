<?php
/**
 * @var \App\Model\Entity\LessonBlock $block
 */

$items = json_decode($block->body ?? '[]', true);

if (!is_array($items)) {
    $items = [];
}
?>

<section class="course-block course-block-list">

    <?php if (!empty($block->title)): ?>
        <h3 class="course-block-title">
            <?= h($block->title) ?>
        </h3>
    <?php endif; ?>

    <?php if ($items): ?>
        <ul class="course-block-list-content">
            <?php foreach ($items as $item): ?>
                <li><?= h($item) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</section>
