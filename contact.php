<?php

declare(strict_types=1);

$pageTitle = 'Contact';
$pageDescription = 'Contact Muhammet Mustafa Ozturk';
$currentPage = 'contact';

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container narrow" data-reveal="up">
        <p class="eyebrow">Contact</p>
        <h1>Open to internship opportunities, engineering teams, and student collaborations.</h1>
        <p class="section-lead">
            Send a message through the form below. Submissions are validated on the client side and stored in the MySQL database through an AJAX request.
        </p>
    </div>
</section>

<section class="contact-section">
    <div class="container contact-grid">
        <aside class="contact-panel glass-card" data-reveal="up">
            <h2>Contact Details</h2>
            <div class="contact-detail">
                <span>Email</span>
                <a href="mailto:mhmmtztrk1@outlook.com">mhmmtztrk1@outlook.com</a>
            </div>
            <div class="contact-detail">
                <span>GitHub</span>
                <a href="https://github.com/muhammetozturkk1" target="_blank" rel="noopener noreferrer">github.com/muhammetozturkk1</a>
            </div>
            <div class="contact-detail">
                <span>LinkedIn</span>
                <a href="https://www.linkedin.com/in/muhammet-%C3%B6zt%C3%BCrk-612a4326a/" target="_blank" rel="noopener noreferrer">linkedin.com/in/muhammet-ozturk</a>
            </div>
            <div class="contact-detail">
                <span>Website</span>
                <a href="<?= esc(PORTFOLIO_LIVE_URL); ?>" target="_blank" rel="noopener noreferrer">muhammetozturk.infinityfreeapp.com</a>
            </div>
            <div class="contact-detail">
                <span>Location</span>
                <p>Istanbul, Turkey</p>
            </div>
        </aside>

        <form class="contact-form glass-card" id="contactForm" data-reveal="up" novalidate>
            <?= csrfField(); ?>
            <div class="form-honeypot" aria-hidden="true">
                <label for="website">Website</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>
            <div class="form-row">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" maxlength="120" autocomplete="name" required>
                <small class="field-error" data-error-for="name"></small>
            </div>
            <div class="form-row">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="160" inputmode="email" autocomplete="email" required>
                <small class="field-error" data-error-for="email"></small>
            </div>
            <div class="form-row">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" maxlength="160" autocomplete="off" required>
                <small class="field-error" data-error-for="subject"></small>
            </div>
            <div class="form-row">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="6" maxlength="2000" required></textarea>
                <small class="field-error" data-error-for="message"></small>
            </div>
            <button type="submit" class="btn btn-primary btn-block" id="contactSubmitButton">Send Message</button>
            <p class="form-status" id="contactFormStatus"></p>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
