<?php
/**
 * @var \App\Model\Entity\LessonBlock $block
 */

$comparison = json_decode($block->body ?? '{}', true);

$left = $comparison['left'] ?? [];
$right = $comparison['right'] ?? [];
?>

<section class="course-block course-block-comparison">

    <?php if (!empty($block->title)): ?>
        <h3 class="course-block-title">
            <?= h($block->title) ?>
        </h3>
    <?php endif; ?>

    <div class="course-block-comparison-content">

        <div class="course-block-comparison-item">
            <strong><?= h($left['title'] ?? '') ?></strong>
            <p><?= h($left['body'] ?? '') ?></p>
        </div>

        <div class="course-block-comparison-item">
            <strong><?= h($right['title'] ?? '') ?></strong>
            <p><?= h($right['body'] ?? '') ?></p>
        </div>

    </div>

</section>
