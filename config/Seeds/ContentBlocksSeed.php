<?php

declare(strict_types=1);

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
                'parent' => 'Educational Resources',
                'slug' => '1-what-is-copd',
                'label' => 'What is COPD?',
                'description' => 'Details of COPD and common symptoms',
                'type' => 'html',
                'value' => '<article>
    <header>
        <h2>What is COPD?</h2>
        <br>
        <img class="image_resized" style="width:75%;" 
        src="/content-blocks/uploads/doctor-showing-lung-on-screen.jpg" 
        alt="Doctor showing an x-ray of lungs">
        <br>
    </header>

    <p>
        COPD stands for Chronic Obstructive Pulmonary Disease.
        It is a long-term lung condition that makes it harder to breathe.
        “Chronic” means it does not go away, and “obstructive” means the airways
        are partly blocked.
    </p>

    <p>
        In COPD, the airways and air sacs in the lungs become damaged and
        inflamed. This can be due to smoking, breathing in dust or chemicals at
        work, or sometimes from other lung problems over time.
    </p>

    <p>Common symptoms include:</p>
    <ul class="content-blocks-list">
        <li>Shortness of breath, especially when walking or climbing stairs</li>
        <li>A long-lasting cough</li>
        <li>Bringing up mucus (phlegm)</li>
        <li>Feeling tired or low in energy</li>
    </ul>

    <p>
        COPD cannot be cured, but it can be managed. With the
        right treatment, healthy habits, and regular check-ups, many people live
        active, meaningful lives with COPD.
    </p>

    <p>
        On this website, you can also
        upload your health data (such as oxygen levels and
        symptoms) and book appointments with your healthcare
        team to stay on top of your COPD.
    </p>
</article>'
            ],
            [
                'parent' => 'Educational Resources',
                'slug' => '2-how-is-copd-diagnosed',
                'label' => 'How is COPD diagnosed?',
                'description' => 'Details of how COPD is diagnosed',
                'type' => 'html',
                'value' => '
                <article>
    <header>
        <h2>How is COPD diagnosed?</h2>
        <br>
        <img class="image_resized" style="width:75%;" 
        src="/content-blocks/uploads/person-using-breathing-test-device.jpg" 
        alt="Person using breathing test device">
        <br>
    </header>

    <p>
        To diagnose COPD, your doctor will ask about your symptoms, your smoking
        history, and any exposure to dust, fumes, or chemicals. They will also
        listen to your chest and may order some tests.
    </p>

    <p>
        A key test is called spirometry. This is a simple
        breathing test where you blow into a machine as hard and as long as you
        can. The machine measures how much air you can blow out and how fast.
        This helps show how well your lungs are working.
    </p>

    <p>Other tests may include:</p>
    <ul class="content-blocks-list">
        <li>Chest X-ray or CT scan: pictures of your lungs</li>
        <li>Blood tests: to check oxygen levels and rule out other conditions</li>
        <li>Oxygen saturation check: a small clip on your finger that measures oxygen in your blood</li>
    </ul>

    <p>
        If you already have COPD, keeping your test results together can be
        helpful. You can upload your spirometry and oxygen readings to this
        website so your healthcare team can review them before your next
        appointment.
    </p>
</article>'
            ],
            [
                'parent' => 'Educational Resources',
                'slug' => '3-understand-copd-flare-ups',
                'label' => 'Understanding and preventing COPD flare-ups',
                'description' => 'Details of common triggers and tips to prevent flare-ups ',
                'type' => 'html',
                'value' => '
                <article>
    <header>
        <h2>Understanding and preventing COPD flare-ups</h2>
        <br>
         <img class="image_resized" style="width:75%;" 
         src="/content-blocks/uploads/person-using-asthma-inhaler.jpg" 
         alt="Person using asthma inhaler">
         <br>
    </header>

    <p>
        A COPD flare-up (also called an
        exacerbation) is when your symptoms suddenly get worse.
        You might feel more short of breath, cough more, or notice your mucus
        changes colour or amount.
    </p>

    <p>Common triggers include:</p>
    <ul class="content-blocks-list">
        <li>Colds, flu, or other infections</li>
        <li>Smoke, dust, or strong fumes</li>
        <li>Sudden changes in weather</li>
    </ul>

    <p>To help prevent flare-ups:</p>
    <ul class="content-blocks-list">
        <li>Take your medicines exactly as prescribed</li>
        <li>Get recommended vaccines (such as flu and pneumonia vaccines)</li>
        <li>Avoid smoke and other irritants as much as possible</li>
        <li>Wash your hands often and stay away from people who are unwell</li>
    </ul>

    <p>
        You can use this website to record your symptoms and peak times for flare-ups.
        Sharing this information with your healthcare team can help them adjust
        your treatment and keep you more stable.
    </p>
</article>'
            ],
            [
                'parent' => 'Educational Resources',
                'slug' => '4-record-oxygen-saturation',
                'label' => 'How to record oxygen saturation at home',
                'description' => 'Steps for how to record oxygen saturation at home',
                'type' => 'html',
                'value' => '
                <article>
    <header>
        <h2>How to record oxygen saturation at home</h2>
        <br>
         <img class="image_resized" style="width:75%;" 
         src="/content-blocks/uploads/finger-pulse-oximeter-on-hand.jpg" 
         alt="Finger pulse oximeter on a hand">
         <br>
    </header>

    <p>
        Many people with COPD use a small device called a
        pulse oximeter at home. It clips onto your finger and
        measures your oxygen saturation, which is the amount of
        oxygen in your blood. It is usually shown as a percentage, like 94%.
    </p>

    <p>To record your oxygen saturation:</p>
    <ol class="content-blocks-list">
        <li>Rest for a few minutes before taking a reading.</li>
        <li>Place the oximeter on a clean, warm finger with no nail polish if possible.</li>
        <li>Keep your hand still and wait for the numbers to settle.</li>
        <li>Write down the oxygen level and your heart rate, plus the date and time.</li>
    </ol>

    <p>
        Your doctor will tell you what range is safe for you. If your readings
        are often lower than your usual level, or you feel more breathless,
        follow your action plan and contact your healthcare team.
    </p>

    <p>
        You can upload your oxygen readings to this website so
        your healthcare professionals can see trends over time and discuss them
        with you at your next appointment.
    </p>
</article>'
            ],
            // Global Website Content
            [
                'parent' => 'Global Website Content',
                'slug' => 'footer-business-description',
                'label' => 'Business Description',
                'description' => 'Brief description of Respiracare that appears in the bottom part of the public-facing website.',
                'type' => 'text',
                'value' => 'Remote COPD support, patient education and clinician-guided follow-up in one simple place.'
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'footer-opening-hours',
                'label' => 'Opening Hours',
                'description' => 'List of opening hours of the clinic.',
                'type' => 'html',
                'value' => '<ul>
    <li>Monday - 8:00am to 8:00pm</li>
    <li>Tuesday - 8:00am to 8:00pm</li>
    <li>Wednesday - 8:00am to 8:00pm</li>
    <li>Thursday - 8:00am to 8:00pm</li>
    <li>Friday - 8:00am to 6:30pm</li>
    <li>Saturday - 9:00am to 12:30pm</li>
    <li>Sunday - Closed</li>
    <li>Public Holidays - Closed</li>
</ul>
<p>Hours are subject to change due to doctor availability.</p>'
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'footer-email-address',
                'label' => 'Email Address',
                'description' => 'Email address that appears in the bottom part of the public-facing website.',
                'type' => 'text',
                'value' => 'admin@respiracare.com'
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'footer-phone-number',
                'label' => 'Phone Number',
                'description' => 'Phone Number that appears in the bottom part of the public-facing website.',
                'type' => 'text',
                'value' => '+61 3 9234 5678'
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'footer-acknowledgement-of-country',
                'label' => 'Acknowledgement of Country',
                'description' => 'Acknowledgement of Country that appears in the bottom part of the public-facing website.',
                'type' => 'text',
                'value' => 'RespiraCare acknowledges the traditional custodians of the land and waterways on which our clinic stands. We pay respect to them, their culture, their Elders past and present, and uphold their relationship to this land.'
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'header-footer-logo',
                'label' => 'Logo (with text)',
                'description' => 'Logo that appears in the top and bottom parts of the public-facing website.',
                'type' => 'image',
                'value' => '/img/respiracareLogoTitle.png'
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'portal-logo',
                'label' => 'Logo (icon only)',
                'description' => 'Logo that appears in the top left of the user portal.',
                'type' => 'image',
                'value' => '/img/respiracareLogoNoTextBright.png'
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'terms-and-conditions',
                'label' => 'Terms and Conditions',
                'description' => 'Terms and Conditions that appear in the Terms and Conditions page.',
                'type' => 'html',
                'value' => '
                <h2>
    <strong>Terms and Conditions — RespiraCare Online</strong>
</h2>
<p>
    <i>Last updated: May 2026</i>
</p>
<p>&nbsp;</p>
<h3>
    <strong>1. Introduction and Agreement</strong>
</h3>
<p>
    RespiraCare is committed to providing a safe and reliable digital health
    platform. These Terms and Conditions ("Terms") outline the obligations and
    expectations for all users of the RespiraCare platform ("Platform").
</p>
<p>
    By registering for an account or using the Platform, you agree to these
    Terms and our Privacy Policy. If you do not agree, you must not use the
    Platform. These Terms are governed by the laws of Victoria, Australia, and
    applicable Commonwealth legislation including the Privacy Act 1988 (Cth) and
    the Health Practitioner Regulation National Law.
</p>
<p>&nbsp;</p>
<h3>
    <strong>2. About the Platform</strong>
</h3>
<p>
    RespiraCare is a digital platform developed to support the management of
    respiratory conditions. It connects patients with their assigned clinicians
    and provides tools for health education, appointment management, health data
    tracking, and secure communication.
</p>
<p>
    RespiraCare is not a healthcare provider and does not practise medicine. The
    Platform facilitates access to clinical services, but the clinical
    relationship exists solely between the patient and their assigned clinician.
    Content available on the Platform, including educational resources, is for
    general informational purposes only and does not constitute medical advice.
</p>
<p>&nbsp;</p>
<h3>
    <strong>3. Eligibility and User Accounts</strong>
</h3>
<p>
    The Platform is intended for use by three types of users: patients,
    clinicians, and administrators.
</p>
<p>
    Clinicians must hold current, unconditional registration with the Australian
    Health Practitioner Regulation Agency (AHPRA). Clinicians are required to
    submit their credentials through the Platform for administrator verification
    before accessing clinical features.
</p>
<p>
    RespiraCare reserves the right to decline or cancel registration at its own
    discretion, including where inaccurate information is provided.
</p>
<p>&nbsp;</p>
<h3>
    <strong>4. Your Account</strong>
</h3>
<p>
    <br />
    When you register, you agree to provide accurate and complete information
    and to keep it up to date. You are responsible for maintaining the
    confidentiality of your login credentials and must not share them with
    anyone else.
</p>
<p>
    If you become aware of any unauthorised access to your account, please
    notify us immediately. You are responsible for all activity carried out
    under your account.
</p>
<p>&nbsp;</p>
<h3>
    <strong>5. Acceptable Use</strong>
</h3>
<p>You agree to use the Platform lawfully and in good faith. You must not:</p>
<ul>
    <li>
        Submit false or misleading information, including health data or
        credentials.
    </li>
    <li>
        Attempt to access another user’s account or data without authorisation.
    </li>
    <li>
        Upload or transmit harmful, harassing, or unlawful content through any
        Platform feature.
    </li>
    <li>Interfere with or disrupt the operation of the Platform.</li>
</ul>
<p>
    RespiraCare reserves the right to remove content that breaches these
    requirements and to suspend or terminate accounts where misuse is
    identified.
</p>
<p>&nbsp;</p>
<h3>
    <strong>6. Clinical Responsibilities</strong>
</h3>
<p>
    Appointments and communications through the Platform are subject to the same
    professional standards as in-person care. Clinicians are responsible for
    practising within their scope of competence, disclosing the limitations of
    remote care to patients, and recommending in-person review when clinically
    appropriate.
</p>
<p>
    Health data submitted by patients is accessible to their assigned clinician
    for monitoring purposes. Any automated notifications generated from that
    data are a support tool only — they do not constitute a clinical diagnosis
    and must not be treated as a substitute for professional assessment. If you
    believe your condition is worsening, seek in-person care or call 000.
</p>
<p>
    The Platform’s messaging feature is for non-urgent communication only and
    must not be used in an emergency. Clinician response times are not
    guaranteed.
</p>
<p>&nbsp;</p>
<h3>
    <strong>7. Privacy and Personal Information</strong>
</h3>
<p>
    RespiraCare collects and manages your personal and health information in
    accordance with the Privacy Act 1988 (Cth) and the Australian Privacy
    Principles (APPs). Our <a href="/privacy-policy">Privacy Policy</a> sets out
    in full how we collect, use, store, and protect your information and forms
    part of these Terms.
</p>
<p>&nbsp;</p>
<h3>
    <strong>8. Intellectual Property</strong>
</h3>
<p>
    All content, software, and materials on the Platform are owned by or
    licensed to RespiraCare. You are granted a limited licence to use the
    Platform for its intended purposes only. You must not reproduce, modify, or
    redistribute Platform content without prior written permission.
</p>
<p>
    Health data and records you submit through the Platform remain yours. By
    submitting them, you grant RespiraCare a limited licence to process that
    information solely to deliver the Platform’s services.
</p>
<p>&nbsp;</p>
<h3>
    <strong>9. Disclaimers and Liability</strong>
</h3>
<p>
    The Platform is provided on an "as is" and "as available" basis. While we
    take reasonable steps to ensure the Platform is reliable and accurate, we do
    not warrant uninterrupted or error-free access. RespiraCare may amend,
    suspend, or withdraw features at any time.
</p>
<p>
    RespiraCare is not liable for clinical decisions made by clinicians using
    the Platform, or for any loss arising from reliance on Platform content in
    place of professional advice. To the extent permitted by the Australian
    Consumer Law (ACL), RespiraCare excludes liability for indirect or
    consequential loss. Nothing in these Terms excludes rights that cannot be
    excluded under the ACL.
</p>
<p>&nbsp;</p>
<h3>
    <strong>10. Changes to These Terms</strong>
</h3>
<p>
    These Terms may be updated from time to time. Where significant changes are
    made, registered users will be notified. Continued use of the Platform after
    changes take effect constitutes acceptance of the updated Terms.
</p>
<p>&nbsp;</p>

                '
            ],
            [
                'parent' => 'Global Website Content',
                'slug' => 'privacy-policy',
                'label' => 'Privacy Policy',
                'description' => 'Privacy Policy that appears in the Privacy Policy page.',
                'type' => 'html',
                'value' => '
                <p>
    RespiraCare is committed to providing quality services to you and this
    policy outlines our ongoing obligations to you in respect of how we manage
    your Personal Information.
</p>
<p>
    We have adopted the Australian Privacy Principles (APPs) contained in the
    Privacy Act 1988 (Cth) (the Privacy Act). The APPs govern the way in which
    we collect, use, disclose, store, secure and dispose of your Personal
    Information.
</p>
<p>
    A copy of the Australian Privacy Principles may be obtained from the website
    of the Office of the Australian Information Commissioner at
    <a href="https://www.oaic.gov.au/"> https://www.oaic.gov.au/ </a>.
</p>
<br />
<h2>What is Personal Information and why do we collect it?</h2>
<br />
<p>
    Personal Information is information or an opinion that identifies an
    individual. Examples of Personal Information we collect includes names,
    email addresses, login credentials, and health metrics submitted through the
    RespiraCare platform.
</p>
<p>
    This Personal Information is obtained directly from you via our website when
    you register for an account, log in, or use any of RespiraCare’s features.
    We do not collect Personal Information from third-party sources, social
    media platforms, or publicly available sources.
</p>
<p>
    We collect your Personal Information for the primary purpose of providing
    our services to you. Specifically, to enable patients to upload and track
    their COPD health metrics, to allow clinicians to monitor and support their
    patients, and to allow administrators to manage platform content. We may
    also use your Personal Information for secondary purposes closely related to
    the primary purpose, in circumstances where you would reasonably expect such
    use or disclosure. RespiraCare does not use your Personal Information for
    marketing purposes.
</p>
<p>
    When we collect Personal Information we will, where appropriate and where
    possible, explain to you why we are collecting the information and how we
    plan to use it.
</p>
<br />
<h2>Sensitive Information</h2>
<br />
<p>
    Sensitive information is defined in the Privacy Act to include information
    or opinion about such things as an individual’s racial or ethnic origin,
    political opinions, membership of a political association, religious or
    philosophical beliefs, membership of a trade union or other professional
    body, criminal record or health information.
</p>
<p>
    RespiraCare collects health information from patients, including
    COPD-related metrics such as oxygen saturation levels, breathing rates, and
    symptoms. Sensitive information will be used by us only:
</p>
<ul>
    <li>
       For the primary purpose for which it was obtained — that is, to support
        your COPD management and enable clinician oversight
    </li>
    <li>
       For a secondary purpose that is directly related to the primary purpose
    </li>
    <li>With your consent; or where required or authorised by law.</li>
</ul>
<br />
<h2>Third Parties</h2>
<br />
<p>
    Where reasonable and practicable to do so, we will collect your Personal
    Information only from you. RespiraCare does not collect Personal Information
    from third parties. In the unlikely circumstance that we are provided with
    information by a third party, we will take reasonable steps to ensure that
    you are made aware of the information provided to us.
</p>
<br />
<h2>Disclosure of Personal Information</h2>
<br />
<p>
    Your Personal Information may be disclosed in a number of circumstances
    including the following:
</p>
<ul>
    <li>Third parties where you consent to the use or disclosure; and</li>
    <li>Where required or authorised by law.</li>
</ul>
<p>
    RespiraCare will never sell, rent, or share your Personal Information for
    commercial or marketing purposes.
</p>
<br />
<h2>Security of Personal Information</h2>
<br />
<p>
    Your Personal Information is stored on Monash University’s production
    servers in Australia and is protected in a manner that reasonably protects
    it from misuse, loss, and unauthorised access, modification or disclosure.
    Access to your information is controlled through role-based permissions —
    patients can only access their own data, clinicians can only access data
    relevant to their patients, and administrators cannot access patient health
    metrics.
</p>
<p>
    When your Personal Information is no longer needed for the purpose for which
    it was obtained, we will take reasonable steps to destroy or permanently
    de-identify your Personal Information. Personal Information will be retained
    for a minimum of 7 years in accordance with applicable legal obligations.
</p>
<br />
<h2>Access to your Personal Information</h2>
<br />
<p>
    You may access the Personal Information we hold about you and to update
    and/or correct it, subject to certain exceptions. If you wish to access your
    Personal Information, please contact us in writing at
    <a href="mailto:admin@respiracare.com">admin@respiracare.com</a> . Patients
    may also update their own profile information directly within the platform.
</p>
<p>
    In order to protect your Personal Information we may require identification
    from you before releasing the requested information.
</p>
<br />

<h2>Maintaining the Quality of your Personal Information</h2>
<br />
<p>
    It is important to us that your Personal Information is up to date. We will
    take reasonable steps to make sure that your Personal Information is
    accurate, complete and up-to-date. If you find that the information we have
    is not up to date or is inaccurate, please advise us as soon as practicable
    so we can update our records and ensure we can continue to provide quality
    services to you.
</p>
<br />

<h2>Policy Updates</h2>
<br />
<p>
    This Policy may change from time to time and is available on our website.
    Where significant changes are made, registered users will be notified via
    email or an in-platform notification.
</p>
<br />

<h2>Privacy Policy Complaints and Enquiries</h2>
<br />
<p>
    If you have any queries or complaints about our Privacy Policy please
    contact us at:
    <a href="mailto:admin@respiracare.com">admin@respiracare.com</a> .
</p>
<br />
                '
                // Note - this intentionally uses the character ’ instead of ' to ensure the content can stay within the single quotes necessary to contain the value - this html is not AI generated!
            ]
        ];

        $table = $this->table('content_blocks');
        $table->insert($data)->save();
    }
}
