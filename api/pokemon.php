<?php
// Étape 5 ★★★ (bonus) : GET api/pokemon.php?id=25 donne un seul Pokémon propre, en JSON.
//   Réponses : 400 si l'id manque ou n'est pas un nombre entier, 404 si aucun Pokémon n'a cet id.
header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/pokemon.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false) {
    http_response_code(400);
    echo json_encode(['error' => 'Identifiant invalide.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$pokemon = findPokemon(getDb(), $id);

if ($pokemon === null) {
    http_response_code(404);
    echo json_encode(['error' => 'Pokémon introuvable.'], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode($pokemon, JSON_UNESCAPED_UNICODE);
