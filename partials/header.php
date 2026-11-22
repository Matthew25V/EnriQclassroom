<?php
$pageTitle = $pageTitle ?? 'EnriQclassroom';
$activePage = $activePage ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0202a8">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> · EnriQclassroom</title>
  <link rel="stylesheet" href="assets/css/styles.css?v=5.0">
</head>
<body>
<header class="site-header">
  <a class="brand" href="welcomepage.php" aria-label="EnriQclassroom home">
    <span class="brand-mark">E<span>Q</span></span><span class="brand-name">Enri<span>Q</span>classroom<small>ICT LEARNING SPACE</small></span>
  </a>
  <input class="nav-toggle" type="checkbox" id="nav-toggle">
  <label class="menu-button" for="nav-toggle" aria-label="Toggle navigation"><span></span><span></span></label>
  <nav class="site-nav" aria-label="Main navigation">
    <a class="<?= $activePage === 'home' ? 'active' : '' ?>" href="welcomepage.php" <?= $activePage === 'home' ? 'aria-current="page"' : '' ?>>Home</a>
    <a class="<?= $activePage === 'learning' ? 'active' : '' ?>" href="learninghub.php" <?= $activePage === 'learning' ? 'aria-current="page"' : '' ?>>Learning Hub</a>
    <a class="<?= $activePage === 'sheets' ? 'active' : '' ?>" href="digitalsheets.php" <?= $activePage === 'sheets' ? 'aria-current="page"' : '' ?>>Digital Sheets</a>
    <a class="nav-lab <?= $activePage === 'lab' ? 'active' : '' ?>" href="buildlab.php" <?= $activePage === 'lab' ? 'aria-current="page"' : '' ?>>Build Lab <span aria-hidden="true">↗</span></a>
    <a href="simulation.php" style="background: rgba(2, 2, 168, 0.4); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px;">3D WebGL Sim <span aria-hidden="true">⚡</span></a>
    <a href="index.php" style="background: var(--teal); color: #fff; border-radius: 8px; font-weight: 700;">Modern Portal &rarr;</a>
  </nav>
</header>
<main class="site-main">
