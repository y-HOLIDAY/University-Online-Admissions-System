<?php include 'includes/header.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('127.0.0.1', 'YoMothowamodimo', 'Boondocks2020!', 'ub_admissions', 3306);
$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $result->fetch_assoc();

$success = '';
$error = '';

// Handle profile update
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['update_profile'])) {
        $full_name = $_POST['full_name'];
        $phone = $_POST['phone'];
        $date_of_birth = $_POST['date_of_birth'];
        $address = $_POST['address'];
        
        $stmt = $conn->prepare("UPDATE users SET full_name=?, phone=?, date_of_birth=?, address=? WHERE id=?");
        $stmt->bind_param("ssssi", $full_name, $phone, $date_of_birth, $address, $user_id);
        
        if($stmt->execute()) {
            $_SESSION['full_name'] = $full_name;
            $success = "Profile updated successfully!";
            $result = $conn->query("SELECT * FROM users WHERE id = $user_id");
            $user = $result->fetch_assoc();
        }
    }
    
    // Handle password change
    if(isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Check current password
        if($current_password == $user['password']) {
            if($new_password == $confirm_password) {
                if(strlen($new_password) >= 4) {
                    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->bind_param("si", $new_password, $user_id);
                    
                    if($stmt->execute()) {
                        $success = "✅ Password changed successfully!";
                    } else {
                        $error = "❌ Failed to change password.";
                    }
                } else {
                    $error = "New password must be at least 4 characters.";
                }
            } else {
                $error = "New passwords do not match.";
            }
        } else {
            $error = "Current password is incorrect.";
        }
    }
}
?>

<div class="form-container">
    <div class="form-card" style="width: 450px; max-width: 90%;">
        <h2 class="text-center">My Profile</h2>
        
        <?php if($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Update Personal Info -->
        <h3 style="margin: 15px 0 10px 0;">Personal Information</h3>
        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?php echo $user['full_name']; ?>" required>
            
            <label>Email (Cannot be changed)</label>
            <input type="email" value="<?php echo $user['email']; ?>" disabled style="background:#eee;">
            
            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo $user['phone']; ?>">
            
            <label>Date of Birth</label>
            <input type="date" name="date_of_birth" value="<?php echo $user['date_of_birth']; ?>">
            
            <label>Address</label>
            <textarea name="address" rows="2"><?php echo $user['address']; ?></textarea>
            
            <div class="form-buttons">
                <button type="submit" name="update_profile">Update Profile</button>
            </div>
        </form>
        
        <!-- Change Password Section -->
        <h3 style="margin: 25px 0 10px 0; padding-top: 15px; border-top: 1px solid #ddd;">Change Password</h3>
        <form method="POST">
            <label>Current Password</label>
            <input type="password" name="current_password" required>
            
            <label>New Password</label>
            <input type="password" name="new_password" required>
            
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required>
            
            <div class="form-buttons">
                <button type="submit" name="change_password" style="background:#ff9900;">Change Password</button>
            </div>
        </form>
        
        <p class="text-center" style="margin-top: 20px;">
            <a href="dashboard.php">Back to Dashboard</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>