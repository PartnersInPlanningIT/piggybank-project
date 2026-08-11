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
    // 'courses' => [
    //     'label' => 'Courses',
    //     'url' => ['controller' => 'Pages', 'action' => 'display', 'courses'],
    // ],
    // TODO: Epic 6
    // 'contact' => [
    //     'label' => 'Contact us',
    //     'url' => ['controller' => 'Pages', 'action' => 'display', 'contact-us'],
    // ],
];

$isLoggedIn = $this->Identity->isLoggedIn();
$displayName = trim(implode(' ', array_filter([
    (string)$this->Identity->get('first_name'),
    (string)$this->Identity->get('last_name'),
])));
?>

<header class="site-header" style="border-bottom: 1px solid #E5E7EB; background: #ffffff; position: relative; z-index: 50">
    <nav class="navbar navbar-expand-lg navbar-light" style="max-width: 1200px; margin: 0 auto; padding: 0 32px; height: auto; min-height: 72px;">

        <a href="<?= h($this->Url->build('/')) ?>" class="navbar-brand" style="display: flex; align-items: center; gap: 12px; text-decoration: none; color: #1C1C2E; font-weight: 700; font-size: 18px;">
            <?= $this->Html->image('piggyBankProjectLogo.png', [
                'alt' => 'Logo',
                'style' => 'height: 40px; width: auto;',
            ]) ?>
            <span style="letter-spacing: -0.01em">The Piggy Bank Project</span>
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-site-nav-toggle
            aria-controls="site-nav"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="site-nav" data-site-nav>
            <ul class="navbar-nav me-auto ms-3 ms-lg-0" style="gap: 24px;">
                <?php foreach ($layoutConfig as $key => $item) : ?>
                    <?= $this->Html->link(
                        $item['label'],
                        $item['url'],
                        [
                            'class' => 'nav-item nav-link' . ($activeNav === $key ? ' active' : ''),
                            'style' => 'text-decoration: none; font-size: 15px; font-weight: ' . ($key === 'courses' ? '600' : '500') . '; color: ' . ($key === 'courses' ? '#00C0B8' : '#4B5563') . ';',
                            'data-site-nav-close' => '1',
                        ],
                    ) ?>
                <?php endforeach; ?>
                <?php if ((string)$this->Identity->get('role') == 'admin') : ?>

                    <?= $this->Html->link(
                        'Manage Content',
                        [
                            'plugin' => 'ContentBlocks',
                            'controller' => 'ContentBlocks',
                            'action' => 'index'
                        ],
                        [
                            'class' => 'nav-item nav-link' . ($activeNav === 'manage-content' ? ' active' : ''),
                            'style' => 'text-decoration: none; font-size: 15px; font-weight: 600; color: #00C0B8;',
                            'data-sidebar-close' => '1',
                        ],
                    ) ?>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-3 my-2 mx-2 my-lg-0" style="border: 1px solid #E5E7EB; border-radius: 8px; padding: 8px 16px; background: #F9FAFB;">
                <?php if ($isLoggedIn) : ?>
                    <span class="navbar-text" style="font-size: 14px; color: #6B7280; white-space: nowrap;">
                        Welcome, <?= h((string)$this->Identity->get('first_name')) ?>
                    </span>
                    <?= $this->Html->link('Log out', '/auth/logout', [
                        'class' => 'nav-link',
                        'style' => 'text-decoration: none; font-size: 14px; color: #DC2626; font-weight: 500;',
                        'data-site-nav-close' => '1',
                    ]) ?>
                <?php else : ?>
                    <?= $this->Html->link('Log in', '/auth/login', [
                        'class' => 'nav-link',
                        'style' => 'text-decoration: none; font-size: 14px; font-weight: 500; color: #4B5563;',
                        'data-site-nav-close' => '1',
                    ]) ?>
                    <?= $this->Html->link('Start learning', '/auth/register', [
                        'class' => 'nav-link',
                        'style' => 'background: #00C0B8; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 600;',
                        'data-site-nav-close' => '1',
                    ]) ?>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>
