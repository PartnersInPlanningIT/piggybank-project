<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\ContentBlocks\Model\Entity\ContentBlock> $educationalResources
 * @var iterable<\ContentBlocks\Model\Entity\ContentBlock> $globalWebsiteContent
 */
$this->assign('title', 'Manage Content');
?>

<div class="container-lg section-padding">
    <h1 class="admin-header">Manage Content</h1>
    <p class="text-muted admin-subtitle">Adjust global website content such as logo, footer, and terms and conditions.</p>

    <h2 class="admin-header admin-header-sm">Global Website Content</h2>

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
            <?php foreach ($globalWebsiteContent as $webContent): ?>
                <tr>
                    <td class="text-strong"><?= h($webContent->label) ?></td>
                    <td><?= h($webContent->description) ?></td>
                    <td><?= h($webContent->modified->i18nFormat(\IntlDateFormatter::SHORT, 'Australia/Melbourne')) ?></td>
                    <td>
                        <div class="action-buttons">
                            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $webContent->id], ['class' => 'btn btn-primary btn-sm']) ?>
                            <?php if (!empty($webContent->previous_value)) echo $this->Form->postLink(
                                __('Restore'),
                                ['action' => 'restore', $webContent->id],
                                [
                                    'class' => 'btn btn-sm btn-warning-outline',
                                    'confirm' => __("Are you sure you want to revert to the previous version?")
                                ]
                            ) ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- TODO: Fix styling of table (not enough padding, table border has disappeared - same for Edit page) -->