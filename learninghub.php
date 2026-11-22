<?php
$pageTitle = 'Learning Hub';
$activePage = 'learning';
require __DIR__ . '/partials/header.php';
$topics = [
  ['01', 'Computer hardware', 'Meet the physical parts inside and around a computer.', '⌘', 'Hardware'],
  ['02', 'Operating systems', 'Understand the software that helps your device work.', '▣', 'Software'],
  ['03', 'Computer networks', 'Discover how devices connect and share information.', '⌁', 'Networking'],
  ['04', 'Internet essentials', 'Navigate the web, browsers, and online services.', '◎', 'Internet'],
  ['05', 'Digital citizenship', 'Build safe, thoughtful, and responsible online habits.', '✳', 'Digital life'],
  ['06', 'Productivity tools', 'Create, organize, and communicate with digital tools.', '▤', 'Digital skills'],
];
?>

<section class="page-hero">
  <p class="eyebrow"><span class="status-dot"></span> LEARN / LEARNING HUB</p>
  <h1>Big ideas. <span class="text-accent">Clear starts.</span></h1>
  <p>Build your ICT foundation with friendly, focused learning paths. Choose a topic and start exploring.</p>
  <div class="page-meta"><span>06 LEARNING PATHS</span><span>BEGINNER FRIENDLY</span><span>SELF-PACED</span></div>
</section>

<section class="section-block">
  <div class="section-heading"><div><p class="eyebrow">The essentials</p><h2>Choose a learning path</h2></div><span class="section-note">Start anywhere. Learn at your pace.</span></div>
  <div class="topic-grid">
    <?php foreach ($topics as [$number, $title, $description, $icon, $category]): ?>
      <article class="topic-card">
        <div class="topic-top"><span class="topic-number"><?= htmlspecialchars($number, ENT_QUOTES, 'UTF-8') ?></span><span class="topic-icon" aria-hidden="true"><?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?></span></div>
        <p class="topic-category"><?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?></p>
        <h3><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h3>
        <p><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></p>
        <a class="text-link" href="digitalsheets.php">View related sheets <span aria-hidden="true">↗</span></a>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="callout">
  <div class="callout-mark">↗</div><div><p class="eyebrow">Ready to put ideas together?</p><h2>Take a closer look inside a PC.</h2><p>Visit the Build Lab to explore a motherboard and a case layout.</p></div>
  <a class="button button-outline" href="buildlab.php">Go to the Build Lab <span aria-hidden="true">→</span></a>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
