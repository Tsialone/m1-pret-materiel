<?php
function erreur($code, $message): void
{
//    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message]);
}

function vue($gabarit, $donnees = [], ?string $titre = null): void
{
    $file = __DIR__ . '/Views/' . $gabarit . '.php';
    if (is_file($file)) {
        ob_start();
        $data = is_array($donnees) ? $donnees : [];
        extract($data);
        require $file;
        $contenu = ob_get_clean();
        Flight::render(
            "layout.php",
            [
                'titre' => $titre,
                'contenu' => $contenu,
            ]
        );
    } else {
        erreur(404, "Page introuvable");
    }
}

function flash_message(string $message, string $type = 'error'): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $validType = match ($type) {
        'success' => 'success',
        default => 'error',
    };
    $_SESSION['flash_message'] = [
        'message' => $message,
        'type' => $validType,
    ];
}

/**
 * @throws DateMalformedStringException
 */
function parseDate($date): DateTimeImmutable
{
    return new DateTimeImmutable ($date);
}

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

function e(?string $texte = null): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function rediriger($url): void
{
    Flight::redirect($url);
}