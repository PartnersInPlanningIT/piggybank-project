<?php

/**
 * @var \App\View\AppView $this
 */
$activeNav = $activeNav ?? '';

$layoutConfig = [
    'home' => ['label' => 'Home', 'url' => '/'],
    'resources' => ['label' => 'Resources', 'url' => '/'],
    'contact' => ['label' => 'Contact Us', 'url' => '/'],
];
?>

<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">

        <a href="/" class="navbar-brand">
            💰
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

            <div class="site-header-actions">
                <?= $this->Html->link('Register', '/', ['class' => 'btn btn-outline-info', 'data-site-nav-close' => '1']) ?>
                <?= $this->Html->link('Log in', '/', ['class' => 'btn btn-info', 'data-site-nav-close' => '1']) ?>
            </div>
        </div>
    </nav>
</header>