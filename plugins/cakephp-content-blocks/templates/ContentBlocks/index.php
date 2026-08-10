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

<div class="page-head">
    <div>
        <h1>Manage Content</h1>
        <p>Create, edit, and delete educational resources, and adjust global website content such as logo, footer, and terms and conditions.</p>
    </div>
</div>

<section class="panel">

    <div class="panel-header">
        <h3 class="content-blocks--list-subheading">Educational Resources</h3>
    </div>

    <div class="table-responsive">
        <table class="table admin-table mailbox-table">
            <thead>
                <tr>
                    <th>Label</th>
                    <th>Description</th>
                    <th>Last edited</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($educationalResources as $resource): ?>
                    <tr>
                        <td>
                            <div class="table-secondary-text"><?= h($resource->label) ?></div>
                        </td>
                        <td>
                            <div class="table-secondary-text"><?= h($resource->description) ?></div>
                        </td>
                        <td>
                            <div class="table-secondary-text"><?= h($resource->modified->i18nFormat(\IntlDateFormatter::SHORT, 'Australia/Melbourne')) ?></div>
                        </td>
                        <td>
                            <div class="inline-actions wrap-actions">
                                <?= $this->Html->link(__('Edit'), ['action' => 'edit', $resource->id], ['class' => 'btn btn-sm btn-info']) ?>
                                <?php if (!empty($resource->previous_value)) echo $this->Form->postLink(
                                    __('Restore'),
                                    ['action' => 'restore', $resource->id],
                                    [
                                        'class' => 'btn btn-sm btn-outline-warning',
                                        'confirm' => __("Are you sure you want to restore the previous version for this item?\nNote: You cannot undo this action!")
                                    ]
                                ) ?>
                                <?= $this->Form->postLink('Delete', ['action' => 'delete', $resource->id], [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'confirm' => 'Delete this content permanently?',
                                ]) ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?= $this->Html->link(__('Create new resource'), ['action' => 'create'], ['class' => 'btn btn-info']) ?>

</section>

<section class="panel mt-3">
    <div class="panel-header">
        <h3 class="content-blocks--list-subheading">Global Website Content</h3>
    </div>

    <div class="table-responsive">
        <table class="table admin-table mailbox-table">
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

</section>