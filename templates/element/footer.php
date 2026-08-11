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