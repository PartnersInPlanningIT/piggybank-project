<?php
/**
 * @var \App\Model\Entity\LessonBlock $block
 */

$comparison = json_decode((string)$block->body, true);
?>

<section class="course-block course-block-comparison">

    <?php if (!empty($block->title)): ?>
        <h3 class="course-block-title">
            <?= h($block->title) ?>
        </h3>
    <?php endif; ?>

    <?php if (is_array($comparison)): ?>

        <div class="course-comparison-grid">

            <?php if (!empty($comparison['left'])): ?>
                <div class="course-comparison-item">
                    <h4>
                        <?= h((string)($comparison['left']['title'] ?? '')) ?>
                    </h4>

                    <p>
                        <?= h((string)($comparison['left']['body'] ?? '')) ?>
                    </p>
                </div>
            <?php endif; ?>

            <?php if (!empty($comparison['right'])): ?>
                <div class="course-comparison-item">
                    <h4>
                        <?= h((string)($comparison['right']['title'] ?? '')) ?>
                    </h4>

                    <p>
                        <?= h((string)($comparison['right']['body'] ?? '')) ?>
                    </p>
                </div>
            <?php endif; ?>

        </div>

    <?php endif; ?>

</section>
