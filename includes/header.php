<?php require_once __DIR__ . "/../config.php"; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($titre ?? "E-learning") ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/style.css">
</head>
<body>
<nav>
  <span class="logo">E-learning</span>
  <div>
  <?php if (!empty($_SESSION["user"])): ?>
    <?php if ($_SESSION["user"]["role"] === "admin"): ?>
      <a href="<?= BASE_URL ?>/admin/index.php">Suivi</a>
      <a href="<?= BASE_URL ?>/admin/courses.php">Cours</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>/dashboard.php">Accueil</a>
    <?php endif; ?>
    <span class="user"><?= h($_SESSION["user"]["nom"]) ?> (<?= h($_SESSION["user"]["role"]) ?>)</span>
    <a class="btn-out" href="<?= BASE_URL ?>/logout.php">Se déconnecter</a>
  <?php else: ?>
    <a href="<?= BASE_URL ?>/login.php">Connexion</a>
    <a href="<?= BASE_URL ?>/register.php">Inscription</a>
  <?php endif; ?>
  </div>
</nav>
<main>
<?php if (!empty($_SESSION["flash"])): ?>
  <p class="flash <?= h($_SESSION["flash"]["type"]) ?>"><?= h($_SESSION["flash"]["texte"]) ?></p>
  <?php unset($_SESSION["flash"]); ?>
<?php endif; ?>
