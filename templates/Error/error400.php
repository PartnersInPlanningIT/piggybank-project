<?php

/**
 * @var \App\View\AppView $this
 * @var string $message
 * @var string $url
 * @var int $code
 */

use Cake\Core\Configure;

$isNotFound = $code === 404;
$pageTitle = $isNotFound ? 'Page not found' : 'We could not complete that request';
$eyebrow = $isNotFound ? '404 · Page not found' : sprintf('%d · Request error', $code);
$description = $isNotFound
    ? 'The link may be out of date, or the page may have moved. Head home or keep learning with one of our courses.'
    : 'Something about this request did not work. Return home and try again, or contact us if you need a hand.';

$this->setLayout('default');
$this->assign('title', $pageTitle . ' | The Piggy Bank Project');
$this->Html->css('error-page', ['block' => true]);

if (Configure::read('debug') && !$isNotFound) :
    $this->setLayout('dev_error');

    $this->assign('title', $message);
    $this->assign('templateName', 'error400.php');

    $this->start('file');
    echo $this->element('auto_table_warning');
    $this->end();
endif;
?>
<section class="error-page" id="content" aria-labelledby="error-page-title">
    <div class="container error-page-layout">
        <div class="error-page-copy">
            <div class="badge badge-teal"><?= h($eyebrow) ?></div>

            <h1 class="title-primary" id="error-page-title">
                <?php if ($isNotFound) : ?>
                    This page seems to be <em class="text-italic-accent">missing.</em>
                <?php else : ?>
                    We hit an unexpected <em class="text-italic-accent">roadblock.</em>
                <?php endif; ?>
            </h1>

            <p class="error-page-description"><?= h($description) ?></p>

            <div class="error-page-actions">
                <?= $this->Html->link(
                    'Return home',
                    ['controller' => 'Pages', 'action' => 'home'],
                    ['class' => 'btn btn-primary'],
                ) ?>
                <?= $this->Html->link(
                    'Browse courses',
                    ['controller' => 'Courses', 'action' => 'index'],
                    ['class' => 'btn btn-secondary'],
                ) ?>
            </div>

            <p class="error-page-help">
                Still need help?
                <?= $this->Html->link('Contact our team', '/contact-us', ['class' => 'link-teal']) ?>.
            </p>
        </div>

        <div class="error-page-visual" aria-hidden="true">
            <span class="error-page-coin error-page-coin-top">$</span>
            <span class="error-page-coin error-page-coin-bottom">¢</span>

            <div class="error-page-card">
                <div class="error-page-card-label">The Piggy Bank Project</div>
                <div class="error-page-code"><?= h((string)$code) ?></div>
                <div class="error-page-card-rule"></div>
                <div class="error-page-card-message">
                    <span class="error-page-card-icon">↗</span>
                    Let&apos;s get you back on track.
                </div>
            </div>
        </div>
    </div>
</section>
