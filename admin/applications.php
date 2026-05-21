<?php 
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// PASSWORD RESET TO DEFAULT PASSWORD
if(isset($_POST['reset_password'])) {
    $user_id = $_POST['user_id'];
    $new_password = 'password123'; 
    
    $conn = new mysqli('127.0.0.1', 'YoMothowamodimo', 'Boondocks2020!', 'ub_admissions', 3306);
    $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $update->bind_param("si", $new_password, $user_id);
    
    if($update->execute()) {
        $reset_msg = " Password reset to: password123";
    } else {
        $reset_msg = " Reset failed!";
    }
    $conn->close();
}

// UPDATE APPLICATION STATUS
if(isset($_POST['update_status'])) {
    $conn = new mysqli('127.0.0.1', 'YoMothowamodimo', 'Boondocks2020!', 'ub_admissions', 3306);
    $app_id = $_POST['app_id'];
    $status = $_POST['status'];
    $conn->query("UPDATE applications SET status='$status' WHERE id=$app_id");
    $conn->close();
}

// UPDATE BGCSE POINTS
if(isset($_POST['update_points'])) {
    $conn = new mysqli('127.0.0.1', 'YoMothowamodimo', 'Boondocks2020!', 'ub_admissions', 3306);
    $app_id = $_POST['app_id'];
    $new_points = $_POST['bgcse_points'];
    $conn->query("UPDATE applications SET bgcse_points = $new_points WHERE id=$app_id");
    $conn->close();
    $points_msg = "✅ BGCSE Points updated to: $new_points";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Applications - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-bg">
<header>
    <div class="container">
        <h1>University of Botswana - Admin Panel</h1>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </div>
</header>

<div class="container">
    <?php if(isset($reset_msg)): ?>
        <div class="success"><?php echo $reset_msg; ?></div>
    <?php endif; ?>
    
    <?php if(isset($points_msg)): ?>
        <div class="success"><?php echo $points_msg; ?></div>
    <?php endif; ?>
    
    <div class="card">
        <h2>MANAGE APPLICATIONS</h2>
        
        <?php
        $conn = new mysqli('127.0.0.1', 'YoMothowamodimo', 'Boondocks2020!', 'ub_admissions', 3306);
        
        // GET DETAILS FROM MYSQL
        $result = $conn->query("
            SELECT a.*, u.full_name, u.email, u.phone, u.id as user_id
            FROM applications a 
            JOIN users u ON a.user_id = u.id 
            ORDER BY a.submitted_at DESC
        ");
        ?>
        
        <div style="overflow-x: auto;">
            <table style="width:100%; min-width:900px;">
                <thead>
                    <tr style="background:#003366; color:white;">
                        <th>ID</th>
                        <th>STUDENT NAME</th>
                        <th>EMAIL</th>
                        <th>PROGRAM</th>
                        <th>BGCSE POINTS</th>
                        <th>STATUS</th>
                        <th>SUBMITTED</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($app = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $app['id']; ?></td>
                        <td><?php echo $app['full_name']; ?></td>
                        <td style="font-size:13px;"><?php echo $app['email']; ?></td>
                        <td><?php echo $app['program']; ?></td>
                        <td>
                            <form method="POST" style="display:flex; gap:5px; align-items:center;">
                                <input type="hidden" name="app_id" value="<?php echo $app['id']; ?>">
                                <input type="number" step="0.01" name="bgcse_points" value="<?php echo $app['bgcse_points']; ?>" 
                                       style="width:70px; padding:4px; margin:0;">
                                <button type="submit" name="update_points" style="background:#28a745; padding:4px 8px; font-size:11px;">UPDATE</button>
                            </form>
                        </td>
                        <td>
                            <span style="background: 
                                <?php echo $app['status']=='pending'?'#ff9900':($app['status']=='accepted'?'#28a745':'#dc3545'); ?>; 
                                color:white; padding:3px 8px; border-radius:4px;">
                                <?php echo strtoupper($app['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($app['submitted_at'])); ?></td>
                        <td>
                            <form method="POST" style="display:inline-block; margin-right:5px;">
                                <input type="hidden" name="app_id" value="<?php echo $app['id']; ?>">
                                <select name="status" onchange="this.form.submit()" style="padding:4px;">
                                    <option value="pending" <?php echo $app['status']=='pending'?'selected':''; ?>>PENDING</option>
                                    <option value="reviewed" <?php echo $app['status']=='reviewed'?'selected':''; ?>>REVIEWED</option>
                                    <option value="accepted" <?php echo $app['status']=='accepted'?'selected':''; ?>>ACCEPTED</option>
                                    <option value="rejected" <?php echo $app['status']=='rejected'?'selected':''; ?>>REJECTED</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                            
                            <form method="POST" style="display:inline-block;" onsubmit="return confirm('Reset password for <?php echo addslashes($app['full_name']); ?>?')">
                                <input type="hidden" name="user_id" value="<?php echo $app['user_id']; ?>">
                                <button type="submit" name="reset_password" style="background:#ff9900; padding:5px 10px; font-size:11px;">RESET PWD</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>