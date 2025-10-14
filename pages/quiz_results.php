<?php
include '../config.php';
include '../includes/db_functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$score = isset($_GET['score']) ? $_GET['score'] : 0;
$total = isset($_GET['total']) ? $_GET['total'] : 0;
$category_id = isset($_GET['category']) ? $_GET['category'] : 0;

// Get category name
$categories = getCategories();
$category_name = '';
foreach ($categories as $cat) {
    if ($cat['id'] == $category_id) {
        $category_name = $cat['name'];
        break;
    }
}

$percentage = $total > 0 ? ($score / $total) * 100 : 0;
$status = $percentage >= 70 ? 'Passed' : 'Not Passed';
$status_class = $percentage >= 70 ? 'passed' : 'failed';
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <div class="results-container">
        <div class="results-card">
            <h1>Quiz Complete!</h1>
            
            <div class="results-status <?php echo $status_class; ?>">
                <h2><?php echo $status; ?></h2>
            </div>
            
            <div class="results-details">
                <div class="result-item">
                    <label>Category</label>
                    <p><?php echo htmlspecialchars($category_name); ?></p>
                </div>
                
                <div class="result-item">
                    <label>Your Score</label>
                    <p class="score-display"><?php echo $score; ?> / <?php echo $total; ?></p>
                </div>
                
                <div class="result-item">
                    <label>Percentage</label>
                    <p class="percentage-display"><?php echo round($percentage, 2); ?>%</p>
                </div>
            </div>
            
            <div class="results-message">
                <?php if ($percentage >= 90): ?>
                    <p>Excellent work! Outstanding performance!</p>
                <?php elseif ($percentage >= 70): ?>
                    <p>Good job! You passed the quiz.</p>
                <?php elseif ($percentage >= 50): ?>
                    <p>Not bad! Keep learning and try again.</p>
                <?php else: ?>
                    <p>Don't give up! Review the material and retake the quiz.</p>
                <?php endif; ?>
            </div>
            
            <div class="results-buttons">
                <a href="quiz.php?category_id=<?php echo $category_id; ?>" class="btn-primary">Retake Quiz</a>
                <a href="dashboard.php" class="btn-primary">View Dashboard</a>
                <a href="../index.php" class="btn-secondary">Back to Home</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>