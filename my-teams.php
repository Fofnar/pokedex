<?php
// Étape 7 : GET my-teams.php affiche les équipes enregistrées, la plus récente en premier.
// Niveaux : ★★ moyen.

require __DIR__ . '/src/db.php';

$pageTitle = 'Mes équipes';

$sql = 'SELECT t.id, t.name, t.created_at, tm.pokemon_id, p.name AS pokemon_name
        FROM team AS t
        JOIN team_member AS tm ON tm.team_id = t.id
        JOIN pokemon AS p ON p.id = tm.pokemon_id
        ORDER BY t.created_at DESC, t.id DESC, tm.position ASC';

$teams = [];

foreach (getDb()->query($sql) as $row) {
    $teamId = (int) $row['id'];
    $teams[$teamId]['name'] = $row['name'];
    $teams[$teamId]['created_at'] = $row['created_at'];
    $teams[$teamId]['members'][] = [
        'id' => (int) $row['pokemon_id'],
        'name' => $row['pokemon_name'],
    ];
}

require __DIR__ . '/partials/header.php';
?>

<?php if (isset($_GET['error'])): ?>
  <p class="toast">Équipe non enregistrée : donnez-lui un nom (40 caractères au plus) et ajoutez au moins un Pokémon.</p>
<?php elseif (isset($_GET['saved'])): ?>
  <p class="toast">Équipe enregistrée !</p>
<?php elseif (isset($_GET['deleted'])): ?>
  <p class="toast">Équipe supprimée.</p>
<?php endif; ?>

<?php if ($teams === []): ?>
  <p class="status">Aucune équipe enregistrée pour l'instant.</p>
<?php endif; ?>

<ul class="saved-teams">
  <?php foreach ($teams as $teamId => $team): ?>
    <li class="saved-team">
      <h2 class="saved-team-name"><?= htmlspecialchars($team['name'], ENT_QUOTES, 'UTF-8') ?></h2>
      <p class="saved-team-date">Enregistrée le <?= date('d/m/Y à H:i', strtotime($team['created_at'])) ?></p>

      <ul class="saved-team-members">
        <?php foreach ($team['members'] as $member): ?>
          <li>
            <img
              src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/<?= $member['id'] ?>.png"
              alt=""
              width="48"
              height="48"
            >
            <?= htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8') ?>
          </li>
        <?php endforeach; ?>
      </ul>

      <form class="saved-team-delete" method="post" action="delete-team.php">
        <input type="hidden" name="id" value="<?= $teamId ?>">
        <button type="submit" class="chip">Supprimer</button>
      </form>
    </li>
  <?php endforeach; ?>
</ul>

<?php require __DIR__ . '/partials/footer.php'; ?>