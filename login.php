<?php
require 'config.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Regular expression cleans out non-standard whitespace strings
    $username = preg_replace('/[\x00-\x1F\x7F\xA0]/u', '', trim($_POST['username']));
    $password = preg_replace('/[\x00-\x1F\x7F\xA0]/u', '', trim($_POST['password']));
    $role = $_POST['role'];

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND role = ?");
        $stmt->execute([$username, $role]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['associated_id'] = $user['associated_id'];

            header("Location: index.php"); 
            exit;
        } else {
            $error = "Invalid credentials or role selection.";
        }
    } else {
        $error = "Please fill in all security fields.";
    }
}
?>