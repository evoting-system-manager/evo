<?php
session_start();
include 'db.php';

/* ---------- College ---------- */
$college_query = "
SELECT c.name, COUNT(v.vote_id) AS total_votes
FROM candidates c
LEFT JOIN votes v ON c.candidate_id = v.candidate_id
WHERE c.topic_id = 1
GROUP BY c.candidate_id
";
$college_result = $conn->query($college_query);

$college_labels = [];
$college_data = [];

while($row = $college_result->fetch_assoc()){
    $college_labels[] = $row['name'];
    $college_data[] = (int)$row['total_votes'];
}

/* ---------- CR ---------- */
$cr_query = "
SELECT c.name, COUNT(v.vote_id) AS total_votes
FROM candidates c
LEFT JOIN votes v ON c.candidate_id = v.candidate_id
WHERE c.topic_id = 2
GROUP BY c.candidate_id
";
$cr_result = $conn->query($cr_query);

$cr_labels = [];
$cr_data = [];

while($row = $cr_result->fetch_assoc()){
    $cr_labels[] = $row['name'];
    $cr_data[] = (int)$row['total_votes'];
}

/* ---------- Sports ---------- */
$sports_query = "
SELECT c.name, COUNT(v.vote_id) AS total_votes
FROM candidates c
LEFT JOIN votes v ON c.candidate_id = v.candidate_id
WHERE c.topic_id = 3
GROUP BY c.candidate_id
";
$sports_result = $conn->query($sports_query);

$sports_labels = [];
$sports_data = [];

while($row = $sports_result->fetch_assoc()){
    $sports_labels[] = $row['name'];
    $sports_data[] = (int)$row['total_votes'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Results</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
min-height:100vh;
font-family:'Poppins',sans-serif;

background:
radial-gradient(circle at 20% 20%, #c4b5fd 0%, transparent 40%),
radial-gradient(circle at 80% 30%, #a78bfa 0%, transparent 40%),
radial-gradient(circle at 50% 80%, #ddd6fe 0%, transparent 40%),
linear-gradient(135deg,#f5f3ff,#ede9fe);
}

.card{
max-width:1000px;
margin:60px auto;
padding:40px;
border-radius:25px;
background:rgba(255,255,255,0.85);
backdrop-filter: blur(10px);
box-shadow:0 25px 50px rgba(124,58,237,0.25);
}

.section{
margin-top:30px;
padding:20px;
border-radius:15px;
background:rgba(167,139,250,0.2);
}

h3{
color:#7c3aed;
text-align:center;
}
</style>
</head>

<body>

<div class="card">

<h3>📊 Election Results</h3>

<!-- College -->
<div class="section">
<h5>🏫 College Election</h5>
<canvas id="collegeChart" height="100"></canvas>
</div>

<!-- CR -->
<div class="section">
<h5>🎓 CR Election</h5>
<canvas id="crChart" height="100"></canvas>
</div>

<!-- Sports -->
<div class="section">
<h5>🏏 Sports Captain</h5>
<canvas id="sportsChart" height="100"></canvas>
</div>

</div>

<script>

/* College */
new Chart(document.getElementById("collegeChart"),{
type:'bar',
data:{
labels: <?php echo json_encode($college_labels); ?>,
datasets:[{
label:'Votes',
data: <?php echo json_encode($college_data); ?>,
backgroundColor:'#a78bfa'
}]
}
});

/* CR */
new Chart(document.getElementById("crChart"),{
type:'bar',
data:{
labels: <?php echo json_encode($cr_labels); ?>,
datasets:[{
label:'Votes',
data: <?php echo json_encode($cr_data); ?>,
backgroundColor:'#7c3aed'
}]
}
});

/* Sports */
new Chart(document.getElementById("sportsChart"),{
type:'bar',
data:{
labels: <?php echo json_encode($sports_labels); ?>,
datasets:[{
label:'Votes',
data: <?php echo json_encode($sports_data); ?>,
backgroundColor:'#c084fc'
}]
}
});

</script>

</body>
</html>