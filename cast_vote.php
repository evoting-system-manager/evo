<?php
session_start();
include 'db.php';

if(!isset($_SESSION['student_id'])){
    header("Location: login.html");
    exit();
}

if($_SERVER['REQUEST_METHOD'] != 'POST'){
    die("Invalid vote request");
}

$student_id = $_SESSION['student_id'];
$candidate_id = $_POST['candidate_id'];

/* Insert vote (WITHOUT topic_id) */
$stmt = $conn->prepare("
INSERT INTO votes (student_id, candidate_id)
VALUES (?, ?)
");

$stmt->bind_param("ii", $student_id, $candidate_id);
$stmt->execute();

echo "<script>
alert('Vote Cast Successfully!');
window.location='view_results.php';
</script>";
