<?php
// Étape 7, bonus ★★★ : POST delete-team.php (le bouton « Supprimer » de my-teams.php) supprime une équipe.

require __DIR__ . '/src/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    if ($id > 0) {
        $statement = getDb()->prepare('DELETE FROM team WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}

header('Location: my-teams.php' . ($_SERVER['REQUEST_METHOD'] === 'POST' ? '?deleted=1' : ''));
exit;