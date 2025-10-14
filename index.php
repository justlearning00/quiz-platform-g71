<?php
include 'config.php';
include 'includes/db_functions.php';

// Get all categories
$categories = getCategories();
?>

<?php include 'includes/header.php'; ?>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Welcome to NamLearN</h1>
            <p>An interactive quiz platform celebrating Namibian culture, history, and knowledge</p>
            
            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="hero-buttons">
                    <a href="pages/register.php" class="btn-primary">Get Started</a>
                    <a href="pages/login.php" class="btn-secondary">Login</a>
                </div>
            <?php else: ?>
                <div class="hero-buttons">
                    <p class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
                    <a href="pages/dashboard.php" class="btn-primary">Go to Dashboard</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section id="categories" class="categories">
    <div class="container">
        <h2>Choose a Quiz Category</h2>
        
        <?php if (!isset($_SESSION['user_id'])): ?>
            <p class="login-prompt">Please <a href="pages/login.php">login</a> or <a href="pages/register.php">register</a> to take quizzes</p>
        <?php endif; ?>
        
        <div class="category-grid">
            <?php foreach ($categories as $category): ?>
                <div class="category-card">
                    <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                    <p><?php echo htmlspecialchars($category['description']); ?></p>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="pages/quiz.php?category_id=<?php echo $category['id']; ?>" class="btn-primary">Start Quiz</a>
                    <?php else: ?>
                        <p class="locked">Login to access</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <h2>Why Choose NamLearN?</h2>
        
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-book"></i>
                <h3>Namibian Content</h3>
                <p>Learn about Namibian history, culture, and heritage</p>
            </div>
            
            <div class="feature-card">
                <i class="fas fa-bolt"></i>
                <h3>Instant Feedback</h3>
                <p>Get immediate feedback on your answers</p>
            </div>
            
            <div class="feature-card">
                <i class="fas fa-chart-line"></i>
                <h3>Track Progress</h3>
                <p>Monitor your learning journey with detailed statistics</p>
            </div>
            
            <div class="feature-card">
                <i class="fas fa-trophy"></i>
                <h3>Compete & Learn</h3>
                <p>Check the leaderboard and see how you rank</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>