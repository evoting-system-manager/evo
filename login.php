<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db.php';

/* Allow only POST */
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: login.html");
    exit();
}

/* Get form data (PHP 5 compatible) */
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if ($email == '' || $password == '') {
    die("Email and Password required");
}

/* Prepare query */
$stmt = $conn->prepare("SELECT student_id, password FROM students WHERE email = ?");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {

    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {

        /* ✅ SESSION SET */
        $_SESSION['student_id'] = $row['student_id'];

        /* ✅ REDIRECT TO DASHBOARD */
        header("Location: student_dashboard.php");
        exit();

    } else {
        echo "<h3 style='color:red;text-align:center;'>Invalid Password</h3>";
    }

} else {
    echo "<h3 style='color:red;text-align:center;'>Invalid Email</h3>";
}
?>
