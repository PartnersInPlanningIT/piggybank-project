<?php
use Cake\Utility\Text;

/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Enquiry> $enquiries
 * @var array{total?: int, new?: int, in_progress?: int, resolved?: int} $summary
 * @var array{status?: string, q?: string} $filters
 * @var array<string, string> $statusOptions
 * @var string|null $adminEmail
 */

$this->assign('title', 'Enquiries');
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'enquiries');

$enquiryList = is_array($enquiries ?? [])
    ? $enquiries
    : iterator_to_array($enquiries ?? [], false);
$summary = $summary ?? [];
$filters = $filters ?? [];
$statusOptions = $statusOptions ?? [];
$selectedStatus = (string)($filters['status'] ?? '');
$searchQuery = (string)($filters['q'] ?? '');
$configuredAdminEmail = trim((string)($adminEmail ?? ''));

$formatCount = static fn(mixed $value): string => number_format((int)$value);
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
$statusClass = static function (string $status): string {
    $normalised = strtolower(trim($status));

    return preg_replace('/[^a-z0-9]+/', '-', $normalised) ?: 'unknown';
};
$statusLabel = static function (string $status) use ($statusOptions): string {
    if (isset($statusOptions[$status])) {
        return (string)$statusOptions[$status];
    }

    return ucwords(str_replace('_', ' ', $status));
};
$confirmationDetails = static function (object $enquiry): array {
    $sentAt = $enquiry->confirmation_sent_at ?? null;
    $explicitStatus = strtolower(trim((string)($enquiry->confirmation_status ?? '')));
    $sentFlag = $enquiry->confirmation_sent
        ?? $enquiry->confirmation_email_sent
        ?? $enquiry->email_sent
        ?? false;
    $sent = $sentAt !== null
        || (bool)$sentFlag
        || in_array($explicitStatus, ['sent', 'delivered'], true);

    return [$sent, $sentAt];
};
?>

<header class="admin-page-heading">
    <div class="admin-page-heading-copy">
        <span class="admin-page-eyebrow">
            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
            Enquiry management
        </span>
        <h1 class="admin-page-title">Enquiries</h1>
        <p class="admin-page-description">
            Review messages submitted through Contact Us, track their progress, and respond from the dashboard.
        </p>
    </div>
</header>

<div class="enquiry-sender-note<?= $configuredAdminEmail === '' ? ' is-warning' : '' ?>" role="note">
    <i
        class="fa-solid <?= $configuredAdminEmail === '' ? 'fa-triangle-exclamation' : 'fa-paper-plane' ?>"
        aria-hidden="true"
    ></i>
    <span>
        <?php if ($configuredAdminEmail !== '') : ?>
            Replies and submission confirmations are sent from
            <strong><?= h($configuredAdminEmail) ?></strong>.
        <?php else : ?>
            An administrator email address is not configured.
            <?= $this->Html->link('Update it in Manage content', '/admin/manage-content') ?>
            before replying.
        <?php endif; ?>
    </span>
</div>

<section class="admin-kpi-grid enquiry-kpi-grid" aria-label="Enquiry summary">
    <article class="admin-kpi-card">
        <div class="admin-kpi-heading">
            <p class="admin-kpi-label">Total enquiries</p>
            <span class="admin-kpi-icon" aria-hidden="true"><i class="fa-solid fa-inbox"></i></span>
        </div>
        <div class="admin-kpi-value"><?= h($formatCount($summary['total'] ?? 0)) ?></div>
        <p class="admin-kpi-meta">All Contact Us submissions</p>
    </article>

    <article class="admin-kpi-card">
        <div class="admin-kpi-heading">
            <p class="admin-kpi-label">New</p>
            <span class="admin-kpi-icon" aria-hidden="true"><i class="fa-solid fa-circle-exclamation"></i></span>
        </div>
        <div class="admin-kpi-value"><?= h($formatCount($summary['new'] ?? 0)) ?></div>
        <p class="admin-kpi-meta">Waiting for review</p>
    </article>

    <article class="admin-kpi-card">
        <div class="admin-kpi-heading">
            <p class="admin-kpi-label">In progress</p>
            <span class="admin-kpi-icon" aria-hidden="true"><i class="fa-solid fa-spinner"></i></span>
        </div>
        <div class="admin-kpi-value"><?= h($formatCount($summary['in_progress'] ?? 0)) ?></div>
        <p class="admin-kpi-meta">Currently being handled</p>
    </article>

    <article class="admin-kpi-card">
        <div class="admin-kpi-heading">
            <p class="admin-kpi-label">Resolved</p>
            <span class="admin-kpi-icon" aria-hidden="true"><i class="fa-solid fa-circle-check"></i></span>
        </div>
        <div class="admin-kpi-value"><?= h($formatCount($summary['resolved'] ?? 0)) ?></div>
        <p class="admin-kpi-meta">Completed enquiries</p>
    </article>
</section>

<section class="admin-filter-panel enquiry-filter-panel" aria-label="Enquiry filters">
    <?= $this->Form->create(null, [
        'type' => 'get',
        'url' => '/admin/enquiries',
        'class' => 'admin-filter-form',
        'valueSources' => ['query'],
    ]) ?>
        <div class="admin-filter-field">
            <label for="enquiry-status-filter">Status</label>
            <?= $this->Form->select('status', $statusOptions, [
                'id' => 'enquiry-status-filter',
                'class' => 'form-select',
                'value' => $selectedStatus,
                'empty' => 'All statuses',
            ]) ?>
        </div>
        <div class="admin-filter-field">
            <label for="enquiry-search-filter">Search</label>
            <?= $this->Form->control('q', [
                'type' => 'search',
                'id' => 'enquiry-search-filter',
                'class' => 'form-control',
                'label' => false,
                'value' => $searchQuery,
                'placeholder' => 'Name, email, subject, or message',
                'autocomplete' => 'off',
            ]) ?>
        </div>
        <div class="admin-filter-actions">
            <?= $this->Form->button('Apply filters', ['class' => 'btn btn-primary btn-sm']) ?>
            <?= $this->Html->link('Reset', '/admin/enquiries', ['class' => 'btn btn-secondary btn-sm']) ?>
        </div>
    <?= $this->Form->end() ?>
</section>

<section class="admin-panel" aria-labelledby="all-enquiries-title">
    <header class="admin-panel-header">
        <div>
            <h2 id="all-enquiries-title" class="admin-panel-title">All enquiries</h2>
            <p class="admin-panel-description">Newest submissions appear first.</p>
        </div>
        <span class="enquiry-panel-count">
            <?= h($formatCount(count($enquiryList))) ?>
            <?= count($enquiryList) === 1 ? 'enquiry' : 'enquiries' ?>
        </span>
    </header>

    <?php if ($enquiryList === []) : ?>
        <div class="admin-empty-state">
            <i class="fa-solid fa-envelope-open" aria-hidden="true"></i>
            <strong>No enquiries match this view</strong>
            <p>Try clearing the filters, or return after a user submits the Contact Us form.</p>
        </div>
    <?php else : ?>
        <div class="admin-panel-body admin-panel-body-flush admin-table-scroll table-responsive">
            <table class="admin-data-table enquiry-table">
                <caption class="visually-hidden">
                    Contact Us enquiries, confirmation delivery, status, and available actions
                </caption>
                <thead>
                    <tr>
                        <th scope="col">Received</th>
                        <th scope="col">Sender</th>
                        <th scope="col">Enquiry</th>
                        <th scope="col">Confirmation</th>
                        <th scope="col">Status</th>
                        <th scope="col">Assigned to</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($enquiryList as $enquiry) : ?>
                        <?php
                        $status = (string)($enquiry->status ?? 'new');
                        [$confirmationSent, $confirmationSentAt] = $confirmationDetails($enquiry);
                        $assignedAdmin = $enquiry->assigned_admin ?? null;
                        $assignedName = $assignedAdmin?->full_name ?? '';
                        if ($assignedName === '' && $assignedAdmin !== null) {
                            $assignedName = trim(
                                (string)($assignedAdmin->first_name ?? '') . ' ' .
                                (string)($assignedAdmin->last_name ?? ''),
                            );
                        }
                        $viewUrl = $this->Url->build([
                            'prefix' => 'Admin',
                            'controller' => 'Enquiries',
                            'action' => 'view',
                            $enquiry->id,
                        ]);
                        ?>
                        <tr>
                            <td>
                                <time datetime="<?= h((string)($enquiry->created ?? '')) ?>">
                                    <?= h($formatDate($enquiry->created ?? null)) ?>
                                </time>
                                <span class="admin-table-secondary">#<?= h((string)$enquiry->id) ?></span>
                            </td>
                            <td>
                                <strong class="admin-table-primary"><?= h((string)$enquiry->full_name) ?></strong>
                                <a
                                    class="admin-table-secondary enquiry-email-link"
                                    href="mailto:<?= h((string)$enquiry->email) ?>"
                                >
                                    <?= h((string)$enquiry->email) ?>
                                </a>
                            </td>
                            <td class="enquiry-table-copy">
                                <strong class="admin-table-primary"><?= h((string)$enquiry->subject) ?></strong>
                                <span class="admin-table-secondary">
                                    <?= h(Text::truncate(
                                        trim((string)$enquiry->message),
                                        100,
                                        ['ellipsis' => '…', 'exact' => false],
                                    )) ?>
                                </span>
                            </td>
                            <td>
                                <span class="enquiry-confirmation <?= $confirmationSent ? 'is-sent' : 'is-pending' ?>">
                                    <i
                                        class="fa-solid <?= $confirmationSent ? 'fa-circle-check' : 'fa-clock' ?>"
                                        aria-hidden="true"
                                    ></i>
                                    <?= $confirmationSent ? 'Sent' : 'Pending' ?>
                                </span>
                                <?php if ($confirmationSentAt !== null) : ?>
                                    <span class="admin-table-secondary">
                                        <?= h($formatDate($confirmationSentAt)) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="admin-status is-<?= h($statusClass($status)) ?>">
                                    <?= h($statusLabel($status)) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($assignedName !== '') : ?>
                                    <span class="admin-table-primary"><?= h($assignedName) ?></span>
                                    <?php if (!empty($assignedAdmin?->email)) : ?>
                                        <span class="admin-table-secondary">
                                            <?= h((string)$assignedAdmin->email) ?>
                                        </span>
                                    <?php endif; ?>
                                <?php else : ?>
                                    <span class="admin-table-secondary enquiry-unassigned">Unassigned</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="enquiry-actions">
                                    <?= $this->Html->link(
                                        '<i class="fa-solid fa-eye" aria-hidden="true"></i><span>View</span>',
                                        $viewUrl,
                                        [
                                            'class' => 'btn btn-sm btn-outline-primary',
                                            'escape' => false,
                                        ],
                                    ) ?>
                                    <?= $this->Html->link(
                                        '<i class="fa-solid fa-reply" aria-hidden="true"></i><span>Quick reply</span>',
                                        $viewUrl . '#reply',
                                        [
                                            'class' => 'btn btn-sm btn-primary enquiry-quick-reply-button',
                                            'escape' => false,
                                        ],
                                    ) ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
