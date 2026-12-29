<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function require_login() {
    if (empty($_SESSION['user_id'])) {
        header("Location: /StyleVault_Digital_Wardrobe/auth/login.php");
        exit;
    }
}
