<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Enquiry $enquiry
 * @var array<string, string> $statusOptions
 * @var string|null $senderEmail
 * @var string $replySubject
 * @var array{id: int|null, html: string, text: string} $emailSignature
 */

$this->assign('title', 'Enquiry #' . (string)$enquiry->id);
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'enquiries');

$statusOptions = $statusOptions ?? [];
$status = (string)($enquiry->status ?? 'new');
$statusKey = preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($status))) ?: 'unknown';
$statusLabel = (string)($statusOptions[$status] ?? ucwords(str_replace('_', ' ', $status)));
$configuredSenderEmail = trim((string)($senderEmail ?? ''));
$replySubject = (string)($replySubject ?? 'Re: ' . (string)$enquiry->subject);
$emailSignature = $emailSignature ?? ['id' => null, 'html' => '', 'text' => ''];
$emailSignatureId = isset($emailSignature['id']) ? (int)$emailSignature['id'] : null;
$emailSignatureHtml = trim((string)($emailSignature['html'] ?? ''));

$formatDate = static function (mixed $value): string {
    if ($value === null || $value === '') {
        return 'Not available';
    }
    if ($value instanceof DateTimeInterface) {
        return $value->format('d M Y, H:i');
    }

    try {
        return (new DateTimeImmutable((string)$value))->format('d M Y, H:i');
    } catch (Throwable) {
        return (string)$value;
    }
};

$assignedAdmin = $enquiry->assigned_admin ?? null;
$assignedName = $assignedAdmin?->full_name ?? '';
if ($assignedName === '' && $assignedAdmin !== null) {
    $assignedName = trim(
        (string)($assignedAdmin->first_name ?? '') . ' ' .
        (string)($assignedAdmin->last_name ?? ''),
    );
}

$confirmationSentAt = $enquiry->confirmation_sent_at ?? null;
$confirmationStatus = strtolower(trim((string)($enquiry->confirmation_status ?? '')));
$confirmationFlag = $enquiry->confirmation_sent
    ?? $enquiry->confirmation_email_sent
    ?? $enquiry->email_sent
    ?? false;
$confirmationSent = $confirmationSentAt !== null
    || (bool)$confirmationFlag
    || in_array($confirmationStatus, ['sent', 'delivered'], true);

$replyMessage = trim((string)($enquiry->reply_message ?? ''));
$lastReplySubject = trim((string)($enquiry->reply_subject ?? ''));
$replyFromEmail = trim((string)($enquiry->reply_from_email ?? ''));
$repliedAt = $enquiry->replied_at ?? null;
$hasPreviousReply = $replyMessage !== ''
    || $lastReplySubject !== ''
    || $replyFromEmail !== ''
    || $repliedAt !== null;
?>

<?= $this->Html->link(
    '<i class="fa-solid fa-arrow-left" aria-hidden="true"></i><span>Back to enquiries</span>',
    '/admin/enquiries',
    [
        'class' => 'enquiry-back-link',
        'escape' => false,
    ],
) ?>

<header class="admin-page-heading enquiry-detail-heading">
    <div class="admin-page-heading-copy">
        <span class="admin-page-eyebrow">
            <i class="fa-solid fa-envelope-open-text" aria-hidden="true"></i>
            Enquiry #<?= h((string)$enquiry->id) ?>
        </span>
        <h1 class="admin-page-title"><?= h((string)$enquiry->subject) ?></h1>
        <p class="admin-page-description">
            Submitted by <?= h((string)$enquiry->full_name) ?> on
            <time datetime="<?= h((string)($enquiry->created ?? '')) ?>">
                <?= h($formatDate($enquiry->created ?? null)) ?>
            </time>.
        </p>
    </div>
    <span class="admin-status is-<?= h($statusKey) ?> enquiry-heading-status">
        <?= h($statusLabel) ?>
    </span>
</header>

<div class="enquiry-detail-grid">
    <section class="admin-panel" aria-labelledby="original-enquiry-title">
        <header class="admin-panel-header">
            <div>
                <h2 id="original-enquiry-title" class="admin-panel-title">Original enquiry</h2>
                <p class="admin-panel-description">The message exactly as submitted through Contact Us.</p>
            </div>
        </header>
        <div class="admin-panel-body">
            <div class="enquiry-message">
                <?= nl2br(h((string)$enquiry->message)) ?>
            </div>
        </div>
    </section>

    <aside class="admin-panel" aria-labelledby="enquiry-details-title">
        <header class="admin-panel-header">
            <div>
                <h2 id="enquiry-details-title" class="admin-panel-title">Details</h2>
                <p class="admin-panel-description">Sender and handling information.</p>
            </div>
        </header>
        <div class="admin-panel-body">
            <dl class="enquiry-meta-list">
                <div>
                    <dt>Sender</dt>
                    <dd><?= h((string)$enquiry->full_name) ?></dd>
                </div>
                <div>
                    <dt>Email</dt>
                    <dd>
                        <a href="mailto:<?= h((string)$enquiry->email) ?>"><?= h((string)$enquiry->email) ?></a>
                    </dd>
                </div>
                <div>
                    <dt>Confirmation</dt>
                    <dd>
                        <span class="enquiry-confirmation <?= $confirmationSent ? 'is-sent' : 'is-pending' ?>">
                            <i
                                class="fa-solid <?= $confirmationSent ? 'fa-circle-check' : 'fa-clock' ?>"
                                aria-hidden="true"
                            ></i>
                            <?= $confirmationSent ? 'Sent' : 'Pending' ?>
                        </span>
                        <?php if ($confirmationSentAt !== null) : ?>
                            <span class="admin-table-secondary"><?= h($formatDate($confirmationSentAt)) ?></span>
                        <?php endif; ?>
                    </dd>
                </div>
                <div>
                    <dt>Assigned administrator</dt>
                    <dd><?= h($assignedName !== '' ? $assignedName : 'Unassigned') ?></dd>
                </div>
                <div>
                    <dt>Last updated</dt>
                    <dd><?= h($formatDate($enquiry->modified ?? null)) ?></dd>
                </div>
                <?php if (($enquiry->resolved_at ?? null) !== null) : ?>
                    <div>
                        <dt>Resolved</dt>
                        <dd><?= h($formatDate($enquiry->resolved_at)) ?></dd>
                    </div>
                <?php endif; ?>
            </dl>
        </div>
    </aside>
</div>

<section class="admin-panel enquiry-section" aria-labelledby="last-reply-title">
    <header class="admin-panel-header">
        <div>
            <h2 id="last-reply-title" class="admin-panel-title">Last reply</h2>
            <p class="admin-panel-description">The most recent response sent from this dashboard.</p>
        </div>
        <?php if ($repliedAt !== null) : ?>
            <time class="enquiry-reply-time" datetime="<?= h((string)$repliedAt) ?>">
                <?= h($formatDate($repliedAt)) ?>
            </time>
        <?php endif; ?>
    </header>

    <?php if (!$hasPreviousReply) : ?>
        <div class="admin-empty-state enquiry-empty-state-compact">
            <i class="fa-solid fa-reply" aria-hidden="true"></i>
            <strong>No reply has been sent yet</strong>
            <p>Use the quick reply form below to respond to the sender.</p>
        </div>
    <?php else : ?>
        <div class="admin-panel-body">
            <?php if ($lastReplySubject !== '') : ?>
                <p class="enquiry-reply-subject">
                    <span>Subject</span>
                    <strong><?= h($lastReplySubject) ?></strong>
                </p>
            <?php endif; ?>
            <?php if ($replyMessage !== '') : ?>
                <div class="enquiry-message enquiry-reply-message">
                    <?= nl2br(h($replyMessage)) ?>
                </div>
            <?php endif; ?>
            <?php if ($replyFromEmail !== '') : ?>
                <p class="enquiry-reply-from">
                    Sent from <strong><?= h($replyFromEmail) ?></strong>
                </p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<div class="enquiry-management-grid enquiry-section">
    <section class="admin-panel" aria-labelledby="status-management-title">
        <header class="admin-panel-header">
            <div>
                <h2 id="status-management-title" class="admin-panel-title">Update status</h2>
                <p class="admin-panel-description">Keep the enquiry queue current for other administrators.</p>
            </div>
        </header>
        <div class="admin-panel-body">
            <?= $this->Form->create(null, [
                'type' => 'post',
                'url' => [
                    'prefix' => 'Admin',
                    'controller' => 'Enquiries',
                    'action' => 'updateStatus',
                    $enquiry->id,
                ],
                'class' => 'enquiry-status-form',
            ]) ?>
                <div class="enquiry-form-field">
                    <label for="enquiry-status">Status</label>
                    <?= $this->Form->select('status', $statusOptions, [
                        'id' => 'enquiry-status',
                        'class' => 'form-select',
                        'value' => $status,
                        'empty' => false,
                    ]) ?>
                </div>
                <div class="enquiry-form-actions">
                    <?= $this->Form->button(
                        '<i class="fa-solid fa-floppy-disk" aria-hidden="true"></i><span>Save status</span>',
                        [
                            'type' => 'submit',
                            'class' => 'btn btn-secondary btn-sm',
                            'escapeTitle' => false,
                        ],
                    ) ?>
                </div>
            <?= $this->Form->end() ?>
        </div>
    </section>

    <section id="reply" class="admin-panel enquiry-reply-panel" aria-labelledby="quick-reply-title" tabindex="-1">
        <header class="admin-panel-header">
            <div>
                <h2 id="quick-reply-title" class="admin-panel-title">Quick reply</h2>
                <p class="admin-panel-description">
                    Write the email message; the managed signature is appended automatically.
                </p>
            </div>
        </header>
        <div class="admin-panel-body">
            <div class="enquiry-from-address<?= $configuredSenderEmail === '' ? ' is-warning' : '' ?>">
                <span>From</span>
                <?php if ($configuredSenderEmail !== '') : ?>
                    <strong><?= h($configuredSenderEmail) ?></strong>
                <?php else : ?>
                    <strong>Not configured</strong>
                    <span>Set <code>EnquiryMail.from</code> in the application configuration.</span>
                <?php endif; ?>
            </div>

            <?= $this->Form->create(null, [
                'type' => 'post',
                'url' => [
                    'prefix' => 'Admin',
                    'controller' => 'Enquiries',
                    'action' => 'reply',
                    $enquiry->id,
                ],
                'class' => 'enquiry-reply-form',
            ]) ?>
                <div class="enquiry-form-field">
                    <?= $this->Form->control('reply_subject', [
                        'type' => 'text',
                        'id' => 'reply-subject',
                        'class' => 'form-control',
                        'label' => 'Subject',
                        'value' => $replySubject,
                        'maxlength' => 255,
                        'required' => true,
                    ]) ?>
                </div>
                <div class="enquiry-form-field">
                    <?= $this->Form->control('reply_message', [
                        'type' => 'textarea',
                        'id' => 'reply-message',
                        'class' => 'form-control',
                        'label' => 'Email message',
                        'rows' => 8,
                        'maxlength' => 10000,
                        'required' => true,
                        'placeholder' => 'Write the complete message, including the greeting…',
                    ]) ?>
                </div>
                <section
                    class="enquiry-signature-preview"
                    aria-labelledby="email-signature-preview-title"
                    data-email-signature-preview
                >
                    <header class="enquiry-signature-preview-header">
                        <div>
                            <h3 id="email-signature-preview-title">Email signature</h3>
                            <p>Added below the message when this reply is sent.</p>
                        </div>
                        <?= $this->Html->link(
                            $emailSignatureId === null ? 'Manage content' : 'Edit signature',
                            $emailSignatureId === null
                                ? '/admin/manage-content'
                                : '/admin/manage-content/edit/' . $emailSignatureId,
                            ['class' => 'enquiry-signature-edit-link'],
                        ) ?>
                    </header>
                    <div class="enquiry-signature-preview-content">
                        <?php if ($emailSignatureHtml !== '') : ?>
                            <?= $emailSignatureHtml ?>
                        <?php else : ?>
                            <p class="enquiry-signature-empty">No email signature is currently configured.</p>
                        <?php endif; ?>
                    </div>
                </section>
                <div class="enquiry-resolve-option">
                    <?= $this->Form->checkbox('mark_resolved', [
                        'id' => 'mark-resolved',
                        'value' => '1',
                        'checked' => true,
                    ]) ?>
                    <label for="mark-resolved">
                        <strong>Mark as resolved after sending</strong>
                        <span>Uncheck this if the enquiry still needs follow-up.</span>
                    </label>
                </div>
                <div class="enquiry-form-actions">
                    <?= $this->Form->button(
                        '<i class="fa-solid fa-paper-plane" aria-hidden="true"></i><span>Send reply</span>',
                        [
                            'type' => 'submit',
                            'class' => 'btn btn-primary',
                            'escapeTitle' => false,
                            'disabled' => $configuredSenderEmail === '',
                        ],
                    ) ?>
                </div>
            <?= $this->Form->end() ?>
        </div>
    </section>
</div>
