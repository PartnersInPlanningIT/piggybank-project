<?php

/**
 * @var \App\View\AppView $this
 */
$activeNav = $activeNav ?? '';

$layoutConfig = [
    'home' => [
        'label' => 'Home',
        'url' => '/',
    ],
    'about-us' => [
        'label' => 'About us',
        'url' => '/about-us',
    ],
    // TODO: Epic 4 (Rename to modules?)
    'courses' => [
        'label' => 'Courses',
        'url' => '/courses',
    ],
    // TODO: Epic 6
    'contact' => [
        'label' => 'Contact us',
        'url' => '/contact',
    ],
];

$isLoggedIn = $this->Identity->isLoggedIn();
$welcomeName = trim((string)$this->Identity->get('display_name'));

if ($welcomeName === '') {
    $welcomeName = trim((string)$this->Identity->get('first_name'));
}
?>

<header class="site-nav header-relative">
    <nav class="site-nav-container nav-layout">

        <a class="link-teal visually-hidden-focusable" href="#content">Skip to main content</a>

        <a href="<?= h($this->Url->build('/')) ?>" class="nav-brand">
            <?= $this->ContentBlock->image('header-logo', ['alt' => 'Logo for the Piggy Bank Project']); ?>
            <span>The Piggy Bank Project</span>
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-site-nav-toggle
            aria-controls="site-nav"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon">≡</span>
        </button>

        <div class="collapse navbar-collapse nav-links" id="site-nav" data-site-nav>
            <ul class="nav-links-list">
                <?php foreach ($layoutConfig as $key => $item) : ?>
                    <li>
                        <?= $this->Html->link(
                            $item['label'],
                            $item['url'],
                            [
                                'class' => 'nav-item' . ($activeNav === $key ? ' active' : ''),
                                'data-site-nav-close' => '1',
                            ],
                        ) ?>
                    </li>
                <?php endforeach; ?>
                <?php if ($isLoggedIn && (string)$this->Identity->get('role') === 'learner') : ?>
                    <li>
                        <?= $this->Html->link(
                            'My learning',
                            '/dashboard',
                            [
                                'class' => 'nav-item' . ($activeNav === 'dashboard' ? ' active' : ''),
                                'data-site-nav-close' => '1',
                            ],
                        ) ?>
                    </li>
                <?php endif; ?>
                <?php if ((string)$this->Identity->get('role') === 'admin') : ?>
                    <li>
                        <?= $this->Html->link(
                            'Admin',
                            '/admin/insights',
                            [
                                'class' => 'nav-item' . ($activeNav === 'admin' ? ' active' : ''),
                                'data-site-nav-close' => '1',
                            ],
                        ) ?>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="nav-auth-panel">
                <?php if ($isLoggedIn && (string)$this->Identity->get('role') === 'learner') : ?>
                    <?= $this->element('notification_bell') ?>
                <?php endif; ?>
                <?php if ($isLoggedIn) : ?>
                    <?php if ((string)$this->Identity->get('role') === 'admin') : ?>
                        <a href="/admin/insights" class="nav-link nav-dashboard-link">Welcome, <?= h($welcomeName) ?></a>
                    <?php else : ?>
                        <a href="/dashboard" class="nav-link nav-dashboard-link">Welcome, <?= h($welcomeName) ?></a>
                    <?php endif; ?>
                    <?= $this->Html->link('Log out', '/auth/logout', [
                        'class' => 'btn btn-outline-danger btn-sm',
                        'data-site-nav-close' => '1',
                    ]) ?>
                <?php else : ?>
                    <?= $this->Html->link(
                        'Log in',
                        ['controller' => 'Auth', 'action' => 'login'],
                        ['class' => 'btn btn-secondary btn-sm'],
                    ) ?>
                    <?= $this->Html->link(
                        'Start learning',
                        ['controller' => 'Auth', 'action' => 'register'],
                        ['class' => 'btn btn-primary btn-sm'],
                    ) ?>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>
