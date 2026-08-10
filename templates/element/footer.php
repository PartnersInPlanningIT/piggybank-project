<footer class="row border-top">
    <div class="col-12 col-lg-6 col-md-5 p-4">
        <p class="text-body-secondary"><?= $this->ContentBlock->text('footer-acknowledgement-of-country'); ?></p>
        <a href="https://www.flaticon.com/icons" title="animated icons">Animated icons created by Magnific - Flaticon</a>

    </div>
    <div class="col-12 col-lg-3 col-md-2 p-4">
        <h5>Quick links</h5>
        <ul class="nav flex-column">
            <li class="nav-item mb-2"><a href="/" class="nav-link p-0 text-body-secondary">Home</a></li>
            <li class="nav-item mb-2"><a href="/about-us" class="nav-link p-0 text-body-secondary">About us</a></li>
            <!-- TODO: Epic 4 -->
            <!-- <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Courses</a></li> -->
            <!-- TODO: Epic 6 -->
            <!-- <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Contact us</a></li> -->
        </ul>
    </div>

    <div class="col-12 col-lg-3 col-md-5 p-4">
        <h5>Need help?</h5>
        <ul class="list-unstyled text-secondary text-wrap mb-0">
            <li class="text-wrap">Email: <a href="mailto:<?= $this->ContentBlock->text('footer-email-address'); ?>"><?= $this->ContentBlock->text('footer-email-address'); ?></a></li>
            <li>Phone: <a href="tel:<?= $this->ContentBlock->text('footer-phone-number'); ?>"><?= $this->ContentBlock->text('footer-phone-number'); ?></a></li>
        </ul>
    </div>
</footer>
<footer style="border-top: 1px solid #E5E7EB; background: #FAFAFA; padding: 56px 24px 40px">
    <div style="max-width: 1140px; margin: 0 auto">
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 48px; margin-bottom: 48px" class="footer-grid">
            <div>
                <a href="<?= $this->Url->build('/') ?>" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: #1C1C2E; font-weight: 700; font-size: 16px; margin-bottom: 16px;">
                    <?= $this->Html->image('piggyBankProjectLogo.png', ['alt' => 'Piggy Bank Project Logo', 'style' => 'height: 28px; width: auto;']) ?>
                    <span>The Piggy Bank Project</span>
                </a>

                <p style="font-size: 13px; color: #9CA3AF; line-height: 1.7; margin-top: 16px; max-width: 380px;">
                    The Piggy Bank Project acknowledges the traditional custodians of the land and waterways on which our charity operates. We pay respect to them, their culture, their Elders past and present, and uphold their relationship to this land.                </p>
            </div>
            <div>
                <div style="font-weight: 700; font-size: 13px; letter-spacing: 0.08em; text-transform: uppercase; color: #374151; margin-bottom: 20px;">Quick Links</div>
                <?= $this->Html->link('Home', ['controller' => 'Pages', 'action' => 'display', 'home'], ['style' => 'display: block; text-decoration: none; color: #6B7280; font-size: 14px; margin-bottom: 10px;']) ?>
                <?= $this->Html->link('About us', ['controller' => 'Pages', 'action' => 'display', 'about-us'], ['style' => 'display: block; text-decoration: none; color: #6B7280; font-size: 14px; margin-bottom: 10px;']) ?>
                <?= $this->Html->link('Courses', ['controller' => 'Pages', 'action' => 'display', 'courses'], ['style' => 'display: block; text-decoration: none; color: #6B7280; font-size: 14px; margin-bottom: 10px;']) ?>
                <?= $this->Html->link('Contact us', ['controller' => 'Pages', 'action' => 'display', 'contact-us'], ['style' => 'display: block; text-decoration: none; color: #6B7280; font-size: 14px; margin-bottom: 10px;']) ?>
            </div>
            <div>
                <div style="font-weight: 700; font-size: 13px; letter-spacing: 0.08em; text-transform: uppercase; color: #374151; margin-bottom: 20px;">Popular Courses</div>
                <a href="#" style="display: block; text-decoration: none; color: #6B7280; font-size: 14px; margin-bottom: 10px;">Budgeting Basics</a>
                <a href="#" style="display: block; text-decoration: none; color: #6B7280; font-size: 14px; margin-bottom: 10px;">Smart Saving Strategies</a>
                <a href="#" style="display: block; text-decoration: none; color: #6B7280; font-size: 14px; margin-bottom: 10px;">Superannuation Explained</a>
                <a href="#" style="display: block; text-decoration: none; color: #6B7280; font-size: 14px; margin-bottom: 10px;">Investing 101</a>
            </div>
        </div>
        <div style="border-top: 1px solid #E5E7EB; padding-top: 24px; display: flex; align-items: center; justify-content: center;">
            <p style="color: #9CA3AF; font-size: 13px; margin: 0;">
                © 2026 The Piggy Bank Project · All rights reserved
            </p>
        </div>
    </div>
</footer>
