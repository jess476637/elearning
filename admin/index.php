<?php
require_once __DIR__ . "/../config.php";
exiger_admin();

$nb_etudiants = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'etudiant'")->fetchColumn();
$nb_cours = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$nb_insc = $pdo->query("SELECT COUNT(*) FROM inscriptions")->fetchColumn();

// Suivi : une ligne par étudiant et par cours
$suivi = $pdo->query(
    "SELECT u.nom, u.email, c.titre, i.lu, i.score, i.total,
            (i.lu * 50 + (i.score IS NOT NULL) * 50) AS progression
     FROM inscriptions i
     JOIN users u ON u.id = i.user_id
     JOIN courses c ON c.id = i.course_id
     ORDER BY u.nom, c.titre"
)->fetchAll();

$titre = "Suivi des étudiants";
include __DIR__ . "/../includes/header.php";
?>
<h1>Tableau de bord administrateur</h1>

<div class="stats">
  <div class="carte"><strong><?= (int)$nb_etudiants ?></strong><span>Étudiants</span></div>
  <div class="carte"><strong><?= (int)$nb_cours ?></strong><span>Cours</span></div>
  <div class="carte"><strong><?= (int)$nb_insc ?></strong><span>Inscriptions</span></div>
</div>

<h2>Progression des étudiants</h2>
<?php if (!$suivi): ?>
  <p class="vide">Aucune inscription pour le moment.</p>
<?php else: ?>
<div class="defile">
<table>
  <tr><th>Étudiant</th><th>Email</th><th>Cours</th><th>Lecture</th><th>Quiz</th><th>Progression</th></tr>
  <?php foreach ($suivi as $s): ?>
  <tr>
    <td><?= h($s["nom"]) ?></td>
    <td><?= h($s["email"]) ?></td>
    <td><?= h($s["titre"]) ?></td>
    <td><?= $s["lu"] ? "Terminée" : "En cours" ?></td>
    <td><?= $s["score"] !== null ? (int)$s["score"] . " / " . (int)$s["total"] : "Non passé" ?></td>
    <td>
      <div class="barre"><div style="width: <?= (int)$s["progression"] ?>%"></div></div>
      <small><?= (int)$s["progression"] ?> %</small>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php endif; ?>
<?php include __DIR__ . "/../includes/footer.php"; ?>
