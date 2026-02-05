<?php
session_start();
include 'db_connect.php'; 

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']) ? true : false; 

    $sql = "SELECT * FROM users WHERE username = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_type'] = $row['user_type']; 

            if ($remember) {
                $selector = bin2hex(random_bytes(16));
                $validator = bin2hex(random_bytes(32));
                $hashed_validator = password_hash($validator, PASSWORD_DEFAULT);
                $expiry = date('Y-m-d H:i:s', time() + (86400 * 30)); 

                $insert_sql = "INSERT INTO user_tokens (selector, hashed_validator, user_id, expiry) VALUES (?, ?, ?, ?)";
                $insert_stmt = $conn->prepare($insert_sql);
                $insert_stmt->bind_param("ssis", $selector, $hashed_validator, $row['id'], $expiry);
                $insert_stmt->execute();

                setcookie('remember_me', $selector . ':' . $validator, time() + (86400 * 30), "/", "", false, true); 
            }

            if ($row['user_type'] === 'admin') {
                header("Location: ../index.php");
            } else {
                header("Location: ../index.php");
            }
            exit();

        } else {
            echo "<script>alert('Incorrect Password'); window.location.href='login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Username not found'); window.location.href='login.php';</script>";
        exit();
    }
}
?>