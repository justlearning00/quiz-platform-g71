<?php
include '../config.php';
include '../includes/db_functions.php';

// Get leaderboard data
$leaderboard = getLeaderboard();
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <div class="leaderboard-section">
        <h1>Leaderboard</h1>
        <p class="leaderboard-subtitle">Top 10 Learners by Average Score</p>
        
        <?php if (count($leaderboard) > 0): ?>
            <div class="leaderboard-table-wrapper">
                <table class="leaderboard-table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Name</th>
                            <th>Quizzes Taken</th>
                            <th>Average Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leaderboard as $index => $user): ?>
                            <tr class="leaderboard-row <?php echo ($index < 3) ? 'top-' . ($index + 1) : ''; ?>">
                                <td class="rank">
                                    <?php if ($index == 0): ?>
                                        <span class="medal">🥇</span>
                                    <?php elseif ($index == 1): ?>
                                        <span class="medal">🥈</span>
                                    <?php elseif ($index == 2): ?>
                                        <span class="medal">🥉</span>
                                    <?php else: ?>
                                        <span class="rank-number"><?php echo $index + 1; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo $user['quizzes_taken']; ?></td>
                                <td>
                                    <span class="score-badge">
                                        <?php echo ($user['average_score'] !== null) ? round($user['average_score'], 2) . '%' : 'N/A'; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="no-data">No quiz attempts yet. Be the first to take a quiz!</p>
        <?php endif; ?>
        
        <div class="leaderboard-footer">
            <a href="../index.php#categories" class="btn-primary">Take a Quiz</a>
            <a href="dashboard.php" class="btn-primary">My Dashboard</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>