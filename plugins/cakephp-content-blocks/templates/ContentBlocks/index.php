<?php

/**
 * @var \App\View\AppView $this
 * @var iterable<\ContentBlocks\Model\Entity\ContentBlock> $educationalResources
 * @var iterable<\ContentBlocks\Model\Entity\ContentBlock> $globalWebsiteContent

 */

$this->assign('title', 'Manage Content');

// $this->setLayout('portal');
// $this->set('portalRole', 'admin');
// $this->set('activeNav', 'manageContent');

?>

<div class="page-section">
    <h1>Manage Content</h1>
    <p>Adjust global website content such as logo, footer, and terms and conditions.</p>

    <h2>Global Website Content</h2>

    <table class="table">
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
                    <td>
                        <div class="table-secondary-text"><?= h($webContent->label) ?></div>
                    </td>
                    <td>
                        <div class="table-secondary-text"><?= h($webContent->description) ?></div>
                    </td>
                    <td>
                        <div class="table-secondary-text"><?= h($webContent->modified->i18nFormat(\IntlDateFormatter::SHORT, 'Australia/Melbourne')) ?></div>
                    </td>
                    <td>
                        <div class="inline-actions wrap-actions">
                            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $webContent->id], ['class' => 'btn btn-sm btn-info']) ?>
                            <?php if (!empty($webContent->previous_value)) echo $this->Form->postLink(
                                __('Restore'),
                                ['action' => 'restore', $webContent->id],
                                [
                                    'class' => 'btn btn-sm btn-outline-warning',
                                    'confirm' => __("Are you sure you want to revert to the previous version for this item?\nNote: You cannot undo this action!")
                                ]
                            ) ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>