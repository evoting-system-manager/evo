<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.html");
    exit();
}

$student_id = $_SESSION['student_id'];

/* Fetch student details */
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

/* Check if already voted */
$vote_stmt = $conn->prepare("SELECT vote_id FROM votes WHERE student_id = ?");
$vote_stmt->bind_param("i", $student_id);
$vote_stmt->execute();
$vote_result = $vote_stmt->get_result();
$has_voted = ($vote_result->num_rows > 0);

/* Voting topic timing (SAFE) */
$voting_status = "Closed";
$now = date("Y-m-d H:i:s");

$topic_stmt = $conn->prepare("SELECT start_time, end_time FROM voting_topics WHERE topic_id = ?");
$topic_id = 1;
$topic_stmt->bind_param("i", $topic_id);
$topic_stmt->execute();
$topic_result = $topic_stmt->get_result();

if ($topic_result->num_rows > 0) {
    $topic = $topic_result->fetch_assoc();

    $start_time = $topic['start_time'] ?? null;
    $end_time   = $topic['end_time'] ?? null;

    if ($start_time && $end_time) {
        if ($now >= $start_time && $now <= $end_time) {
            $voting_status = "Open";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body{
  font-family:'Poppins',sans-serif;
  min-height:100vh;
  background:
    radial-gradient(circle at top left,#ede9fe,transparent 40%),
    radial-gradient(circle at bottom right,#ddd6fe,transparent 40%),
    linear-gradient(135deg,#f5f3ff,#ede9fe);
  display:flex;
  align-items:center;
  justify-content:center;
}

.dashboard-card{
  background:#ffffff;
  width:100%;
  max-width:700px;
  padding:40px;
  border-radius:30px;
  box-shadow:0 25px 60px rgba(124,58,237,0.25);
}

.title{
  color:#7c3aed;
  font-weight:700;
}

.status-box{
  background:#f3e8ff;
  padding:15px;
  border-radius:15px;
  margin-bottom:20px;
  font-weight:600;
  color:#6b21a8;
}

.btn-main{
  background:linear-gradient(135deg,#7c3aed,#a78bfa);
  border:none;
  border-radius:30px;
  padding:12px;
  color:white;
  font-weight:600;
}

.btn-danger{
  border-radius:30px;
}
</style>
</head>

<body>

<div class="dashboard-card">

<h3 class="text-center mb-4 title">
👋 Welcome, <?= htmlspecialchars($student['name']) ?>
</h3>

<!-- Voting Status -->
<div class="status-box">
Voting Status:
<strong><?= $voting_status ?></strong>
<br>
Your Vote:
<strong><?= $has_voted ? "Already Casted" : "Not Casted Yet" ?></strong>
</div>

<!-- Profile Info -->
<div class="mb-4">
<h5 style="color:#6d28d9;">👤 Profile Info</h5>
<p><strong>Email:</strong> <?= htmlspecialchars($student['email']) ?></p>
<p><strong>Roll No:</strong> <?= htmlspecialchars($student['roll_no']) ?></p>
</div>

<!-- Buttons -->
<div class="d-grid gap-3">

<?php if (!$has_voted && $voting_status === "Open") { ?>
<a href="vote.php" class="btn btn-main">
🗳 Cast Your Vote
</a>
<?php } ?>

<a href="results.php" class="btn btn-main">
📊 View Results
</a>

<a href="logout.php" class="btn btn-danger">
🚪 Logout
</a>

</div>

</div>

</body>
</html>
