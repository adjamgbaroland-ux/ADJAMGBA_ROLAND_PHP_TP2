<?php
// ==================================================
// EXERCICE 1 : NOTATION ACADEMIQUE (if, elseif, else, switch)
// ==================================================
function h(string $t): string { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); }

$nom = '';
$saisie = '';
$erreur = '';
$bulletin = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $saisie = trim($_POST['moyenne'] ?? '');
    $valeur = str_replace(',', '.', $saisie);   // ACCEPTE 15,5 OU 15.5

    // VERIFICATIONS DE LA SAISIE
    if ($nom === '') {
        $erreur = "Le nom de l'étudiant est obligatoire.";
    } elseif (!is_numeric($valeur)) {
        $erreur = "La moyenne doit être un nombre (exemple : 14,5).";
    } elseif ((float)$valeur < 0 || (float)$valeur > 20) {
        $erreur = "La moyenne doit être comprise entre 0 et 20.";
    } else {
        $moyenne = (float)$valeur;

        // MENTION (if / elseif / else)
        if ($moyenne < 10) {
            $decision = "Ajourné"; $classe = "ajourne";
        } elseif ($moyenne < 12) {
            $decision = "Passable"; $classe = "passable";
        } elseif ($moyenne < 14) {
            $decision = "Assez bien"; $classe = "";
        } elseif ($moyenne < 16) {
            $decision = "Bien"; $classe = "";
        } else {
            $decision = "Très bien"; $classe = "tres-bien";
        }

        // MESSAGE PERSONNALISE (switch)
        switch ($decision) {
            case "Très bien":  $message = "Félicitations ! Excellent travail."; break;
            case "Ajourné":    $message = "Vous devez reprendre les efforts pour réussir."; break;
            case "Bien":       $message = "Très bon travail, continuez ainsi !"; break;
            case "Assez bien": $message = "Bon résultat, vous pouvez encore progresser."; break;
            default:           $message = "Vous avez validé, mais un effort supplémentaire est possible.";
        }
        $bulletin = compact('nom', 'moyenne', 'decision', 'classe', 'message');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Exercice 1 - Notation académique</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="ex1">
<!-- ================================================== -->
<!-- NAVIGATION                                          -->
<!-- ================================================== -->
<nav>
  <a class="actif" href="exercice1.php">1. Conditions</a>
  <a href="../Exercice_2_Boucles/exercice2.php">2. Boucles</a>
  <a href="../Exercice_3_Tableaux/exercice3.php">3. Tableaux</a>
</nav>
<main>
  <h1>Notation académique</h1>
  <p class="sous-titre">Saisissez le nom et la moyenne générale pour obtenir le bulletin.</p>

  <!-- ================================================== -->
  <!-- FORMULAIRE DE SAISIE                                -->
  <!-- ================================================== -->
  <form class="carte" method="post">
    <?php if ($erreur): ?><div class="msg ko"><?= h($erreur) ?></div><?php endif; ?>
    <label for="nom">Nom de l'étudiant</label>
    <input type="text" id="nom" name="nom" value="<?= h($nom) ?>" required>
    <label for="moyenne">Moyenne générale (sur 20)</label>
    <input type="text" id="moyenne" name="moyenne" value="<?= h($saisie) ?>" inputmode="decimal" required>
    <button class="btn" type="submit">Générer le bulletin</button>
  </form>

  <!-- ================================================== -->
  <!-- BULLETIN RECAPITULATIF                              -->
  <!-- ================================================== -->
  <?php if ($bulletin): ?>
  <section class="carte">
    <h2>Bulletin de notes</h2>
    <table>
      <tr><th>Étudiant</th><td><?= h($bulletin['nom']) ?></td></tr>
      <tr><th>Moyenne</th><td><?= number_format($bulletin['moyenne'], 2, ',', ' ') ?> / 20</td></tr>
      <tr><th>Décision</th><td><span class="badge <?= $bulletin['classe'] ?>"><?= h($bulletin['decision']) ?></span></td></tr>
    </table>
    <div class="msg info" style="margin:16px 0 0"><?= h($bulletin['message']) ?></div>
  </section>
  <?php endif; ?>
</main>
</body>
</html>
