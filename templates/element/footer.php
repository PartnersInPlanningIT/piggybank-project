<footer class="site-footer">
    <div class="container">
        <div class="footer-grid-layout">
            <div>
                <a href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'home']) ?>" class="nav-brand mb-lg">
                    <?= $this->ContentBlock->image('header-logo', ['alt' => 'Logo', 'class' => 'footer-logo-img']) ?>
                    <span>The Piggy Bank Project</span>
                </a>
                <p class="text-muted footer-acknowledgement">
                    <?= $this->ContentBlock->text('footer-acknowledgement-of-country'); ?>
                </p>
            </div>
            <div>
                <div class="footer-heading">Quick links</div>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="/terms-and-conditions" class="nav-link p-0 text-body-secondary">Terms and Conditions</a></li>
                    <li class="nav-item mb-2"><a href="/privacy-policy" class="nav-link p-0 text-body-secondary">Privacy Policy</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-heading">Need Help?</div>
                <div class="text-muted mb-md">
                    Email: <a href="mailto:<?= $this->ContentBlock->text('footer-email-address'); ?>" class="footer-link"><?= $this->ContentBlock->text('footer-email-address'); ?></a>
                </div>
                <div class="text-muted d-none d-md-inline">
                    Phone: <?= $this->ContentBlock->text('footer-phone-number'); ?>
                </div>
                <div class="text-muted d-md-none">
                    Phone: <a href="tel:<?= $this->ContentBlock->text('footer-phone-number'); ?>" class="footer-link"><?= $this->ContentBlock->text('footer-phone-number'); ?></a>
                </div>
            </div>
            <!-- <div>
                <div class="footer-heading">Popular Courses</div>
                <div class="text-muted footer-course-list">
                    opening tag commented out?= $this->ContentBlock->html('footer-popular-courses'); ?>
                </div>
            </div> -->
        </div>
        <div class="footer-bottom">
            <p class="text-muted">
                © 2026 The Piggy Bank Project · All rights reserved
            </p>
        </div>
    </div>
</footer>