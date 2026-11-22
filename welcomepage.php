<?php
$pageTitle = 'Welcome to EnriQclassroom';
$activePage = 'home';
require __DIR__ . '/partials/header.php';
?>

<section class="hero">
  <div class="hero-copy">
    <p class="eyebrow"><span class="status-dot"></span> ICT learning, built for curious minds</p>
    <h1>Make technology<br>make <span class="text-accent">sense.</span></h1>
    <p class="hero-lede">Explore the essentials of computing, practice at your own pace, and turn what you learn into something you can build.</p>
    <div class="hero-actions">
      <a class="button button-primary" href="learninghub.php">Explore the Learning Hub <span aria-hidden="true">↗</span></a>
      <a class="button button-quiet" href="buildlab.php">Enter the Build Lab <span aria-hidden="true">→</span></a>
    </div>
    <div class="hero-proof">
      <span class="proof-icon">✳</span>
      <p><strong>Start with the basics.</strong><br>Learn one useful idea at a time.</p>
    </div>
  </div>
  <div class="hero-art" aria-label="Illustration of a computer motherboard">
    <div class="art-orbit orbit-one"></div>
    <div class="art-orbit orbit-two"></div>
    <div class="chip">
      <div class="chip-inner"><span>EQ</span><small>LEARN<br>BUILD<br>REPEAT</small></div>
      <i class="pin pin-top"></i><i class="pin pin-right"></i><i class="pin pin-bottom"></i><i class="pin pin-left"></i>
    </div>
    <div class="art-label label-one"><span class="status-dot"></span> KNOWLEDGE / ONLINE</div>
    <div class="art-label label-two">0101 <span>ICT</span> 1100</div>
    <div class="art-caption">YOUR NEXT IDEA STARTS HERE</div>
  </div>
</section>

<section class="section-block">
  <div class="section-heading">
    <div><p class="eyebrow">A good place to begin</p><h2>Explore your classroom</h2></div>
    <a class="text-link" href="learninghub.php">See all learning paths <span aria-hidden="true">↗</span></a>
  </div>
  <div class="feature-grid">
    <a class="feature-card feature-card-dark" href="learninghub.php">
      <span class="card-index">01 / LEARN</span><span class="card-icon">⌘</span>
      <h3>Learning Hub</h3><p>Get comfortable with hardware, software, networks, and digital skills.</p>
      <span class="card-arrow">Explore topics <b>↗</b></span>
    </a>
    <a class="feature-card feature-card-teal" href="digitalsheets.php">
      <span class="card-index">02 / PRACTICE</span><span class="card-icon">▤</span>
      <h3>Digital Sheets</h3><p>Use bite-sized guides and activities to put new ideas into practice.</p>
      <span class="card-arrow">Browse sheets <b>↗</b></span>
    </a>
    <a class="feature-card feature-card-light" href="buildlab.php">
      <span class="card-index">03 / BUILD</span><span class="card-icon">⌬</span>
      <h3>Build Lab</h3><p>See how PC components fit together in a hands-on visual workbench.</p>
      <span class="card-arrow">Enter the lab <b>↗</b></span>
    </a>
  </div>
</section>

<section class="callout">
  <div class="callout-mark">EQ<span>.</span></div>
  <div><p class="eyebrow">Your pace, your progress</p><h2>Curiosity is a great first skill.</h2><p>Pick a topic, follow a guide, or explore how a computer is put together.</p></div>
  <a class="button button-outline" href="learninghub.php">Choose a starting point <span aria-hidden="true">→</span></a>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
