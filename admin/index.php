<?php 
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// PASSWORD RESETS HERE
$reset_msg = '';
if(isset($_POST['reset_password'])) {
    $user_id = $_POST['user_id'];
    $new_password = 'password123';
    
    $conn = new mysqli('127.0.0.1', 'YoMothowamodimo', 'Boondocks2020!', 'ub_admissions', 3306);
    $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $update->bind_param("si", $new_password, $user_id);
    
    if($update->execute()) {
        $reset_msg = "Password reset to: password123";
    } else {
        $reset_msg = "Reset failed!";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - UB Admission</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .students-table {
            width: 100%;
            overflow-x: auto;
        }
        .students-table table {
            width: 100%;
            min-width: 1000px;
        }
        .stats-grid {
            display: flex;
            gap: 20px;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        .stat-box {
            flex: 1;
            min-width: 150px;
            text-align: center;
            padding: 20px;
            border-radius: 8px;
            color: white;
        }
        .stat-box h3 {
            font-size: 28px;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .stat-box p {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }
        .password-cell {
            font-family: monospace;
            font-size: 12px;
            max-width: 150px;
            word-break: break-all;
        }
        .reset-btn {
            background: #ff9900;
            padding: 5px 10px;
            font-size: 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            color: white;
            font-weight: bold;
        }
        .reset-btn:hover {
            background: #e68900;
        }
        .applied-badge {
            background: #28a745;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .noapp-badge {
            background: #ffc107;
            color: #333;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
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
        }
        th {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }
        .btn {
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .course-cell {
            font-size: 13px;
            max-width: 180px;
        }
        .clickable-name {
            cursor: pointer;
            color: #003366;
            font-weight: bold;
        }
        .clickable-name:hover {
            text-decoration: underline;
            color: #ff9900;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-content {
            background-color: white;
            margin: 3% auto;
            padding: 0;
            width: 90%;
            max-width: 700px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.3);
            animation: slideIn 0.3s ease-in-out;
        }
        
        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .modal-header {
            background: #003366;
            color: white;
            padding: 15px 20px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h3 {
            margin: 0;
            font-weight: bold;
        }
        
        .close {
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        
        .close:hover {
            color: #ff9900;
        }
        
        .modal-body {
            padding: 20px;
            max-height: 500px;
            overflow-y: auto;
        }
        
        .info-section {
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }
        
        .info-section h4 {
            color: #003366;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        .info-row {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 10px;
            margin-bottom: 8px;
        }
        
        .info-label {
            font-weight: bold;
            color: #555;
        }
        
        .doc-link {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            margin-right: 10px;
        }
        
        .doc-link:hover {
            background: #218838;
        }
        
        .no-docs {
            color: #999;
            font-style: italic;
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
                <a href="../logout.php">LOGOUT</a>
            </nav>
        </div>
    </div>
</header>

<div class="container">
    <?php if($reset_msg): ?>
        <div class="success"><?php echo $reset_msg; ?></div>
    <?php endif; ?>
    
    <?php
    $conn = new mysqli('127.0.0.1', 'YoMothowamodimo', 'Boondocks2020!', 'ub_admissions', 3306);
    
    $total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'student'")->fetch_assoc()['count'];
    $total_apps = $conn->query("SELECT COUNT(*) as count FROM applications")->fetch_assoc()['count'];
    $pending_apps = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status='pending'")->fetch_assoc()['count'];
    $accepted_apps = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status='accepted'")->fetch_assoc()['count'];
    $rejected_apps = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status='rejected'")->fetch_assoc()['count'];
    ?>
    
    <div class="card">
        <h2 style="text-align: center;"> ADMIN DASHBOARD</h2>
        
        <div class="stats-grid">
            <div class="stat-box" style="background:#003366;">
                <h3><?php echo $total_users; ?></h3>
                <p>TOTAL STUDENTS</p>
            </div>
            <div class="stat-box" style="background:#28a745;">
                <h3><?php echo $total_apps; ?></h3>
                <p>TOTAL APPLICATIONS</p>
            </div>
            <div class="stat-box" style="background:#ff9900;">
                <h3><?php echo $pending_apps; ?></h3>
                <p>PENDING REVIEW</p>
            </div>
            <div class="stat-box" style="background:#0066cc;">
                <h3><?php echo $accepted_apps; ?></h3>
                <p>ACCEPTED</p>
            </div>
            <div class="stat-box" style="background:#dc3545;">
                <h3><?php echo $rejected_apps; ?></h3>
                <p>REJECTED</p>
            </div>
        </div>
        
        <h3 class="section-title"> ALL REGISTERED STUDENTS</h3>
        
        <div class="students-table">
            <table>
                <thead>
                    <tr style="background:#003366; color:white;">
                        <th>ID</th>
                        <th>NAME</th>
                        <th>EMAIL</th>
                        <th>SELECTED COURSE</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $students = $conn->query("
                        SELECT u.id, u.full_name, u.email, u.password, u.selected_course, u.bgcse_points, u.phone, u.date_of_birth, u.address, u.created_at,
                            (SELECT COUNT(*) FROM applications WHERE user_id = u.id) as has_applied,
                            (SELECT status FROM applications WHERE user_id = u.id LIMIT 1) as app_status
                        FROM users u
                        WHERE u.role = 'student'
                        ORDER BY u.created_at DESC
                    ");
                    while($student = $students->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?php echo $student['id']; ?></td>
                        <td class="clickable-name" onclick="showStudentProfile(<?php echo htmlspecialchars(json_encode($student)); ?>)">
                            <strong><?php echo $student['full_name']; ?></strong>
                        </td>
                        <td style="font-size:13px;"><?php echo $student['email']; ?></td>
                        <td class="course-cell">
                            <?php if(isset($student['selected_course']) && !empty($student['selected_course'])): ?>
                                <span style="color:#003366; font-weight:bold;"><?php echo $student['selected_course']; ?></span>
                            <?php else: ?>
                                <span style="color:#999;">NOT SELECTED</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($student['has_applied'] > 0): ?>
                                <span class="applied-badge">
                                    <?php 
                                    if($student['app_status'] == 'pending') echo "UNDER REVIEW";
                                    elseif($student['app_status'] == 'accepted') echo "ACCEPTED";
                                    elseif($student['app_status'] == 'rejected') echo "REJECTED";
                                    else echo "APPLIED";
                                    ?>
                                </span>
                            <?php else: ?>
                                <span class="noapp-badge">NO APPLICATION</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Reset password for <?php echo addslashes($student['full_name']); ?>?')">
                                <input type="hidden" name="user_id" value="<?php echo $student['id']; ?>">
                                <button type="submit" name="reset_password" class="reset-btn">RESET PWD</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 25px; display: flex; gap: 15px; flex-wrap: wrap; justify-content: center;">
            <a href="applications.php" class="btn">MANAGE APPLICATIONS</a>
            <a href="rankings.php" class="btn"> VIEW RANKING</a>
        </div>
    </div>
</div>


<div id="studentModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>👨‍🎓 STUDENT PROFILE</h3>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <div class="modal-body" id="modalBody">
        </div>
    </div>
</div>

<script>
function showStudentProfile(student) {
    // GET DOCUMENTS
    fetch(`get_documents.php?user_id=${student.id}`)
        .then(response => response.json())
        .then(docs => {
            let modalContent = `
                <div class="info-section">
                    <h4>PERSONAL INFORMATION</h4>
                    <div class="info-row">
                        <div class="info-label">Full Name:</div>
                        <div>${student.full_name}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Email:</div>
                        <div>${student.email}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Phone:</div>
                        <div>${student.phone || 'Not provided'}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Date of Birth:</div>
                        <div>${student.date_of_birth || 'Not provided'}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Address:</div>
                        <div>${student.address || 'Not provided'}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Registered:</div>
                        <div>${new Date(student.created_at).toLocaleDateString()}</div>
                    </div>
                </div>
                
                <div class="info-section">
                    <h4> ACADEMIC INFORMATION</h4>
                    <div class="info-row">
                        <div class="info-label">Selected Program:</div>
                        <div>${student.selected_course || 'Not selected'}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">BGCSE Points:</div>
                        <div>${student.bgcse_points || 'Not entered'}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Application Status:</div>
                        <div>${student.has_applied > 0 ? student.app_status.toUpperCase() : 'NO APPLICATION'}</div>
                    </div>
                </div>
                
                <div class="info-section">
                    <h4>📎 UPLOADED DOCUMENTS</h4>
            `;
            
            if(docs.certificate || docs.identity) {
                if(docs.certificate) {
                    modalContent += `
                        <div class="info-row">
                            <div class="info-label">Certificate:</div>
                            <div><a href="../uploads/${docs.certificate}" target="_blank" class="doc-link">VIEW CERTIFICATE</a></div>
                        </div>
                    `;
                }
                if(docs.identity) {
                    modalContent += `
                        <div class="info-row">
                            <div class="info-label">Identity Document:</div>
                            <div><a href="../uploads/${docs.identity}" target="_blank" class="doc-link"> VIEW ID DOCUMENT</a></div>
                        </div>
                    `;
                }
            } else {
                modalContent += `<div class="no-docs">No documents uploaded yet.</div>`;
            }
            
            modalContent += `</div>`;
            
            document.getElementById('modalBody').innerHTML = modalContent;
            document.getElementById('studentModal').style.display = 'block';
        })
        .catch(error => {
            console.error('Error fetching documents:', error);
            document.getElementById('modalBody').innerHTML = '<p>Error loading documents</p>';
            document.getElementById('studentModal').style.display = 'block';
        });
}

function closeModal() {
    document.getElementById('studentModal').style.display = 'none';
}

window.onclick = function(event) {
    const modal = document.getElementById('studentModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>

</body>
</html>