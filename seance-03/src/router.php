<?php
function erreur($code , $message)
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'message' => $message
    ]);
    exit;

}
function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $motif, $action]) {
        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($trouve);
        $action(...array_map(fn($result) => $result, $trouve));
        return;
    }

    if ($chemin_connu) {
         erreur(403, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(400, 'Page introuvable.');
}