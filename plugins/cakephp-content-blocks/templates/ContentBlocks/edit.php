<?php
/**
 * @var \App\View\AppView $this
 * @var \ContentBlocks\Model\Entity\ContentBlock $contentBlock
 */
$this->assign('title', 'Edit Content');

echo $this->Html->script('ContentBlocks.ckeditor/ckeditor');
echo $this->Html->css('ContentBlocks.content-blocks');
?>

<div class="container admin-edit-container">
    <h2 class="admin-header admin-header-md">Editing '<?= h($contentBlock->label) ?>'</h2>
    <?php if (!empty($contentBlock->description)): ?>
        <p class="text-muted admin-subtitle-edit"><?= h($contentBlock->description) ?></p>
    <?php endif; ?>

    <div class="form-panel">
        <?= $this->Form->create($contentBlock, ['type' => 'file']) ?>

        <?php
        echo $this->Form->control('label', [
            'type' => 'textarea',
            'label' => 'Label:',
            'class' => 'form-control',
            'rows' => '1',
        ]);

        echo $this->Form->control('description', [
            'type' => 'textarea',
            'label' => 'Description:',
            'class' => 'form-control',
            'rows' => '1',
        ]);
        ?>
        <?php
        if ($contentBlock->type === 'text') {
            $textFieldOptions = [
                'type' => $contentBlock->slug === 'footer-email-address' ? 'email' : 'textarea',
                'value' => html_entity_decode($contentBlock->value),
                'label' => 'Content:',
                'class' => 'form-control',
            ];

            if ($contentBlock->slug !== 'footer-email-address') {
                $textFieldOptions['rows'] = '3';
            }

            echo $this->Form->control('value', $textFieldOptions);
        } else if ($contentBlock->type === 'html') {
            echo $this->Form->control('value', [
                'type' => 'textarea',
                'label' => 'Content:',
                'id' => 'content-value-input',
                'class' => 'form-input-spacing'
            ]);
        ?>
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
                echo $this->Html->image($contentBlock->value, ['class' => 'image-preview']);
            }
            echo $this->Form->control('value', [
                'type' => 'file',
                'accept' => 'image/png,image/jpeg,.png,.jpg,.jpeg',
                'label' => 'Upload New Image:',
                'class' => 'form-input-spacing',
                'help' => 'PNG and JPEG images only, up to 2 MB.',
            ]);
        }
        ?>
        <div class="form-actions">
            <?= $this->Html->link('Back', '/admin/manage-content/', ['class' => 'btn btn-cancel']) ?>
            <?= $this->Form->button('Save changes', ['class' => 'btn btn-primary']) ?>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>
