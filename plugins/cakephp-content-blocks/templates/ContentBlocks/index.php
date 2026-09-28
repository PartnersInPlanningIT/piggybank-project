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

<div class="container-lg section-padding">
    <h1 class="admin-header">Manage Content</h1>
    <p class="text-muted admin-subtitle">
        Adjust certificate wording, reusable email content and global website content from one place.
    </p>

    <?php foreach ($contentSections as $section) : ?>
        <section class="content-management-section">
            <h2 class="admin-header admin-header-sm"><?= h($section['title']) ?></h2>
            <p class="text-muted"><?= h($section['description']) ?></p>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Label</th>
                        <th>Description</th>
                        <th>Last edited</th>
                        <th>Actions</th>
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
        </section>
    <?php endforeach; ?>
</div>

<!-- TODO: Fix styling of table (not enough padding, table border has disappeared - same for Edit page) -->
