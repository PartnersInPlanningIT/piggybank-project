<?php
/**
 * Shared learner workspace, following the administration layout.
 *
 * @var \App\View\AppView $this
 * @var string|null $activeLearnerNav
 */

$activeNav = $activeNav ?? 'dashboard';
$activeLearnerNav = $activeLearnerNav ?? '';
$fontUrl = 'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@'
    . '0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400'
    . '&family=Fraunces:ital,opsz,wght@1,9..144,400;1,9..144,600&display=swap';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($this->fetch('title')) ?></title>
    <?= $this->Html->meta('icon') ?>
    <?= $this->fetch('meta') ?>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous"
    >
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="<?= h($fontUrl) ?>"
        rel="stylesheet"
    >
    <?= $this->Html->css(['figma-landing', 'global', 'flash-toast', 'dashboard']) ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body class="learner-page">
    <?= $this->element('header', ['activeNav' => $activeNav]) ?>

    <div class="learner-dashboard">
        <button
            class="learner-sidebar-backdrop"
            type="button"
            data-sidebar-close
            aria-label="Close learning navigation"
            tabindex="-1"
        ></button>

        <?= $this->element('learner/sidebar', ['activeLearnerNav' => $activeLearnerNav]) ?>

        <div class="learner-main-column">
            <div class="learner-mobile-toolbar">
                <button
                    class="learner-sidebar-toggle"
                    type="button"
                    data-sidebar-toggle
                    aria-controls="learner-sidebar"
                    aria-expanded="false"
                >
                    <i class="fa-solid fa-bars" aria-hidden="true"></i>
                    <span>Learning navigation</span>
                </button>
            </div>

            <main id="content" class="learner-dashboard-content" tabindex="-1">
                <?= $this->Flash->render() ?>
                <?= $this->fetch('content') ?>
            </main>
        </div>
    </div>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"
    ></script>
    <script src="https://kit.fontawesome.com/9af2e5b07e.js" crossorigin="anonymous"></script>
    <?= $this->Html->script(['pipfoundation', 'learner', 'accessiyes']) ?>
</body>
</html>
