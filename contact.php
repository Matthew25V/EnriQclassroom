<?php
/**
 * Contact EnriKlassroom
 */

declare(strict_types=1);

require_once __DIR__ . '/config/environment.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Validator.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/models/ContactInquiry.php';
require_once __DIR__ . '/models/AuditLog.php';
require_once __DIR__ . '/middleware/RateLimiter.php';
require_once __DIR__ . '/controllers/ContactController.php';

use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Controllers\ContactController;

// Handle post submission
ContactController::submit();

$pageTitle = 'Contact Educators & Support';
$activePage = 'contact';

require __DIR__ . '/views/layouts/header.php';
?>

<section class="page-header">
    <div class="container">
        <span class="badge badge-primary">COMMUNICATION &amp; INQUIRIES</span>
        <h1>Contact EnriQclassroom</h1>
        <p>Have questions about learning modules, curriculum sheets, or need assistance? Reach out to our faculty.</p>
    </div>
</section>

<section class="container section-pb">
    <div class="grid-split">
        <!-- Contact Form -->
        <div class="card card-lg">
            <h2 class="mb-4" style="font-size: 1.375rem;">Send an Educational Inquiry</h2>

            <form action="<?= Response::url('contact.php') ?>" method="POST">
                <?= CSRF::field() ?>

                <div class="form-group">
                    <label class="form-label" for="name">Your Full Name *</label>
                    <input class="form-control" type="text" id="name" name="name" required placeholder="e.g. Juan Dela Cruz" autocomplete="name">
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address *</label>
                    <input class="form-control" type="email" id="email" name="email" required placeholder="name@school.edu.ph" autocomplete="email">
                </div>

                <div class="form-group">
                    <label class="form-label" for="subject">Subject *</label>
                    <input class="form-control" type="text" id="subject" name="subject" required placeholder="e.g. Question on Motherboard VRM lesson">
                </div>

                <div class="form-group">
                    <label class="form-label" for="message">Your Message or Question *</label>
                    <textarea class="form-control" id="message" name="message" rows="5" required placeholder="Please describe your question or inquiry in detail..."></textarea>
                </div>

                <button class="btn btn-primary btn-block" type="submit">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    <span>Transmit Inquiry</span>
                </button>
            </form>
        </div>

        <!-- Information Column -->
        <div class="stack-md">
            <div class="card card-dark card-lg">
                <span class="badge badge-dark-accent mb-3">SUPPORT CHANNEL</span>
                <h3 style="font-size: 1.1875rem; color: #ffffff; margin-bottom: 0.75rem;">Educational Desk</h3>
                <p class="text-sm mb-5" style="color: #cbd5e1; line-height: 1.7;">
                    Inquiries submitted here are reviewed by our Senior High School ICT faculty and system administrators.
                </p>
                <div class="stack-sm font-mono text-xs" style="color: #cbd5e1;">
                    <div class="flex-wrap-gap" style="gap: 0.625rem;">
                        <svg class="icon-sm" style="color: var(--primary-bright);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>Department of Information &amp; Communications Technology</span>
                    </div>
                    <div class="flex-wrap-gap" style="gap: 0.625rem;">
                        <svg class="icon-sm" style="color: var(--primary-bright);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>Response Time: Within 24–48 school hours</span>
                    </div>
                </div>
            </div>

            <div class="card card-lg">
                <h4 class="mb-2" style="font-size: 1.0625rem;">Need Immediate Study Help?</h4>
                <p class="text-secondary text-sm mb-4" style="line-height: 1.65;">
                    Looking for fast answers about computer parts, networking protocols, or keyboard shortcuts?
                </p>
                <a class="btn btn-secondary btn-sm btn-block" href="<?= Response::url('ai-assistant.php') ?>">
                    Ask the Learning Assistant &rarr;
                </a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
