<?php
/**
 * @var \App\Model\Entity\LessonBlock $block
 */

$items = json_decode((string)$block->body, true);
?>

<section class="course-block course-block-list">

    <?php if (!empty($block->title)): ?>
        <h2 class="course-block-title">
            <?= h($block->title) ?>
        </h2>
    <?php endif; ?>

    <?php if (is_array($items)): ?>
        <ul class="course-block-list-items">
            <?php foreach ($items as $item): ?>
                <li><?= h((string)$item) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</section>
