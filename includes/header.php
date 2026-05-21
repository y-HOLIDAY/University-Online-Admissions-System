<?php
session_start();
// Get the current page name
$current_page = basename($_SERVER['PHP_SELF']);

// Add admin class for background switching
$body_class = '';
if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    $body_class = 'admin-bg';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>UB Admission System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="<?php echo $body_class; ?>">
<header>
    <div class="container">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <img src="images/ublogo.png" alt="UB Logo" style="height: 60px; width: auto;">
                <h1 style="margin: 0;">University of Botswana</h1>
            </div>
            
            <nav>
                <a href="index.php">Home</a>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <a href="dashboard.php">Dashboard</a>
                    <?php else: ?>
                        <a href="dashboard.php">Dashboard</a>
                    <?php endif; ?>
                    <a href="logout.php">Logout (<?php echo $_SESSION['full_name']; ?>)</a>
                <?php else: ?>
                    <?php if($current_page != 'register.php' && $current_page != 'login.php'): ?>
                        <a href="register.php">Register</a>
                        <a href="login.php">Login</a>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</header>
<div class="container"></div>