<?php

/**
 * @var \App\View\AppView $this
 * @var iterable<\ContentBlocks\Model\Entity\ContentBlock> $educationalResources
 * @var iterable<\ContentBlocks\Model\Entity\ContentBlock> $emailContent
 * @var iterable<\ContentBlocks\Model\Entity\ContentBlock> $globalWebsiteContent
 * @var \ContentBlocks\Model\Entity\ContentBlock|null $certificateTemplate
 */
$this->assign('title', 'Manage Content');

$contentSections = [
    [
        'title' => 'Certificate Template',
        'description' => 'Shared wording used on course completion certificates and PDF downloads.',
        'items' => [$certificateTemplate],
        'editUrl' => '/admin/manage-content/certificate-template',
    ],
    [
        'title' => 'Email Content',
        'description' => 'Reusable content that is added to emails sent by the application.',
        'items' => $emailContent,
    ],
    [
        'title' => 'Global Website Content',
        'description' => 'Shared content displayed across the public website.',
        'items' => $globalWebsiteContent,
    ],
];
?>

<header class="admin-page-heading">
    <div class="admin-page-heading-copy">
        <span class="admin-page-eyebrow">
            <i class="fa-solid fa-book-open" aria-hidden="true"></i>
            Content management
        </span>

        <h1 class="admin-page-title">
            Manage content
        </h1>

        <p class="admin-page-description">
            Adjust certificate wording, reusable email content and global website content from one place.
        </p>
    </div>
</header>


<?php foreach ($contentSections as $section) : ?>
    <section class="admin-panel" style="margin-bottom: 2rem;">

        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title">
                    <?= h($section['title']) ?>
                </h2>

                <p class="admin-panel-description">
                    <?= h($section['description']) ?>
                </p>
            </div>
        </div>

        <div class="admin-table-scroll">
            <table class="admin-data-table course-management-table">
                <thead>
                    <tr>
                        <th style="width: 20%;">Label</th>
                        <th style="width: 50%;">Description</th>
                        <th style="width: 20%;">Last edited</th>
                        <th style="width: 10%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $hasContent = false; ?>
                    <?php foreach ($section['items'] as $contentBlock) : ?>
                        <?php $hasContent = true; ?>
                        <tr>
                            <td class="text-strong"><?= h($contentBlock?->label ?? 'Course completion certificate') ?></td>
                            <td><?= h(isset($section['editUrl'])
                                    ? 'Organisation name and approved wording displayed on certificates and PDF downloads.'
                                    : $contentBlock->description) ?></td>
                            <td>
                                <?= h($contentBlock?->modified?->i18nFormat(
                                    'dd/MM/yyyy HH:mm',
                                    'Australia/Melbourne',
                                ) ?? 'Not edited yet') ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <?= $this->Html->link(
                                        __('Edit'),
                                        $section['editUrl'] ?? ['action' => 'edit', $contentBlock->id],
                                        ['class' => 'btn btn-primary btn-sm'],
                                    ) ?>
                                    <?php if (!isset($section['editUrl']) && !empty($contentBlock->previous_value)) : ?>
                                        <?= $this->Form->postLink(
                                            __('Restore'),
                                            ['action' => 'restore', $contentBlock->id],
                                            [
                                                'class' => 'btn btn-sm btn-warning-outline',
                                                'confirm' => __(
                                                    'Are you sure you want to revert to the previous version?',
                                                ),
                                            ],
                                        ) ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$hasContent) : ?>
                        <tr>
                            <td colspan="4" class="text-muted">No content is configured for this section.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endforeach; ?>

<!-- TODO: Fix styling of table (not enough padding, table border has disappeared - same for Edit page) -->