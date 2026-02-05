<?php
session_start();

include '../login/db_connect.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$sql_movies = "SELECT m.*, ua.rating as my_rating, ua.watched_at 
               FROM user_activity ua 
               JOIN movies m ON ua.content_id = m.id 
               WHERE ua.user_id = $user_id AND ua.content_type = 'movie'
               ORDER BY ua.watched_at DESC";
$result_movies = $conn->query($sql_movies);

$sql_series = "SELECT s.*, ua.rating as my_rating, ua.watched_at
               FROM user_activity ua
               JOIN series s ON ua.content_id = s.id
               WHERE ua.user_id = $user_id AND ua.content_type = 'series'
               ORDER BY ua.watched_at DESC";
$result_series = $conn->query($sql_series);

function getCleanPath($path) {
    if (empty($path)) return 'https://placehold.co/1920x1080/222/FFF?text=No+Cover';

    if (strpos($path, 'http') === 0) {
        return $path;
    }

    $clean = (strpos($path, '/') === 0) ? substr($path, 1) : $path;

    return '../' . $clean;
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($username); ?>'s Profile | Cineplex</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg-deep: #050505; --bg-surface: #121212; --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1); --nav-glass: rgba(10, 10, 10, 0.6);
            --accent-primary: #6d28d9; --accent-glow: #a855f7; --text-main: #ffffff;
            --text-muted: #9ca3af; --shadow-soft: 0 10px 40px rgba(0,0,0,0.5);
            --danger: #ef4444; --danger-hover: #dc2626;
        }
        body { font-family: 'Outfit', sans-serif; background-color: var(--bg-deep); color: var(--text-main); }
        .container { width: 90%; max-width: 1400px; margin: 0 auto; padding-top: 100px; }
        .profile-header { display: flex; align-items: center; gap: 30px; margin-bottom: 50px; padding-bottom: 30px; border-bottom: 1px solid var(--glass-border); }
        .avatar-circle { width: 100px; height: 100px; background: var(--accent-primary); border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 3rem; font-weight: bold; box-shadow: var(--shadow-soft); text-transform: uppercase; }
        .user-info h1 { margin: 0; font-size: 2.5rem; text-transform: capitalize; }
        .stats { color: var(--text-muted); margin-top: 10px; }

        .btn-logout {
            background-color: var(--danger);
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-logout:hover {
            background-color: var(--danger-hover);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
        }

        .grid-container { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; }
        .movie-card { background: var(--bg-surface); border: 1px solid var(--glass-border); border-radius: 16px; overflow: hidden; position: relative; transition: transform 0.3s; display: block; }
        .movie-card:hover { transform: translateY(-5px); border-color: var(--accent-primary); }
        .poster-wrapper { aspect-ratio: 2/3; overflow: hidden; background: #222; }
        .poster-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        .my-rating-badge { position: absolute; top: 10px; right: 10px;color:rgb(235, 203, 21) ; background:rgba(235, 203, 21, 0.58); padding: 4px 10px; border-radius: 8px; font-weight: bold; font-size: 0.9rem; box-shadow: 0 4px 10px rgba(0,0,0,0.5); }
    </style>
</head>
<body>

    <div style="position: fixed; top: 20px; left: 20px; z-index: 100;">
        <a href="../index.php" style="color: white; text-decoration: none; font-size: 1.2rem; display: flex; align-items: center; gap: 8px; background: rgba(0,0,0,0.5); padding: 8px 15px; border-radius: 30px; border: 1px solid var(--glass-border);">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>
    </div>

    <div class="container">
        <div class="profile-header">
            <div class="avatar-circle">
                <?php echo substr($username, 0, 1); ?>
            </div>
            <div class="user-info">
                <h1><?php echo htmlspecialchars($username); ?></h1>
                <div class="stats">
                    <span>Movies Watched: <strong><?php echo $result_movies->num_rows; ?></strong></span> • 
                    <span>Series Watched: <strong><?php echo $result_series->num_rows; ?></strong></span>
                </div>
            </div>
            <div style="margin-left: auto;">
                <a href="../logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <h2 style="margin-bottom: 20px;">My Watch History</h2>

        <?php if ($result_movies->num_rows == 0 && $result_series->num_rows == 0): ?>
            <div style="text-align: center; padding: 50px; color:rgb(235, 203, 21); background:rgb(235, 203, 21) ; border-radius: 16px;">
                <i class="fas fa-film fa-3x" style="margin-bottom: 15px; opacity: 0.5;"></i>
                <p>You haven't rated or watched any content yet.</p>
            </div>
        <?php else: ?>
            <div class="grid-container">
                <?php while($row = $result_movies->fetch_assoc()): ?>
                <a href="../preview.php?type=movie&id=<?php echo $row['id']; ?>" class="movie-card">
                    <div class="poster-wrapper">
                        <img src="<?php echo getCleanPath($row['poster_image']); ?>" >
                        <div class="my-rating-badge"><i class="fas fa-star"></i> <?php echo $row['my_rating']; ?></div>
                    </div>
                </a>
                <?php endwhile; ?>

                <?php while($row = $result_series->fetch_assoc()): ?>
                <a href="../preview.php?type=series&id=<?php echo $row['id']; ?>" class="movie-card">
                    <div class="poster-wrapper">
                        <img src="<?php echo getCleanPath($row['poster_image']); ?>" >
                        <div class="my-rating-badge"><i class="fas fa-star"></i> <?php echo $row['my_rating']; ?></div>
                    </div>
                </a>
                <?php endwhile; ?>
            </div>

        <?php endif; ?>
    </div>
</body>
</html>