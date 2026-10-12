<?php
/**
 * Sample learner-facing lesson-block previews.
 *
 * @var \App\View\AppView $this
 * @var string $selectedType
 */

$previewBlocks = [
    'text' => (object)[
        'title' => 'Build an emergency fund',
        'body' => 'Set aside a small amount regularly for unexpected expenses.',
    ],
    'key_concept' => (object)[
        'title' => 'Pay yourself first',
        'body' => 'Move part of your income into savings before spending on non-essential items.',
    ],
    'list' => (object)[
        'title' => 'Simple saving habits',
        'body' => json_encode([
            'Choose a realistic amount to save.',
            'Set up an automatic transfer.',
            'Review your progress regularly.',
        ]),
    ],
    'steps' => (object)[
        'title' => 'Create a saving goal',
        'body' => json_encode([
            'Choose what you are saving for.',
            'Set a target amount and date.',
            'Decide how much to save regularly.',
        ]),
    ],
    'comparison' => (object)[
        'title' => 'Needs and wants',
        'body' => json_encode([
            'left' => [
                'title' => 'Needs',
                'body' => 'Essential expenses such as housing, food and utilities.',
            ],
            'right' => [
                'title' => 'Wants',
                'body' => 'Optional spending such as entertainment and dining out.',
            ],
        ]),
    ],
    'example' => (object)[
        'title' => 'Small amounts add up',
        'body' => 'Saving $20 each week can build more than $1,000 over a year.',
    ],
    'callout' => (object)[
        'title' => 'Remember',
        'body' => 'Start with an amount you can maintain and increase it when you are ready.',
    ],
    'table' => (object)[
        'title' => 'Example saving targets',
        'body' => json_encode([
            'headers' => ['Goal', 'Target', 'Timeframe'],
            'rows' => [
                ['Emergency fund', '$3,000', '12 months'],
                ['Holiday', '$1,200', '6 months'],
            ],
        ]),
    ],
];
?>

<section class="course-block-preview" aria-labelledby="course-block-preview-title">
    <div class="course-block-preview-heading">
        <div>
            <h3 id="course-block-preview-title">Example appearance</h3>
            <p>This sample shows how the selected block type appears to learners.</p>
        </div>
        <span>Sample only</span>
    </div>

    <div class="course-block-preview-stage">
        <?php foreach ($previewBlocks as $type => $previewBlock) : ?>
            <div
                data-block-preview="<?= h($type) ?>"
                <?= $type === $selectedType ? '' : 'hidden' ?>
            >
                <?= $this->element('course_blocks/' . $type, [
                    'block' => $previewBlock,
                ]) ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
