<?php
include '../config.php';
include '../includes/db_functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Get user's quiz history
$quiz_history = getUserQuizHistory($user_id);
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <div class="dashboard">
        <h1>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>
        
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Total Quizzes Taken</h3>
                <p class="stat-number"><?php echo count($quiz_history); ?></p>
            </div>
            
            <div class="stat-card">
                <h3>Average Score</h3>
                <p class="stat-number">
                    <?php 
                    if (count($quiz_history) > 0) {
                        $avg = array_sum(array_column($quiz_history, 'percentage')) / count($quiz_history);
                        echo round($avg, 2) . '%';
                    } else {
                        echo '0%';
                    }
                    ?>
                </p>
            </div>
            
            <div class="stat-card">
                <h3>Best Score</h3>
                <p class="stat-number">
                    <?php 
                    if (count($quiz_history) > 0) {
                        $best = max(array_column($quiz_history, 'percentage'));
                        echo round($best, 2) . '%';
                    } else {
                        echo '0%';
                    }
                    ?>
                </p>
            </div>
        </div>
        
        <div class="dashboard-section">
            <h2>Your Quiz History</h2>
            
            <?php if (count($quiz_history) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Score</th>
                            <th>Percentage</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($quiz_history as $attempt): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($attempt['category']); ?></td>
                                <td><?php echo $attempt['score'] . '/' . $attempt['total_questions']; ?></td>
                                <td>
                                    <span class="percentage <?php echo ($attempt['percentage'] >= 70) ? 'good' : 'fair'; ?>">
                                        <?php echo round($attempt['percentage'], 2); ?>%
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y H:i', strtotime($attempt['attempted_at'])); ?></td>
                                <td>
                                    <a href="quiz.php?category_id=<?php echo $attempt['category_id']; ?>" class="btn-small">Retake</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-data">You haven't taken any quizzes yet. <a href="../index.php#categories">Start now!</a></p>
            <?php endif; ?>
        </div>
        
        <div class="dashboard-section">
            <h2>Quick Links</h2>
            <div class="quick-links">
                <a href="../index.php#categories" class="btn-primary">Take a Quiz</a>
                <a href="leaderboard.php" class="btn-primary">View Leaderboard</a>
                <a href="logout.php" class="btn-secondary">Logout</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>