<?php
/**
 * Shared Page Header Layout
 * Supports both 'public' (sticky topbar) and 'dashboard' (responsive sidebar + topbar) shells.
 */

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/Session.php';
require_once dirname(__DIR__, 2) . '/core/Response.php';
require_once dirname(__DIR__, 2) . '/core/CSRF.php';
require_once dirname(__DIR__, 2) . '/core/Auth.php';

use EnriKlassroom\Core\Session;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Auth;

$rawPageTitle = $pageTitle ?? 'EnriQclassroom';
$pageTitle = isset($pageTitle) ? "{$pageTitle} · EnriQclassroom" : "EnriQclassroom — Senior High School ICT Learning";
$layoutMode = $layoutMode ?? 'public';
$currentUser = Auth::user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0202a8">
    <meta name="csrf-token" content="<?= Response::e(CSRF::token()) ?>">
    <title><?= Response::e($pageTitle) ?></title>

    <!-- Typography Pairing: Plus Jakarta Sans + Inter + JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Application Design System (Auto Cache-Busted v5.5) -->
    <?php $cssVersion = @filemtime(dirname(__DIR__, 2) . '/public/assets/css/app.css') ?: '5.5'; ?>
    <link rel="stylesheet" href="<?= Response::asset('css/app.css') ?>?v=<?= $cssVersion ?>">
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>

<?php if ($layoutMode === 'theater'): ?>
<div class="sim-theater">
<?php elseif ($layoutMode === 'dashboard'): ?>
<div class="dash-shell" id="dashShell">
    <!-- Role-Based Responsive Sidebar -->
    <?php require __DIR__ . '/dashboard-sidebar.php'; ?>

    <!-- Dashboard Workspace -->
    <div class="dash-main">
        <!-- Sticky Dashboard Topbar -->
        <header class="dash-topbar">
            <div class="dash-topbar-left">
                <button class="dash-menu-btn" id="dashMenuBtn" type="button" aria-label="Open workspace navigation" aria-expanded="false" aria-controls="dashSidebar">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
                <button class="dash-collapse-btn" id="dashCollapseBtn" type="button" aria-label="Collapse or expand sidebar" aria-expanded="true" title="Toggle sidebar">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="2"/><line x1="9" y1="3" x2="9" y2="21"/>
                    </svg>
                </button>
                <div class="dash-topbar-title"><?= Response::e($rawPageTitle) ?></div>
            </div>

            <div class="dash-topbar-actions">
                <a class="btn btn-secondary btn-sm" href="<?= Response::url('') ?>">
                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <span>Site Home</span>
                </a>
                <a class="btn btn-primary btn-sm" href="<?= Response::url('hardware-simulation-hub.php') ?>">
                    <span>3D Lab</span>
                </a>
            </div>
        </header>

        <!-- Main Dashboard Content -->
        <main class="dash-content" id="main-content">
            <?php if (Session::hasFlash()): ?>
                <div class="mb-6">
                    <?php foreach (Session::getFlash('success') as $msg): ?>
                        <div class="alert alert-success alert-dismissible" role="alert">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            <div class="alert-body"><?= Response::e($msg) ?></div>
                        </div>
                    <?php endforeach; ?>
                    <?php foreach (Session::getFlash('error') as $msg): ?>
                        <div class="alert alert-error alert-dismissible" role="alert">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            <div class="alert-body"><?= Response::e($msg) ?></div>
                        </div>
                    <?php endforeach; ?>
                    <?php foreach (Session::getFlash('warning') as $msg): ?>
                        <div class="alert alert-warning alert-dismissible" role="alert">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            <div class="alert-body"><?= Response::e($msg) ?></div>
                        </div>
                    <?php endforeach; ?>
                    <?php foreach (Session::getFlash('info') as $msg): ?>
                        <div class="alert alert-info alert-dismissible" role="alert">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            <div class="alert-body"><?= Response::e($msg) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
<?php else: ?>
<div class="site-wrapper">
    <!-- Global Public Navigation -->
    <?php require __DIR__ . '/navigation.php'; ?>

    <!-- Flash Messages Container -->
    <?php if (Session::hasFlash()): ?>
        <div class="container flash-stack">
            <?php foreach (Session::getFlash('success') as $msg): ?>
                <div class="alert alert-success alert-dismissible" role="alert">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <div class="alert-body"><?= Response::e($msg) ?></div>
                </div>
            <?php endforeach; ?>

            <?php foreach (Session::getFlash('error') as $msg): ?>
                <div class="alert alert-error alert-dismissible" role="alert">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <div class="alert-body"><?= Response::e($msg) ?></div>
                </div>
            <?php endforeach; ?>

            <?php foreach (Session::getFlash('warning') as $msg): ?>
                <div class="alert alert-warning alert-dismissible" role="alert">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <div class="alert-body"><?= Response::e($msg) ?></div>
                </div>
            <?php endforeach; ?>

            <?php foreach (Session::getFlash('info') as $msg): ?>
                <div class="alert alert-info alert-dismissible" role="alert">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <div class="alert-body"><?= Response::e($msg) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Main Page Content Container -->
    <main class="main-content" id="main-content">
<?php endif; ?>
