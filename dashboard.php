<?php include 'includes/header.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('127.0.0.1', 'YoMothowamodimo', 'Boondocks2020!', 'ub_admissions', 3306);
$user_id = $_SESSION['user_id'];

// Get user information
$user_result = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $user_result->fetch_assoc();

// Get application status
$app_result = $conn->query("SELECT * FROM applications WHERE user_id = $user_id");
$has_application = $app_result->num_rows > 0;
$application = $has_application ? $app_result->fetch_assoc() : null;

// If admin, redirect to admin panel
if($_SESSION['role'] == 'admin') {
    header("Location: admin/index.php");
    exit();
}

// Check for missing profile information
$missing_fields = [];
$completed_fields = [];

if(empty($user['phone'])) {
    $missing_fields[] = "Phone Number";
} else {
    $completed_fields[] = "Phone Number";
}

if(empty($user['date_of_birth'])) {
    $missing_fields[] = "Date of Birth";
} else {
    $completed_fields[] = "Date of Birth";
}

if(empty($user['address'])) {
    $missing_fields[] = "Address";
} else {
    $completed_fields[] = "Address";
}

if(empty($user['selected_course'])) {
    $missing_fields[] = "Program Selection";
} else {
    $completed_fields[] = "Program Selection";
}

if(empty($user['bgcse_points'])) {
    $missing_fields[] = "BGCSE Points";
} else {
    $completed_fields[] = "BGCSE Points";
}

$missing_count = count($missing_fields);
$completed_count = count($completed_fields);
$total_required = 5; // Phone, DOB, Address, Course, Points
$completion_percentage = ($completed_count / $total_required) * 100;
?>

<!-- Full width container -->
<div class="container" style="max-width: 1400px; margin: 0 auto; padding: 20px;">
    <h2 style="text-align: center; margin-bottom: 5px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px;">Student Dashboard</h2>
    <p class="text-center" style="color: #666; font-size: 13px; margin-bottom: 30px;">Welcome back, <?php echo $_SESSION['full_name']; ?>!</p>
    
    <!-- PROFILE COMPLETION NOTIFICATION -->
    <?php if($missing_count > 0): ?>
    <div style="background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 15px; margin-bottom: 25px;">
        <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
            <div style="font-size: 30px;">⚠️</div>
            <div style="flex: 1;">
                <strong style="color: #856404; font-size: 16px;">Profile Incomplete</strong>
                <p style="color: #856404; margin: 5px 0 0 0;">Your profile is <?php echo round($completion_percentage); ?>% complete. Please update the following information:</p>
                <ul style="color: #856404; margin: 8px 0 0 20px;">
                    <?php foreach($missing_fields as $field): ?>
                        <li><?php echo $field; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <a href="profile.php" class="btn" style="background: #ffc107; color: #856404;"> Complete Profile</a>
        </div>
    </div>
    <?php else: ?>
    <div style="background: #d4edda; border: 1px solid #28a745; border-radius: 8px; padding: 15px; margin-bottom: 25px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div style="font-size: 30px;">✅</div>
            <div>
                <strong style="color: #155724; font-size: 16px;">Profile Complete!</strong>
                <p style="color: #155724; margin: 5px 0 0 0;">Your profile is 100% complete. Thank you!</p>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
        
        <!-- LEFT COLUMN - YOUR INFORMATION -->
        <div style="background: white; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">
            <div style="background: #003366; color: white; padding: 15px;">
                <h3 style="margin: 0; font-size: 18px; font-weight: bold;"> YOUR INFORMATION</h3>
            </div>
            <div style="padding: 20px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <p style="margin-bottom: 15px;">
                            <strong style="color: #003366;">Full Name</strong><br>
                            <?php echo $user['full_name']; ?>
                        </p>
                        <p style="margin-bottom: 15px;">
                            <strong style="color: #003366;">Email Address</strong><br>
                            <?php echo $user['email']; ?>
                        </p>
                        <p style="margin-bottom: 0;">
                            <strong style="color: #003366;">Phone Number</strong><br>
                            <?php echo $user['phone'] ?: '<span style="color: #ff9900;">⚠️ Not provided</span>'; ?>
                        </p>
                    </div>
                    <div>
                        <p style="margin-bottom: 15px;">
                            <strong style="color: #003366;">Date of Birth</strong><br>
                            <?php echo $user['date_of_birth'] ?: '<span style="color: #ff9900;">⚠️ Not provided</span>'; ?>
                        </p>
                        <p style="margin-bottom: 15px;">
                            <strong style="color: #003366;">Address</strong><br>
                            <?php echo $user['address'] ?: '<span style="color: #ff9900;">⚠️ Not provided</span>'; ?>
                        </p>
                        <p style="margin-bottom: 0;">
                            <strong style="color: #003366;">Account Type</strong><br>
                            <?php echo ucfirst($user['role']); ?>
                        </p>
                    </div>
                </div>
                
                <?php if($user['selected_course']): ?>
                <div style="margin-top: 15px; padding-top: 10px; border-top: 1px solid #eee;">
                    <p style="margin-bottom: 5px;">
                        <strong style="color: #003366;">Selected Program</strong><br>
                        <span style="color: #003366; font-weight: bold;"><?php echo $user['selected_course']; ?></span>
                    </p>
                    <p style="margin-bottom: 0;">
                        <strong style="color: #003366;">BGCSE Points</strong><br>
                        <?php echo $user['bgcse_points'] ?: '<span style="color: #ff9900;">⚠️ Not entered</span>'; ?>
                    </p>
                </div>
                <?php else: ?>
                <div style="margin-top: 15px; padding-top: 10px; border-top: 1px solid #eee;">
                    <p style="margin-bottom: 0;">
                        <strong style="color: #003366;">Program & BGCSE Points</strong><br>
                        <span style="color: #ff9900;">⚠️ Not selected yet. <a href="apply.php">Apply now</a></span>
                    </p>
                </div>
                <?php endif; ?>
                
                <div style="margin-top: 20px; text-align: right; border-top: 1px solid #eee; padding-top: 15px;">
                    <a href="profile.php" class="btn" style="padding: 8px 20px;"> EDIT INFORMATION</a>
                </div>
            </div>
        </div>
        
        <!-- RIGHT COLUMN - YOUR APPLICATION -->
        <div style="background: white; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">
            <div style="background: #003366; color: white; padding: 15px;">
                <h3 style="margin: 0; font-size: 18px; font-weight: bold;"> YOUR APPLICATION</h3>
            </div>
            <div style="padding: 20px;">
                <?php if($has_application): ?>
                    <!-- Has Application -->
                    <div style="margin-bottom: 20px;">
                        <?php if($application['status'] == 'pending'): ?>
                            <div style="background: #fff3cd; padding: 15px; border-radius: 5px; border-left: 4px solid #ffc107;">
                                <strong style="color: #856404; font-size: 16px;"> UNDER REVIEW</strong>
                                <p style="margin-top: 8px; font-size: 13px; color: #856404; margin-bottom: 0;">Your application is being reviewed by the admissions committee.</p>
                            </div>
                        <?php elseif($application['status'] == 'reviewed'): ?>
                            <div style="background: #cce5ff; padding: 15px; border-radius: 5px; border-left: 4px solid #007bff;">
                                <strong style="color: #004085; font-size: 16px;"> REVIEWED</strong>
                                <p style="margin-top: 8px; font-size: 13px; color: #004085; margin-bottom: 0;">Your application has been reviewed. A decision will be communicated soon.</p>
                            </div>
                        <?php elseif($application['status'] == 'accepted'): ?>
                            <div style="background: #d4edda; padding: 15px; border-radius: 5px; border-left: 4px solid #28a745;">
                                <strong style="color: #155724; font-size: 16px;"> ACCEPTED!</strong>
                                <p style="margin-top: 8px; font-size: 13px; color: #155724; margin-bottom: 0;">Congratulations! You have been accepted into <?php echo $application['program']; ?>.</p>
                            </div>
                        <?php elseif($application['status'] == 'rejected'): ?>
                            <div style="background: #f8d7da; padding: 15px; border-radius: 5px; border-left: 4px solid #dc3545;">
                                <strong style="color: #721c24; font-size: 16px;"> NOT ACCEPTED</strong>
                                <p style="margin-top: 8px; font-size: 13px; color: #721c24; margin-bottom: 0;">We regret to inform you that your application was not successful at this time.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- APPLICATION DETAILS -->
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div><strong style="color: #003366;">Program:</strong><br><?php echo $application['program']; ?></div>
                            <div><strong style="color: #003366;">BGCSE Points:</strong><br><?php echo $application['bgcse_points']; ?></div>
                            <div><strong style="color: #003366;">Application ID:</strong><br>#<?php echo $application['id']; ?></div>
                            <div><strong style="color: #003366;">Date Submitted:</strong><br><?php echo date('d F Y', strtotime($application['submitted_at'])); ?></div>
                        </div>
                    </div>
                    
                    <div style="margin-top: 15px; text-align: center;">
                        <p style="font-size: 12px; color: #999; margin: 0;"> You cannot change your application after submission.</p>
                    </div>
                    
                <?php else: ?>
                    <!-- CHECK IF USER ADDED AN APPLICATION -->
                    <div style="text-align: center; padding: 30px 20px;">
                        <div style="font-size: 64px; margin-bottom: 15px;">📭</div>
                        <h3 style="color: #666; margin-bottom: 10px; font-weight: bold;">NO APPLICATION ONGOING</h3>
                        <p style="color: #999; font-size: 13px; margin-bottom: 20px;">You haven't submitted any application yet.</p>
                        <a href="apply.php" class="btn" style="background: #28a745;"> START YOUR APPLICATION</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- QUICK ACTIONS SECTION - Full width below -->
    <div style="background: white; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; margin-top: 25px;">
        <div style="background: #003366; color: white; padding: 15px;">
            <h3 style="margin: 0; font-size: 18px; font-weight: bold;">QUICK ACTIONS</h3>
        </div>
        <div style="padding: 20px; text-align: center;">
            <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                <?php if(!$has_application): ?>
                    <a href="apply.php" class="btn" style="background: #28a745; padding: 12px 25px;"> SUBMIT APPLICATION</a>
                <?php else: ?>
                    <a href="#" class="btn" style="background: #6c757d; padding: 12px 25px; cursor: not-allowed;" onclick="return false;">APPLICATION SUBMITTED</a>
                <?php endif; ?>
                <a href="profile.php" class="btn" style="background: #003366; padding: 12px 25px;"> UPDATE PROFILE</a>
                <a href="logout.php" class="btn" style="background: #dc3545; padding: 12px 25px;"> LOGOUT</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>