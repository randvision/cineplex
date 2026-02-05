<?php
session_start(); 
include 'db_connect.php';

if (isset($_POST['signup_btn'])) {

    if (!isset($_POST['csrf']) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        die("CSRF validation failed."); 
    }

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if ($password !== $cpassword) {
        echo "<script>alert('Passwords do not match!'); window.location.href='login.php';</script>";
        exit(); 
    }

    $check_user = "SELECT username FROM users WHERE username='$username' LIMIT 1";
    $result = mysqli_query($conn, $check_user);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Username already taken. Please choose another.'); window.location.href='login.php';</script>";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (username, password, user_type) VALUES (?, ?, 'user')";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $username, $hashed_password);
        
        if ($stmt->execute()) {
            echo "<script>alert('Registration Successful! Please Log In.'); window.location.href='../index.php';</script>";
        } else {
            echo "<script>alert('Something went wrong.'); window.location.href='login.html';</script>";
        }
    }
}

?>