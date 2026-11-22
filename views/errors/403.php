<?php
$pageTitle = '403 Forbidden';
require dirname(__DIR__) . '/layouts/header.php';
?>
<section class="container">
    <div class="error-state">
        <span class="badge badge-danger">403 FORBIDDEN</span>
        <h1>Access Restricted</h1>
        <p>
            <?= \EnriKlassroom\Core\Response::e($errorMessage ?? 'You do not have the necessary role permissions to access this administrative or teacher resource.') ?>
        </p>
        <div class="flex-wrap-gap" style="justify-content: center;">
            <a class="btn btn-primary" href="<?= \EnriKlassroom\Core\Response::url('') ?>">Return to Homepage</a>
            <a class="btn btn-secondary" href="<?= \EnriKlassroom\Core\Response::url('dashboard.php') ?>">Go to Dashboard</a>
        </div>
    </div>
</section>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
