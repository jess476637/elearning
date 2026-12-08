<?php
require_once __DIR__ . "/config.php";
exiger_etudiant();
$uid = $_SESSION["user"]["id"];
$cid = (int)($_GET["id"] ?? 0);

// L'étudiant doit être inscrit au cours
$stmt = $pdo->prepare(
    "SELECT c.*, i.lu, i.score, i.total
     FROM courses c
     JOIN inscriptions i ON i.course_id = c.id AND i.user_id = ?
     WHERE c.id = ?"
);
$stmt->execute([$uid, $cid]);
$cours = $stmt->fetch();
if (!$cours) {
    message("Cours introuvable ou non inscrit.", "erreur");
    rediriger("/dashboard.php");
}

// Marquer la lecture comme terminée
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("UPDATE inscriptions SET lu = 1 WHERE user_id = ? AND course_id = ?");
    $stmt->execute([$uid, $cid]);
    message("Lecture terminée.");
    rediriger("/course.php?id=" . $cid);
}

$stmt = $pdo->prepare("SELECT COUNT(*) FROM questions WHERE course_id = ?");
$stmt->execute([$cid]);
$nb_questions = (int)$stmt->fetchColumn();

$titre = $cours["titre"];
include __DIR__ . "/includes/header.php";
?>
<p><a href="<?= BASE_URL ?>/dashboard.php">&larr; Retour à l'accueil</a></p>
<div class="carte">
  <h1><?= h($cours["titre"]) ?></h1>
  <div class="contenu"><?= nl2br(h($cours["contenu"])) ?></div>

  <?php if ($cours["lu"]): ?>
    <p class="flash ok">Lecture terminée.</p>
  <?php else: ?>
    <form method="post"><button type="submit">J'ai terminé la lecture</button></form>
  <?php endif; ?>
</div>

<div class="carte">
  <h2>Quiz</h2>
  <?php if ($nb_questions === 0): ?>
    <p class="vide">Pas encore de quiz pour ce cours.</p>
  <?php else: ?>
    <?php if ($cours["score"] !== null): ?>
      <p>Dernier score : <strong><?= (int)$cours["score"] ?> / <?= (int)$cours["total"] ?></strong></p>
    <?php endif; ?>
    <a class="bouton" href="<?= BASE_URL ?>/quiz.php?id=<?= $cid ?>">
      <?= $cours["score"] !== null ? "Refaire le quiz" : "Passer le quiz" ?>
    </a>
  <?php endif; ?>
</div>
<?php include __DIR__ . "/includes/footer.php"; ?>
