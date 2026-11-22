<?php
$pageTitle = '429 Rate Limit Exceeded';
require dirname(__DIR__) . '/layouts/header.php';
?>
<section class="container">
    <div class="error-state">
        <span class="badge badge-warning">429 RATE LIMIT EXCEEDED</span>
        <h1>Too Many Requests</h1>
        <p>
            <?= \EnriKlassroom\Core\Response::e($errorMessage ?? 'You have submitted too many requests in a short period of time. Please wait a few minutes before trying again.') ?>
        </p>
        <div class="flex-wrap-gap" style="justify-content: center;">
            <a class="btn btn-primary" href="<?= \EnriKlassroom\Core\Response::url('') ?>">Return to Homepage</a>
        </div>
    </div>
</section>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
