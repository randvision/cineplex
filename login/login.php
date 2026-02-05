<?php

session_start();

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="login.css">
    <title>Login Page</title>
</head>
<body>
    <div class="background"><div class="background2"></div></div>
    <div class="container">
        <div class="content">
            <h2><i class='bx bx-camera-movie' style="margin: 10px;"></i>CINEPLEX</h2>
            <div class="text-sci">
                <h2>Welcome!<br><span>to CINEPLEX</span></h2>
                <p>We all love freebies for multiple reasons. And when it comes to movies and TV shows, free streaming is always the best.</p>
            </div>
        </div>

        <div class="logreg-box">
            <div class="form-box login">
                <form action="login_process.php" method="post">
                    <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">

                    <h2>Log In</h2>
                    <div class="input-box">
                        <span class="icon"><i class='bx bxs-user'></i></span>
                        <input type="text" name="username" required>
                        <label>Username</label>
                    </div>
                    <div class="input-box">
                        <span class="icon"><i class='bx bxs-lock-alt'></i></span>
                        <input type="password" name="password" required>
                        <label>Password</label>
                    </div>
                    <div class="rem-forget">
                    <label><input type="checkbox" name="remember"> Remember Me</label>
                    </div>
                    <button type="submit" name="login" class="btn">Sign In</button>
                    <div class="login-res">Don't have an account? <a href="#" class="reg-link">Sign Up</a></div>
                </form>
            </div>
            <div class="form-box register">
                <form action="register_process.php" method="post">
                    <input type="hidden" name="csrf" value="<?php echo $_SESSION['csrf']; ?>">

                    <h2>Sign Up</h2>
                    <div class="input-box">
                        <span class="icon"><i class='bx bxs-user-circle'></i></span>
                        <input type="text" name="username" required>
                        <label>Username</label>
                    </div>
                    <div class="input-box">
                        <span class="icon"><i class='bx bxs-lock-alt'></i></span>
                        <input type="password" name="password" required>
                        <label>Password</label>
                    </div>
                    <div class="input-box">
                        <span class="icon"><i class='bx bxs-lock-alt'></i></span>
                        <input type="password" name="cpassword" required>
                        <label>Confirm Password</label>
                    </div>
                    <div class="rem-forget">
                        <label><input type="checkbox" required> I Agree to the terms & conditions</label>
                    </div>
                    <button type="submit" class="btn" name="signup_btn">Sign Up</button>
                    <div class="login-res">Already have an account? <a href="#" class="login-link">Log In</a></div>
                </form>
            </div>
        </div>
    </div>
    <script src="login.js"></script>
</body>
</html>