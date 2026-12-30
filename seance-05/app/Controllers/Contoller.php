<?php

namespace App\Controllers;

class Contoller
{
    public function __construct()
    {

    }

    protected function json($message , $data): false|string
    {
        header('Content-type: application/json');
        $resp = [
            'message' => $message,
            'data' => $data
        ];
        return json_encode($resp, JSON_UNESCAPED_UNICODE);
    }

    protected function erreur($code, $message): void
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message]);
    }

    protected function vue($gabarit, $donnees = [], ?string $titre = null): void
    {
        $file = __DIR__ . '/../Views/' . $gabarit . '.php';
        if (is_file($file)) {
            ob_start();
            extract(['data' => $donnees]);
            require $file;
            $contenu = ob_get_clean();
            extract([
                'titre' => $titre,
                'contenu' => $contenu,
            ]);
            require_once __DIR__ . '/../Views/layout.php';
        } else {
            $this->erreur(404, "Page introuvable");
        }
    }

    protected function rediriger($url): void
    {
        header("Location: $url");
    }


}