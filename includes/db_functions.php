<?php
// Include config
include '../config.php';

// REGISTER USER
function registerUser($name, $email, $password) {
    global $conn;
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
    // Check if email already exists
    $check_email = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_email);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return array('success' => false, 'message' => 'Email already exists');
    }
    
    // Insert new user
    $insert = "INSERT INTO users (name, email, password, is_admin) VALUES (?, ?, ?, 0)";
    $stmt = $conn->prepare($insert);
    $stmt->bind_param("sss", $name, $email, $hashed_password);
    
    if ($stmt->execute()) {
        return array('success' => true, 'message' => 'Registration successful');
    } else {
        return array('success' => false, 'message' => 'Registration failed');
    }
}

// LOGIN USER
function loginUser($email, $password) {
    global $conn;
    
    $query = "SELECT id, name, email, is_admin, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['is_admin'] = $user['is_admin'];
            
            return array('success' => true, 'message' => 'Login successful');
        } else {
            return array('success' => false, 'message' => 'Invalid password');
        }
    } else {
        return array('success' => false, 'message' => 'Email not found');
    }
}

// GET ALL CATEGORIES
function getCategories() {
    global $conn;
    
    $query = "SELECT id, name, description FROM categories";
    $result = $conn->query($query);
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

// GET QUESTIONS BY CATEGORY (randomized)
function getQuestionsByCategory($category_id, $limit = 10) {
    global $conn;
    
    $query = "SELECT id, question_text, option_a, option_b, option_c, option_d 
              FROM questions 
              WHERE category_id = ? 
              ORDER BY RAND() 
              LIMIT ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $category_id, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

// GET CORRECT ANSWER FOR A QUESTION
function getCorrectAnswer($question_id) {
    global $conn;
    
    $query = "SELECT correct_answer FROM questions WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $question_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    return $row['correct_answer'];
}

// SAVE QUIZ ATTEMPT (for history/leaderboard)
function saveQuizAttempt($user_id, $category_id, $score, $total_questions) {
    global $conn;
    
    $percentage = ($score / $total_questions) * 100;
    
    $query = "INSERT INTO quiz_attempts (user_id, category_id, score, total_questions, percentage) 
              VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iiiii", $user_id, $category_id, $score, $total_questions, $percentage);
    
    return $stmt->execute();
}

// GET USER QUIZ HISTORY
function getUserQuizHistory($user_id) {
    global $conn;
    
    $query = "SELECT qa.id, c.name as category, qa.score, qa.total_questions, 
              qa.percentage, qa.attempted_at 
              FROM quiz_attempts qa 
              JOIN categories c ON qa.category_id = c.id 
              WHERE qa.user_id = ? 
              ORDER BY qa.attempted_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

// GET LEADERBOARD (top 10 scorers)
function getLeaderboard() {
    global $conn;
    
    $query = "SELECT u.name, u.email, COUNT(qa.id) as quizzes_taken, 
              AVG(qa.percentage) as average_score 
              FROM users u 
              LEFT JOIN quiz_attempts qa ON u.id = qa.user_id 
              GROUP BY u.id 
              ORDER BY average_score DESC 
              LIMIT 10";
    $result = $conn->query($query);
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

// ADD QUESTION (for admin)
function addQuestion($category_id, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer) {
    global $conn;
    
    $query = "INSERT INTO questions (category_id, question_text, option_a, option_b, option_c, option_d, correct_answer) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issssss", $category_id, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer);
    
    return $stmt->execute();
}

// GET ALL QUESTIONS (for admin)
function getAllQuestions() {
    global $conn;
    
    $query = "SELECT q.id, q.question_text, q.correct_answer, c.name as category 
              FROM questions q 
              JOIN categories c ON q.category_id = c.id 
              ORDER BY c.name, q.id";
    $result = $conn->query($query);
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

// DELETE QUESTION (for admin)
function deleteQuestion($question_id) {
    global $conn;
    
    $query = "DELETE FROM questions WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $question_id);
    
    return $stmt->execute();
}
?>