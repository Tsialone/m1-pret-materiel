<?php

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';
require  __DIR__ . '/../app/helpers.php';
print  (is_file(__DIR__ . '/../vendor/autoload.php'));

use App\Models\Equipement;
use App\Models\Pret;

$total = 0;
$reussis = 0;

function verifier(bool $condition, string $message): void
{
    global $total, $reussis;
    $total++;

    if ($condition) {
        $reussis++;
        echo "[OK] $message\n";
    } else {
        echo "[ÉCHEC] $message\n";
    }
}

// 1. Equipement::tous() sans recherche
$tous = Equipement::tous();
verifier(count($tous) > 0, 'Equipement::tous() sans recherche retourne des équipements');

// 2. Equipement::tous() avec recherche
$motCle = mb_substr($tous[0]['designation'], 0, 4, 'UTF-8');
$filtres = Equipement::tous($motCle);
verifier(
    count($filtres) > 0 && count($filtres) <= count($tous),
    "Equipement::tous('$motCle') filtre les résultats"
);

// 3. Equipement::trouver() avec un identifiant existant
$premierId = (int) $tous[0]['id'];
$trouve = Equipement::trouver($premierId);
verifier(
    is_array($trouve) && (int) $trouve['id'] === $premierId,
    "Equipement::trouver($premierId) retourne l'équipement existant"
);

// 4. Equipement::trouver() avec un identifiant inexistant
verifier(
    Equipement::trouver(999999) === false,
    'Equipement::trouver(999999) retourne false pour un identifiant inexistant'
);

// 5. Equipement::disponibles()
$disponibles = Equipement::disponibles();
$tousDisponibles = count($disponibles) > 0;
foreach ($disponibles as $eq) {
    if ($eq['etat'] !== 'Disponible') {
        $tousDisponibles = false;
        break;
    }
}
verifier($tousDisponibles, 'Equipement::disponibles() ne retourne que des équipements disponibles');

$idDispo = (int) $disponibles[0]['id'];

// 6. Pret::valider() avec un cas valide
$valide = [
    'nom' => 'Alice Test',
    'email' => 'alice.test@example.com',
    'date_sortie' => '2026-12-29',
    'date_retour' => '2026-12-31',
    'equipement_id' => $idDispo,
];
verifier(
    Pret::valider($valide) === [],
    'Pret::valider() accepte un prêt valide sans erreur'
);

// 7. Pret::valider() avec un e-mail invalide
$emailInvalide = $valide;
$emailInvalide['email'] = 'pas-un-email';
$erreursEmail = Pret::valider($emailInvalide);
verifier(
    isset($erreursEmail['email']),
    'Pret::valider() rejette un e-mail invalide'
);

// 8. Pret::enregistrer() suivi du changement d'état vers « Prêté »
Pret::enregistrer($valide);
$apresPret = Equipement::trouver($idDispo);
verifier(
    is_array($apresPret) && $apresPret['etat'] === 'Prêté',
    "Pret::enregistrer() fait passer l'équipement $idDispo à l'état « Prêté »"
);

// 9. Pret::valider() avec un équipement déjà prêté
$erreursPrete = Pret::valider($valide);
verifier(
    isset($erreursPrete['equipement_id']),
    'Pret::valider() rejette un équipement déjà prêté'
);

// 10. Pret::rendre() suivi du retour à « Disponible »
$prets = Pret::deEquipement($idDispo);
$dernierPretId = (int) $prets[0]['id'];
$rendu = Pret::rendre($dernierPretId);
$apresRetour = Equipement::trouver($idDispo);
verifier(
    $rendu !== null && is_array($apresRetour) && $apresRetour['etat'] === 'Disponible',
    "Pret::rendre($dernierPretId) remet l'équipement $idDispo à l'état « Disponible »"
);

echo "\nRésultat : $reussis / $total vérifications réussies.\n";
exit($reussis === $total ? 0 : 1);
