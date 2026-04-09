<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'db.php';

if(!isset($_SESSION['student_id'])){
    header("Location: login.html");
    exit();
}

$student_id = $_SESSION['student_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $college = $_POST['college_vote'] ?? '';
    $cr = $_POST['cr_vote'] ?? '';
    $sports = $_POST['sports_vote'] ?? '';

    if(empty($college) || empty($cr) || empty($sports)){
        echo "<script>alert('Please select all options'); window.history.back();</script>";
        exit();
    }

    // Check already voted
    $check = $conn->prepare("SELECT * FROM votes WHERE student_id=? AND topic_id IN (1,2,3)");
    $check->bind_param("i",$student_id);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        echo "<script>alert('You already voted'); window.location='student_dashboard.php';</script>";
        exit();
    }

    // Insert votes
    $stmt1 = $conn->prepare("INSERT INTO votes (student_id,candidate_id,topic_id) VALUES (?,?,?)");
    $t1 = 1;
    $stmt1->bind_param("iii",$student_id,$college,$t1);
    $stmt1->execute();

    $stmt2 = $conn->prepare("INSERT INTO votes (student_id,candidate_id,topic_id) VALUES (?,?,?)");
    $t2 = 2;
    $stmt2->bind_param("iii",$student_id,$cr,$t2);
    $stmt2->execute();

    $stmt3 = $conn->prepare("INSERT INTO votes (student_id,candidate_id,topic_id) VALUES (?,?,?)");
    $t3 = 3;
    $stmt3->bind_param("iii",$student_id,$sports,$t3);
    $stmt3->execute();

    echo "<script>alert('Vote Casted Successfully'); window.location='student_dashboard.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Vote</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
margin:0;
min-height:100vh;
font-family:'Poppins',sans-serif;

background:
radial-gradient(circle at 20% 20%, #c4b5fd 0%, transparent 40%),
radial-gradient(circle at 80% 30%, #a78bfa 0%, transparent 40%),
radial-gradient(circle at 50% 80%, #ddd6fe 0%, transparent 40%),
linear-gradient(135deg,#f5f3ff,#ede9fe);

background-attachment: fixed;
}

.card{
max-width:750px;
margin:60px auto;
padding:40px;
border-radius:25px;

background:rgba(255,255,255,0.85);
backdrop-filter: blur(10px);

box-shadow:
0 25px 50px rgba(124,58,237,0.25),
0 5px 20px rgba(124,58,237,0.1);
}

h3{
color:#7c3aed;
font-weight:700;
}

.section{
margin-top:25px;
padding:20px;
border-radius:15px;

background:linear-gradient(
135deg,
rgba(167,139,250,0.15),
rgba(196,181,253,0.25)
);

box-shadow:0 8px 15px rgba(124,58,237,0.15);
}

.section h5{
color:#6d28d9;
font-weight:600;
}

.form-check{
margin:8px 0;
padding:8px 12px;
border-radius:10px;
transition:0.3s;
}

.form-check:hover{
background:rgba(124,58,237,0.1);
transform:translateX(5px);
}

.btn-main{
background:linear-gradient(135deg,#7c3aed,#a78bfa);
border:none;
color:white;
border-radius:30px;
padding:12px;
font-weight:600;
transition:0.3s;
}

.btn-main:hover{
transform:translateY(-2px);
box-shadow:0 10px 20px rgba(124,58,237,0.3);
}
</style>
</head>

<body>

<div class="card shadow">
<h3 class="text-center mb-4">🗳 Cast Your Vote</h3>

<form method="POST">

<!-- College -->
<div class="section">
<h5>🏫 College Election</h5>
<?php
$res = $conn->query("SELECT * FROM candidates WHERE topic_id=1");
while($c=$res->fetch_assoc()){
echo "<div class='form-check'>
<input class='form-check-input' type='radio' name='college_vote' value='{$c['candidate_id']}' required>
<label>{$c['name']}</label>
</div>";
}
?>
</div>

<!-- CR -->
<div class="section">
<h5>🎓 CR Election</h5>
<?php
$res = $conn->query("SELECT * FROM candidates WHERE topic_id=2");
while($c=$res->fetch_assoc()){
echo "<div class='form-check'>
<input class='form-check-input' type='radio' name='cr_vote' value='{$c['candidate_id']}' required>
<label>{$c['name']}</label>
</div>";
}
?>
</div>

<!-- Sports -->
<div class="section">
<h5>🏏 Sports Captain</h5>
<?php
$res = $conn->query("SELECT * FROM candidates WHERE topic_id=3");
while($c=$res->fetch_assoc()){
echo "<div class='form-check'>
<input class='form-check-input' type='radio' name='sports_vote' value='{$c['candidate_id']}' required>
<label>{$c['name']}</label>
</div>";
}
?>
</div>

<button class="btn btn-main mt-4 w-100">Submit Vote</button>

</form>
</div>

</body>
</html>