<?php
$pageTitle = 'Digital Learning Sheets';
$activePage = 'sheets';
require __DIR__ . '/partials/header.php';
$sheets = [
  ['01', 'Inside the computer', 'A guided introduction to the main hardware components and what they do.', 'HARDWARE', '8 MIN'],
  ['02', 'Operating systems, explained', 'Explore how an operating system connects you to your device.', 'SOFTWARE', '6 MIN'],
  ['03', 'Your first network map', 'Trace how a device connects to a local network and the internet.', 'NETWORKING', '10 MIN'],
  ['04', 'A safer digital day', 'Practice simple habits for privacy, passwords, and online respect.', 'DIGITAL CITIZENSHIP', '7 MIN'],
];
?>

<section class="page-hero">
  <p class="eyebrow"><span class="status-dot"></span> PRACTICE / DIGITAL LEARNING SHEETS</p>
  <h1>Small lessons. <span class="text-accent">Real progress.</span></h1>
  <p>Quick, focused guides help turn new ICT ideas into knowledge you can use.</p>
  <div class="page-meta"><span>04 GUIDED SHEETS</span><span>READ AT YOUR PACE</span><span>LEARN BY DOING</span></div>
</section>

<section class="section-block">
  <div class="section-heading"><div><p class="eyebrow">Your study desk</p><h2>Pick a learning sheet</h2></div><span class="section-note">Each guide includes a quick activity.</span></div>
  <div class="sheet-list">
    <?php foreach ($sheets as [$number, $title, $description, $category, $duration]): ?>
      <details class="sheet-item" id="sheet-<?= htmlspecialchars($number, ENT_QUOTES, 'UTF-8') ?>">
        <summary>
          <span class="sheet-number"><?= htmlspecialchars($number, ENT_QUOTES, 'UTF-8') ?></span>
          <span class="sheet-title"><small><?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?></small><strong><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></strong></span>
          <span class="sheet-duration"><?= htmlspecialchars($duration, ENT_QUOTES, 'UTF-8') ?></span>
          <span class="sheet-toggle" aria-hidden="true">+</span>
        </summary>
        <div class="sheet-content">
          <p><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></p>
          <div class="sheet-activity"><strong>Try this</strong><span>Write down one new idea from this sheet and explain it in your own words. Then share an example with a classmate.</span></div>
          <p class="sheet-note">This learning sheet is presented on the page so you can begin right away.</p>
        </div>
      </details>
    <?php endforeach; ?>
  </div>
</section>

<section class="callout">
  <div class="callout-mark">⌘</div><div><p class="eyebrow">Want to explore a topic first?</p><h2>Find your next learning path.</h2><p>Visit the Learning Hub for a quick guide to foundational ICT topics.</p></div>
  <a class="button button-outline" href="learninghub.php">Browse the Hub <span aria-hidden="true">→</span></a>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
