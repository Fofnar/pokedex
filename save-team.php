<?php
// Étape 7 : POST save-team.php (le formulaire « Enregistrer l'équipe ») enregistre l'équipe, puis redirige.
// Niveaux : ★ facile, ★★ moyen. Fais les TODO dans l'ordre de leurs numéros (les TODO 3 et 4 sont dans my-teams.php).

require __DIR__ . '/src/db.php';
require __DIR__ . '/src/team.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$team = getTeam();
$rawName = $_POST['name'] ?? '';
$name = is_string($rawName) ? trim($rawName) : '';

// Le nom doit contenir de 1 à 40 caractères, accents compris.
if (preg_match('/\A.{1,40}\z/us', $name) !== 1 || $team === []) {
    header('Location: my-teams.php?error=1', true, 303);
    exit;
}

$db = getDb();
$db->beginTransaction();

try {
    $insertTeam = $db->prepare('INSERT INTO team (name) VALUES (:name)');
    $insertTeam->execute(['name' => $name]);
    $teamId = (int) $db->lastInsertId();

    $insertMember = $db->prepare(
        'INSERT INTO team_member (team_id, pokemon_id, position)
         VALUES (:team_id, :pokemon_id, :position)'
    );

    foreach ($team as $index => $pokemonId) {
        $insertMember->execute([
            'team_id' => $teamId,
            'pokemon_id' => $pokemonId,
            'position' => $index + 1,
        ]);
    }

    $db->commit();
} catch (Throwable $error) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    throw $error;
}

header('Location: my-teams.php?saved=' . $teamId, true, 303);
exit;