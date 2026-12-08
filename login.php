<?php
require_once __DIR__ . "/config.php";

// Déjà connecté : on envoie vers la bonne page
if (!empty($_SESSION["user"])) {
    rediriger("/index.php");
}

$erreur = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $mdp = $_POST["mot_de_passe"] ?? "";

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($mdp, $user["mot_de_passe"])) {
        session_regenerate_id(true);
        $_SESSION["user"] = [
            "id" => $user["id"],
            "nom" => $user["nom"],
            "role" => $user["role"],
        ];
        // Redirection selon le rôle
        rediriger($user["role"] === "admin" ? "/admin/index.php" : "/dashboard.php");
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}

$titre = "Connexion";
include __DIR__ . "/includes/header.php";
?>
<div class="carte petite">
  <h1>Connexion</h1>
  <?php if ($erreur): ?><p class="flash erreur"><?= h($erreur) ?></p><?php endif; ?>
  <form method="post">
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Mot de passe</label>
    <input type="password" name="mot_de_passe" required>
    <button type="submit">Se connecter</button>
  </form>
  <p>Pas de compte ? <a href="<?= BASE_URL ?>/register.php">S'inscrire</a></p>
</div>
<?php include __DIR__ . "/includes/footer.php"; ?>
