<footer class="site-footer">
    <div class="container">
        <div class="footer-grid-layout">
            <div>
                <a href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'display', 'home', 'plugin' => null]) ?>" class="nav-brand mb-lg">
                    <?= $this->ContentBlock->image('header-logo', ['alt' => 'Logo', 'class' => 'footer-logo-img']) ?>
                    <span>The Piggy Bank Project</span>
                </a>
                <p class="text-muted footer-acknowledgement">
                    <?= $this->ContentBlock->text('footer-acknowledgement-of-country'); ?>
                </p>
            </div>
            <div>
                <div class="footer-heading">Need Help?</div>
                <div class="text-muted mb-md">
                    Email: <a href="mailto:<?= $this->ContentBlock->text('footer-email-address'); ?>" class="footer-link"><?= $this->ContentBlock->text('footer-email-address'); ?></a>
                </div>
                <div class="text-muted">
                    Phone: <?= $this->ContentBlock->text('footer-phone-number'); ?>
                </div>
            </div>
            <div>
                <div class="footer-heading">Popular Courses</div>
                <div class="text-muted footer-course-list">
                    <?= $this->ContentBlock->html('footer-popular-courses'); ?>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="text-muted">
                © 2026 The Piggy Bank Project · All rights reserved
            </p>
        </div>
    </div>
</footer>
