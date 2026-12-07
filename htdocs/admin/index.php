<?php
require_once __DIR__ . "/../database/config.php";

if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin') {
    header("Location: dashboard.php");
    exit();
}

header("Location: ../login.php");
exit();