<?php
session_start();
include 'db.php';

/* Admin login check */
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

/* ID check */
if (!isset($_GET['id'])) {
    die("Candidate ID missing");
}

$id = intval($_GET['id']);

/* DELETE QUERY */
$stmt = $conn->prepare("DELETE FROM candidates WHERE candidate_id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: admin_manage_candidates.php");
    exit();
} else {
    echo "Delete failed";
}
?>
