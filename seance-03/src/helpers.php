<?php
function rediriger($url)
{
    header("Location: $url");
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