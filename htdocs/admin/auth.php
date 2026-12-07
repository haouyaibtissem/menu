<?php
// Acces reserve a l'admin (a inclure en premier dans chaque page admin)
require_once __DIR__ . "/../database/config.php";

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit();
}
