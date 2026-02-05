<?php
session_start();
include '../login/db_connect.php';

if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$message = "";

$update_mode = false;
$id = "";
$content_type = "movie";
$title = ""; $year = ""; $rating = "";
$duration = ""; $seasons = "";
$director = ""; $desc = ""; $genres = "";
$poster = ""; $backdrop = ""; $video = "";


if (isset($_GET['edit_id']) && isset($_GET['type'])) {
    $update_mode = true;
    $id = intval($_GET['edit_id']);
    $content_type = $_GET['type'];
    $table = ($content_type === 'series') ? 'series' : 'movies';
    $result = $conn->query("SELECT * FROM $table WHERE id = $id");
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $title = $row['title'];
        $year = $row['release_year'];
        $rating = $row['user_rating'];
        $director = $row['director'];
        $desc = $row['description'];
        $genres = $row['genres'];
        $poster = $row['poster_image'];
        $backdrop = $row['backdrop_image'];
        $video = $row['video_url'];
        if ($content_type === 'series') {
            $seasons = $row['seasons'];
        } else {
            $duration = $row['duration'];
        }
    }
}

if (isset($_POST['save_content'])) {
    $type = $_POST['content_type']; // 'movie' or 'series'
    $title = $conn->real_escape_string($_POST['title']);
    $year = $conn->real_escape_string($_POST['year']);
    $rating = $conn->real_escape_string($_POST['rating']);
    $director = $conn->real_escape_string($_POST['director']);
    $desc = $conn->real_escape_string($_POST['description']);
    $genres = $conn->real_escape_string($_POST['genres']);
    $poster = $conn->real_escape_string($_POST['poster']);
    $backdrop = $conn->real_escape_string($_POST['backdrop']);
    $video = $conn->real_escape_string($_POST['video']);
    
    $duration = isset($_POST['duration']) ? $conn->real_escape_string($_POST['duration']) : "";
    $seasons = isset($_POST['seasons']) ? intval($_POST['seasons']) : 0;

    if (isset($_POST['movie_id']) && !empty($_POST['movie_id'])) {
        $id = intval($_POST['movie_id']);
        
        if ($type === 'series') {
            $sql = "UPDATE series SET title='$title', user_rating='$rating', release_year='$year', director='$director', seasons='$seasons', poster_image='$poster', backdrop_image='$backdrop', description='$desc', genres='$genres', video_url='$video' WHERE id=$id";
        } else {
            $sql = "UPDATE movies SET title='$title', user_rating='$rating', release_year='$year', director='$director', duration='$duration', poster_image='$poster', backdrop_image='$backdrop', description='$desc', genres='$genres', video_url='$video' WHERE id=$id";
        }
        $action_msg = "updated";
        
    } else {
        // --- INSERT LOGIC ---
        if ($type === 'series') {
            $sql = "INSERT INTO series (title, user_rating, release_year, director, seasons, poster_image, backdrop_image, description, genres, video_url)
                    VALUES ('$title', '$rating', '$year', '$director', '$seasons', '$poster', '$backdrop', '$desc', '$genres', '$video')";
        } else {
            $sql = "INSERT INTO movies (title, user_rating, release_year, director, duration, poster_image, backdrop_image, description, genres, video_url)
                    VALUES ('$title', '$rating', '$year', '$director', '$duration', '$poster', '$backdrop', '$desc', '$genres', '$video')";
        }
        $action_msg = "added";
    }

    if ($conn->query($sql)) {
        $message = "Content $action_msg successfully!";
        if (!isset($_POST['movie_id'])) {
             $title=""; $year=""; $rating=""; $duration=""; $seasons=""; $director=""; $desc=""; $genres=""; $poster=""; $backdrop=""; $video="";
        }
    } else {
        $message = "Error: " . $conn->error;
    }
}

if (isset($_GET['delete_id']) && isset($_GET['type'])) {
    $id = intval($_GET['delete_id']);
    $type = $_GET['type'];
    $table = ($type === 'series') ? 'series' : 'movies';
    
    $conn->query("DELETE FROM $table WHERE id = $id");
    header("Location: admin_dashboard.php");
    exit();
}

$movie_list = $conn->query("SELECT id, title, release_year FROM movies ORDER BY id DESC");
$series_list = $conn->query("SELECT id, title, release_year FROM series ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Cineplex</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-deep: #050505;
            --glass-bg: rgba(30, 30, 30, 0.6);
            --glass-border: rgba(255, 255, 255, 0.1);
            --accent-primary: #6d28d9; 
            --accent-glow: #a855f7;    
            --text-main: #ffffff;
            --danger: #ef4444;
            --warning: #f59e0b;
        }
        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-deep);
            color: var(--text-main);
            padding: 40px;
        }
        .admin-container {
            max-width: 900px;
            margin: 0 auto;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            padding: 40px;
            border-radius: 24px;
            backdrop-filter: blur(20px);
        }
        h1, h2 { margin-bottom: 30px; text-transform: uppercase; letter-spacing: 2px; }
        h2 { font-size: 1.5rem; color: var(--accent-glow); margin-top: 50px; border-top: 1px solid var(--glass-border); padding-top: 30px;}
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 20px; }
        .full-width { grid-column: span 2; }
        
        label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--accent-glow); }
        
        input, textarea, select {
            width: 100%;
            padding: 12px;
            background: rgba(0,0,0,0.3);
            border: 1px solid var(--glass-border);
            border-radius: 8px;
            color: white;
            font-family: inherit;
            box-sizing: border-box;
        }
        input:focus, textarea:focus, select:focus { outline: none; border-color: var(--accent-primary); }
        select { cursor: pointer; }
        option { background: #222; color: white; }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: var(--accent-primary);
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 20px;
        }
        .btn-submit:hover { box-shadow: 0 0 20px var(--accent-primary); transform: scale(1.02); }
        
        .btn-cancel {
            display: inline-block; width: 100%; text-align: center; margin-top: 10px;
            color: #ccc; text-decoration: none; font-size: 0.9rem;
        }

        .movie-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .movie-table th, .movie-table td { text-align: left; padding: 15px; border-bottom: 1px solid var(--glass-border); }
        .movie-table th { color: var(--accent-glow); font-size: 0.9rem; text-transform: uppercase; }
        .movie-table tr:hover { background: rgba(255,255,255,0.05); }
        
        .btn-action {
            padding: 5px 15px; border-radius: 6px; text-decoration: none; font-size: 0.85rem;
            transition: 0.3s; margin-left: 5px; border: 1px solid transparent;
        }
        .btn-delete { background-color: rgba(239, 68, 68, 0.2); color: var(--danger); border-color: var(--danger); }
        .btn-delete:hover { background-color: var(--danger); color: white; }
        .btn-edit { background-color: rgba(245, 158, 11, 0.2); color: var(--warning); border-color: var(--warning); }
        .btn-edit:hover { background-color: var(--warning); color: black; }

        .alert { background: rgba(0, 255, 0, 0.1); border: 1px solid lime; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
        .header-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .logout-btn { color: #ff4444; text-decoration: none; font-weight: 600; }
        .table-container { max-height: 300px; overflow-y: auto; margin-bottom: 40px; }
    </style>
</head>
<body>

    <div class="admin-container">
        <div class="header-bar">
            <h2>Admin Panel</h2>
            <div>
                <span style="margin-right: 20px;">Welcome, <?php echo $_SESSION['username']; ?></span>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <?php if(!empty($message)) echo "<div class='alert'>$message</div>"; ?>

        <h1 style="text-align: center;">
            <?php echo $update_mode ? 'Edit Content' : 'Add New Content'; ?>
        </h1>
        
        <form method="POST" action="">
            <input type="hidden" name="movie_id" value="<?php echo $id; ?>">

            <div class="form-grid">
                <div class="form-group full-width">
                    <label>Content Type</label>
                    <select name="content_type" required>
                        <option value="movie" <?php if($content_type == 'movie') echo 'selected'; ?>>Movie</option>
                        <option value="series" <?php if($content_type == 'series') echo 'selected'; ?>>TV Series</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" required value="<?php echo htmlspecialchars($title); ?>" placeholder="Title">
                </div>
                <div class="form-group">
                    <label>Director / Creator</label>
                    <input type="text" name="director" required value="<?php echo htmlspecialchars($director); ?>" placeholder="Director">
                </div>
                <div class="form-group">
                    <label>Release Year</label>
                    <input type="number" name="year" required value="<?php echo htmlspecialchars($year); ?>" placeholder="2024">
                </div>
                <div class="form-group">
                    <label>Rating (0-10)</label>
                    <input type="text" name="rating" required value="<?php echo htmlspecialchars($rating); ?>" placeholder="8.5">
                </div>
                
                <div class="form-group">
                    <label>Duration (Movies Only)</label>
                    <input type="text" name="duration" value="<?php echo htmlspecialchars($duration); ?>" placeholder="2h 30m">
                </div>
                <div class="form-group">
                    <label>Seasons (Series Only)</label>
                    <input type="number" name="seasons" value="<?php echo htmlspecialchars($seasons); ?>" placeholder="1">
                </div>

                <div class="form-group full-width">
                    <label>Genres</label>
                    <input type="text" name="genres" required value="<?php echo htmlspecialchars($genres); ?>" placeholder="Action, Drama">
                </div>
                
                <div class="form-group full-width">
                    <label>Description</label>
                    <textarea name="description" rows="4" required><?php echo htmlspecialchars($desc); ?></textarea>
                </div>

                <div class="form-group full-width">
                    <label>Poster Path (Image URL)</label>
                    <input type="text" name="poster" required value="<?php echo htmlspecialchars($poster); ?>">
                </div>
                <div class="form-group full-width">
                    <label>Backdrop Path (Image URL)</label>
                    <input type="text" name="backdrop" required value="<?php echo htmlspecialchars($backdrop); ?>">
                </div>
                <div class="form-group full-width">
                    <label>Video File Path</label>
                    <input type="text" name="video" value="<?php echo htmlspecialchars($video); ?>">
                </div>
            </div>

            <?php if ($update_mode): ?>
                <button type="submit" name="save_content" class="btn-submit" style="background-color: var(--warning); color: black;">Update Content</button>
                <a href="admin_dashboard.php" class="btn-cancel">Cancel Edit</a>
            <?php else: ?>
                <button type="submit" name="save_content" class="btn-submit">Add Content</button>
            <?php endif; ?>
        </form>

        <h2>Manage Movies</h2>
        <div class="table-container">
            <table class="movie-table">
                <thead><tr><th>ID</th><th>Title</th><th>Year</th><th style="text-align: right;">Action</th></tr></thead>
                <tbody>
                    <?php 
                    if ($movie_list->num_rows > 0) {
                        while($row = $movie_list->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>".htmlspecialchars($row['title'])."</td>
                                    <td>{$row['release_year']}</td>
                                    <td style='text-align: right;'>
                                        <a href='?type=movie&edit_id={$row['id']}' class='btn-action btn-edit'>Edit</a>
                                        <a href='?type=movie&delete_id={$row['id']}' class='btn-action btn-delete' onclick='return confirm(\"Delete this movie?\");'>Delete</a>
                                    </td>
                                  </tr>";
                        }
                    } else { echo "<tr><td colspan='4'>No movies found.</td></tr>"; }
                    ?>
                </tbody>
            </table>
        </div>

        <h2>Manage Series</h2>
        <div class="table-container">
            <table class="movie-table">
                <thead><tr><th>ID</th><th>Title</th><th>Year</th><th style="text-align: right;">Action</th></tr></thead>
                <tbody>
                    <?php 
                    if ($series_list->num_rows > 0) {
                        while($row = $series_list->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>".htmlspecialchars($row['title'])."</td>
                                    <td>{$row['release_year']}</td>
                                    <td style='text-align: right;'>
                                        <a href='?type=series&edit_id={$row['id']}' class='btn-action btn-edit'>Edit</a>
                                        <a href='?type=series&delete_id={$row['id']}' class='btn-action btn-delete' onclick='return confirm(\"Delete this series?\");'>Delete</a>
                                    </td>
                                  </tr>";
                        }
                    } else { echo "<tr><td colspan='4'>No series found.</td></tr>"; }
                    ?>
                </tbody>
            </table>
        </div>

        <div style="text-align: center; margin-top: 20px;">
            <a href="../index.php" style="color: #999; text-decoration: none;">&larr; Back to Website</a>
        </div>
    </div>

</body>
</html>