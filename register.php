<?php include 'includes/header.php';

if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = new mysqli('127.0.0.1', 'YoMothowamodimo', 'Boondocks2020!', 'ub_admissions', 3306);
    
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];  // REMOVED password_hash - plain text now
    
    // Check if email already exists
    $check_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $email_result = $check_email->get_result();
    
    if($email_result->num_rows > 0) {
        $error = "This email address is already registered. Please use a different email or login.";
    } else {
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $email, $phone, $password);
        
        if($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['full_name'] = $full_name;
            $_SESSION['role'] = 'student';
            $success = "Registration successful! Redirecting to dashboard...";
            echo "<meta http-equiv='refresh' content='2;url=dashboard.php'>";
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
    $conn->close();
}
?>

<div class="form-container">
    <div class="form-card">
        <h2 class="text-center">Student Registration</h2>
        
        <?php if($error): ?>
            <div class="error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="full_name" required value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
            
            <label>Email</label>
            <input type="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            
            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
            
            <label>Password</label>
            <input type="password" name="password" required>
            
            <div class="form-buttons">
                <button type="submit">Register</button>
            </div>
        </form>
        
        <p class="text-center">Already have an account? <a href="login.php">Login here</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>