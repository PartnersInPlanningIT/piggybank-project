<?php

/**
 * @var \App\View\AppView $this
 */
$activeNav = $activeNav ?? '';

$layoutConfig = [
    'home' => ['label' => 'Home', 'url' => '/'],
    'about-us' => ['label' => 'About us', 'url' => '/about-us'],
    'courses' => ['label' => 'Courses', 'url' => '/courses'], // TODO - rename to Modules?
    'contact' => ['label' => 'Contact us', 'url' => '/contact-us'],
];
?>

<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">

        <a href="/" class="navbar-brand">
            <?= $this->Html->image('piggyBankProjectLogo.png', [
                'alt' => 'Logo for the Piggy Bank Project',
                'class' => 'brand-logo',
            ]) ?>
            The Piggy Bank Project
        </a>

        <button class="navbar-toggler" type="button" data-site-nav-toggle aria-controls="site-nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="site-nav" data-site-nav>
            <ul class="navbar-nav me-auto ms-3 ms-lg-0">
                <?php foreach ($layoutConfig as $key => $item): ?>
                    <?= $this->Html->link(
                        $item['label'],
                        (string)$item['url'],
                        [
                            'class' => 'nav-item nav-link' . ($activeNav === $key ? ' active' : ''),
                            'data-sidebar-close' => '1',
                        ],
                    ) ?>
                <?php endforeach; ?>
            </ul>
            <div class="d-grid gap-2 d-lg-flex my-2 mx-2 my-lg-0">
                <?= $this->Html->link('Log in', '/dashboard', ['class' => 'btn btn-outline-secondary', 'data-site-nav-close' => '1']) ?>
                <?= $this->Html->link('Start learning', '/logout', ['class' => 'btn btn-info', 'data-site-nav-close' => '1']) ?>
            </div>
        </div>
    </nav>
</header>