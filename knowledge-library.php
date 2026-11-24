<?php
/**
 * Knowledge Library Reference Encyclopedia
 */

declare(strict_types=1);

require_once __DIR__ . '/config/environment.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/models/KnowledgeResource.php';

use EnriKlassroom\Core\Response;
use EnriKlassroom\Models\KnowledgeResource;

$search = isset($_GET['search']) && is_string($_GET['search']) ? trim($_GET['search']) : null;
$category = isset($_GET['category']) && is_string($_GET['category']) ? trim($_GET['category']) : null;
$type = isset($_GET['type']) && is_string($_GET['type']) ? trim($_GET['type']) : null;

$resources = KnowledgeResource::all($category, $type, $search);
$categories = KnowledgeResource::getCategories();

$pageTitle = 'Knowledge Base & Encyclopedia';
$activePage = 'knowledge';

require __DIR__ . '/views/layouts/header.php';
?>

<section class="page-header">
    <div class="container">
        <span class="badge badge-primary">DIGITAL REFERENCE ENCYCLOPEDIA</span>
        <h1>Knowledge Base</h1>
        <p>Explore beginner-friendly ICT guides, hardware acronym cheat sheets, terminal command references, and troubleshooting procedures.</p>
    </div>
</section>

<section class="container section-pb">
    <!-- Search & Filter Bar -->
    <div class="card card-compact mb-6">
        <form action="<?= Response::url('knowledge-library.php') ?>" method="GET" class="filter-form">
            <div>
                <label class="form-label" for="search">Search Knowledge Base</label>
                <input class="form-control" type="text" id="search" name="search" value="<?= Response::e($search) ?>" placeholder="e.g. DNS, BIOS, ping, shortcuts, cybersecurity...">
            </div>

            <div>
                <label class="form-label" for="category">Domain Category</label>
                <select class="form-control" id="category" name="category">
                    <option value="All">All Domains</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= Response::e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>>
                            <?= Response::e($cat) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="form-label" for="type">Resource Format</label>
                <select class="form-control" id="type" name="type">
                    <option value="All">All Formats</option>
                    <option value="article" <?= $type === 'article' ? 'selected' : '' ?>>Articles</option>
                    <option value="guide" <?= $type === 'guide' ? 'selected' : '' ?>>Practical Guides</option>
                    <option value="reference" <?= $type === 'reference' ? 'selected' : '' ?>>References</option>
                    <option value="cheatsheet" <?= $type === 'cheatsheet' ? 'selected' : '' ?>>Cheat Sheets</option>
                </select>
            </div>

            <div class="filter-actions">
                <button class="btn btn-primary" type="submit">Search</button>
                <a class="btn btn-secondary" href="<?= Response::url('knowledge-library.php') ?>">Reset</a>
            </div>
        </form>
    </div>

    <!-- Knowledge Articles List -->
    <?php if (empty($resources)): ?>
        <div class="card empty-state">
            <h3 class="mb-2" style="font-size: 1.125rem; color: var(--text-primary);">No reference articles matched</h3>
            <p class="text-sm mb-4">Try broadening your search term or selecting All Domains.</p>
            <a class="btn btn-primary" href="<?= Response::url('knowledge-library.php') ?>">Reset Search</a>
        </div>
    <?php else: ?>
        <div class="stack-lg">
            <?php foreach ($resources as $res): ?>
                <article class="card card-lg">
                    <div class="flex-between mb-3">
                        <span class="badge badge-primary"><?= Response::e($res['category']) ?></span>
                        <span class="badge badge-gray"><?= Response::e($res['resource_type']) ?></span>
                    </div>

                    <h2 class="mb-2" style="font-size: 1.3125rem; color: var(--text-primary);">
                        <?= Response::e($res['title']) ?>
                    </h2>

                    <p class="text-secondary mb-6" style="padding-bottom: 1rem; border-bottom: 1px solid var(--surface-border);">
                        <?= Response::e($res['description']) ?>
                    </p>

                    <div class="lesson-body">
                        <?= Response::markdown($res['link_or_content']) ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
