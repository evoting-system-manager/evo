<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Candidates</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body{
  font-family:'Poppins',sans-serif;
  background:
    radial-gradient(circle at top left,#ede9fe,transparent 40%),
    radial-gradient(circle at bottom right,#ddd6fe,transparent 40%),
    linear-gradient(135deg,#f5f3ff,#ede9fe);
  padding:40px;
}

.card-box{
  background:#fff;
  border-radius:26px;
  padding:30px;
  box-shadow:0 25px 50px rgba(124,58,237,0.25);
  margin-bottom:40px;
}

h3{
  color:#7c3aed;
  font-weight:700;
}

.table thead{
  background:#ede9fe;
}

.table th{
  color:#5b21b6;
  text-align:center;
}

.table td{
  text-align:center;
  vertical-align:middle;
}

.btn-delete{
  background:#ef4444;
  color:#fff;
  padding:6px 18px;
  border-radius:20px;
  text-decoration:none;
  font-size:14px;
}

.btn-delete:hover{
  background:#dc2626;
  color:#fff;
}

.btn-back{
  background:linear-gradient(135deg,#7c3aed,#a78bfa);
  color:#fff;
  padding:12px 34px;
  border-radius:30px;
  text-decoration:none;
}
</style>
</head>

<body>

<div class="container">

<!-- ================= COLLEGE ELECTION ================= -->
<div class="card-box">
<h3>🏛 College Election</h3>

<table class="table table-bordered mt-3">
<tr>
  <th>Sr No</th>
  <th>Name</th>
  <th>Action</th>
</tr>

<?php
$sr = 1;
$res = $conn->query("SELECT * FROM candidates WHERE topic_id = 1");
while($row = $res->fetch_assoc()):
?>
<tr>
  <td><?= $sr++ ?></td>
  <td><?= htmlspecialchars($row['name']) ?></td>
  <td>
    <a href="delete_candidate.php?id=<?= $row['candidate_id'] ?>"
       class="btn-delete"
       onclick="return confirm('Delete candidate?')">Delete</a>
  </td>
</tr>
<?php endwhile; ?>
</table>
</div>

<!-- ================= CR ELECTION ================= -->
<div class="card-box">
<h3>🏫 CR Election</h3>

<table class="table table-bordered mt-3">
<tr>
  <th>Sr No</th>
  <th>Name</th>
  <th>Stream</th>
  <th>Class</th>
  <th>Action</th>
</tr>

<?php
$sr = 1;
$res = $conn->query("SELECT * FROM candidates WHERE topic_id = 2");
while($row = $res->fetch_assoc()):
?>
<tr>
  <td><?= $sr++ ?></td>
  <td><?= htmlspecialchars($row['name']) ?></td>
  <td><?= htmlspecialchars($row['stream']) ?></td>
  <td><?= htmlspecialchars($row['class']) ?></td>
  <td>
    <a href="delete_candidate.php?id=<?= $row['candidate_id'] ?>"
       class="btn-delete"
       onclick="return confirm('Delete candidate?')">Delete</a>
  </td>
</tr>
<?php endwhile; ?>
</table>
</div>

<!-- ================= SPORTS CAPTAIN ================= -->
<div class="card-box">
<h3>🏏 Sports Captain</h3>

<table class="table table-bordered mt-3">
<tr>
  <th>Sr No</th>
  <th>Name</th>
  <th>Sport</th>
  <th>Action</th>
</tr>

<?php
$sr = 1;
$res = $conn->query("SELECT * FROM candidates WHERE topic_id = 3");
while($row = $res->fetch_assoc()):
?>
<tr>
  <td><?= $sr++ ?></td>
  <td><?= htmlspecialchars($row['name']) ?></td>
  <td><?= htmlspecialchars($row['sport_name']) ?></td>
  <td>
    <a href="delete_candidate.php?id=<?= $row['candidate_id'] ?>"
       class="btn-delete"
       onclick="return confirm('Delete candidate?')">Delete</a>
  </td>
</tr>
<?php endwhile; ?>
</table>
</div>

<div class="text-center">
  <a href="admin_dashboard.php" class="btn-back">← Back to Dashboard</a>
</div>

</div>

</body>
</html>
