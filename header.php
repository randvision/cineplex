<div class="nav-wrapper">
    <nav class="glass-nav">
        <a href="index.php" class="logo">CINEPLEX</a>
        <div class="nav-items">
            <div class="nav-text-links">
                <a href="index.php#movies" class="nav-link">Movies</a>
                <a href="index.php#series" class="nav-link">Series</a>
            </div>
            <button class="nav-icon-btn" id="theme-btn" aria-label="Toggle Light Mode">
                <i class="fas fa-sun"></i>
            </button>

            <?php if (isset($_SESSION['user_id'])): ?>

                <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin'): ?>
                    <a href="users/admin_dashboard.php" class="nav-icon-btn" aria-label="Admin Dashboard" title="Admin Dashboard">
                        <i class="fas fa-user-shield"></i>
                    </a>
                <?php else: ?>
                    <a href="users/profile.php" class="nav-icon-btn" aria-label="My Profile" title="My Profile">
                        <i class="fas fa-user-circle"></i>
                    </a>
                <?php endif; ?>

                <?php else: ?>
                <a href="login/login.php" class="nav-icon-btn" aria-label="Login" title="Login">
                    <i class="fas fa-sign-in-alt"></i>
                </a>
            <?php endif; ?>
        </div>
    </nav>
</div>