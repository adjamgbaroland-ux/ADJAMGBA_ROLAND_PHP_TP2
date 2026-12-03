<?php
// ==================================================
// EXERCICE 3 : PERFORMANCES D'UNE BOUTIQUE (TABLEAUX)
// ==================================================
function h(string $t): string { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); }
function fcfa(float $n): string { return number_format($n, 0, ',', ' ') . ' FCFA'; }

// 1. TABLEAU ASSOCIATIF DES PRODUITS
$produits = [
    ['nom' => 'Clavier',    'prix' => 5000,  'quantite' => 8],
    ['nom' => 'Souris',     'prix' => 3000,  'quantite' => 12],
    ['nom' => 'Écran',      'prix' => 75000, 'quantite' => 4],
    ['nom' => 'Casque',     'prix' => 8000,  'quantite' => 6],
    ['nom' => 'Clé USB',    'prix' => 4000,  'quantite' => 15],
    ['nom' => 'Disque dur', 'prix' => 35000, 'quantite' => 3],
];

// 2 ET 3. CHIFFRE D'AFFAIRES PAR PRODUIT ET TOTAL
$caTotal = 0;
foreach ($produits as $i => $p) {
    $produits[$i]['ca'] = $p['prix'] * $p['quantite'];
    $caTotal += $produits[$i]['ca'];
}

// 4, 5 ET EXIGENCES : MEILLEUR CA, PLUS VENDU, MOINS VENDU
$topCa = $topQte = $minQte = $produits[0];
foreach ($produits as $p) {
    if ($p['ca'] > $topCa['ca']) { $topCa = $p; }
    if ($p['quantite'] > $topQte['quantite']) { $topQte = $p; }
    if ($p['quantite'] < $minQte['quantite']) { $minQte = $p; }
}

// 6. NOMBRE DE PRODUITS ET CA MOYEN
$nbProduits = count($produits);
$caMoyen = $caTotal / $nbProduits;

// QUANTITE >= 8
$populaires = array_filter($produits, fn($p) => $p['quantite'] >= 8);

// DEFI : RECHERCHE PAR NOM (INSENSIBLE A LA CASSE)
$q = trim($_GET['q'] ?? '');
$trouves = [];
if ($q !== '') {
    foreach ($produits as $p) {
        if (str_contains(mb_strtolower($p['nom']), mb_strtolower($q))) { $trouves[] = $p; }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Exercice 3 - Performances de la boutique</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="ex3">
<!-- ================================================== -->
<!-- NAVIGATION                                          -->
<!-- ================================================== -->
<nav>
  <a href="../Exercice_1_Conditions/exercice1.php">1. Conditions</a>
  <a href="../Exercice_2_Boucles/exercice2.php">2. Boucles</a>
  <a class="actif" href="exercice3.php">3. Tableaux</a>
</nav>
<main>
  <h1>Performances de la boutique</h1>
  <p class="sous-titre">Analyse des ventes de la journée.</p>

  <!-- ================================================== -->
  <!-- INDICATEURS CLES                                    -->
  <!-- ================================================== -->
  <section class="carte">
    <div class="stats">
      <div class="stat"><b><?= fcfa($caTotal) ?></b><span>chiffre d'affaires total</span></div>
      <div class="stat"><b><?= $nbProduits ?></b><span>produits différents vendus</span></div>
      <div class="stat"><b><?= fcfa($caMoyen) ?></b><span>CA moyen par produit</span></div>
      <div class="stat"><b><?= h($topCa['nom']) ?></b><span>meilleur CA (<?= fcfa($topCa['ca']) ?>)</span></div>
      <div class="stat"><b><?= h($topQte['nom']) ?></b><span>plus vendu (<?= $topQte['quantite'] ?> unités)</span></div>
      <div class="stat"><b><?= h($minQte['nom']) ?></b><span>moins vendu (<?= $minQte['quantite'] ?> unités)</span></div>
    </div>
  </section>

  <!-- ================================================== -->
  <!-- LISTE DES PRODUITS                                  -->
  <!-- ================================================== -->
  <section class="carte">
    <h2>Liste des produits</h2>
    <div class="defile"><table>
      <tr><th>Produit</th><th class="num">Prix unitaire</th><th class="num">Quantité</th><th class="num">Chiffre d'affaires</th></tr>
      <?php foreach ($produits as $p): ?>
      <tr class="<?= $p['nom'] === $topCa['nom'] ? 'top' : '' ?>">
        <td><?= h($p['nom']) ?></td><td class="num"><?= fcfa($p['prix']) ?></td>
        <td class="num"><?= $p['quantite'] ?></td><td class="num"><?= fcfa($p['ca']) ?></td>
      </tr>
      <?php endforeach; ?>
    </table></div>
  </section>

  <!-- ================================================== -->
  <!-- PRODUITS VENDUS EN QUANTITE >= 8                    -->
  <!-- ================================================== -->
  <section class="carte">
    <h2>Produits vendus en quantité supérieure ou égale à 8</h2>
    <?php foreach ($populaires as $p): ?>
      <span class="badge" style="margin:0 6px 6px 0"><?= h($p['nom']) ?> (<?= $p['quantite'] ?>)</span>
    <?php endforeach; ?>
  </section>

  <!-- ================================================== -->
  <!-- RECHERCHE D'UN PRODUIT (DEFI)                       -->
  <!-- ================================================== -->
  <form class="carte" method="get">
    <h2>Rechercher un produit</h2>
    <label for="q">Nom du produit</label>
    <input type="text" id="q" name="q" value="<?= h($q) ?>" placeholder="Exemple : clavier">
    <button class="btn" type="submit">Rechercher</button>
    <?php if ($q !== ''): ?>
      <?php if ($trouves): foreach ($trouves as $p): ?>
        <div class="msg ok" style="margin-top:16px"><?= h($p['nom']) ?> : <?= fcfa($p['prix']) ?> l'unité, <?= $p['quantite'] ?> vendus, chiffre d'affaires de <?= fcfa($p['ca']) ?>.</div>
      <?php endforeach; else: ?>
        <div class="msg ko" style="margin-top:16px">Aucun produit ne correspond à « <?= h($q) ?> ».</div>
      <?php endif; ?>
    <?php endif; ?>
  </form>
</main>
</body>
</html>
