<?php
$pageTitle = '500 Server Error';
require dirname(__DIR__) . '/layouts/header.php';
?>
<section class="container">
    <div class="error-state">
        <span class="badge badge-danger">500 SERVER ERROR</span>
        <h1>System Error</h1>
        <p>
            <?= \EnriKlassroom\Core\Response::e($errorMessage ?? 'An internal system error occurred. Our engineers and educators have been alerted.') ?>
        </p>
        <div class="flex-wrap-gap" style="justify-content: center;">
            <a class="btn btn-primary" href="<?= \EnriKlassroom\Core\Response::url('') ?>">Return to Homepage</a>
        </div>
    </div>
</section>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
