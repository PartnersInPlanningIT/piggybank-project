<?php
/**
 * @var \App\Model\Entity\LessonBlock $block
 */

$steps = json_decode($block->body ?? '[]', true);

if (!is_array($steps)) {
    $steps = [];
}
?>

<section class="course-block course-block-steps">

    <?php if (!empty($block->title)): ?>
        <h3 class="course-block-title">
            <?= h($block->title) ?>
        </h3>
    <?php endif; ?>

    <?php if ($steps): ?>
        <ol class="course-block-steps-content">
            <?php foreach ($steps as $step): ?>
                <li><?= h($step) ?></li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>

</section>
