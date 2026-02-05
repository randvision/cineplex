<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db_connect.php'; 

if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {

    list($selector, $validator) = explode(':', $_COOKIE['remember_me']);

    $sql = "SELECT * FROM user_tokens WHERE selector = ? AND expiry > NOW() LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $selector);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $token_row = $result->fetch_assoc();

        if (password_verify($validator, $token_row['hashed_validator'])) {
            $user_id = $token_row['user_id'];
            $user_query = "SELECT username, user_type FROM users WHERE id = $user_id";
            $user_result = $conn->query($user_query);
            if ($user_result->num_rows > 0) {
                $user_data = $user_result->fetch_assoc();

                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $user_data['username'];
                $_SESSION['user_type'] = $user_data['user_type']; 

                if ($user_data['user_type'] === 'admin') {
                    if (basename($_SERVER['PHP_SELF']) != 'admin_dashboard.php') {
                        header("Location: users/admin_dashboard.php"); 
                        exit();
                    }
                }
            }
        }
    }
}
?>