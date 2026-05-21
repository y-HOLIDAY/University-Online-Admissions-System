<?php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if($user_id <= 0) {
    echo json_encode(['error' => 'Invalid user ID']);
    exit();
}

$conn = new mysqli('127.0.0.1', 'YoMothowamodimo', 'Boondocks2020!', 'ub_admissions', 3306);

$result = $conn->query("SELECT doc_type, file_name FROM documents WHERE user_id = $user_id");

$documents = ['certificate' => null, 'identity' => null];

while($row = $result->fetch_assoc()) {
    if($row['doc_type'] == 'certificate') {
        $documents['certificate'] = $row['file_name'];
    } elseif($row['doc_type'] == 'identity') {
        $documents['identity'] = $row['file_name'];
    }
}

echo json_encode($documents);
$conn->close();
?>