<?php
$TEAL = '#00C0B8';
?>
<nav style="border-bottom: 1px solid #E5E7EB; background: #ffffff; position: sticky; top: 0; z-index: 50">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 24px; display: flex; align-items: center; height: 64px; gap: 8px;">
        <a href="<?= $this->Url->build('/') ?>" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: #1C1C2E; font-weight: 700; font-size: 16px;">
            <?= $this->Html->image('piggyBankProjectLogo.png', ['alt' => 'Piggy Bank Project Logo', 'style' => 'height: 34px; width: auto;']) ?>
            <span style="letter-spacing: -0.01em">The Piggy Bank Project</span>
        </a>
        <div style="flex: 1"></div>
        <div class="hidden-mobile" style="display: flex; align-items: center; gap: 32px;">
            <?= $this->Html->link('Home', ['controller' => 'Pages', 'action' => 'display', 'home'], ['style' => 'text-decoration: none; font-size: 15px; font-weight: 500; color: #4B5563; transition: color 0.15s;']) ?>
            <?= $this->Html->link('About us', ['controller' => 'Pages', 'action' => 'display', 'about-us'], ['style' => 'text-decoration: none; font-size: 15px; font-weight: 500; color: #4B5563; transition: color 0.15s;']) ?>
            <?= $this->Html->link('Courses', ['controller' => 'Pages', 'action' => 'display', 'courses'], ['style' => 'text-decoration: none; font-size: 15px; font-weight: 500; color: ' . $TEAL . '; transition: color 0.15s;']) ?>
            <?= $this->Html->link('Contact us', ['controller' => 'Pages', 'action' => 'display', 'contact-us'], ['style' => 'text-decoration: none; font-size: 15px; font-weight: 500; color: #4B5563; transition: color 0.15s;']) ?>
        </div>
        <div style="flex: 1"></div>
        <div style="display: flex; align-items: center; gap: 10px;">
            <?php if ($this->request->getSession()->read('Auth')) : ?>
                <?= $this->Html->link('Log out', ['controller' => 'Auth', 'action' => 'logout'], ['class' => 'btn', 'style' => 'background: none; border: 1.5px solid #D1D5DB; border-radius: 8px; padding: 8px 18px; font-size: 14px; font-weight: 500; color: #374151; cursor: pointer;']) ?>
            <?php else : ?>
                <?= $this->Html->link('Log in', ['controller' => 'Auth', 'action' => 'login'], ['class' => 'btn', 'style' => 'background: none; border: 1.5px solid #D1D5DB; border-radius: 8px; padding: 8px 18px; font-size: 14px; font-weight: 500; color: #374151; cursor: pointer;']) ?>
            <?php endif; ?>
            <?= $this->Html->link('Start learning', ['controller' => 'Auth', 'action' => 'register'], ['class' => 'btn', 'style' => 'background: ' . $TEAL . '; border: none; border-radius: 8px; padding: 8px 18px; font-size: 14px; font-weight: 600; color: white; cursor: pointer;']) ?>
        </div>
    </div>
</nav>
