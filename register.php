<?php
require_once __DIR__ . "/config.php";

$erreur = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mdp = $_POST["mot_de_passe"] ?? "";

    if ($nom === "" || $email === "" || $mdp === "") {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse email invalide.";
    } elseif (strlen($mdp) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erreur = "Cet email est déjà utilisé.";
        } else {
            // Le mot de passe est haché : jamais enregistré en clair
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nom, email, mot_de_passe, role) VALUES (?, ?, ?, 'etudiant')");
            $stmt->execute([$nom, $email, $hash]);
            message("Compte créé. Tu peux te connecter.");
            rediriger("/login.php");
        }
    }
}

$titre = "Inscription";
include __DIR__ . "/includes/header.php";
?>
<div class="carte petite">
  <h1>Créer un compte étudiant</h1>
  <?php if ($erreur): ?><p class="flash erreur"><?= h($erreur) ?></p><?php endif; ?>
  <form method="post">
    <label>Nom</label>
    <input type="text" name="nom" value="<?= h($_POST["nom"] ?? "") ?>" required>
    <label>Email</label>
    <input type="email" name="email" value="<?= h($_POST["email"] ?? "") ?>" required>
    <label>Mot de passe (6 caractères minimum)</label>
    <input type="password" name="mot_de_passe" required>
    <button type="submit">S'inscrire</button>
  </form>
  <p>Déjà un compte ? <a href="<?= BASE_URL ?>/login.php">Se connecter</a></p>
</div>
<?php include __DIR__ . "/includes/footer.php"; ?>
