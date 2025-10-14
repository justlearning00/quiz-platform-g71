<?php
include '../config.php';
include '../includes/db_functions.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../index.php");
    exit();
}

$message = '';
$action = isset($_GET['action']) ? $_GET['action'] : 'view';

// ADD QUESTION
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_question'])) {
    $category_id = $_POST['category_id'];
    $question_text = trim($_POST['question_text']);
    $option_a = trim($_POST['option_a']);
    $option_b = trim($_POST['option_b']);
    $option_c = trim($_POST['option_c']);
    $option_d = trim($_POST['option_d']);
    $correct_answer = $_POST['correct_answer'];
    
    // Validation
    if (empty($question_text) || empty($option_a) || empty($option_b) || empty($option_c) || empty($option_d)) {
        $message = "All fields are required";
    } else {
        if (addQuestion($category_id, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer)) {
            $message = "Question added successfully!";
        } else {
            $message = "Error adding question";
        }
    }
}

// DELETE QUESTION
if (isset($_GET['delete_id'])) {
    $question_id = $_GET['delete_id'];
    if (deleteQuestion($question_id)) {
        $message = "Question deleted successfully!";
    } else {
        $message = "Error deleting question";
    }
}

// Get all questions
$all_questions = getAllQuestions();
$categories = getCategories();
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <div class="admin-panel">
        <h1>Admin Panel</h1>
        
        <?php if ($message): ?>
            <div class="message <?php echo (strpos($message, 'successfully') !== false) ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Tabs -->
        <div class="admin-tabs">
            <button class="tab-button <?php echo ($action == 'view') ? 'active' : ''; ?>" onclick="location.href='?action=view'">
                View Questions
            </button>
            <button class="tab-button <?php echo ($action == 'add') ? 'active' : ''; ?>" onclick="location.href='?action=add'">
                Add Question
            </button>
        </div>
        
        <!-- View Questions Section -->
        <?php if ($action == 'view'): ?>
            <div class="admin-section">
                <h2>All Questions (<?php echo count($all_questions); ?>)</h2>
                
                <?php if (count($all_questions) > 0): ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category</th>
                                <th>Question</th>
                                <th>Correct Answer</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_questions as $q): ?>
                                <tr>
                                    <td><?php echo $q['id']; ?></td>
                                    <td><?php echo htmlspecialchars($q['category']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($q['question_text'], 0, 50)) . '...'; ?></td>
                                    <td><strong><?php echo $q['correct_answer']; ?></strong></td>
                                    <td>
                                        <a href="?action=view&delete_id=<?php echo $q['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No questions yet. <a href="?action=add">Add one now!</a></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <!-- Add Question Section -->
        <?php if ($action == 'add'): ?>
            <div class="admin-section">
                <h2>Add New Question</h2>
                
                <form method="POST" class="admin-form">
                    <div class="form-group">
                        <label for="category_id">Category</label>
                        <select name="category_id" id="category_id" required>
                            <option value="">Select a category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>">
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="question_text">Question</label>
                        <textarea name="question_text" id="question_text" rows="3" placeholder="Enter the question" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="option_a">Option A</label>
                        <input type="text" name="option_a" id="option_a" placeholder="Option A" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="option_b">Option B</label>
                        <input type="text" name="option_b" id="option_b" placeholder="Option B" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="option_c">Option C</label>
                        <input type="text" name="option_c" id="option_c" placeholder="Option C" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="option_d">Option D</label>
                        <input type="text" name="option_d" id="option_d" placeholder="Option D" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="correct_answer">Correct Answer</label>
                        <select name="correct_answer" id="correct_answer" required>
                            <option value="">Select correct answer</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="add_question" class="btn-primary">Add Question</button>
                    <a href="?action=view" class="btn-secondary">Cancel</a>
                </form>
            </div>
        <?php endif; ?>
        
        <div class="admin-footer">
            <a href="../index.php" class="btn-secondary">Back to Home</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>