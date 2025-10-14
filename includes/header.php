<?php
// Include config to check if user is logged in
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NamLearN - Quiz & Learning Platform</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php">
                    <i class="fas fa-brain"></i> NamLearN
                </a>
            </div>
            
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#categories">Quiz</a></li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="pages/dashboard.php">Dashboard</a></li>
                    <li><a href="pages/leaderboard.php">Leaderboard</a></li>
                    
                    <?php if ($_SESSION['is_admin'] == 1): ?>
                        <li><a href="pages/admin.php" class="admin-link">Admin</a></li>
                    <?php endif; ?>
                    
                    <li><a href="pages/logout.php" class="logout-btn">Logout</a></li>
                <?php else: ?>
                    <li><a href="pages/login.php" class="login-btn">Login</a></li>
                    <li><a href="pages/register.php" class="register-btn">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    
    <main>