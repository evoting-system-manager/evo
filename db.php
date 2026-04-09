<?php
$conn = new mysqli("localhost", "root", "", "college_e_voting", 3307);

if ($conn->connect_error) {
    die("Database Connection Failed");
}
?>
