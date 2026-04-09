<?php
session_start();

/* Admin login check */
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | College E-Voting</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* ===== GLOBAL ===== */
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

/* ===== DASHBOARD CARD ===== */
.dashboard-card{
  background:#ffffff;
  width:100%;
  max-width:460px;
  padding:40px;
  border-radius:28px;
  text-align:center;
  box-shadow:0 30px 60px rgba(124,58,237,0.3);
}

/* Heading */
.dashboard-card h2{
  color:#7c3aed;
  font-weight:700;
}

.dashboard-card p{
  color:#5b21b6;
  font-size:15px;
}

/* Buttons */
.btn-dashboard{
  width:100%;
  padding:12px;
  border-radius:30px;
  font-weight:600;
  border:none;
  transition:0.3s;
}

.btn-add{
  background:linear-gradient(135deg,#7c3aed,#a78bfa);
  color:#fff;
  box-shadow:0 12px 25px rgba(124,58,237,0.45);
}

.btn-add:hover{
  transform:translateY(-2px);
  box-shadow:0 18px 35px rgba(124,58,237,0.6);
}

.btn-view{
  background:#ede9fe;
  color:#6d28d9;
  border:2px solid #c4b5fd;
}

.btn-view:hover{
  background:#ddd6fe;
}

.btn-logout{
  background:#ef4444;
  color:#fff;
}

.btn-logout:hover{
  background:#dc2626;
}

/* Footer text */
.footer-text{
  margin-top:18px;
  font-size:13px;
  color:#6b21a8;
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

<div class="dashboard-card">
  <h2>🎉 Welcome Admin</h2>
  <p class="mt-2">You are successfully logged in</p>

  <div class="mt-4">
    <a href="add_candidate.php" class="btn btn-dashboard btn-add mb-3">
      ➕ Add Candidates
    </a>

    <a href="results.php" class="btn btn-dashboard btn-view mb-3">
      📊 View Results
    </a>

    <a href="admin_logout.php" class="btn btn-dashboard btn-logout">
      🚪 Logout
    </a>
  </div>

  <div class="footer-text">
    College E-Voting System • Admin Panel
  </div>
</div>

</body>
</html>
