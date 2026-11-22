<?php
/**
 * Shared Page Footer Layout
 * Supports both 'public' and 'dashboard' shells.
 */

use EnriKlassroom\Core\Response;

$layoutMode = $layoutMode ?? 'public';
?>
<?php if ($layoutMode === 'theater'): ?>
</div>
<?php elseif ($layoutMode === 'dashboard'): ?>
        </main>

        <footer class="dash-footer">
            <div>&copy; <?= date('Y') ?> <strong>EnriQclassroom</strong> &bull; Senior High School ICT Learning Platform</div>
            <div>
                <strong>Main Developer:</strong> Kurt Matthew Mangaoang &bull;
                <strong>Project Group:</strong> Group 2
            </div>
        </footer>
    </div>
</div>
<?php else: ?>
    </main>

    <!-- Global Public Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="footer-brand-row">
                        <span class="brand-badge">EQ</span>
                        <span class="footer-brand-name">Enri<span>Q</span>classroom</span>
                    </div>
                    <p class="footer-desc">
                        A dedicated digital learning platform empowering Senior High School learners to master Information and Communications Technology through practical education and automated feedback.
                    </p>
                    <p class="footer-tagline">
                        EnriQclassroom — Learn. Explore. Practice. Innovate.
                    </p>
                </div>

                <div class="footer-col">
                    <h4>Learning Hub</h4>
                    <ul class="footer-links">
                        <li><a href="<?= Response::url('learning-hub.php?category=1') ?>">Computer Fundamentals</a></li>
                        <li><a href="<?= Response::url('learning-hub.php?category=2') ?>">Computer Hardware</a></li>
                        <li><a href="<?= Response::url('learning-hub.php?category=3') ?>">Operating Systems</a></li>
                        <li><a href="<?= Response::url('learning-hub.php?category=4') ?>">Internet Literacy</a></li>
                        <li><a href="<?= Response::url('learning-hub.php?category=8') ?>">Programming Logic</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Interactive Lab</h4>
                    <ul class="footer-links">
                        <li><a href="<?= Response::url('hardware-simulation-hub.php') ?>">3D PC Simulation Hub</a></li>
                        <li><a href="<?= Response::url('interactive-activities.php') ?>">Component Match Game</a></li>
                        <li><a href="<?= Response::url('interactive-activities.php') ?>">Shortcut Trainer</a></li>
                        <li><a href="<?= Response::url('interactive-activities.php') ?>">Diagnostic Scenarios</a></li>
                        <li><a href="<?= Response::url('ai-assistant.php') ?>">Learning Assistant</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Platform &amp; Docs</h4>
                    <ul class="footer-links">
                        <li><a href="<?= Response::url('about.php') ?>">About EnriQclassroom</a></li>
                        <li><a href="<?= Response::url('learning-sheets.php') ?>">Digital Learning Sheets</a></li>
                        <li><a href="<?= Response::url('knowledge-library.php') ?>">Knowledge Base</a></li>
                        <li><a href="<?= Response::url('contact.php') ?>">Contact Educators</a></li>
                        <li><a href="<?= Response::url('login.php') ?>">Account Sign In</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div>
                    <div>&copy; <?= date('Y') ?> <strong>EnriQclassroom</strong>. Developed for Senior High School ICT Education.</div>
                    <div class="mt-1">
                        <span><strong>Main Developer:</strong> Kurt Matthew Mangaoang</span> &bull;
                        <span><strong>Project Group:</strong> Group 2</span>
                    </div>
                </div>
                <div class="font-mono text-xs">
                    Native PHP 8.2 &amp; XAMPP MySQL
                </div>
            </div>
        </div>
    </footer>
</div>
<?php endif; ?>

<!-- Main Application JS -->
<script src="<?= Response::asset('js/app.js') ?>?v=5.3"></script>
</body>
</html>
