<?php
/**
 * Rule-Based Educational Learning Assistant
 */

declare(strict_types=1);

require_once __DIR__ . '/config/environment.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/middleware/RateLimiter.php';
require_once __DIR__ . '/services/KnowledgeAssistantService.php';

use EnriKlassroom\Core\Response;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Middleware\RateLimiter;
use EnriKlassroom\Services\KnowledgeAssistantService;

// AJAX Query Endpoint
if (isset($_GET['action']) && $_GET['action'] === 'query') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        Response::json([
            'success' => false,
            'message' => 'Method not allowed.'
        ], 405);
    }

    if (!CSRF::validateRequest()) {
        Response::json([
            'success' => false,
            'message' => 'Invalid or expired security token. Please refresh the page.'
        ], 403);
    }

    // Rate limit assistant requests (30 per min)
    if (!RateLimiter::check('assistant', 30, 60)) {
        Response::json([
            'success' => false,
            'message' => 'Too many inquiries sent in rapid succession. Please wait a moment.'
        ], 429);
    }

    $query = mb_substr(is_string($_POST['query'] ?? null) ? trim($_POST['query']) : '', 0, 500);
    $result = KnowledgeAssistantService::ask($query);
    Response::json($result);
}

$pageTitle = 'Rule-Based Learning Assistant';
$activePage = 'assistant';

require __DIR__ . '/views/layouts/header.php';
?>

<section class="page-header">
    <div class="container container-narrow">
        <span class="badge badge-primary">AUTOMATED CURRICULUM TUTOR</span>
        <h1>Rule-Based Learning Assistant</h1>
        <p>Ask foundational questions regarding computer hardware, IPOS cycles, operating systems, networking, or troubleshooting procedures.</p>
    </div>
</section>

<section class="container container-narrow section-pb">
    <!-- Chat Window Widget -->
    <div class="chat-window">
        <!-- Chat Header -->
        <div class="chat-header">
            <div class="flex-wrap-gap" style="gap: 0.75rem;">
                <span class="brand-badge">EQ</span>
                <div>
                    <strong style="display: block; font-size: 0.9375rem; color: #ffffff;">EnriQclassroom Study Assistant</strong>
                    <span class="font-mono text-xs" style="color: #ff9c82;">
                        Curriculum Knowledge Engine Active &bull; Local Processing
                    </span>
                </div>
            </div>
            <span class="badge badge-dark-accent">Rule-Based</span>
        </div>

        <!-- Chat Conversation Messages -->
        <div class="chat-messages" id="chatMessages" aria-live="polite">
            <div class="chat-bubble bot">
                <div class="font-mono text-xs mb-1" style="color: var(--primary-text); font-weight: 700;">
                    WELCOME
                </div>
                <div>
                    Hello! I am your <strong>EnriQclassroom Rule-Based Learning Assistant</strong>. I am aligned with your Senior High School ICT curriculum. Try asking questions such as:
                    <ul style="margin: 0.5rem 0 0 1.25rem; color: var(--text-secondary);">
                        <li><em>"What is the difference between RAM and SSD?"</em></li>
                        <li><em>"How does the IPOS cycle work?"</em></li>
                        <li><em>"How do I troubleshoot a PC with no display?"</em></li>
                        <li><em>"What does DNS do on the internet?"</em></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Suggested Follow-up Topic Chips -->
        <div id="chipContainer" class="chat-chips" aria-label="Suggested study questions">
            <button class="btn btn-secondary chat-chip" type="button" onclick="askPreset('What is RAM?')">
                What is RAM?
            </button>
            <button class="btn btn-secondary chat-chip" type="button" onclick="askPreset('What is the CPU?')">
                What is the CPU?
            </button>
            <button class="btn btn-secondary chat-chip" type="button" onclick="askPreset('Explain the IPOS cycle')">
                Explain the IPOS cycle
            </button>
            <button class="btn btn-secondary chat-chip" type="button" onclick="askPreset('How do I troubleshoot DRAM boot errors?')">
                Troubleshoot DRAM errors
            </button>
            <button class="btn btn-secondary chat-chip" type="button" onclick="askPreset('What is an algorithm?')">
                What is an algorithm?
            </button>
        </div>

        <!-- Chat Input Form -->
        <form class="chat-input-bar" id="chatForm">
            <?= CSRF::field() ?>
            <label class="skip-link" for="chatInput">Type your computing question</label>
            <input class="form-control" type="text" id="chatInput" placeholder="Type your computing question here..." required autocomplete="off">
            <button class="btn btn-primary" type="submit">
                <span>Send Question</span>
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
        </form>
    </div>

    <!-- Educational Disclosure Note -->
    <div class="alert alert-info mt-6">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <div class="alert-body">
            <strong>Educational Transparency Notice:</strong> This assistant operates strictly on a deterministic, rule-based pedagogical dictionary designed for Senior High School learners. It processes requests completely locally without sending data to third-party cloud APIs.
        </div>
    </div>
</section>

<!-- Assistant Chat Script -->
<script src="<?= Response::asset('js/assistant.js') ?>"></script>
<script>
function askPreset(text) {
    const input = document.getElementById('chatInput');
    const form = document.getElementById('chatForm');
    if (input && form) {
        input.value = text;
        form.dispatchEvent(new Event('submit'));
    }
}
</script>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
