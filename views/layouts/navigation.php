<?php
/**
 * Public Navigation Bar Layout
 */

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Response;

$activePage = $activePage ?? '';
?>
<header class="navbar">
    <nav class="container nav-container" aria-label="Main navigation">
        <!-- Brand -->
        <a class="brand-link" href="<?= Response::url('') ?>" aria-label="EnriQclassroom Home">
            <span class="brand-badge">EQ</span>
            <span class="brand-text">
                Enri<span>Q</span>classroom
                <small class="brand-sub">SHS ICT PLATFORM</small>
            </span>
        </a>

        <!-- Mobile Drawer Toggle -->
        <button class="mobile-toggle" id="mobileToggle" type="button" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="navLinks">
            <svg class="icon icon-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
            <svg class="icon icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>

        <!-- Navigation Links -->
        <ul class="nav-links" id="navLinks">
            <li><a class="nav-item <?= $activePage === 'home' ? 'active' : '' ?>" href="<?= Response::url('') ?>" <?= $activePage === 'home' ? 'aria-current="page"' : '' ?>>Home</a></li>
            <li><a class="nav-item <?= $activePage === 'learning' ? 'active' : '' ?>" href="<?= Response::url('learning-hub.php') ?>" <?= $activePage === 'learning' ? 'aria-current="page"' : '' ?>>Learning</a></li>
            <li><a class="nav-item <?= $activePage === 'sheets' ? 'active' : '' ?>" href="<?= Response::url('learning-sheets.php') ?>" <?= $activePage === 'sheets' ? 'aria-current="page"' : '' ?>>Sheets</a></li>
            <li><a class="nav-item <?= $activePage === 'activities' ? 'active' : '' ?>" href="<?= Response::url('interactive-activities.php') ?>" <?= $activePage === 'activities' ? 'aria-current="page"' : '' ?>>Activities</a></li>
            <li><a class="nav-item <?= $activePage === 'simulation' ? 'active' : '' ?>" href="<?= Response::url('hardware-simulation-hub.php') ?>" <?= $activePage === 'simulation' ? 'aria-current="page"' : '' ?>>Hardware 3D</a></li>
            <li><a class="nav-item <?= $activePage === 'knowledge' ? 'active' : '' ?>" href="<?= Response::url('knowledge-library.php') ?>" <?= $activePage === 'knowledge' ? 'aria-current="page"' : '' ?>>Knowledge</a></li>
            <li><a class="nav-item <?= $activePage === 'assistant' ? 'active' : '' ?>" href="<?= Response::url('ai-assistant.php') ?>" <?= $activePage === 'assistant' ? 'aria-current="page"' : '' ?>>Assistant</a></li>
            <li><a class="nav-item <?= $activePage === 'about' ? 'active' : '' ?>" href="<?= Response::url('about.php') ?>" <?= $activePage === 'about' ? 'aria-current="page"' : '' ?>>About</a></li>
            <li><a class="nav-item <?= $activePage === 'contact' ? 'active' : '' ?>" href="<?= Response::url('contact.php') ?>" <?= $activePage === 'contact' ? 'aria-current="page"' : '' ?>>Contact</a></li>

            <li class="nav-auth-group">
                <?php if (Auth::check()): ?>
                    <a class="btn btn-primary btn-sm" href="<?= Response::url('dashboard.php') ?>">Dashboard</a>
                    <form action="<?= Response::url('logout.php') ?>" method="POST" style="margin: 0; display: contents;">
                        <?= CSRF::field() ?>
                        <button class="btn btn-dark btn-sm" type="submit">Sign Out</button>
                    </form>
                <?php else: ?>
                    <a class="btn btn-dark btn-sm" href="<?= Response::url('login.php') ?>">Sign In</a>
                    <a class="btn btn-primary btn-sm" href="<?= Response::url('register.php') ?>">Register</a>
                <?php endif; ?>
            </li>
        </ul>
    </nav>
</header>
<div class="nav-backdrop" id="navBackdrop" aria-hidden="true"></div>

<!-- Sticky Mobile Bottom Quick-Navigation Bar (< 1024px) -->
<nav class="mobile-sticky-bar" aria-label="Mobile quick navigation">
    <a class="mobile-sticky-item <?= $activePage === 'home' ? 'active' : '' ?>" href="<?= Response::url('') ?>">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        <span>Home</span>
    </a>
    <a class="mobile-sticky-item <?= $activePage === 'learning' ? 'active' : '' ?>" href="<?= Response::url('learning-hub.php') ?>">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        <span>Learning</span>
    </a>
    <a class="mobile-sticky-item <?= $activePage === 'simulation' ? 'active' : '' ?>" href="<?= Response::url('hardware-simulation-hub.php') ?>">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/></svg>
        <span>3D Lab</span>
    </a>
    <a class="mobile-sticky-item <?= $activePage === 'assistant' ? 'active' : '' ?>" href="<?= Response::url('ai-assistant.php') ?>">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        <span>Assistant</span>
    </a>
    <button class="mobile-sticky-item mobile-sticky-trigger" type="button" data-mobile-menu-trigger aria-label="Toggle full navigation menu">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        <span>Menu</span>
    </button>
</nav>
