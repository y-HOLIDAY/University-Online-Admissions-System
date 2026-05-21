<?php 
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Ranking - Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .stats-grid {
            display: flex;
            gap: 20px;
            margin: 20px 0;
            flex-wrap: wrap;
            justify-content: center;
        }
        .stat-box {
            flex: 1;
            min-width: 200px;
            text-align: center;
            padding: 20px;
            border-radius: 8px;
            color: white;
        }
        .stat-box h3 {
            font-size: 32px;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .stat-box p {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }
        .rank-table {
            width: 100%;
            overflow-x: auto;
        }
        .rank-table table {
            width: 100%;
            min-width: 800px;
        }
        th {
            background: #003366;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
            padding: 12px;
        }
        td {
            padding: 12px;
            vertical-align: middle;
        }
        .rank-number {
            font-weight: bold;
            font-size: 16px;
            text-align: center;
        }
        .points-high {
            font-weight: bold;
            color: #28a745;
            font-size: 16px;
        }
        .points-medium {
            font-weight: bold;
            color: #ff9900;
            font-size: 16px;
        }
        .points-low {
            font-weight: bold;
            color: #dc3545;
            font-size: 16px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-reviewed {
            background: #cce5ff;
            color: #004085;
        }
        .status-accepted {
            background: #d4edda;
            color: #155724;
        }
        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }
        .section-title {
            margin: 20px 0 15px 0;
            padding-bottom: 8px;
            border-bottom: 2px solid #003366;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header-logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .header-logo img {
            height: 50px;
            width: auto;
        }
        .admin-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .card h2 {
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-align: center;
        }
        .btn {
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
            margin-top: 20px;
        }
        .filter-section {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
        }
        .filter-section select, .filter-section input {
            width: auto;
            padding: 8px 15px;
            margin: 0;
        }
    </style>
</head>
<body class="admin-bg">
<header>
    <div class="container">
        <div class="admin-header">
            <div class="header-logo">
                <img src="/ub_admissions/images/ublogo.png" alt="UB Logo">
                <h1 style="margin: 0; font-size: 22px;">UNIVERSITY OF BOTSWANA - ADMIN PANEL</h1>
            </div>
            <nav>
                <a href="index.php">DASHBOARD</a>
                <a href="../logout.php">LOGOUT</a>
            </nav>
        </div>
    </div>
</header>

<div class="container">
    <?php
    $conn = new mysqli('127.0.0.1', 'YoMothowamodimo', 'Boondocks2020!', 'ub_admissions', 3306);
    
    // Get filter values
    $program_filter = isset($_GET['program']) ? $_GET['program'] : 'all';
    $status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
    
    // Build query
    $query = "
        SELECT a.id, a.bgcse_points, a.status, a.submitted_at, a.program,
               u.full_name, u.email, u.phone, u.selected_course
        FROM applications a 
        JOIN users u ON a.user_id = u.id 
        WHERE 1=1
    ";
    
    if($program_filter != 'all') {
        $query .= " AND a.program = '$program_filter'";
    }
    if($status_filter != 'all') {
        $query .= " AND a.status = '$status_filter'";
    }
    
    $query .= " ORDER BY a.bgcse_points DESC";
    
    $result = $conn->query($query);
    
    // Get statistics
    $total_applicants = $conn->query("SELECT COUNT(*) as count FROM applications")->fetch_assoc()['count'];
    $highest_points = $conn->query("SELECT MAX(bgcse_points) as max FROM applications")->fetch_assoc()['max'];
    
    // Get all distinct programs for filter
    $programs = $conn->query("SELECT DISTINCT program FROM applications");
    ?>
    
    <div class="card">
        <h2>STUDENT RANKING</h2>
        <p style="text-align: center; color: #666; margin-bottom: 20px;">RANKED BY BGCSE POINTS (HIGHEST TO LOWEST)</p>
        
        <!-- Statistics Boxes -->
        <div class="stats-grid">
            <div class="stat-box" style="background:#003366;">
                <h3><?php echo $total_applicants; ?></h3>
                <p>TOTAL APPLICANTS</p>
            </div>
            <div class="stat-box" style="background:#ff9900;">
                <h3><?php echo $highest_points; ?></h3>
                <p>HIGHEST POINTS</p>
            </div>
        </div>
        
        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
                <select name="program">
                    <option value="all" <?php echo $program_filter == 'all' ? 'selected' : ''; ?>>ALL PROGRAMS</option>
                    <?php while($prog = $programs->fetch_assoc()): ?>
                        <option value="<?php echo $prog['program']; ?>" <?php echo $program_filter == $prog['program'] ? 'selected' : ''; ?>>
                            <?php echo $prog['program']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                
                <select name="status">
                    <option value="all" <?php echo $status_filter == 'all' ? 'selected' : ''; ?>>ALL STATUSES</option>
                    <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>PENDING</option>
                    <option value="reviewed" <?php echo $status_filter == 'reviewed' ? 'selected' : ''; ?>>REVIEWED</option>
                    <option value="accepted" <?php echo $status_filter == 'accepted' ? 'selected' : ''; ?>>ACCEPTED</option>
                    <option value="rejected" <?php echo $status_filter == 'rejected' ? 'selected' : ''; ?>>REJECTED</option>
                </select>
                
                <button type="submit" class="btn" style="padding: 8px 20px;">FILTER</button>
                <a href="rankings.php" class="btn" style="background: #6c757d; padding: 8px 20px;">RESET</a>
            </form>
        </div>
        
        <div class="rank-table">
            <table>
                <thead>
                    <tr>
                        <th>RANK</th>
                        <th>STUDENT NAME</th>
                        <th>PROGRAM</th>
                        <th>BGCSE POINTS</th>
                        <th>STATUS</th>
                        <th>APPLICATION DATE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $rank = 1;
                    if($result->num_rows > 0):
                    while($student = $result->fetch_assoc()): 
                        // Determine point color class
                        $points = $student['bgcse_points'];
                        if($points >= 40) {
                            $point_class = 'points-high';
                        } elseif($points >= 30) {
                            $point_class = 'points-medium';
                        } else {
                            $point_class = 'points-low';
                        }
                    ?>
                    <tr>
                        <td class="rank-number"><strong><?php echo $rank; ?></strong></td>
                        <td><strong><?php echo $student['full_name']; ?></strong></td>
                        <td><?php echo $student['program']; ?></td>
                        <td class="<?php echo $point_class; ?>"><?php echo $student['bgcse_points']; ?> points</td>
                        <td>
                            <span class="status-badge status-<?php echo $student['status']; ?>">
                                <?php echo strtoupper($student['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($student['submitted_at'])); ?></td>
                    </tr>
                    <?php 
                    $rank++;
                    endwhile; 
                    else:
                    ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px;">
                            NO APPLICATIONS FOUND
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php" class="btn">← BACK TO DASHBOARD</a>
        </div>
    </div>
</div>

</body>
</html>