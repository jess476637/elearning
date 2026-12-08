<?php
require_once __DIR__ . "/../config.php";
exiger_admin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "ajouter") {
        $t = trim($_POST["titre"] ?? "");
        $d = trim($_POST["description"] ?? "");
        $c = trim($_POST["contenu"] ?? "");
        if ($t === "" || $d === "" || $c === "") {
            message("Tous les champs sont obligatoires.", "erreur");
        } else {
            $stmt = $pdo->prepare("INSERT INTO courses (titre, description, contenu) VALUES (?, ?, ?)");
            $stmt->execute([$t, $d, $c]);
            message("Cours ajouté.");
        }
    } elseif ($action === "supprimer") {
        $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->execute([(int)($_POST["id"] ?? 0)]);
        message("Cours supprimé (avec ses questions et inscriptions).");
    }
    rediriger("/admin/courses.php");
}

$cours = $pdo->query(
    "SELECT c.*, (SELECT COUNT(*) FROM questions q WHERE q.course_id = c.id) AS nb_questions,
            (SELECT COUNT(*) FROM inscriptions i WHERE i.course_id = c.id) AS nb_inscrits
     FROM courses c ORDER BY c.id DESC"
)->fetchAll();

$titre = "Gestion des cours";
include __DIR__ . "/../includes/header.php";
?>
<h1>Gestion des cours</h1>

<div class="carte">
  <h2>Ajouter un cours</h2>
  <form method="post">
    <input type="hidden" name="action" value="ajouter">
    <label>Titre</label>
    <input type="text" name="titre" required>
    <label>Description courte</label>
    <input type="text" name="description" maxlength="255" required>
    <label>Contenu du cours</label>
    <textarea name="contenu" rows="8" required></textarea>
    <button type="submit">Ajouter le cours</button>
  </form>
</div>

<h2>Cours existants</h2>
<?php if (!$cours): ?>
  <p class="vide">Aucun cours pour le moment.</p>
<?php else: ?>
<div class="defile">
<table>
  <tr><th>Titre</th><th>Questions</th><th>Inscrits</th><th>Actions</th></tr>
  <?php foreach ($cours as $c): ?>
  <tr>
    <td><?= h($c["titre"]) ?></td>
    <td><?= (int)$c["nb_questions"] ?></td>
    <td><?= (int)$c["nb_inscrits"] ?></td>
    <td class="actions">
      <a class="bouton petit" href="<?= BASE_URL ?>/admin/questions.php?course_id=<?= (int)$c["id"] ?>">Quiz</a>
      <form method="post" onsubmit="return confirm('Supprimer ce cours ?');">
        <input type="hidden" name="action" value="supprimer">
        <input type="hidden" name="id" value="<?= (int)$c["id"] ?>">
        <button type="submit" class="danger petit">Supprimer</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php endif; ?>
<?php include __DIR__ . "/../includes/footer.php"; ?>
