<?php
require_once __DIR__ . "/config.php";
exiger_etudiant();
$uid = $_SESSION["user"]["id"];

// Inscription à un cours
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cid = (int)($_POST["course_id"] ?? 0);
    $stmt = $pdo->prepare("INSERT IGNORE INTO inscriptions (user_id, course_id) VALUES (?, ?)");
    $stmt->execute([$uid, $cid]);
    message("Inscription au cours réussie.");
    rediriger("/dashboard.php");
}

// Tous les cours + l'état de l'étudiant pour chacun
// progression = 50 % si lu + 50 % si le quiz est passé
$stmt = $pdo->prepare(
    "SELECT c.*, i.id AS insc,
            (IFNULL(i.lu, 0) * 50 + (i.score IS NOT NULL) * 50) AS progression
     FROM courses c
     LEFT JOIN inscriptions i ON i.course_id = c.id AND i.user_id = ?
     ORDER BY c.id DESC"
);
$stmt->execute([$uid]);
$cours = $stmt->fetchAll();

$mes_cours = array_filter($cours, fn($c) => $c["insc"] !== null);
$catalogue = array_filter($cours, fn($c) => $c["insc"] === null);

$titre = "Accueil étudiant";
include __DIR__ . "/includes/header.php";
?>
<h1>Bonjour <?= h($_SESSION["user"]["nom"]) ?></h1>

<h2>Mes cours</h2>
<?php if (!$mes_cours): ?>
  <p class="vide">Tu n'es inscrit à aucun cours. Choisis-en un dans le catalogue ci-dessous.</p>
<?php endif; ?>
<div class="grille">
<?php foreach ($mes_cours as $c): ?>
  <div class="carte">
    <h3><?= h($c["titre"]) ?></h3>
    <p><?= h($c["description"]) ?></p>
    <div class="barre"><div style="width: <?= (int)$c["progression"] ?>%"></div></div>
    <small>Progression : <?= (int)$c["progression"] ?> %</small>
    <a class="bouton" href="<?= BASE_URL ?>/course.php?id=<?= (int)$c["id"] ?>">Ouvrir le cours</a>
  </div>
<?php endforeach; ?>
</div>

<h2>Catalogue des cours</h2>
<?php if (!$catalogue): ?>
  <p class="vide">Aucun autre cours disponible pour le moment.</p>
<?php endif; ?>
<div class="grille">
<?php foreach ($catalogue as $c): ?>
  <div class="carte">
    <h3><?= h($c["titre"]) ?></h3>
    <p><?= h($c["description"]) ?></p>
    <form method="post">
      <input type="hidden" name="course_id" value="<?= (int)$c["id"] ?>">
      <button type="submit">S'inscrire</button>
    </form>
  </div>
<?php endforeach; ?>
</div>
<?php include __DIR__ . "/includes/footer.php"; ?>
