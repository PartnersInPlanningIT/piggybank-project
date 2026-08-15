<?php
$TEAL = '#00C0B8';
?>
<nav style="border-bottom: 1px solid #E5E7EB; background: #ffffff; position: sticky; top: 0; z-index: 50">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 32px; display: flex; align-items: center; height: 72px; gap: 40px;">
        <!-- Logo -->
        <a href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'display', 'home', 'plugin' => null]) ?>" style="display: flex; align-items: center; gap: 12px; text-decoration: none; color: #1C1C2E; font-weight: 700; font-size: 18px;">
            <?= $this->Html->image('piggyBankProjectLogo.png', ['alt' => 'Logo', 'style' => 'height: 40px; width: auto;']) ?>
            <span style="letter-spacing: -0.01em">Piggy Bank</span>
        </a>

        <!-- Main Nav -->
        <div style="display: flex; align-items: center; gap: 24px;">
            <?= $this->Html->link('Home', ['controller' => 'Pages', 'action' => 'display', 'home', 'plugin' => null], ['style' => 'text-decoration: none; font-size: 15px; font-weight: 500; color: #4B5563;']) ?>
            <?= $this->Html->link('About', ['controller' => 'Pages', 'action' => 'display', 'about-us', 'plugin' => null], ['style' => 'text-decoration: none; font-size: 15px; font-weight: 500; color: #4B5563;']) ?>
            <?= $this->Html->link('Courses', ['controller' => 'Pages', 'action' => 'display', 'courses', 'plugin' => null], ['style' => 'text-decoration: none; font-size: 15px; font-weight: 600; color: #00C0B8;']) ?>
        </div>

        <div style="flex: 1"></div>

        <!-- Right Side: Auth / Admin -->
        <div style="display: flex; align-items: center; gap: 24px; border: 1px solid #E5E7EB; border-radius: 8px; padding: 8px 16px; background: #F9FAFB;">
            <?php if ($this->Identity->isLoggedIn()) : ?>
                <?php if ($this->Identity->get('role') === 'admin') : ?>
                    <?= $this->Html->link('Manage Content', ['plugin' => 'ContentBlocks', 'controller' => 'ContentBlocks', 'action' => 'index'], ['style' => 'text-decoration: none; font-size: 14px; font-weight: 600; color: #00C0B8;']) ?>
                <?php endif; ?>
                <span style="font-size: 14px; color: #6B7280;">Welcome, <?= h($this->Identity->get('first_name')) ?></span>
                <?= $this->Html->link('Log out', ['controller' => 'Auth', 'action' => 'logout', 'plugin' => null], ['style' => 'text-decoration: none; font-size: 14px; color: #DC2626; font-weight: 500;']) ?>
            <?php else : ?>
                <?= $this->Html->link('Log in', ['controller' => 'Auth', 'action' => 'login', 'plugin' => null], ['style' => 'text-decoration: none; font-size: 14px; font-weight: 500; color: #4B5563;']) ?>
                <?= $this->Html->link('Start learning', ['controller' => 'Auth', 'action' => 'register', 'plugin' => null], ['style' => 'background: #00C0B8; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 600;']) ?>
            <?php endif; ?>
        </div>
    </div>
</nav>
