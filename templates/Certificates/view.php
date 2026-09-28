<?php
$this->assign('title', __('Certificate of completion'));
$this->Html->css('certificates', ['block' => true]);
$this->Html->script('certificates', ['block' => true, 'defer' => true]);
$enrolment = $certificate->enrolment;
$learner = $enrolment->user;
$completedAt = $enrolment->completed_at ?? $certificate->issued_at;
?>
<div class="achievement-page">
    <div class="achievement-toolbar">
        <?= $this->Html->link(__('← My certificates'), ['action' => 'index']) ?>
        <div class="certificate-toolbar-actions">
            <button type="button" class="achievement-button is-secondary" data-print-certificate>Print</button>
            <?= $this->Html->link(__('Download PDF'), ['action' => 'download', $certificate->id], [
                'class' => 'achievement-button',
            ]) ?>
        </div>
    </div>
    <?= $this->element('certificate', [
        'template' => $template,
        'learnerName' => trim($learner->first_name . ' ' . $learner->last_name),
        'courseTitle' => $enrolment->course->title,
        'completedAt' => $completedAt,
        'certificateCode' => $certificate->certificate_code,
    ]) ?>
</div>
