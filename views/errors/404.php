<?php
$pageTitle = '404 Not Found';
require dirname(__DIR__) . '/layouts/header.php';
?>
<section class="container">
    <div class="error-state">
        <span class="badge badge-warning">404 NOT FOUND</span>
        <h1>Page Not Found</h1>
        <p>
            <?= \EnriKlassroom\Core\Response::e($errorMessage ?? 'The requested educational resource, module, or sheet could not be located.') ?>
        </p>
        <div class="flex-wrap-gap" style="justify-content: center;">
            <a class="btn btn-primary" href="<?= \EnriKlassroom\Core\Response::url('') ?>">Return to Homepage</a>
            <a class="btn btn-secondary" href="<?= \EnriKlassroom\Core\Response::url('learning-hub.php') ?>">Browse Learning Hub</a>
        </div>
    </div>
</section>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
