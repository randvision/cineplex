<?php
session_start();
include 'login/db_connect.php'; 

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to rate.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $content_id = intval($_POST['content_id']);
    $type = $_POST['content_type']; 
    $rating = intval($_POST['rating']);

    $stmt = $conn->prepare("INSERT INTO user_activity (user_id, content_id, content_type, rating) VALUES (?, ?, ?, ?) 
                            ON DUPLICATE KEY UPDATE rating = ?");
    $stmt->bind_param("iisii", $user_id, $content_id, $type, $rating, $rating);
    $stmt->execute();
    $stmt->close();

    $avg_query = "SELECT AVG(rating) as average FROM user_activity WHERE content_id = $content_id AND content_type = '$type'";
    $avg_result = $conn->query($avg_query);
    $avg_row = $avg_result->fetch_assoc();
    $new_average = number_format($avg_row['average'], 1);

    $table_name = ($type === 'series') ? 'series' : 'movies';
    $update_sql = "UPDATE $table_name SET user_rating = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("di", $new_average, $content_id);
    $update_stmt->execute();

    header("Location: preview.php?type=$type&id=$content_id&rated=success");
    exit();
}
?>