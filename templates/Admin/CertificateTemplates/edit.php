<?php
$this->assign('title', 'Edit certificate template');
$this->Html->css(['certificates', 'certificate-template'], ['block' => true]);
$this->Html->script('certificate-template', ['block' => true, 'defer' => true]);
?>
<div class="certificate-template-editor">
    <?= $this->Html->link('← Manage content', '/admin/manage-content') ?>
    <header class="certificate-template-heading">
        <p class="achievement-eyebrow">Manage content</p>
        <h1>Certificate template</h1>
        <p>Update the branding and approved wording for certificate pages and downloaded PDFs.</p>
        <p class="text-muted">Changes apply whenever an existing or new certificate is viewed or downloaded.
            Previously downloaded files keep their original wording.</p>
    </header>
    <div class="certificate-template-grid">
        <section class="certificate-template-form" aria-labelledby="wording-title">
            <h2 id="wording-title">Branding &amp; wording</h2>
            <p>All fields use plain text. Learner names, courses, completion dates and certificate numbers
                are filled in automatically.</p>
            <?= $this->Form->create(null) ?>
            <?php foreach ($fields as $key => $field) : ?>
                <div class="certificate-template-field">
                    <?= $this->Form->control('template.' . $key, [
                        'type' => $key === 'completion_text' || $key === 'footer' ? 'textarea' : 'text',
                        'label' => $field['label'], 'value' => $template[$key],
                        'maxlength' => $field['max'], 'required' => true,
                        'class' => 'form-control', 'data-template-field' => $key,
                        'aria-invalid' => isset($errors[$key]) ? 'true' : 'false',
                        'aria-describedby' => 'template-help-' . $key,
                        'rows' => 2,
                    ]) ?>
                    <small id="template-help-<?= h($key) ?>"
                        class="<?= isset($errors[$key]) ? 'text-danger' : 'text-muted' ?>">
                        <?= h($errors[$key] ?? ('Up to ' . $field['max'] . ' characters.')) ?>
                    </small>
                </div>
            <?php endforeach; ?>
            <div class="certificate-template-actions">
                <?= $this->Form->button('Save template', ['class' => 'btn btn-primary']) ?>
                <?= $this->Html->link('Cancel', '/admin/manage-content', ['class' => 'btn btn-outline-secondary']) ?>
            </div>
            <?= $this->Form->end() ?>
        </section>
        <section class="certificate-template-preview" aria-labelledby="preview-title">
            <h2 id="preview-title">Certificate preview</h2>
            <p class="text-muted">Example details only. Changes are applied when you select Save template.</p>
            <?= $this->element('certificate', [
                'template' => $template,
                'learnerName' => 'Margaret Wilson', 'courseTitle' => 'Money Basics',
                'completedAt' => new DateTimeImmutable('2026-09-28'),
                'certificateCode' => 'PBP-SAMPLE-0001',
            ]) ?>
        </section>
    </div>
</div>
