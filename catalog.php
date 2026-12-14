<?php
// Étape 4 : une première page PHP. Le serveur fabrique le HTML, le navigateur ne reçoit que le résultat.
// Niveaux : ★ facile, ★★ moyen. Fais d'abord les TODO ★, dans l'ordre de la page de l'étape 4, puis les ★★.

$pageTitle = 'Catalogue';

// Écrits à la main pour l'instant : à l'étape 5, les Pokémon viendront de la base de données.
$pokemons = [
    ['id' => 1, 'name' => 'Bulbizarre', 'type' => 'Plante'],
    ['id' => 4, 'name' => 'Salamèche', 'type' => 'Feu'],
    ['id' => 7, 'name' => 'Carapuce', 'type' => 'Eau'],
    ['id' => 25, 'name' => 'Pikachu', 'type' => 'Électrik'],
];
// TODO ★ Étape 5 : remplace ce tableau écrit à la main par les Pokémon de la base.
//        Pourquoi, découpage et indices : page de l'étape 5, section « Le catalogue depuis la base ».

// TODO ★★ À toi de jouer : colle ici le haut de la page (partials/header.php). Pourquoi, découpage et indices : page de l'étape 4, section « L'en-tête ».
?>
<p class="status"><!-- TODO ★ À toi de jouer : le nombre de Pokémon de $pokemons. Pourquoi, découpage et indices : page de l'étape 4, section « Le nombre de Pokémon ». --> Pokémon</p>
<ul class="grid">
  <!-- TODO ★ À toi de jouer : une carte par Pokémon (une boucle foreach autour du <li> ci-dessous), puis le numéro sur trois chiffres. Pourquoi, découpage et indices : page de l'étape 4, sections « Une carte par Pokémon » et « Le numéro sur trois chiffres ». -->
  <li>
    <div class="card">
      <span class="card-number">#001</span>
      <img class="card-image" src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/1.png" alt="" width="72" height="72">
      <span class="card-name">Bulbizarre</span>
    </div>
  </li>
</ul>
<?php // TODO ★★ À toi de jouer : colle ici le bas de la page (partials/footer.php). Pourquoi, découpage et indices : page de l'étape 4, section « Le pied de page ». ?>
