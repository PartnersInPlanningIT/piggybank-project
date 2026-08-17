<?php
/**
 * @var \App\Model\Entity\LessonBlock $block
 */
?>

<section class="course-block course-block-comparison">

    <?php if (!empty($block->title)): ?>
        <h3 class="course-block-title">
            <?= h($block->title) ?>
        </h3>
    <?php endif; ?>

    <?php if (!empty($block->body)): ?>
        <div class="course-block-comparison-content">
            <?= strip_tags(
                $block->body,
                '<div><p><strong><span>'
            ) ?>
        </div>
    <?php endif; ?>

</section>
