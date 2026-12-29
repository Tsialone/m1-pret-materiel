<?php
function display_flash_message(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['flash_message'])) {
        return;
    }

    $flash = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);

    $alertClass = $flash['type'] === 'success' ? 'alert-success' : 'alert-danger';
    $message = htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8');

    echo <<<HTML
    <div class="alert {$alertClass} alert-dismissible fade show" role="alert">
        {$message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    HTML;
}
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}