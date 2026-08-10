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

<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">

        <a href="<?= h($this->Url->build([
                        'controller' => 'Pages',
                        'action' => 'display',
                        'home',
                    ])) ?>" class="navbar-brand">
            <?= $this->ContentBlock->image('header-logo', ['alt' => 'Logo for the Piggy Bank Project', 'class' => 'brand-logo']); ?>
            The Piggy Bank Project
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
            <ul class="navbar-nav me-auto ms-3 ms-lg-0">
                <?php foreach ($layoutConfig as $key => $item) : ?>
                    <?= $this->Html->link(
                        $item['label'],
                        $item['url'],
                        [
                            'class' => 'nav-item nav-link' . ($activeNav === $key ? ' active' : ''),
                            'data-sidebar-close' => '1',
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
                            'data-sidebar-close' => '1',
                        ],
                    ) ?>
                <?php endif; ?>
            </ul>
            <div class="d-grid gap-2 d-lg-flex my-2 mx-2 my-lg-0">
                <?php if ($isLoggedIn) : ?>
                    <span class="navbar-text align-self-center">
                        <?= h($displayName !== '' ? $displayName : (string)$this->Identity->get('email')) ?>
                    </span>
                    <?= $this->Html->link('Log out', '/auth/logout', [
                        'class' => 'btn btn-outline-secondary',
                        'data-site-nav-close' => '1',
                    ]) ?>
                <?php else : ?>
                    <?= $this->Html->link('Log in', [
                        'controller' => 'Auth',
                        'action' => 'login',
                    ], [
                        'class' => 'btn btn-outline-secondary',
                        'data-site-nav-close' => '1',
                    ]) ?>
                    <?= $this->Html->link('Start learning', [
                        'controller' => 'Auth',
                        'action' => 'register',
                    ], [
                        'class' => 'btn btn-info',
                        'data-site-nav-close' => '1',
                    ]) ?>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>
