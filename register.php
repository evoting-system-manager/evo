<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name     = $_POST['name'];

    // ✅ FIXED LINE (YAHI GALTI THI)
    $roll_no  = $_POST['roll_no'];

    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // ✅ SIWS EMAIL VALIDATION
    if (!preg_match('/^[0-9]+@siwscollege\.edu\.in$/', $email)) {
        echo "<script>alert('Invalid SIWS College Email ID');</script>";
    } else {

        // ✅ DUPLICATE CHECK
        $check = $conn->prepare(
            "SELECT student_id FROM students WHERE email = ? OR roll_no = ?"
        );

        if (!$check) {
            die("Prepare failed: " . $conn->error);
        }

        $check->bind_param("ss", $email, $roll_no);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            echo "<script>alert('Student already registered');</script>";
        } else {

            // ✅ INSERT STUDENT (SAME AS TUMHARA)
            $insert = $conn->prepare(
                "INSERT INTO students (name, roll_no, email, password, has_voted)
                 VALUES (?, ?, ?, ?, 0)"
            );

            if (!$insert) {
                die("Prepare failed: " . $conn->error);
            }

            $insert->bind_param("ssss", $name, $roll_no, $email, $password);

            if ($insert->execute()) {
                echo "<script>
                        alert('Registered successfully');
                        window.location='login.html';
                      </script>";
            } else {
                echo "<script>alert('Registration failed');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SIWS Student Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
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
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
}

.register-card{
  background: var(--card-bg);
  border-radius:22px;
  padding:35px;
  width:100%;
  max-width:520px;
  box-shadow:0 20px 40px rgba(124,58,237,0.25);
}

.register-card h2{
  color:#6d28d9;
  font-weight:700;
  text-align:center;
}

.form-control{
  border-radius:12px;
}

.btn-register{
  background:linear-gradient(135deg,#7c3aed,#a78bfa);
  color:#fff;
  border-radius:30px;
  width:100%;
  padding:10px;
  font-weight:600;
  border:none;
}

small{
  font-size:12px;
}
</style>
</head>

<body>

<div class="register-card">
  <h2>SIWS Student Registration</h2>
  <p class="text-center text-muted mb-4">
    Registration allowed only with official SIWS College Email ID
  </p>

  <form method="POST" action="register.php" onsubmit="return validateSIWSEmail()">

    <div class="mb-3">
      <label class="form-label">Full Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Roll Number</label>
      <input type="text" name="roll_no" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Class / Standard</label>
      <input type="text" name="std" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Course</label>
      <input type="text" name="course" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">SIWS College Email ID</label>
      <input type="email" id="email" name="email" class="form-control"
             placeholder="20232437053@siwscollege.edu.in" required>
      <small class="text-muted">
        Example: 20232437053@siwscollege.edu.in
      </small>
    </div>

    <div class="mb-4">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-register">
      Register
    </button>
  </form>

  <div class="text-center mt-3">
    <a href="index.php" class="text-primary text-decoration-none">
      ← Back to Home
    </a>
  </div>
</div>

<script>
function validateSIWSEmail(){
  const email = document.getElementById("email").value;
  const siwsPattern = /^[0-9]+@siwscollege\.edu\.in$/;

  if(!siwsPattern.test(email)){
    alert(
      "Invalid Email!\nOnly SIWS College email IDs allowed.\n\nExample:\n20232437053@siwscollege.edu.in"
    );
    return false;
  }
  return true;
}
</script>

</body>
</html>
