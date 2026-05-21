<?php include 'includes/header.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('127.0.0.1', 'YoMothowamodimo', 'Boondocks2020!', 'ub_admissions', 3306);
$user_id = $_SESSION['user_id'];

// CHECK IF USER HAS ALREADY SUBMITTED AN APPLICATION
$check = $conn->query("SELECT * FROM applications WHERE user_id = $user_id");
if($check->num_rows > 0) {
    echo "<div class='error'>You have already submitted an application. You cannot change your academic qualifications after submission.</div>";
    include 'includes/footer.php';
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $selected_course = $_POST['course'];
    $bgcse_points = floatval($_POST['bgcse_points']);
    
    
    if($bgcse_points < 28 || $bgcse_points > 48) {
        $error = " BGCSE points must be between 28 and 48.";
    } else {
        
        $stmt = $conn->prepare("INSERT INTO applications (user_id, program, bgcse_points) VALUES (?, ?, ?)");
        $stmt->bind_param("isd", $user_id, $selected_course, $bgcse_points);
        
        if($stmt->execute()) {
            
            $upload_dir = "uploads/";
            if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            
            if($_FILES['certificate']['error'] == 0) {
                $cert_file = time() . "_cert_" . basename($_FILES['certificate']['name']);
                move_uploaded_file($_FILES['certificate']['tmp_name'], $upload_dir . $cert_file);
                $conn->query("INSERT INTO documents (user_id, doc_type, file_name) VALUES ($user_id, 'certificate', '$cert_file')");
            }
            
            
            if($_FILES['identity']['error'] == 0) {
                $id_file = time() . "_id_" . basename($_FILES['identity']['name']);
                move_uploaded_file($_FILES['identity']['tmp_name'], $upload_dir . $id_file);
                $conn->query("INSERT INTO documents (user_id, doc_type, file_name) VALUES ($user_id, 'identity', '$id_file')");
            }
            
            
            $conn->query("UPDATE users SET selected_course = '$selected_course', bgcse_points = $bgcse_points WHERE id = $user_id");
            
            $success = " Application submitted successfully! Redirecting to dashboard...";
            echo "<meta http-equiv='refresh' content='2;url=dashboard.php'>";
        } else {
            $error = " Error submitting application. Please try again.";
        }
    }
}
?>
<!-- // FORM FOR APPLYING IN THE COMPUTING PROGRAMS -->
<div class="form-container">
    <div class="form-card" style="width: 500px; max-width: 95%;">
        <h2 class="text-center">Application for Admission</h2>
        <p class="text-center" style="margin-bottom: 20px; font-size: 13px; color: #666;">Faculty of Computing & Information Systems</p>
        
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <label>Select Program *</label>
            <select name="course" id="course" required>
                <option value="">-- Select a Computing Program --</option>
                <option value="BSc Computer Science">BSc Computer Science</option>
                <option value="BSc Information Technology"> BSc Information Technology</option>
                <option value="BSc Software Engineering"> BSc Software Engineering</option>
                <option value="BSc Data Science"> BSc Data Science</option>
                <option value="BSc Information Systems"> BSc Information Systems</option>
                <option value="BSc Cybersecurity"> BSc Cybersecurity</option>
                <option value="BSc Artificial Intelligence"> BSc Artificial Intelligence</option>
                <option value="BSc Multimedia Computing">BSc Multimedia Computing</option>
                <option value="BSc Networking"> BSc Networking</option>
                <option value="Diploma in Information Technology">Diploma in Information Technology</option>
            </select>
            
            <label>BGCSE Points *</label>
            <input type="number" step="0.01" name="bgcse_points" required placeholder="Enter your BGCSE total points">
            
            <label>Upload Certificates (PDF/Image) *</label>
            <input type="file" name="certificate" accept=".pdf,.jpg,.png" required>
            
            <label>Upload Identity Document (Omang/Passport) *</label>
            <input type="file" name="identity" accept=".pdf,.jpg,.png" required>
            
            <div style="background: #f5f5f5; padding: 12px; margin: 15px 0; border-radius: 5px;">
                <p style="font-size: 12px; margin: 0; color: #666;">
                    <strong>Note:</strong> After submission, you cannot change your program or BGCSE points.
                    
                </p>
            </div>
            
            <div class="form-buttons">
                <button type="submit">Submit Application</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>