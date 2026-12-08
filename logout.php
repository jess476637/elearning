<?php
require_once __DIR__ . "/config.php";

$_SESSION = [];
session_destroy();

session_start();
message("Vous avez été déconnecté.");
rediriger("/login.php");
