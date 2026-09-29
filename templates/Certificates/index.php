<?php
$this->assign('title', __('My certificates'));
$this->Html->css('certificates', ['block' => true]);
?>
<div class="achievement-page certificates-index">
    <header class="dashboard-section-heading">
        <div>
            <p class="dashboard-eyebrow">Your achievements</p>
            <h1>My certificates</h1>
            <p>Celebrate your progress. View, download and keep the certificates you have earned.</p>
        </div>
        <span class="dashboard-section-count"><?= $this->Paginator->counter('{{count}} earned') ?></span>
    </header>
    <?php if (count($certificates)) : ?>
        <div class="certificate-list">
            <?php foreach ($certificates as $certificate) : ?>
                <?php $completedAt = $certificate->enrolment->completed_at ?? $certificate->issued_at; ?>
                <article class="certificate-list-card">
                    <span class="certificate-list-icon" aria-hidden="true">✓</span>
                    <div class="certificate-list-copy">
                        <p class="achievement-eyebrow">Course completed</p>
                        <h2>
                            <?= $this->Html->link(
                                $certificate->enrolment->course->title,
                                ['action' => 'view', $certificate->id],
                            ) ?>
                        </h2>
                        <p>Completed on <time datetime="<?= h($completedAt->format('Y-m-d')) ?>">
                            <?= h($completedAt->format('j F Y')) ?>
                        </time></p>
                        <p class="certificate-list-code"><?= h($certificate->certificate_code) ?></p>
                    </div>
                    <div class="certificate-list-actions">
                        <?= $this->Html->link(__('View certificate'), ['action' => 'view', $certificate->id], [
                            'class' => 'achievement-button is-secondary',
                            'aria-label' => 'View certificate for ' . $certificate->enrolment->course->title,
                        ]) ?>
                        <?= $this->Html->link(__('Download PDF'), ['action' => 'download', $certificate->id], [
                            'class' => 'achievement-button',
                            'aria-label' => 'Download PDF for ' . $certificate->enrolment->course->title,
                        ]) ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php if ($this->Paginator->total() > 1) : ?>
            <nav aria-label="Certificate pages"><ul class="certificate-pagination">
                <?= $this->Paginator->prev('← Previous') ?>
                <?= $this->Paginator->numbers() ?>
                <?= $this->Paginator->next('Next →') ?>
            </ul></nav>
        <?php endif; ?>
    <?php else : ?>
        <section class="completion-card">
            <span class="achievement-seal" aria-hidden="true">✓</span>
            <h2>Your first certificate is waiting</h2>
            <p>Complete all lessons and pass a course’s final quiz to earn your certificate.</p>
            <?= $this->Html->link(__('Go to my courses'), ['controller' => 'MyCourses', 'action' => 'index'], [
                'class' => 'achievement-button',
            ]) ?>
        </section>
    <?php endif; ?>
</div>
