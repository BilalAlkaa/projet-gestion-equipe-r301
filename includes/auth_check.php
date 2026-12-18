<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); //Démarre ou reprend une session qui existe deja
}

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>