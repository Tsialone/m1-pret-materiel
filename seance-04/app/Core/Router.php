<?php

namespace App\Core;
use App\Controllers\Contoller;
class Router extends Contoller
{
   public function repartir(Request $request): void
    {
        $chemin = $request->chemin();
        $methode = $request->methode();

        $routes = require $this->path;
        $chemin_connu = false;
//        echo count($routes);

        foreach ($routes as [$methode_route, $motif, $action]) {
            if (!is_array($action)) continue;
            if (count($action) !== 2) continue;
            if (!class_exists($action[0])) continue;
//            echo "<p>tonge eto: " . $chemin . " motif: " . $motif . " action: " . $action[1]. " </p>";
            if (preg_match($motif, $chemin, $trouve) !== 1) continue;
            $chemin_connu = true;
            if ($methode_route !== $methode) continue;
            array_shift($trouve);
            $fonction = $action[1];
            $classeInstance = new $action[0]();
            if (method_exists($classeInstance, $fonction)) {
                $classeInstance->$fonction(...array_map(fn($result) => $result, $trouve));
            }
            return;
        }

        if ($chemin_connu) {
            $this->erreur(403, 'Méthode non autorisée pour cette adresse.');
        }
      $this->erreur(400, 'Page introuvable.');
    }

    public function __construct(string $path)
    {
        $this->path = $path;
    }

    private string $path {
        get {
            return $this->path;
        }
        set {
            if (!is_file($value)) {
                throw  new \RuntimeException('Vous devez définir le fichier "' . $value . '"');
            }
            $this->path = $value;
        }
    }


}