<?php include 'includes/header.php'; ?>

<div style="display: flex; justify-content: center; align-items: center; min-height: 70vh;">
    <div class="card" style="width: 500px; max-width: 90%; text-align: center;">
        <!-- Add UB Logo at the top of the card -->
        <img src="/ub_admissions/images/ublogo.png" alt="UB Logo" style="height: 80px; width: auto; margin-bottom: 20px;">
        
        <h2>WELCOME TO UNIVERSITY OF BOTSWANA</h2>
        <p style="margin-bottom: 20px;">Online Admission Application System</p>
        
        <?php if(!isset($_SESSION['user_id'])): ?>
            <div style="display: flex; gap: 15px; justify-content: center; margin-top: 20px;">
                <a href="register.php" class="btn" style="width: 120px;">Register</a>
                <a href="login.php" class="btn" style="width: 120px;">Login</a>
            </div>
        <?php else: ?>
            <div style="display: flex; gap: 15px; justify-content: center; margin-top: 20px; flex-wrap: wrap;">
                <a href="apply.php" class="btn" style="width: 140px;">Apply Now</a>
                <a href="dashboard.php" class="btn" style="width: 140px;">Dashboard</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>