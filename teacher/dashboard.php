<?php
session_start();
if(!isset($_SESSION['teacher_id'])){
    header("Location: login.php");
}
?>

<h2>Welcome <?= $_SESSION['teacher_name']; ?></h2>

<ul>
    <li><a href="attendance.php">Mark Attendance</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>
