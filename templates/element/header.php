<?php

/**
 * @var \App\View\AppView $this
 */
$activeNav = $activeNav ?? '';

$layoutConfig = [
    'home' => ['label' => 'Home', 'url' => '/'],
    'about-us' => ['label' => 'About us', 'url' => '/about-us'],
    'courses' => ['label' => 'Courses', 'url' => '/courses'], // TODO - rename to Modules?
];
?>

<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">

        <a href="/" class="navbar-brand">
            <?= $this->Html->image('piggyBankProjectLogo.png', [
                'alt' => 'Logo for the Piggy Bank Project',
                'class' => 'brand-logo',
            ]) ?>
        </a>

        <button class="navbar-toggler" type="button" data-site-nav-toggle aria-controls="site-nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="site-nav" data-site-nav>
            <div class="site-header-main mr-auto">
                <ul class="navbar-nav">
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
            </div>
        </div>
    </nav>
</header>