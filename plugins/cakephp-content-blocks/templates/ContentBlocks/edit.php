<?php

/**
 * @var \App\View\AppView $this
 * @var \ContentBlocks\Model\Entity\ContentBlock $contentBlock
 */

$this->assign('title', 'Edit Content');

// $this->setLayout('portal');
// $this->set('portalRole', 'admin');
// $this->set('activeNav', 'manageContent');

echo $this->Html->script('ContentBlocks.ckeditor/ckeditor');

echo $this->Html->css('ContentBlocks.content-blocks');
?>

<style>
    .ck-editor__editable_inline {
        min-height: 25rem;
        /* CKEditor field minimal height */
    }
</style>

<div class="page-head page-head-split">
    <div>
        <div class="crumb-row">
            <span class="crumb-light"><?= $this->Html->link('Manage Content', '/admin/manageContent') ?></span>
            <span>/</span>
            <span class="crumb-strong">Edit</span>
        </div>
        <h1>Editing '<?= $contentBlock->label ?>'</h1>
        <p>Edit an existing piece of content.</p>
        <?php if (!empty($contentBlock->description)): ?> <br>
            <p>Description: <?= $contentBlock->description ?></p>
        <?php endif; ?>
    </div>
    <div class="page-head-actions">
        <?= $this->Html->link('Back to list', '/admin/manageContent', ['class' => 'btn btn-outline-secondary', 'confirm' => __("Are you sure you want to go back to the list? \nYour changes will not be saved.")]) ?>
        <!-- TODO: add similar confirmation to go back when any data could be lost e.g. account creation / editing -->
    </div>
</div>

<section class="panel">
    <?= $this->Form->create($contentBlock, ['type' => 'file']) ?>

    <?php

    echo $this->Form->control('label', [
        'type' => 'text',
        'label' => 'Label for resource (internal use only): ',
        'id' => 'content-label-input',
        'class' => 'form-control'
    ]);

    echo $this->Form->control('description', [
        'type' => 'text',
        'label' => 'Description for resource (internal use only): ',
        'id' => 'content-description-input',
        'class' => 'form-control'
    ]);

    ?>
    <?php
    if ($contentBlock->type === 'text') {
        echo $this->Form->control('value', [
            'type' => 'text',
            'value' => html_entity_decode($contentBlock->value),
            'label' => 'Text to display:',
            'class' => 'form-control'
        ]);
    } else if ($contentBlock->type === 'html') {
        echo $this->Form->control('value', [
            'type' => 'textarea',
            'label' => 'Content to display:',
            'id' => 'content-value-input'
        ]);

    ?>
        <!-- Load CKEditor. -->
        <script>
            /*
                    Create our CKEditor instance in a DOMContentLoaded event callback, to ensure
                    the library is available when we call `create()`.
                    Fixes https://github.com/ugie-cake/cakephp-content-blocks/issues/4.
                    */
            document.addEventListener("DOMContentLoaded", (event) => {
                CKSource.Editor.create(
                    document.getElementById('content-value-input'), {
                        toolbar: [
                            "heading", "|",
                            "bold", "italic", "underline", "|",
                            "bulletedList", "numberedList", "|",
                            "alignment", "blockQuote", "|",
                            "indent", "outdent", "|",
                            "link", "|",
                            "insertTable", "imageInsert", "horizontalLine", "|",
                            "removeFormat", "|",
                            "sourceEditing", "|",
                            "undo", "redo",
                        ],
                        simpleUpload: {
                            uploadUrl: <?= json_encode($this->Url->build(['action' => 'upload'])) ?>,
                            headers: {
                                'X-CSRF-TOKEN': <?= json_encode($this->request->getAttribute('csrfToken')) ?>,
                            }
                        }
                    }
                ).then(editor => {
                    console.log(Array.from(editor.ui.componentFactory.names()));
                });
            });
        </script>
    <?php
    } else if ($contentBlock->type === 'image') {

        if ($contentBlock->value) {
            echo $this->Html->image($contentBlock->value, ['class' => 'content-blocks--image-preview']);
        }

        echo $this->Form->control('value', [
            'type' => 'file',
            'accept' => 'image/*',
            'label' => false,
        ]);
    }

    ?>
    <div class="toolbar-actions mt-4">
        <?= $this->Html->link('Back', '/admin/manageContent/', ['class' => 'btn btn-outline-secondary']) ?>
        <!-- [<opening tag commented out]?= $this->Form->button(__('Save as draft [?] [do we want to have drafts?]'), ['type' => 'button']) ?> -->
        <?= $this->Form->button('Save changes', ['class' => 'btn btn-info']) ?>
    </div>
    <?= $this->Form->end() ?>
</section>