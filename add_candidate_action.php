<?php
session_start();
include 'db.php';

$name=$_POST['name'];
$topic=$_POST['topic_id'];
$stream=$_POST['stream'] ?? null;
$course=$_POST['course'] ?? null;
$class=$_POST['class'] ?? null;
$sport=$_POST['sport_name'] ?? null;

/* Duplicate check */
$check=$conn->prepare(
"SELECT candidate_id FROM candidates
 WHERE name=? AND topic_id=? 
 AND IFNULL(stream,'')=IFNULL(?,'')
 AND IFNULL(course,'')=IFNULL(?,'')
 AND IFNULL(class,'')=IFNULL(?,'')
 AND IFNULL(sport_name,'')=IFNULL(?,'')"
);

$check->bind_param("sissss",
$name,$topic,$stream,$course,$class,$sport);
$check->execute();

if($check->get_result()->num_rows>0){
 echo "<script>alert('Candidate already exists!');
 window.location='add_candidate.php';</script>";
 exit();
}

$stmt=$conn->prepare(
"INSERT INTO candidates
(name,topic_id,stream,course,class,sport_name)
VALUES (?,?,?,?,?,?)"
);
$stmt->bind_param("sissss",
$name,$topic,$stream,$course,$class,$sport);
$stmt->execute();

header("Location: admin_manage_candidates.php");
exit();
?>
