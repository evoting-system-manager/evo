<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

$result = $conn->query(
  "SELECT c.candidate_name, v.topic_name
   FROM candidates c
   JOIN voting_topics v ON c.topic_id = v.topic_id"
);
?>
<!DOCTYPE html>
<html>
<head>
<title>View Candidates</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{
  font-family:'Poppins',sans-serif;
  background:linear-gradient(135deg,#ede9fe,#faf5ff);
}
.table-card{
  max-width:700px;
  margin:80px auto;
  background:#fff;
  padding:30px;
  border-radius:24px;
  box-shadow:0 20px 40px rgba(124,58,237,.25);
}
h3{
  color:#7c3aed;
}
:root{
  --bg-main: radial-gradient(circle at top left,#ede9fe,transparent 40%),
              radial-gradient(circle at bottom right,#ddd6fe,transparent 40%),
              linear-gradient(135deg,#f5f3ff,#ede9fe);

  --card-bg: rgba(255,255,255,0.95);
  --text-main: #312e81;
  --primary: #7c3aed;
}

body{
  font-family:'Poppins',sans-serif;
  background: var(--bg-main);
  color: var(--text-main);
  transition: 0.4s;
}

/* Card */
.main-card{
  background: var(--card-bg);
  border-radius: 25px;
  padding: 35px;
  box-shadow: 0 20px 40px rgba(124,58,237,0.25);
  transition:0.4s;
}

/* Button */
.btn-main{
  background: linear-gradient(135deg,#7c3aed,#a78bfa);
  color: white;
  border-radius: 30px;
  border: none;
}

/* DARK MODE */
body.dark{
  --bg-main: linear-gradient(135deg,#0f172a,#1e293b);
  --card-bg: #1e293b;
  --text-main: #f1f5f9;
  --primary: #a78bfa;
}
</style>
</head>

<body>

<div class="table-card">
  <h3 class="text-center mb-4">📋 Candidate List</h3>

  <table class="table table-bordered text-center">
    <tr class="table-primary">
      <th>Candidate Name</th>
      <th>Election</th>
    </tr>

    <?php while($row = $result->fetch_assoc()){ ?>
    <tr>
      <td><?= $row['candidate_name'] ?></td>
      <td><?= $row['topic_name'] ?></td>
    </tr>
    <?php } ?>
  </table>

  <div class="text-center mt-3">
    <a href="admin_dashboard.php">← Back to Dashboard</a>
  </div>
</div>

</body>
</html>
