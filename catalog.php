<?php

// Étape 4 : une première page PHP. Le serveur fabrique le HTML, le navigateur ne reçoit que le résultat.
// Niveaux : ★ facile, ★★ moyen. Fais les TODO dans l'ordre de leurs numéros : 1, 2 et 3 (★), puis 4 et 5 (★★).

require __DIR__ . '/src/db.php';
require __DIR__ . '/src/pokemon.php';

$pageTitle = 'Catalogue';
$pokemons = findAllPokemons(getDb());

require __DIR__ . '/partials/header.php';
?>

<p class="status"><?= count($pokemons) ?> Pokémon</p>

<ul class="grid">
  <?php foreach ($pokemons as $pokemon): ?>
    <li>
      <div class="card">
        <span class="card-number">#<?= $pokemon['number'] ?></span>
        <img
          class="card-image"
          src="<?= htmlspecialchars($pokemon['image'], ENT_QUOTES, 'UTF-8') ?>"
          alt=""
          width="72"
          height="72"
        >
        <span class="card-name"><?= htmlspecialchars($pokemon['name'], ENT_QUOTES, 'UTF-8') ?></span>
      </div>
    </li>
  <?php endforeach; ?>
</ul>

<?php require __DIR__ . '/partials/footer.php'; ?>