<?php

declare(strict_types=1);

use Cake\I18n\DateTime;
use Migrations\BaseSeed;

/**
 * ContentBlocks seed.
 */
class ContentBlocksSeed extends BaseSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeds is available here:
     * https://book.cakephp.org/phinx/0/en/seeding.html
     *
     * @return void
     */
    public function run(): void
    {
        $data = [
            [
                'parent' => 'Certificate Template',
                'slug' => 'certificate-template',
                'label' => 'Course completion certificate',
                'description' => 'Approved branding and wording used on certificate pages and downloaded PDFs.',
                'type' => 'text',
                'value' => json_encode((new \App\Service\CertificateTemplateService())->defaults(), JSON_UNESCAPED_UNICODE),
            ],
            // Global Website Content
            [
                'parent' => 'Global Website Content',
                'slug' => 'footer-email-address',
                'label' => 'Administrator Email Address',
                'description' => 'Email shown in the footer and used to send enquiry confirmations and replies.',
                'type' => 'text',
                'value' => 'admin@partnersinplanning.com.au',
            ],
            [
                'parent' => 'Email Content',
                'slug' => 'email-signature',
                'label' => 'Email Signature',
                'description' => 'Signature appended below enquiry replies and password reset emails.',
                'type' => 'html',
                'value' => '<p>Kind regards,</p><p><strong>Piggy Bank Project Support</strong></p>',
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'footer-phone-number',
                'label' => 'Phone Number',
                'description' => 'Phone Number that appears in the bottom part of the public-facing website.',
                'type' => 'text',
                'value' => '1300 880 100'
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'footer-acknowledgement-of-country',
                'label' => 'Acknowledgement of Country',
                'description' => 'Acknowledgement of Country that appears in the bottom part of the public-facing website.',
                'type' => 'text',
                'value' => 'The Piggy Bank Project acknowledges the traditional custodians of the land and waterways on which our charity operates. We pay respect to them, their culture, their Elders past and present, and uphold their relationship to this land.'
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'header-logo',
                'label' => 'Logo',
                'description' => 'Logo that appears in the top and bottom parts of the public-facing website.',
                'type' => 'image',
                'value' => '/img/piggyBankProjectLogo.png'
            ],
              [
                'parent' => 'Global Website Content',
                'slug' => 'about-us-content',
                'label' => 'About Us content',
                'description' => 'Content that appears in the "About Us" page.',
                'type' => 'html',
                'value' => "
                <p>
    <span>Welcome to The Piggy Bank Project!</span>
</p>
<p>
    <span>At The Piggy Bank Project, we believe that everyone deserves a clear understanding of money and how it works. Our mission is to provide practical, accessible financial education that empowers you to make informed decisions about your finances.</span>
</p>
<h4>
    <span><strong>Who We Are For</strong></span>
</h4>
<p>
    <span>We are for anyone who wants to improve their financial knowledge, from students just starting their careers to retirees looking to secure their future. Whether you're a curious learner or someone looking to enhance your existing financial knowledge, we've got the resources and guidance you need.</span>
</p>
<h4>
    <span><strong>What We Do</strong></span>
</h4>
<p>
    <span>Our platform offers:</span>
</p>
<ul>
    <li>
        <span>Clear Navigation: Easy-to-follow paths make it simple to find what you need.</span>
    </li>
    <li>
        <span>Practical Examples: Real-life scenarios help apply concepts to your personal situation.</span>
    </li>
    <li>
        <span>Engaging Content: Interactive modules that keep you engaged and motivated.</span>
    </li>
    <li>
        <span>Mobile-Friendly Design: Accessible on both desktops and mobile devices for maximum convenience.</span>
    </li>
</ul>
<h4>
    <span><strong>Our Vision</strong></span>
</h4>
<p>
    <span>Our vision is a world where everyone has the knowledge they need to manage their finances effectively. We aim to reduce financial anxiety and empower people with the tools they need to make better decisions, whether it's saving, investing, or planning for retirement.</span>
</p>
<h4>
    <span><strong>How It Works</strong></span>
</h4>
<ol>
    <li>
        <span>Understanding Concepts: Each topic is explained in plain language to ensure clarity.</span>
    </li>
    <li>
        <span>Real-Life Applications: Practical examples help solidify learning and apply concepts to your personal situation.</span>
    </li>
    <li>
        <span>Interactive Exercises: Short activities encourage you to engage with the content and reinforce what you've learned.</span>
    </li>
    <li>
        <span>Assessments &amp; Feedback: Quizzes provide quick feedback, helping you understand where you stand and how you can improve.</span>
    </li>
</ol>
<h4>
    <span><strong>Success Stories</strong></span>
</h4>
<ul>
    <li>
        <span>Students: Learn essential financial concepts without complex jargon.</span>
    </li>
    <li>
        <span>Working Professionals: Apply principles to real-world scenarios for better career planning.</span>
    </li>
    <li>
        <span>Retirees: Plan their future with confidence using practical retirement strategies.</span>
    </li>
</ul>
<h4>
    <span><strong>Join Us</strong></span>
</h4>
<p>
    <span>We're dedicated to making financial education accessible and engaging. Whether you're just starting your journey or looking to expand your knowledge, The Piggy Bank Project is here to support you every step of the way. Sign up today and take control of your financial future!</span>
</p>
<p>
    <span>Feel free to contact us if you have any questions or need further assistance. We're always ready to help!</span>
</p>
<p>
    &nbsp;
</p>
                "
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'privacy-policy-content',
                'label' => 'Privacy Policy Content',
                'description' => 'Content that appears in the "Privacy Policy" page.',
                'type' => 'html',
                'value' => '
                <p>
    <span>Last Updated: 20/08/2026</span>
</p>
<p>
    <span>At The Piggy Bank Project, we are committed to protecting your privacy. This Privacy Policy explains how we collect, use, and safeguard your personal information when you visit our website or use our educational platform.</span>
</p>
<h3>
    <span><strong>1. Information We Collect</strong></span>
</h3>
<p>
    <span>To provide a seamless learning experience, we may collect the following information:</span>
</p>
<ul>
    <li>
        <span>Personal Identification Information: If you sign up for an account or subscribe to our newsletter, we may collect your name and email address.</span>
    </li>
    <li>
        <span>Usage Data: We automatically collect information about how you interact with our site, such as your IP address, browser type, and the pages you visit. This helps us improve our "Clear Navigation" and "Mobile-Friendly Design."</span>
    </li>
    <li>
        <span>Progress Data: If you are logged into an account, we may track your progress through modules and quiz results to provide personalized feedback.</span>
    </li>
</ul>
<h3>
    <span><strong>2. How We Use Your Information</strong></span>
</h3>
<p>
    <span>We use the information we collect to:</span>
</p>
<ul>
    <li>
        <span>Provide and maintain our educational services.</span>
    </li>
    <li>
        <span>Improve our content based on user interaction and feedback.</span>
    </li>
    <li>
        <span>Send you updates, newsletters, or promotional materials (only if you opt-in).</span>
    </li>
    <li>
        <span>Analyze site traffic to enhance the user experience.</span>
    </li>
</ul>
<h3>
    <span><strong>3. Data Sharing and Disclosure</strong></span>
</h3>
<p>
    <span>The Piggy Bank Project does not sell your personal data to third parties. We may only share your information:</span>
</p>
<ul>
    <li>
        <span>With service providers who help us run our website (e.g., hosting, email delivery).</span>
    </li>
    <li>
        <span>If required by law or to protect the rights and safety of our users.</span>
    </li>
</ul>
<h3>
    <span><strong>4. Cookies and Tracking</strong></span>
</h3>
<p>
    <span>We use cookies to enhance your experience. These allow us to remember your preferences and keep you logged in. You can choose to disable cookies through your browser settings, though some features of the site may not function correctly.</span>
</p>
<h3>
    <span><strong>5. Security</strong></span>
</h3>
<p>
    <span>We implement industry-standard security measures to protect your information from unauthorized access, disclosure, or alteration. However, no method of transmission over the internet is 100% secure.</span>
</p>
<h3>
    <span><strong>6. Your Rights</strong></span>
</h3>
<p>
    <span>Depending on your location, you may have the right to access, correct, or delete the personal information we hold about you. To make a request, please contact us at [Insert Email Address].</span>
</p>
<h3>
    <span><strong>7. Contact Us</strong></span>
</h3>
<p>
    <span>If you have any questions regarding this Privacy Policy, please contact us at:&nbsp;</span>
</p>
<ul>
    <li>
        <span>Email:&nbsp;</span><a href="mailto:admin@partnersinplanning.com.au"><span><u>admin@partnersinplanning.com.au</u></span></a><span>&nbsp;</span>
    </li>
    <li>
        <span>Phone: 1300 880 100</span>
    </li>
</ul>
                '
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'terms-and-conditions-content',
                'label' => 'Terms and Conditions Content',
                'description' => 'Content that appears in the "Terms and Conditions" page.',
                'type' => 'html',
                'value' => '
                <p>
    <span>Last Updated: 20/08/2026</span>
</p>
<p>
    <span>Welcome to The Piggy Bank Project. By accessing or using our website and educational materials, you agree to be bound by the following terms and conditions. If you do not agree to these terms, please do not use our services.</span>
</p>
<h3>
    <span><strong>1. Educational Purpose Only (IMPORTANT)</strong></span>
</h3>
<p>
    <span>The content provided by The Piggy Bank Project is for educational and informational purposes only.</span>
</p>
<ul>
    <li>
        <span>We do not provide professional financial advice, investment advice, or legal advice.</span>
    </li>
    <li>
        <span>Our modules on "saving," "budgeting," and "superannuation" are designed to help you understand these concepts, but they do not constitute a recommendation to buy, sell, or hold any specific financial product or service.</span>
    </li>
    <li>
        <span>You should consult with a certified financial advisor before making any major financial decisions.</span>
    </li>
</ul>
<h3>
    <span><strong>2. Eligibility</strong></span>
</h3>
<p>
    <span>Our platform is designed for students, professionals, and retirees. By using this site, you represent that you are of legal age to enter into a binding agreement in your jurisdiction. (If under 18, parental consent may be required).</span>
</p>
<h3>
    <span><strong>3. Intellectual Property</strong></span>
</h3>
<p>
    <span>All content on The Piggy Bank Project—including text, graphics, interactive modules, quiz questions, and branding—is the intellectual property of The Piggy Bank Project.</span>
</p>
<ul>
    <li>
        <span>You may use the content for your personal, non-commercial learning.</span>
    </li>
    <li>
        <span>You may not copy, reproduce, redistribute, or sell our content without express written permission from us.</span>
    </li>
</ul>
<h3>
    <span><strong>4. User Conduct</strong></span>
</h3>
<p>
    <span>By using our platform, you agree to:</span>
</p>
<ul>
    <li>
        <span>Use the site for its intended educational purposes.</span>
    </li>
    <li>
        <span>Refrain from attempting to hack, decompile, or disrupt the website`s functionality.</span>
    </li>
    <li>
        <span>Provide accurate information when creating an account.</span>
    </li>
</ul>
<h3>
    <span><strong>5. Limitation of Liability</strong></span>
</h3>
<p>
    <span>To the maximum extent permitted by law, The Piggy Bank Project and its affiliates shall not be liable for any direct, indirect, incidental, or consequential damages resulting from your use of our site or your reliance on the educational content provided. We are not responsible for any financial losses incurred as a result of decisions made based on the information presented in our modules.</span>
</p>
<h3>
    <span><strong>6. Third-Party Links</strong></span>
</h3>
<p>
    <span>Our website may contain links to third-party websites (e.g., banking institutions or investment platforms). We do not endorse and are not responsible for the content, privacy practices, or reliability of any third-party sites.</span>
</p>
<h3>
    <span><strong>7. Modifications to Terms</strong></span>
</h3>
<p>
    <span>We reserve the right to update these Terms &amp; Conditions at any time. Changes will be posted on this page with an updated "Last Updated" date. Your continued use of the site after changes are posted constitutes your acceptance of the new terms.</span>
</p>
<h3>
    <span><strong>8. Governing Law</strong></span>
</h3>
<p>
    <span>These terms are governed by and construed in accordance with the laws of Australia.</span>
</p>
<h3>
    <span><strong>9. Contact Information</strong></span>
</h3>
<p>
    <span>If you have any questions regarding these Terms, please contact us at:&nbsp;</span>
</p>
<ul>
    <li>
        <span>Email:&nbsp;</span><a href="mailto:admin@partnersinplanning.com.au"><span><u>admin@partnersinplanning.com.au</u></span></a><span>&nbsp;</span>
    </li>
    <li>
        <span>Phone: 1300 880 100</span>
    </li>
</ul>
                '
            ]
            // Homepage

        ];

        $modified = DateTime::now()->format('Y-m-d H:i:s');
        foreach ($data as &$contentBlock) {
            $contentBlock['modified'] = $modified;
        }
        unset($contentBlock);

        // The canonical schema and migrations already create the email signature.
        // Preserve it and any content an administrator has already customised.
        $existingSlugs = array_column($this->fetchAll('SELECT slug FROM content_blocks'), 'slug');
        $data = array_values(array_filter(
            $data,
            static fn(array $block): bool => !in_array($block['slug'], $existingSlugs, true),
        ));
        if ($data !== []) {
            $this->table('content_blocks')->insert($data)->save();
        }
    }
}
