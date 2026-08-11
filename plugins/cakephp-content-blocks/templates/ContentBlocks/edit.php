<?php

/**
 * @var \App\View\AppView $this
 * @var \ContentBlocks\Model\Entity\ContentBlock $contentBlock
 */

$this->assign('title', 'Edit Content');
$TEAL = '#00C0B8';

echo $this->Html->script('ContentBlocks.ckeditor/ckeditor');
echo $this->Html->css('ContentBlocks.content-blocks');
?>

<div style="max-width: 900px; margin: 48px auto; padding: 0 32px;">
    <h2 style="font-size: 28px; font-weight: 700; margin-bottom: 8px;">Editing '<?= h($contentBlock->label) ?>'</h2>
    <?php if (!empty($contentBlock->description)): ?>
        <p style="color: #6B7280; margin-bottom: 32px;"><?= h($contentBlock->description) ?></p>
    <?php endif; ?>

    <div style="background: white; padding: 32px; border-radius: 12px; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <?= $this->Form->create($contentBlock, ['type' => 'file']) ?>

        <?php
        echo $this->Form->control('label', [
            'type' => 'textarea',
            'label' => 'Label:',
            'class' => 'form-control',
            'rows' => '1',
            'style' => 'width: 100%; padding: 12px; margin: 8px 0 20px; border: 1px solid #D1D5DB; border-radius: 6px;'
        ]);

        echo $this->Form->control('description', [
            'type' => 'textarea',
            'label' => 'Description:',
            'class' => 'form-control',
            'rows' => '1',
            'style' => 'width: 100%; padding: 12px; margin: 8px 0 20px; border: 1px solid #D1D5DB; border-radius: 6px;'
        ]);
        ?>
        <?php
        if ($contentBlock->type === 'text') {
            echo $this->Form->control('value', [
                'type' => 'textarea',
                'value' => html_entity_decode($contentBlock->value),
                'label' => 'Content:',
                'class' => 'form-control',
                'rows' => '3',
                'style' => 'width: 100%; padding: 12px; margin: 8px 0 20px; border: 1px solid #D1D5DB; border-radius: 6px;'
            ]);
        } else if ($contentBlock->type === 'html') {
            echo $this->Form->control('value', [
                'type' => 'textarea',
                'label' => 'Content:',
                'id' => 'content-value-input',
                'style' => 'margin: 8px 0 20px;'
            ]);
        ?>
            <!-- Load CKEditor. -->
            <script>
                document.addEventListener("DOMContentLoaded", (event) => {
                    CKSource.Editor.create(
                        document.getElementById('content-value-input'), {
                            toolbar: ["heading", "|", "bold", "italic", "underline", "|", "bulletedList", "numberedList", "|", "alignment", "blockQuote", "|", "link", "|", "insertTable", "imageInsert", "horizontalLine", "|", "sourceEditing", "|", "undo", "redo"],
                            simpleUpload: {
                                uploadUrl: <?= json_encode($this->Url->build(['action' => 'upload'])) ?>,
                                headers: {'X-CSRF-TOKEN': <?= json_encode($this->request->getAttribute('csrfToken')) ?>}
                            }
                        }
                    );
                });
            </script>
        <?php
        } else if ($contentBlock->type === 'image') {
            if ($contentBlock->value) {
                echo $this->Html->image($contentBlock->value, ['style' => 'max-width: 200px; display: block; margin-bottom: 16px; border: 1px solid #E5E7EB; border-radius: 4px;']);
            }
            echo $this->Form->control('value', ['type' => 'file', 'accept' => 'image/*', 'label' => 'Upload New Image:', 'style' => 'margin: 8px 0 20px;']);
        }
        ?>
        <div style="margin-top: 32px; display: flex; gap: 12px;">
            <?= $this->Html->link('Back', '/admin/manage-content/', ['style' => 'padding: 10px 20px; background: #E5E7EB; color: #374151; border-radius: 6px; text-decoration: none; font-weight: 500;']) ?>
            <?= $this->Form->button('Save changes', ['style' => 'padding: 10px 20px; background: ' . $TEAL . '; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;']) ?>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>
