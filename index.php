<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>College E-Voting System</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<!-- AOS -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
/* ===== GLOBAL ===== */
body{
  font-family:'Poppins',sans-serif;
  background:
    radial-gradient(circle at top left,#ede9fe,transparent 40%),
    radial-gradient(circle at bottom right,#ddd6fe,transparent 40%),
    linear-gradient(135deg,#f5f3ff,#ede9fe);
  color:#312e81;
}

/* ===== NAVBAR ===== */
.navbar{
  background:rgba(255,255,255,0.95);
  box-shadow:0 10px 30px rgba(124,58,237,0.15);
}

.navbar-brand{
  color:#7c3aed;
}

/* ===== HERO ===== */
.hero{
  padding:110px 20px;
  text-align:center;
}

.hero h1{
  font-size:3.2rem;
  font-weight:700;
  color:#7c3aed;
}

.hero p{
  font-size:1.1rem;
  max-width:720px;
  margin:auto;
  color:#4c1d95;
}

/* ===== BUTTONS ===== */
.btn-main{
  background:linear-gradient(135deg,#7c3aed,#a78bfa);
  color:#fff;
  border-radius:30px;
  padding:12px 34px;
  border:none;
  box-shadow:0 12px 30px rgba(124,58,237,.45);
  transition:.4s;
}

.btn-main:hover{
  transform:translateY(-3px);
  box-shadow:0 18px 40px rgba(124,58,237,.55);
}

/* ===== ADMIN BUTTON ===== */
.btn-admin{
  border:2px solid #7c3aed;
  color:#7c3aed;
  border-radius:30px;
  padding:6px 18px;
  font-size:14px;
  transition:.3s;
}

.btn-admin:hover{
  background:#7c3aed;
  color:#fff;
}

/* ===== CARDS ===== */
.card-custom{
  background:rgba(255,255,255,0.9);
  border:none;
  border-radius:26px;
  padding:35px;
  text-align:center;
  box-shadow:0 20px 45px rgba(124,58,237,.2);
  transition:.5s;
}

.card-custom:hover{
  transform:translateY(-15px) scale(1.04);
}

.card-custom h4{
  color:#6d28d9;
  font-weight:600;
}

/* ===== FOOTER ===== */
footer{
  background:linear-gradient(to right,#ede9fe,#f5f3ff);
  text-align:center;
  padding:25px;
  margin-top:80px;
  font-size:14px;
  color:#4c1d95;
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

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg px-4 py-3">
  <a class="navbar-brand fw-bold" href="#">
    🗳️ College E-Voting
  </a>
  

  <!-- ADMIN LOGIN -->
  <div class="ms-auto">
    <a href="admin_login.html" class="btn btn-admin">
  🔐 Admin Login
</a>

  </div>
</nav>

<!-- ===== HERO ===== -->
<section class="hero">
  <div data-aos="fade-up">
    <h1>College E-Voting System</h1>
    <p class="mt-3">
      A secure, transparent and easy online voting system  
      designed specially for college elections.
    </p>
    <div class="mt-4">
      <a href="register.php" class="btn btn-main me-3">Register</a>
      <a href="login.html" class="btn btn-main">Login</a>
    </div>
  </div>
</section>

<!-- ===== FEATURES ===== -->
<div class="container mt-5">
  <div class="row g-4">

    <div class="col-md-4" data-aos="zoom-in">
      <div class="card-custom">
        <h4>📝 Register</h4>
        <p class="mt-2">
          Student ID verification with secure registration process.
        </p>
        <a href="register.php" class="btn btn-main mt-3">Register Now</a>
      </div>
    </div>

    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="150">
      <div class="card-custom">
        <h4>🗳️ Vote</h4>
        <p class="mt-2">
          Cast your vote easily with one-time secure login.
        </p>
        <a href="login.html" class="btn btn-main mt-3">Vote Now</a>
      </div>
    </div>

    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
      <div class="card-custom">
        <h4>📊 Results</h4>
        <p class="mt-2">
          View election results with transparency.
        </p>
        <a href="results.php" class="btn btn-main mt-3">View Results</a>
      </div>
    </div>

  </div>
</div>

<!-- ===== FOOTER ===== -->
<footer>
  © 2026 College E-Voting System | Designed for Secure Student Elections
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init();
</script>

</body>
</html>
