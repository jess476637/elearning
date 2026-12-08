<?php
require_once __DIR__ . "/config.php";

if (empty($_SESSION["user"])) {
    rediriger("/login.php");
}
rediriger($_SESSION["user"]["role"] === "admin" ? "/admin/index.php" : "/dashboard.php");
