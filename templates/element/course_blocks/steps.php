<?php
/**
 * @var \App\Model\Entity\LessonBlock $block
 */

$steps = json_decode((string)$block->body, true);
?>

<section class="course-block course-block-steps">

    <?php if (!empty($block->title)): ?>
        <h3 class="course-block-title">
            <?= h($block->title) ?>
        </h3>
    <?php endif; ?>

    <?php if (is_array($steps)): ?>
        <ol class="course-block-step-list">
            <?php foreach ($steps as $step): ?>
                <li><?= h((string)$step) ?></li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>

</section>
