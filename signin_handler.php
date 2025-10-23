<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if CSRF token is present and valid
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token validation failed.");
    }

    // Safe to process the form
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    // TODO: Authenticate user logic here
}
?>