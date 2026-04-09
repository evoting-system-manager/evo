<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

/* Fetch results */
$sql = "
SELECT c.name AS candidate_name,
       t.topic_name,
       COUNT(v.vote_id) AS total_votes
FROM candidates c
JOIN voting_topics t ON c.topic_id = t.topic_id
LEFT JOIN votes v ON c.candidate_id = v.candidate_id
GROUP BY c.candidate_id
ORDER BY t.topic_name
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Results</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
  background:linear-gradient(135deg,#ede9fe,#f5f3ff);
  font-family:Poppins,sans-serif;
}
.card{
  max-width:900px;
  margin:40px auto;
  border-radius:20px;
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

<div class="card shadow p-4">
<h3 class="text-center text-primary mb-4">📊 Election Results</h3>

<table class="table table-bordered text-center">
<thead class="table-primary">
<tr>
  <th>Topic</th>
  <th>Candidate</th>
  <th>Votes</th>
</tr>
</thead>
<tbody>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
  <td><?= htmlspecialchars($row['topic_name']) ?></td>
  <td><?= htmlspecialchars($row['candidate_name']) ?></td>
  <td><?= $row['total_votes'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<a href="admin_dashboard.php" class="btn btn-secondary w-100 mt-3">
  ← Back to Dashboard
</a>
</div>

</body>
</html>
