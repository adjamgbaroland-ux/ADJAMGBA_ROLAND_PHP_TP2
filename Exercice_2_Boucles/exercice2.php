<?php
// ==================================================
// EXERCICE 2 : RESERVATION CINEMA (for, while, do...while)
// L'ETAT EST CONSERVE ENTRE LES REQUETES AVEC LA SESSION
// ==================================================
session_start();
const TOTAL_PLACES = 30;
const PRIX = 2000;
const SEUIL_REDUCTION = 5;
const TAUX_REDUCTION = 0.10;

function h(string $t): string { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); }
function fcfa(float $n): string { return number_format($n, 0, ',', ' ') . ' FCFA'; }

// INITIALISATION (30 PLACES)
if (!isset($_SESSION['vendues'])) {
    $_SESSION['vendues'] = 0;
    $_SESSION['encaisse'] = 0.0;
    $_SESSION['historique'] = [];
}
if (($_POST['action'] ?? '') === 'reset') {
    $_SESSION = [];
    header('Location: exercice2.php');
    exit;
}

$restantes = TOTAL_PLACES - $_SESSION['vendues'];
$journal = [];   // RESULTAT DE CHAQUE CLIENT SERVI

if (($_POST['action'] ?? '') === 'reserver') {
    // ==================================================
    // FILE D'ATTENTE : UNE DEMANDE PAR CLIENT (SEPAREES PAR DES VIRGULES)
    // ==================================================
    $demandes = preg_split('/[\s,;]+/', trim($_POST['places'] ?? ''), -1, PREG_SPLIT_NO_EMPTY);
    $i = 0;

    // ==================================================
    // BOUCLE WHILE : TANT QU'IL RESTE DES PLACES ET DES CLIENTS A SERVIR
    // ==================================================
    while ($restantes > 0 && $i < count($demandes)) {
        $client = $i + 1;
        $n = filter_var($demandes[$i], FILTER_VALIDATE_INT);
        if ($n === false || $n < 1) {
            $journal[] = ['ko', "Client $client : une réservation doit comporter au moins une place."];
        } elseif ($n > $restantes) {
            $journal[] = ['ko', "Client $client : impossible de réserver $n places, il n'en reste que $restantes."];
        } else {
            $montant = $n * PRIX;
            $reduction = $n >= SEUIL_REDUCTION;           // DEFI : -10 % A PARTIR DE 5 PLACES
            if ($reduction) { $montant *= (1 - TAUX_REDUCTION); }
            $_SESSION['vendues'] += $n;
            $_SESSION['encaisse'] += $montant;
            $_SESSION['historique'][] = ['places' => $n, 'montant' => $montant, 'reduction' => $reduction];
            $restantes -= $n;
            $journal[] = ['ok', "Client $client : $n place(s) réservée(s), $restantes restante(s), montant à payer : " . fcfa($montant) . ($reduction ? " (réduction de 10 % appliquée)" : "") . "."];
        }
        $i++;
    }
    if ($i < count($demandes)) {
        $journal[] = ['ko', "Séance complète : " . (count($demandes) - $i) . " demande(s) non traitée(s)."];
    }
}
$complet = ($restantes === 0);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Exercice 2 - Réservation cinéma</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="ex2">
<!-- ================================================== -->
<!-- NAVIGATION                                          -->
<!-- ================================================== -->
<nav>
  <a href="../Exercice_1_Conditions/exercice1.php">1. Conditions</a>
  <a class="actif" href="exercice2.php">2. Boucles</a>
  <a href="../Exercice_3_Tableaux/exercice3.php">3. Tableaux</a>
</nav>
<main>
  <h1>Réservation de places de cinéma</h1>
  <p class="sous-titre">Salle de <?= TOTAL_PLACES ?> places, <?= fcfa(PRIX) ?> la place, 10 % de réduction dès <?= SEUIL_REDUCTION ?> places.</p>
  <?php foreach ($journal as [$etat, $texte]): ?><div class="msg <?= $etat ?>"><?= h($texte) ?></div><?php endforeach; ?>

  <!-- ================================================== -->
  <!-- PLAN DE LA SALLE (BOUCLE WHILE)                     -->
  <!-- ================================================== -->
  <section class="carte">
    <div class="ecran"></div>
    <div class="salle">
      <?php $s = 1; while ($s <= TOTAL_PLACES): ?>
        <div class="siege <?= $s <= $_SESSION['vendues'] ? 'pris' : '' ?>"><?= $s ?></div>
      <?php $s++; endwhile; ?>
    </div>
  </section>

  <!-- ================================================== -->
  <!-- FORMULAIRE OU MESSAGE "SEANCE COMPLETE"             -->
  <!-- ================================================== -->
  <?php if ($complet): ?>
    <div class="msg ko">Séance complète : toutes les places sont réservées.</div>
  <?php else: ?>
  <form class="carte" method="post">
    <input type="hidden" name="action" value="reserver">
    <label for="places">Places demandées par chaque client (<?= $restantes ?> disponibles)</label>
    <input type="text" id="places" name="places" placeholder="Exemple : 3, 5, 2" required>
    <p class="sous-titre" style="margin:6px 0 0">Un nombre par client, séparés par des virgules. Les clients sont servis dans l'ordre tant qu'il reste des places.</p>
    <button class="btn" type="submit">Réserver</button>
  </form>
  <?php endif; ?>

  <!-- ================================================== -->
  <!-- GRILLE DES TARIFS (BOUCLE FOR)                      -->
  <!-- ================================================== -->
  <section class="carte">
    <h2>Tarifs</h2>
    <div class="defile"><table>
      <tr><th>Places</th><th class="num">Montant</th></tr>
      <?php for ($i = 1; $i <= 6; $i++):
        $m = $i * PRIX * ($i >= SEUIL_REDUCTION ? 1 - TAUX_REDUCTION : 1); ?>
        <tr><td><?= $i ?><?= $i >= SEUIL_REDUCTION ? ' (-10 %)' : '' ?></td><td class="num"><?= fcfa($m) ?></td></tr>
      <?php endfor; ?>
    </table></div>
  </section>

  <!-- ================================================== -->
  <!-- HISTORIQUE DES RESERVATIONS (BOUCLE DO...WHILE)     -->
  <!-- ================================================== -->
  <?php if (!empty($_SESSION['historique'])): $k = 0; $nb = count($_SESSION['historique']); ?>
  <section class="carte">
    <h2>Réservations effectuées</h2>
    <div class="defile"><table>
      <tr><th>N°</th><th>Places réservées</th><th class="num">Montant payé</th></tr>
      <?php do { $r = $_SESSION['historique'][$k]; ?>
        <tr><td><?= $k + 1 ?></td><td><?= $r['places'] ?><?= $r['reduction'] ? ' (-10 %)' : '' ?></td><td class="num"><?= fcfa($r['montant']) ?></td></tr>
      <?php $k++; } while ($k < $nb); ?>
    </table></div>
  </section>
  <?php endif; ?>

  <!-- ================================================== -->
  <!-- BILAN                                               -->
  <!-- ================================================== -->
  <section class="carte">
    <h2><?= $complet ? 'Bilan final' : 'Bilan en cours' ?></h2>
    <div class="stats">
      <div class="stat"><b><?= $_SESSION['vendues'] ?></b><span>places vendues</span></div>
      <div class="stat"><b><?= $restantes ?></b><span>places restantes</span></div>
      <div class="stat"><b><?= fcfa($_SESSION['encaisse']) ?></b><span>total encaissé</span></div>
    </div>
    <form method="post"><input type="hidden" name="action" value="reset">
      <button class="btn gris" type="submit">Nouvelle séance</button></form>
  </section>
</main>
</body>
</html>
