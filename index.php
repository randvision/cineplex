<?php

session_start();
include 'login/auth_check.php';


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cinema_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$movies = [];
$sql_movies = "SELECT * FROM movies";
$result_movies = $conn->query($sql_movies);
if ($result_movies->num_rows > 0) {
    while($row = $result_movies->fetch_assoc()) {
        $movies[] = $row;
    }
}

$series = [];
$sql_series = "SELECT * FROM series";
$result_series = $conn->query($sql_series);
if ($result_series->num_rows > 0) {
    while($row = $result_series->fetch_assoc()) {
        $series[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cineplex Universe | 2026 Experience</title>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        html { scroll-behavior: smooth;
         }

        :root {
            --bg-deep: #050505;
            --bg-surface: #121212;
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
            --nav-glass: rgba(10, 10, 10, 0.6);
            --accent-primary: #6d28d9; 
            --accent-glow: #a855f7;   
            --text-main: #ffffff;
            --text-muted: #9ca3af;
            --shadow-soft: 0 10px 40px rgba(0,0,0,0.5);
            --input-bg: rgba(20, 20, 20, 0.8);
            --mesh-1: rgba(109, 40, 217, 0.15);
            --mesh-2: rgba(6, 182, 212, 0.1);
        }

        [data-theme="light"] {
            --bg-deep: #f0f4f8; 
            --bg-surface: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.6);
            --glass-border: rgba(0, 0, 0, 0.08);
            --nav-glass: rgba(255, 255, 255, 0.75); 
            --accent-primary: #7c3aed; 
            --accent-glow: #8b5cf6;
            --text-main: #1e293b; 
            --text-muted: #64748b;
            --shadow-soft: 0 10px 30px rgba(109, 40, 217, 0.15); 
            --input-bg: rgba(255, 255, 255, 0.9);
            --mesh-1: rgba(109, 40, 217, 0.08);
            --mesh-2: rgba(6, 182, 212, 0.08);
        }

        * { margin: 0;
             padding: 0;
              box-sizing: border-box;
               transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease; 
            }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-deep);
            color: var(--text-main);
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 15% 50%, var(--mesh-1), transparent 25%),
                radial-gradient(circle at 85% 30%, var(--mesh-2), transparent 25%);
            background-attachment: fixed;
        }

       
        .nav-wrapper {
             position: fixed; 
            top: 20px; 
            left: 0; right: 0;
             display: flex;
              justify-content: center;
               z-index: 100;
                padding: 0 20px; 
            }
        .glass-nav {
            background: var(--nav-glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            padding: 10px 30px;
            border-radius: 100px;
            display: flex;
             align-items: center; 
             gap: 40px;
            box-shadow: var(--shadow-soft);
        }
        .logo {
            font-weight: 800; font-size: 1.5rem; letter-spacing: -1px;
            background: linear-gradient(to right, var(--text-main), var(--accent-glow));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-decoration: none;
        }
        .nav-items { display: flex; gap: 15px; align-items: center; } 
        
        .nav-link { color: var(--text-muted); text-decoration: none; font-weight: 500; font-size: 0.95rem; transition: all 0.3s ease; margin-right: 20px; }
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

        .hero { height: 100vh; width: 100%; position: relative; display: flex; align-items: center; overflow: hidden; }
        .hero-bg { position: absolute; inset: 0; z-index: -1; background-color: #000; }
        
        .hero-bg img {
            width: 100%; height: 100%; object-fit: cover;
            position: absolute; top: 0; left: 0;
            mask-image: linear-gradient(to bottom, black 50%, transparent 100%);
            -webkit-mask-image: linear-gradient(to bottom, black 50%, transparent 100%);
            transition: opacity 1s ease-in-out, transform 6s ease; 
            opacity: 0; transform: scale(1);
        }
        .hero-bg img.active { opacity: 0.6; transform: scale(1.05); }

        .container { width: 90%; max-width: 1400px; margin: 0 auto; }
        .hero-content { margin-top: 100px; max-width: 800px; z-index: 2; }
        
        .tagline {
            display: inline-block; padding: 6px 16px; background: var(--glass-bg);
            border: 1px solid var(--glass-border); color: var(--text-main);
            border-radius: 50px; font-size: 0.85rem; text-transform: uppercase;
            letter-spacing: 2px; margin-bottom: 20px; backdrop-filter: blur(10px);
        }
        
        .hero-title { 
            font-size: clamp(3rem, 6vw, 6rem); line-height: 0.95; font-weight: 800; 
            margin-bottom: 30px; letter-spacing: -2px; 
            text-shadow: 0 4px 30px rgba(0,0,0,0.5); 
            min-height: 1.2em;
        }

        .search-container { margin-top: 40px; max-width: 500px; position: relative; }
        .search-input {
            width: 100%; background: var(--input-bg); border: 1px solid var(--glass-border);
            padding: 20px 25px; padding-right: 60px; border-radius: 20px;
            color: var(--text-main); font-size: 1.1rem; font-family: inherit;
            outline: none; transition: all 0.3s ease; box-shadow: var(--shadow-soft);
        }
        .search-input:focus { border-color: var(--accent-glow); box-shadow: 0 0 0 4px rgba(168, 85, 247, 0.1); }
        .search-icon { position: absolute; right: 25px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 1.2rem; }

        .section-header { display: flex; justify-content: space-between; align-items: end; margin-bottom: 40px; margin-top: 80px; }
        .section-title { font-size: 2.5rem; font-weight: 600; }
        .grid-container { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 30px; padding-bottom: 50px; }
        
        .movie-card {
            background: var(--bg-surface); border: 1px solid var(--glass-border);
            border-radius: 24px; overflow: hidden; transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative; cursor: pointer; box-shadow: var(--shadow-soft);
        }
        .movie-card:hover { transform: translateY(-10px) scale(1.02); border-color: var(--accent-primary); }
        
        .poster-wrapper { position: relative; aspect-ratio: 2/3; overflow: hidden; background: #222; }
        .poster-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
        .movie-card:hover .poster-wrapper img { transform: scale(1.1); }
        
        .card-content {
            padding: 20px; position: absolute; bottom: 0; left: 0; right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.95), transparent);
            transform: translateY(10px); transition: transform 0.3s;
        }
        .movie-card:hover .card-content { transform: translateY(0); }
        .movie-title { font-size: 1.1rem; font-weight: 600; margin-bottom: 5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #ffffff; }
        .movie-meta { display: flex; justify-content: space-between; font-size: 0.85rem; color: #d1d5db; }
        .rating-badge { background: rgba(255, 215, 0, 0.2); color: #ffd700; padding: 2px 8px; border-radius: 6px; font-weight: 600; }

        @media (max-width: 768px) {
            .hero-title { font-size: 3rem; }
            .glass-nav { padding: 10px 20px; gap: 15px; }
            .nav-text-links { display: none; }
            .grid-container { grid-template-columns: repeat(2, 1fr); gap: 15px; }
        }
    </style>
</head>

<body>

    <?php include 'header.php'; ?>


    <header class="hero">
        <div class="hero-bg" id="hero-slider-bg"></div>
        <div class="container">
            <div class="hero-content">
                <span class="tagline"><i class="fas fa-sparkles"></i> Experience The Future</span>
                <h1 class="hero-title" id="hero-title">Loading Cinema...</h1>
                <div class="search-container">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" id="searchInput" placeholder="Search for movies, series, or genres...">
                </div>
            </div>
        </div>
    </header>

    <main class="container">
        
        <div class="section-header" id="movies">
            <h2 class="section-title">Movies</h2>
        </div>
        <div class="grid-container" id="movie-grid"></div>

        <div class="section-header" id="series">
            <h2 class="section-title">TV Series</h2>
        </div>
        <div class="grid-container" id="series-grid"></div>

        <div id="no-results" style="display:none; text-align:center; padding: 50px; opacity: 0.5;">
            <i class="fas fa-ghost fa-3x" style="color: var(--text-muted);"></i>
            <h3 style="color: var(--text-muted); margin-top: 10px;">No content found.</h3>
        </div>
    </main>

    <footer style="text-align: center; padding: 50px; color: var(--text-muted); border-top: 1px solid var(--glass-border); margin-top: 50px;">
        <p>&copy; <span id="year"></span> Cineplex Universe By Rand.Vision.it</p>
    </footer>

    <script>
        const movies = <?php echo json_encode($movies); ?>;
        const series = <?php echo json_encode($series); ?>;
        
        function getCleanPath(path) {
            if (!path) return 'https://placehold.co/1920x1080/222/FFF?text=No+Cover';
            return path.startsWith('/') ? path.substring(1) : path;
        }

        function handleImageError(img) {
            img.onerror = null;
            img.src = 'https://placehold.co/1920x1080/050505/FFF?text=Image+Not+Found';
            img.style.display = 'block'; 
        }

        const movieGrid = document.getElementById('movie-grid');
        const seriesGrid = document.getElementById('series-grid');
        const noResults = document.getElementById('no-results');

        function renderContent(data, element, type) {
            element.innerHTML = data.map(item => `
                <a href="preview.php?type=${type}&id=${item.id}" style="text-decoration: none; color: inherit; display: block;">
                    <div class="movie-card">
                        <div class="poster-wrapper">
                            <img src="${getCleanPath(item.poster_image)}" alt="${item.title}" loading="lazy" 
                                 onerror="this.src='https://placehold.co/400x600/333/FFF?text=No+Poster'">
                        </div>
                        <div class="card-content">
                            <h3 class="movie-title">${item.title}</h3>
                            <div class="movie-meta">
                                <span>${item.release_year} • ${item.seasons ? item.seasons + ' Seasons' : (item.duration || 'N/A')}</span>
                                <span class="rating-badge"><i class="fas fa-star"></i> ${item.user_rating}</span>
                            </div>
                        </div>
                    </div>
                </a>
            `).join('');

            const header = document.getElementById(type === 'movie' ? 'movies' : 'series');
            if(data.length === 0) {
                header.style.display = 'none';
            } else {
                header.style.display = 'flex';
            }
        }
        const searchInput = document.getElementById('searchInput');

        function filterAll(term) {
            const filteredMovies = movies.filter(m => 
                m.title.toLowerCase().includes(term) || (m.genres && m.genres.toLowerCase().includes(term))
            );
            const filteredSeries = series.filter(s => 
                s.title.toLowerCase().includes(term) || (s.genres && s.genres.toLowerCase().includes(term))
            );

            renderContent(filteredMovies, movieGrid, 'movie');
            renderContent(filteredSeries, seriesGrid, 'series');

            if(filteredMovies.length === 0 && filteredSeries.length === 0) {
                noResults.style.display = 'block';
            } else {
                noResults.style.display = 'none';
            }
        }

        searchInput.addEventListener('input', (e) => {
            filterAll(e.target.value.toLowerCase());
        });

        const heroBgContainer = document.getElementById('hero-slider-bg');
        const heroTitle = document.getElementById('hero-title');
        const allContent = [...movies, ...series].sort(() => 0.5 - Math.random());
        const heroSlides = allContent.slice(0, 5);
        let slideIndex = 0;

        function initSlider() {
            if(heroSlides.length === 0) {
                heroTitle.innerText = "Welcome to Cineplex";
                return;
            }

            heroBgContainer.innerHTML = heroSlides.map((m, i) =>
                `<img src="${getCleanPath(m.backdrop_image)}"
                      class="${i === 0 ? 'active' : ''}"
                      id="slide-${i}"
                      onerror="handleImageError(this)"
                      alt="${m.title}">`
            ).join('');
            heroTitle.innerText = heroSlides[0].title;

            setInterval(() => {
                const currentSlide = document.getElementById(`slide-${slideIndex}`);
                if(currentSlide) currentSlide.classList.remove('active');
                slideIndex = (slideIndex + 1) % heroSlides.length;
                const nextSlide = document.getElementById(`slide-${slideIndex}`);
                if(nextSlide) nextSlide.classList.add('active');
                heroTitle.innerText = heroSlides[slideIndex].title;
            }, 5000);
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

        document.getElementById('year').innerText = new Date().getFullYear();
        renderContent(movies, movieGrid, 'movie');
        renderContent(series, seriesGrid, 'series');
        initSlider();

    </script>
</body>
</html>