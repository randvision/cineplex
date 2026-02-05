<?php
include 'login/auth_check.php';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cinema_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$type = isset($_GET['type']) && $_GET['type'] === 'series' ? 'series' : 'movie';

if ($type === 'series') {
    $table = "series";
    $meta_label = "Seasons"; 
} else {
    $table = "movies";
    $meta_label = "Duration";
}

$sql = "SELECT * FROM $table WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $content = $result->fetch_assoc();
} else {
    echo "<h1 style='color:white; text-align:center; padding-top:100px; font-family:sans-serif;'>Content not found.</h1>";
    exit;
}

$sql_others = "SELECT * FROM $table WHERE id != $id ORDER BY RAND() LIMIT 4";
$result_others = $conn->query($sql_others);

function getCleanPath($path) {
    if (!$path) return 'https://placehold.co/1920x1080/222/FFF?text=No+Image';
    return (strpos($path, '/') === 0) ? substr($path, 1) : $path;
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stream <?php echo htmlspecialchars($content['title']); ?> | Cineplex</title>
    

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bg-deep: #050505;
            --bg-surface: #0f0f0f;
            --glass-bg: rgba(30, 30, 30, 0.6);
            --glass-border: rgba(255, 255, 255, 0.08);
            --accent-primary: #6d28d9; 
            --accent-glow: #a855f7;    
            --text-main: #ffffff;
            --text-muted:rgb(204, 209, 216);
            --hero-overlay: linear-gradient(to right, #050505 10%, transparent 60%, #050505 90%);
            --nav-bg: rgba(5,5,5,0.85);
        }

        [data-theme="light"] {
            --bg-deep: #f2f2f7; 
            --bg-surface: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.6);
            --glass-border: rgba(0, 0, 0, 0.08);
            --accent-primary: #7c3aed; 
            --accent-glow: #8b5cf6;
            --text-main: #1c1c1e;
            --text-muted: #636366;
            --hero-overlay: linear-gradient(to right, #f2f2f7 10%, rgba(255,255,255,0.2) 60%, #f2f2f7 90%);
            --nav-bg: rgba(255,255,255,0.85);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; transition: background-color 0.3s, color 0.3s, border-color 0.3s; }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-deep);
            color: var(--text-main);
            overflow-x: hidden;
        }

        .nav-wrapper { position: fixed; top: 20px; left: 0; right: 0; display: flex; justify-content: center; z-index: 100; padding: 0 20px; }
        .glass-nav {
            background: var(--nav-glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            padding: 10px 30px; 
            border-radius: 100px;
            display: flex; align-items: center; gap: 60px;
            box-shadow: var(--shadow-soft);
        }
        .logo {
            font-weight: 800; font-size: 1.5rem; letter-spacing: -1px;
            background: linear-gradient(to right, var(--text-main), var(--accent-glow));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-decoration: none;
        }
        .nav-items { display: flex; gap: 15px; align-items: center; } 
        .nav-link { color: var(--text-muted); text-decoration: none; font-weight: 600; font-size: 0.95rem; transition: all 0.3s ease; margin-right: 20px; font-size: medium; }
        .nav-link:hover { color: var(--text-main); }

        .nav-icon-btn {
            background: var(--glass-bg); 
            border: 1px solid var(--glass-border); 
            color: var(--text-main);
            width: 40px; height: 40px; 
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 1.1rem;
            text-decoration: none; 
            transition: all 0.3s ease;
        }
        .nav-icon-btn:hover { 
            background: var(--accent-primary); 
            color: white; 
            border-color: var(--accent-primary);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(109, 40, 217, 0.3);
        }

        .stream-container {
            display: grid;
            grid-template-columns: 1fr 340px;
            min-height: 100vh;
        }

        .video-area {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end; 
            padding: 50px 5%;
            overflow: hidden;
        }

        .backdrop-layer { position: absolute; inset: 0; z-index: 0; }
        .backdrop-img {
            width: 100%; height: 100%; object-fit: cover;
            opacity: 0.7;
            mask-image: linear-gradient( to top, transparent 2%, black 20%);
        }
        .backdrop-overlay { position: absolute; inset: 0; background: var(--hero-overlay); }

        .movie-content { position: relative; z-index: 10; max-width: 800px; margin-bottom: 20px; }
        .movie-title {
            font-size: 4rem; font-weight: 800; line-height: 1.1; margin-bottom: 15px;
            text-shadow: 0 4px 30px rgba(0,0,0,0.3); 
        }

        .meta-tags {
            display: flex; align-items: center; gap: 15px; margin-bottom: 25px;
            font-size: 1rem; color: var(--text-main); font-weight: 500; opacity: 0.9;
        }
        .quality-tag { border: 1px solid var(--glass-border); padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; background: var(--glass-bg); backdrop-filter: blur(5px); }
        .rating-dot { color: var(--accent-glow); font-size: 0.6rem; }

        .description {
            font-size: 1.15rem; line-height: 1.6; color: var(--text-main); margin-bottom: 35px;
            max-width: 650px; opacity: 0.85;
        }

        .controls { display: flex; gap: 15px; }
        .btn-stream {
            background: var(--accent-primary); color: white;
            padding: 14px 45px; border-radius: 50px;
            font-weight: 700; font-size: 1.1rem; text-decoration: none;
            display: flex; align-items: center; gap: 10px;
            border: none; cursor: pointer;
            box-shadow: 0 5px 20px rgba(109, 40, 217, 0.4);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-stream:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(109, 40, 217, 0.6); }

        .btn-secondary {
            background: var(--glass-bg); color: var(--text-main);
            padding: 14px 25px; border-radius: 50px;
            font-weight: 600; font-size: 1rem; text-decoration: none;
            display: flex; align-items: center; gap: 10px;
            border: 1px solid var(--glass-border); backdrop-filter: blur(5px);
            transition: background 0.2s; cursor: pointer;
        }
        .btn-secondary:hover { background: var(--glass-border); }

        .sidebar-queue {
            background: var(--bg-surface);
            border-left: 1px solid var(--glass-border);
            padding: 30px 25px;
            overflow-y: auto;
        }
        .queue-header { font-size: 0.9rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 25px; }
        .queue-item {
            display: flex; gap: 15px; margin-bottom: 20px; text-decoration: none; color: var(--text-main);
            padding: 10px; border-radius: 12px; transition: 0.2s; 
            border: 1px solid transparent;
        }
        .queue-item:hover { background: var(--glass-bg); border-color: var(--glass-border); transform: translateX(-5px); }
        .queue-thumb-wrapper {
            width: 110px; height: 65px; border-radius: 8px; overflow: hidden; position: relative; flex-shrink: 0;
        }
        .queue-thumb { width: 100%; height: 100%; object-fit: cover; }
        .queue-info { display: flex; flex-direction: column; justify-content: center; }
        .queue-info h4 { font-size: 0.95rem; font-weight: 600; margin-bottom: 6px; line-height: 1.3; }
        .queue-meta { font-size: 0.8rem; color: var(--text-muted); display: flex; align-items: center; gap: 6px; }
        /* Container Styling */
.rating-wrapper {
    margin-top: 30px;
    padding: 25px;
    background: linear-gradient(145deg, rgba(255,255,255,0.05) 0%, rgba(0,0,0,0.2) 100%);
    border: 1px solid var(--glass-border);
    border-radius: 20px;
    backdrop-filter: blur(10px);
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 15px;
}

.rating-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--text-muted);
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.rating-form {
    display: flex;
    align-items: center;
    gap: 20px;
    width: 100%;
}

/* --- Star Interaction Styling --- */
.star-group {
    display: flex;
    flex-direction: row-reverse; /* Important: Reverse order for CSS sibling selector */
    gap: 5px;
}

/* Hide the actual radio buttons */
.star-group input {
    display: none;
}

/* Style the star icons */
.star-group label {
    font-size: 2rem;
    color: #444; /* Dark gray for unselected */
    cursor: pointer;
    transition: color 0.2s, transform 0.2s;
    text-shadow: 0 2px 5px rgba(0,0,0,0.5);
}

/* Hover Effects: Highlight current and all after it (visually before it) */
.star-group label:hover,
.star-group label:hover ~ label,
.star-group input:checked ~ label {
    color: #ffd700; /* Gold Color */
    transform: scale(1.1);
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.6);
}

/* Active Click Effect */
.star-group label:active {
    transform: scale(0.9);
}

/* --- Submit Button Styling --- */
.rate-submit-btn {
    background: var(--accent-primary);
    color: white;
    border: none;
    padding: 10px 25px;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(109, 40, 217, 0.3);
    margin-left: auto; /* Push button to the right */
}

.rate-submit-btn:hover {
    background: var(--accent-glow);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(109, 40, 217, 0.5);
}

/* Mobile Responsive */
@media (max-width: 600px) {
    .rating-form {
        flex-direction: column;
        align-items: flex-start;
    }
    .rate-submit-btn {
        margin-left: 0;
        width: 100%;
    }
}

        #video-modal {
            position: fixed; inset: 0; z-index: 200; background: black;
            display: none; align-items: center; justify-content: center;
        }
        #video-modal.active { display: flex; }
        .close-modal {
            position: absolute; top: 20px; right: 30px; z-index: 210;
            color: white; font-size: 2rem; cursor: pointer; background: none; border: none; opacity: 0.7; transition: 0.2s;
        }
        .close-modal:hover { opacity: 1; transform: scale(1.1); }
        video { width: 100%; height: 100%; object-fit: contain; }

        @media (max-width: 1024px) {
            .stream-container { grid-template-columns: 1fr; }
            .sidebar-queue { display: none; } 
            .movie-title { font-size: 2.8rem; }
            .video-area { padding-bottom: 100px; }
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

    <div class="stream-container">
        <div class="video-area">
            <div class="backdrop-layer">
                <img src="<?php echo getCleanPath($content['backdrop_image']); ?>" class="backdrop-img" alt="Backdrop">
                <div class="backdrop-overlay"></div>
            </div>

            <div class="movie-content">
                <h1 class="movie-title"><?php echo $content['title']; ?></h1>
                <div class="meta-tags">
                    <span><?php echo $content['release_year']; ?></span>
                    <i class="fas fa-circle rating-dot"></i>
                    <?php if($type === 'series'): ?>
                        <span><?php echo $content['seasons']; ?> Seasons</span>
                    <?php else: ?>
                        <span><?php echo $content['duration']; ?></span>
                    <?php endif; ?>

                    <i class="fas fa-circle rating-dot"></i>
                    <span class="quality-tag">4K UHD</span>
                    <span style="display: flex; align-items: center; gap: 4px; margin-left: 5px; color: gold;">
                        <i class="fas fa-star" style="font-size: 0.8rem;"></i> <?php echo $content['user_rating']; ?>
                    </span>
                </div>

                <p class="description">
                    <?php echo $content['description']; ?>
                </p>

                <div class="controls">
                    <button class="btn-stream" onclick="openPlayer()">
                        <i class="fas fa-play"></i> <?php echo ($type === 'series') ? 'Start S1:E1' : 'Stream Now'; ?>
                    </button>
                    
                  
                    <div class="rating-wrapper">
    <h3 class="rating-title">Rate this Title</h3>
    
    <form action="rate_process.php" method="POST" class="rating-form">
        <input type="hidden" name="content_id" value="<?php echo $id; ?>">
        <input type="hidden" name="content_type" value="<?php echo $type; ?>">
        
        <div class="star-group">
            <input type="radio" id="star5" name="rating" value="5" required>
            <label for="star5" title="Masterpiece"><i class="fas fa-star"></i></label>
            
            <input type="radio" id="star4" name="rating" value="4">
            <label for="star4" title="Great"><i class="fas fa-star"></i></label>
            
            <input type="radio" id="star3" name="rating" value="3">
            <label for="star3" title="Good"><i class="fas fa-star"></i></label>
            
            <input type="radio" id="star2" name="rating" value="2">
            <label for="star2" title="Bad"><i class="fas fa-star"></i></label>
            
            <input type="radio" id="star1" name="rating" value="1">
            <label for="star1" title="Terrible"><i class="fas fa-star"></i></label>
        </div>
        
        <button type="submit" class="rate-submit-btn">
            Submit
        </button>
    </form>
</div>
                </div>
            </div>
        </div>

        <div class="sidebar-queue">
            <div class="queue-header">Up Next</div>
            
            <?php while($other = $result_others->fetch_assoc()): ?>
                <a href="?type=<?php echo $type; ?>&id=<?php echo $other['id']; ?>" class="queue-item">
                    <div class="queue-thumb-wrapper">
                        <img src="<?php echo getCleanPath($other['backdrop_image']); ?>" class="queue-thumb" alt="Thumbnail">
                    </div>
                    <div class="queue-info">
                        <h4><?php echo $other['title']; ?></h4>
                        <div class="queue-meta">
                            <span><?php echo $other['release_year']; ?></span>
                            <span>•</span>
                            <?php if($type === 'series'): ?>
                                <span><?php echo $other['seasons']; ?> Seasons</span>
                            <?php else: ?>
                                <span><?php echo $other['duration']; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>

    </div>

    <div id="video-modal">
        <button class="close-modal" onclick="closePlayer()"><i class="fas fa-times"></i></button>
        <video id="main-video" controls>
            <?php $vid = !empty($content['video_url']) ? $content['video_url'] : ''; ?>
            <source src="<?php echo $vid; ?>" type="video/mp4">
            Your browser does not support HTML video.
        </video>
    </div>

    <script>
        const modal = document.getElementById('video-modal');
        const video = document.getElementById('main-video');

        function openPlayer() {
            modal.classList.add('active');
            video.play();
        }

        function closePlayer() {
            modal.classList.remove('active');
            video.pause();
            video.currentTime = 0;
        }

        const themeBtn = document.getElementById('theme-btn');
        const themeIcon = themeBtn.querySelector('i');
        const html = document.documentElement;

        const savedTheme = localStorage.getItem('theme') || 'dark';
        setTheme(savedTheme);

        themeBtn.addEventListener('click', () => {
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            setTheme(newTheme);
        });

        function setTheme(theme) {
            html.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
            
            if(theme === 'light') {
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
            } else {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            }
        }
    </script>

</body>
</html>