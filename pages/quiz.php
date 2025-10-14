<?php
include '../config.php';
include '../includes/db_functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : 0;

// Get category info
$categories = getCategories();
$current_category = null;
foreach ($categories as $cat) {
    if ($cat['id'] == $category_id) {
        $current_category = $cat;
        break;
    }
}

if (!$current_category) {
    header("Location: ../index.php");
    exit();
}

$message = '';

// Handle quiz submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $answers = $_POST['answers'] ?? [];
    $score = 0;
    $total_questions = count($answers);
    
    // Calculate score
    foreach ($answers as $question_id => $user_answer) {
        $correct_answer = getCorrectAnswer($question_id);
        if ($user_answer == $correct_answer) {
            $score++;
        }
    }
    
    // Save quiz attempt
    saveQuizAttempt($user_id, $category_id, $score, $total_questions);
    
    // Redirect to results
    header("Location: quiz_results.php?score=$score&total=$total_questions&category=$category_id");
    exit();
}

// Get questions for this category (10 random questions)
$questions = getQuestionsByCategory($category_id, 10);

if (count($questions) == 0) {
    $message = "No questions available for this category yet.";
}
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <div class="quiz-container">
        <?php if ($message): ?>
            <div class="message error"><?php echo $message; ?></div>
            <a href="../index.php" class="btn-primary">Back to Home</a>
        <?php else: ?>
            <div class="quiz-header">
                <h2><?php echo htmlspecialchars($current_category['name']); ?></h2>
                <p><?php echo htmlspecialchars($current_category['description']); ?></p>
                <p class="quiz-info">Total Questions: <?php echo count($questions); ?></p>
            </div>
            
            <form method="POST" class="quiz-form">
                <?php foreach ($questions as $index => $question): ?>
                    <div class="question-box">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo (($index + 1) / count($questions)) * 100; ?>%"></div>
                        </div>
                        
                        <div class="question-counter">
                            Question <?php echo $index + 1; ?> of <?php echo count($questions); ?>
                        </div>
                        
                        <h3><?php echo htmlspecialchars($question['question_text']); ?></h3>
                        
                        <div class="options">
                            <label class="option-label">
                                <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="A" required>
                                <span><strong>A.</strong> <?php echo htmlspecialchars($question['option_a']); ?></span>
                            </label>
                            
                            <label class="option-label">
                                <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="B" required>
                                <span><strong>B.</strong> <?php echo htmlspecialchars($question['option_b']); ?></span>
                            </label>
                            
                            <label class="option-label">
                                <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="C" required>
                                <span><strong>C.</strong> <?php echo htmlspecialchars($question['option_c']); ?></span>
                            </label>
                            
                            <label class="option-label">
                                <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="D" required>
                                <span><strong>D.</strong> <?php echo htmlspecialchars($question['option_d']); ?></span>
                            </label>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div class="quiz-buttons">
                    <button type="submit" class="btn-primary">Submit Quiz</button>
                    <a href="../index.php" class="btn-secondary">Cancel</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>