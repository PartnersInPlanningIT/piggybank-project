<?php

/**
 * @var \App\View\AppView $this
 * @var iterable<\ContentBlocks\Model\Entity\ContentBlock> $educationalResources
 * @var iterable<\ContentBlocks\Model\Entity\ContentBlock> $globalWebsiteContent
 */

$this->assign('title', 'Manage Content');
$TEAL = '#00C0B8';

?>

<div style="max-width: 1200px; margin: 0 auto; padding: 48px 32px;">
    <h1 style="font-size: 32px; font-weight: 700; margin-bottom: 8px;">Manage Content</h1>
    <p style="color: #6B7280; margin-bottom: 40px;">Adjust global website content such as logo, footer, and terms and conditions.</p>

    <h2 style="font-size: 24px; font-weight: 600; margin-bottom: 24px;">Global Website Content</h2>

    <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; border: 1px solid #E5E7EB;">
        <thead style="background: #F9FAFB;">
            <tr>
                <th style="padding: 16px; text-align: left; font-size: 14px; color: #374151;">Label</th>
                <th style="padding: 16px; text-align: left; font-size: 14px; color: #374151;">Description</th>
                <th style="padding: 16px; text-align: left; font-size: 14px; color: #374151;">Last edited</th>
                <th style="padding: 16px; text-align: left; font-size: 14px; color: #374151;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($globalWebsiteContent as $webContent): ?>
                <tr style="border-top: 1px solid #E5E7EB;">
                    <td style="padding: 16px; color: #111827; font-weight: 500;"><?= h($webContent->label) ?></td>
                    <td style="padding: 16px; color: #6B7280;"><?= h($webContent->description) ?></td>
                    <td style="padding: 16px; color: #6B7280;"><?= h($webContent->modified->i18nFormat(\IntlDateFormatter::SHORT, 'Australia/Melbourne')) ?></td>
                    <td style="padding: 16px;">
                        <div style="display: flex; gap: 8px;">
                            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $webContent->id], ['style' => 'padding: 6px 12px; background: ' . $TEAL . '; color: white; border-radius: 4px; text-decoration: none; font-size: 13px;']) ?>
                            <?php if (!empty($webContent->previous_value)) echo $this->Form->postLink(
                                __('Restore'),
                                ['action' => 'restore', $webContent->id],
                                [
                                    'style' => 'padding: 6px 12px; border: 1px solid #F59E0B; color: #D97706; border-radius: 4px; text-decoration: none; font-size: 13px;',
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