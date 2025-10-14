<?php
include '../config.php';
include '../includes/db_functions.php';

$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validation
    if (empty($email) || empty($password)) {
        $message = "Email and password are required";
    } else {
        // Try to login
        $result = loginUser($email, $password);
        if ($result['success']) {
            $message = "Login successful! Redirecting...";
            header("refresh:1;url=../index.php");
        } else {
            $message = $result['message'];
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <div class="auth-form">
        <h2>Login</h2>
        
        <?php if ($message): ?>
            <div class="message <?php echo (strpos($message, 'successful') !== false) ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn-primary">Login</button>
        </form>
        
        <p class="auth-link">
            Don't have an account? <a href="register.php">Register here</a>
        </p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>