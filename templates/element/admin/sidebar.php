<?php
/**
 * Shared administration navigation.
 *
 * @var \App\View\AppView $this
 * @var string|null $activeAdminNav
 */

$activeAdminNav = $activeAdminNav ?? '';

$adminLinks = [
    'insights' => [
        'label' => 'Course insights',
        'url' => '/admin/insights',
        'icon' => 'fa-chart-line',
    ],
    'learners' => [
        'label' => 'Learner results',
        'url' => '/admin/learners',
        'icon' => 'fa-user-graduate',
    ],
    'feedback' => [
        'label' => 'Feedback',
        'url' => '/admin/feedback',
        'icon' => 'fa-star',
    ],
    'enquiries' => [
        'label' => 'Enquiries',
        'url' => '/admin/enquiries',
        'icon' => 'fa-envelope',
    ],
    'notifications' => [
        'label' => 'Notifications',
        'url' => '/admin/notifications',
        'icon' => 'fa-bell',
    ],
    'courses' => [
        'label' => 'Manage courses',
        'url' => '/admin/manage-courses',
        'icon' => 'fa-book-open',
    ],
    'content' => [
        'label' => 'Manage content',
        'url' => '/admin/manage-content',
        'icon' => 'fa-pen-to-square',
    ],
];
?>

<aside id="admin-sidebar" class="admin-sidebar" aria-label="Administration">
    <div class="admin-sidebar-heading">
        <div>
            <span class="admin-sidebar-eyebrow">Workspace</span>
            <strong class="admin-sidebar-title">Administration</strong>
        </div>
        <button
            class="admin-sidebar-close"
            type="button"
            data-sidebar-close
            aria-label="Close admin navigation"
        >
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>

    <nav class="admin-sidebar-nav" aria-label="Admin sections">
        <ul class="admin-nav-list">
            <?php foreach ($adminLinks as $key => $item) : ?>
                <?php
                $isActive = $activeAdminNav === $key;
                $linkOptions = [
                    'class' => 'admin-nav-link' . ($isActive ? ' is-active' : ''),
                    'escape' => false,
                    'data-sidebar-close' => '1',
                ];
                if ($isActive) {
                    $linkOptions['aria-current'] = 'page';
                }
                ?>
                <li>
                    <?= $this->Html->link(
                        sprintf(
                            '<span class="admin-nav-icon"><i class="fa-solid %s" aria-hidden="true"></i></span><span>%s</span>',
                            h($item['icon']),
                            h($item['label']),
                        ),
                        $item['url'],
                        $linkOptions,
                    ) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <div class="admin-sidebar-footer">
        <?= $this->Html->link(
            '<span class="admin-nav-icon"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></span><span>View website</span>',
            '/',
            [
                'class' => 'admin-nav-link admin-nav-link-secondary',
                'escape' => false,
                'data-sidebar-close' => '1',
            ],
        ) ?>
        <?= $this->Html->link(
            '<span class="admin-nav-icon"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i></span><span>Log out</span>',
            '/auth/logout',
            [
                'class' => 'admin-nav-link admin-nav-link-secondary admin-nav-link-danger',
                'escape' => false,
                'data-sidebar-close' => '1',
            ],
        ) ?>
    </div>
</aside>
