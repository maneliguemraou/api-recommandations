<?php

// =========================
// HEADERS HTTP
// =========================

// Indique que la réponse est au format JSON (API REST)
// . Il annonce qu’il va répondre en JSON
header("Content-Type: application/json; charset=UTF-8");

// Autorise les requêtes depuis n'importe quelle origine (utile pour le front-end)
// → gestion du CORS
header("Access-Control-Allow-Origin: *");


// =========================
// ACCÈS AU FICHIER JSON
// =========================

// Chemin vers le fichier contenant les données
// __DIR__ = dossier actuel du script
$fichier = __DIR__ . "/recommandations.json";

// Vérifie si le fichier existe
if (!file_exists($fichier)) {

    // Code HTTP 500 = erreur serveur
    http_response_code(500);

    // Réponse JSON d’erreur
    echo json_encode(["erreur" => "Fichier JSON introuvable"]);

    // Arrêt du script
    exit;
}


// =========================
// LECTURE ET PARSING JSON
// =========================

// Lecture du fichier + conversion en tableau PHP
$recommandations = json_decode(file_get_contents($fichier), true);

// Vérifie si le JSON est valide
if ($recommandations === null) {

    http_response_code(500);

    echo json_encode(["erreur" => "Erreur de lecture du JSON"]);

    exit;
}


// =========================
// ROUTE : RÉCUPÉRER UNE RECOMMANDATION PAR ID
// =========================
// Exemple : /api/recommandations.php?id=1

if (isset($_GET["id"])) {

    // Conversion sécurisée en entier
    $id = intval($_GET["id"]);

    // Parcours de toutes les recommandations
    foreach ($recommandations as $rec) {

        // Recherche de l'id correspondant
        if ($rec["id"] === $id) {

            // Retour de la recommandation trouvée
            echo json_encode($rec, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }
    }

    // Si aucune correspondance trouvée → erreur 404
    http_response_code(404);
    echo json_encode(["erreur" => "Recommandation non trouvée"]);
    exit;
}


// =========================
// FILTRES DYNAMIQUES (QUERY PARAMETERS)
// =========================

// Récupération des paramètres GET (ou null si non présents)
$categorie = $_GET["categorie"] ?? null;
$sousCategorie = $_GET["sousCategorie"] ?? null;
$public = $_GET["public"] ?? null;


// =========================
// FILTRAGE DES DONNÉES
// =========================

// array_filter permet de garder uniquement les éléments qui respectent les conditions
$resultats = array_filter(
    $recommandations,
    function ($rec) use ($categorie, $sousCategorie, $public) {

        // Filtre catégorie (comparaison insensible à la casse)
        if ($categorie && strtolower($rec["categorie"]) !== strtolower($categorie)) {
            return false;
        }

        // Filtre sous-catégorie
        if ($sousCategorie && strtolower($rec["sousCategorie"]) !== strtolower($sousCategorie)) {
            return false;
        }

        // Filtre public
        if ($public && strtolower($rec["public"]) !== strtolower($public)) {
            return false;
        }

        // Si tous les filtres passent → on garde l’élément
        return true;
    }
);


// =========================
// RÉPONSE FINALE
// =========================

// array_values permet de réindexer le tableau (important pour JSON propre)
echo json_encode(
    array_values($resultats),
    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
);

?>