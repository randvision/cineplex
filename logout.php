<?php
session_start();
include 'login/db_connect.php';

if (isset($_COOKIE['remember_me'])) {
    list($selector, $validator) = explode(':', $_COOKIE['remember_me']);
    $sql = "DELETE FROM user_tokens WHERE selector = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $selector);
    $stmt->execute();

    setcookie('remember_me', '', time() - 3600, '/');
}

session_unset();
session_destroy();

header("Location: login/login.php");
exit();
?>