<?php
require_once __DIR__ . "/../config.php";
exiger_admin();

$cid = (int)($_GET["course_id"] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$cid]);
$cours = $stmt->fetch();
if (!$cours) {
    rediriger("/admin/courses.php");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "ajouter") {
        $q = trim($_POST["question"] ?? "");
        $a = trim($_POST["option_a"] ?? "");
        $b = trim($_POST["option_b"] ?? "");
        $c = trim($_POST["option_c"] ?? "");
        $bonne = $_POST["bonne_reponse"] ?? "";
        if ($q === "" || $a === "" || $b === "" || $c === "" || !in_array($bonne, ["A", "B", "C"], true)) {
            message("Remplis tous les champs et choisis la bonne réponse.", "erreur");
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO questions (course_id, question, option_a, option_b, option_c, bonne_reponse)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([$cid, $q, $a, $b, $c, $bonne]);
            message("Question ajoutée.");
        }
    } elseif ($action === "supprimer") {
        $stmt = $pdo->prepare("DELETE FROM questions WHERE id = ? AND course_id = ?");
        $stmt->execute([(int)($_POST["id"] ?? 0), $cid]);
        message("Question supprimée.");
    }
    rediriger("/admin/questions.php?course_id=" . $cid);
}

$stmt = $pdo->prepare("SELECT * FROM questions WHERE course_id = ? ORDER BY id");
$stmt->execute([$cid]);
$questions = $stmt->fetchAll();

$titre = "Quiz - " . $cours["titre"];
include __DIR__ . "/../includes/header.php";
?>
<p><a href="<?= BASE_URL ?>/admin/courses.php">&larr; Retour aux cours</a></p>
<h1>Quiz : <?= h($cours["titre"]) ?></h1>

<div class="carte">
  <h2>Ajouter une question</h2>
  <form method="post">
    <input type="hidden" name="action" value="ajouter">
    <label>Question</label>
    <input type="text" name="question" required>
    <label>Réponse A</label>
    <input type="text" name="option_a" required>
    <label>Réponse B</label>
    <input type="text" name="option_b" required>
    <label>Réponse C</label>
    <input type="text" name="option_c" required>
    <label>Bonne réponse</label>
    <select name="bonne_reponse" required>
      <option value="">-- Choisir --</option>
      <option value="A">A</option>
      <option value="B">B</option>
      <option value="C">C</option>
    </select>
    <button type="submit">Ajouter la question</button>
  </form>
</div>

<h2>Questions existantes</h2>
<?php if (!$questions): ?>
  <p class="vide">Aucune question pour ce cours.</p>
<?php endif; ?>
<?php foreach ($questions as $n => $q): ?>
  <div class="carte">
    <p><strong><?= $n + 1 ?>. <?= h($q["question"]) ?></strong></p>
    <p>A) <?= h($q["option_a"]) ?><br>B) <?= h($q["option_b"]) ?><br>C) <?= h($q["option_c"]) ?></p>
    <p>Bonne réponse : <strong><?= h($q["bonne_reponse"]) ?></strong></p>
    <form method="post" onsubmit="return confirm('Supprimer cette question ?');">
      <input type="hidden" name="action" value="supprimer">
      <input type="hidden" name="id" value="<?= (int)$q["id"] ?>">
      <button type="submit" class="danger petit">Supprimer</button>
    </form>
  </div>
<?php endforeach; ?>
<?php include __DIR__ . "/../includes/footer.php"; ?>
