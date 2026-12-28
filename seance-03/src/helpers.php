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

function rediriger($url)
{
    header("Location: $url");
}

function flash_message(string $message, string $type = 'error'): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $validType = match ($type) {
        'success' => 'success',
        default   => 'error',
    };
    $_SESSION['flash_message'] = [
        'message' => $message,
        'type'    => $validType,
    ];
}
function vue($gabarit, $donnees = [], ?string $titre = null)
{
    $file = __DIR__ . '/../templates/' . $gabarit . '.php';
    if (is_file($file)) {
        ob_start();
        extract(['data' => $donnees]);
        require $file;
        $contenu = ob_get_clean();
        extract([
            'titre' => $titre,
            'contenu' => $contenu,
        ]);
        require_once  '../templates/layout.php';
    } else {
        erreur(404, "Page introuvable");
        return;
    }
    return;
}

function chemin_courant(): string
{
    $chemin = rtrim($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function erreur($code, $message)
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message]);
    exit;
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}