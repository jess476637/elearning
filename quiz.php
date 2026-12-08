<?php
require_once __DIR__ . "/config.php";
exiger_etudiant();
$uid = $_SESSION["user"]["id"];
$cid = (int)($_GET["id"] ?? 0);

// Vérifier l'inscription
$stmt = $pdo->prepare(
    "SELECT c.titre FROM courses c
     JOIN inscriptions i ON i.course_id = c.id AND i.user_id = ?
     WHERE c.id = ?"
);
$stmt->execute([$uid, $cid]);
$cours = $stmt->fetch();
if (!$cours) {
    rediriger("/dashboard.php");
}

$stmt = $pdo->prepare("SELECT * FROM questions WHERE course_id = ? ORDER BY id");
$stmt->execute([$cid]);
$questions = $stmt->fetchAll();

$resultat = null;
if ($_SERVER["REQUEST_METHOD"] === "POST" && $questions) {
    $score = 0;
    foreach ($questions as $q) {
        $reponse = $_POST["q" . $q["id"]] ?? "";
        if ($reponse === $q["bonne_reponse"]) {
            $score++;
        }
    }
    $total = count($questions);
    $stmt = $pdo->prepare("UPDATE inscriptions SET score = ?, total = ? WHERE user_id = ? AND course_id = ?");
    $stmt->execute([$score, $total, $uid, $cid]);
    $resultat = ["score" => $score, "total" => $total];
}

$titre = "Quiz - " . $cours["titre"];
include __DIR__ . "/includes/header.php";
?>
<p><a href="<?= BASE_URL ?>/course.php?id=<?= $cid ?>">&larr; Retour au cours</a></p>
<div class="carte">
  <h1>Quiz : <?= h($cours["titre"]) ?></h1>

  <?php if ($resultat): ?>
    <p class="flash ok">Ton score : <strong><?= $resultat["score"] ?> / <?= $resultat["total"] ?></strong></p>
    <a class="bouton" href="<?= BASE_URL ?>/dashboard.php">Retour à l'accueil</a>
  <?php elseif (!$questions): ?>
    <p class="vide">Pas encore de questions pour ce cours.</p>
  <?php else: ?>
    <form method="post">
      <?php foreach ($questions as $n => $q): ?>
        <div class="question">
          <p><strong><?= $n + 1 ?>. <?= h($q["question"]) ?></strong></p>
          <label class="choix"><input type="radio" name="q<?= (int)$q["id"] ?>" value="A" required> <?= h($q["option_a"]) ?></label>
          <label class="choix"><input type="radio" name="q<?= (int)$q["id"] ?>" value="B"> <?= h($q["option_b"]) ?></label>
          <label class="choix"><input type="radio" name="q<?= (int)$q["id"] ?>" value="C"> <?= h($q["option_c"]) ?></label>
        </div>
      <?php endforeach; ?>
      <button type="submit">Valider mes réponses</button>
    </form>
  <?php endif; ?>
</div>
<?php include __DIR__ . "/includes/footer.php"; ?>
