<?php
include '../config.php';
include '../includes/db_functions.php';

$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = "All fields are required";
    } elseif ($password != $confirm_password) {
        $message = "Passwords do not match";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters";
    } else {
        // Try to register
        $result = registerUser($name, $email, $password);
        if ($result['success']) {
            $message = "Registration successful! Redirecting to login...";
            header("refresh:2;url=login.php");
        } else {
            $message = $result['message'];
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <div class="auth-form">
        <h2>Create Account</h2>
        
        <?php if ($message): ?>
            <div class="message <?php echo (strpos($message, 'successful') !== false) ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            
            <button type="submit" class="btn-primary">Register</button>
        </form>
        
        <p class="auth-link">
            Already have an account? <a href="login.php">Login here</a>
        </p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>