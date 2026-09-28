<?php
/**
 * Learner dashboard navigation.
 *
 * @var \App\View\AppView $this
 * @var string|null $activeLearnerNav
 */

$learnerLinks = [
    'dashboard' => [
        'label' => 'Dashboard',
        'url' => '/dashboard',
        'icon' => 'fa-table-columns',
    ],
    'my-courses' => [
        'label' => 'My courses',
        'url' => '/my-courses',
        'icon' => 'fa-book-open',
    ],
    'certificates' => [
        'label' => 'My certificates',
        'url' => '/certificates',
        'icon' => 'fa-award',
    ],
    'feedback' => [
        'label' => 'Feedback',
        'url' => '/feedback',
        'icon' => 'fa-star',
    ],
    'notifications' => [
        'label' => 'Notifications',
        'url' => '/notifications',
        'icon' => 'fa-bell',
    ],
    'settings' => [
        'label' => 'Account settings',
        'url' => '/settings',
        'icon' => 'fa-gear',
    ]
];
$activeLearnerNav = $activeLearnerNav ?? '';
?>

<aside id="learner-sidebar" class="learner-sidebar" aria-label="Learning dashboard">
    <div class="learner-sidebar-heading">
        <div>
            <span class="learner-sidebar-eyebrow">Workspace</span>
            <strong class="learner-sidebar-title">My learning</strong>
        </div>
        <button
            class="learner-sidebar-close"
            type="button"
            data-sidebar-close
            aria-label="Close learning navigation"
        >
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>

    <nav class="learner-sidebar-nav" aria-label="Learner navigation">
        <ul class="learner-nav-list">
            <?php foreach ($learnerLinks as $key => $item) : ?>
                <?php
                $isActive = $activeLearnerNav === $key;
                $linkOptions = [
                    'class' => 'learner-nav-link' . ($isActive ? ' is-active' : ''),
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
                            '<span class="learner-nav-icon"><i class="fa-solid %s" aria-hidden="true"></i></span>' .
                            '<span>%s</span>',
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

    <div class="learner-sidebar-footer">
        <?= $this->Html->link(
            '<span class="learner-nav-icon"><i class="fa-solid fa-compass" aria-hidden="true"></i></span>' .
            '<span>Browse courses</span>',
            '/courses',
            [
                'class' => 'learner-nav-link learner-nav-link-secondary',
                'escape' => false,
                'data-sidebar-close' => '1',
            ],
        ) ?>
        <?= $this->Html->link(
            '<span class="learner-nav-icon">' .
            '<i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i></span>' .
            '<span>Log out</span>',
            '/auth/logout',
            [
                'class' => 'learner-nav-link learner-nav-link-secondary learner-nav-link-danger',
                'escape' => false,
                'data-sidebar-close' => '1',
            ],
        ) ?>
    </div>
</aside>
