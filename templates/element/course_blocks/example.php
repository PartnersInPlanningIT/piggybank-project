<?php
/**
 * @var \App\Model\Entity\LessonBlock $block
 */
?>

<section class="course-block course-block-example">

    <div class="course-block-label">
        Real-life example
    </div>

    <?php if (!empty($block->title)): ?>
        <h3 class="course-block-title">
            <?= h($block->title) ?>
        </h3>
    <?php endif; ?>

    <?php if (!empty($block->body)): ?>
        <p class="course-block-body">
            <?= h(strip_tags($block->body)) ?>
        </p>
    <?php endif; ?>

</section>
