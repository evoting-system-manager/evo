<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Candidate</title>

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
.add-card{
  background:#fff;
  width:100%;
  max-width:420px;
  padding:35px;
  border-radius:24px;
  box-shadow:0 25px 50px rgba(124,58,237,.25);
}
.form-control,.form-select{
  border-radius:14px;
  padding:10px 14px;
}
.btn-add{
  background:linear-gradient(135deg,#7c3aed,#a78bfa);
  color:white;
  border:none;
  border-radius:30px;
  padding:10px;
  font-weight:600;
}
</style>
</head>

<body>

<div class="add-card">
<h2 class="text-center mb-4">➕ Add Candidate</h2>

<form method="POST" action="add_candidate_action.php">

<input type="text" name="name" class="form-control mb-3"
 placeholder="Candidate Name" required>

<select name="topic_id" id="topic" class="form-select mb-3"
 onchange="toggleFields()" required>
<option value="">-- Select Election --</option>
<option value="1">College Election</option>
<option value="2">CR Election</option>
<option value="3">Sports Captain</option>
</select>

<!-- STREAM (CR + SPORTS BOTH) -->
<div id="streamBox" style="display:none">
<select name="stream" id="stream" class="form-select mb-3"
 onchange="loadCourses()">
<option value="">-- Select Stream --</option>
<option value="Science">Science</option>
<option value="Commerce">Commerce</option>
<option value="Arts">Arts</option>
</select>

<select name="course" id="course" class="form-select mb-3">
<option value="">-- Select Course --</option>
</select>
</div>

<!-- CR CLASS -->
<div id="classBox" style="display:none">
<select name="class" class="form-select mb-3">
<option value="">-- Select Class --</option>
<option value="FY">FY</option>
<option value="SY">SY</option>
<option value="TY">TY</option>
</select>
</div>

<!-- SPORTS -->
<div id="sportsBox" style="display:none">
<select name="sport_name" class="form-select mb-3">
<option value="">-- Select Sport --</option>
<option>Cricket</option>
<option>Football</option>
<option>Basketball</option>
<option>Badminton</option>
<option>Kho-Kho</option>
</select>
</div>

<button class="btn btn-add w-100">Add Candidate</button>
</form>

<div class="text-center mt-3">
<a href="admin_dashboard.php" style="color:#7c3aed;">← Back</a>
</div>
</div>

<script>
function toggleFields(){
  let t=document.getElementById("topic").value;

  document.getElementById("streamBox").style.display =
    (t==2 || t==3) ? "block":"none";

  document.getElementById("classBox").style.display =
    (t==2) ? "block":"none";

  document.getElementById("sportsBox").style.display =
    (t==3) ? "block":"none";
}

function loadCourses(){
  let stream=document.getElementById("stream").value;
  let course=document.getElementById("course");
  course.innerHTML="<option value=''>-- Select Course --</option>";

  let data={
    Science:["BSc IT","BSc CS","Biotech"],
    Commerce:["BCom","BMS","BAF"],
    Arts:["BA","BJMC","Psychology"]
  };

  if(data[stream]){
    data[stream].forEach(c=>{
      let o=document.createElement("option");
      o.value=c;o.text=c;
      course.add(o);
    });
  }
}
</script>

</body>
</html>
