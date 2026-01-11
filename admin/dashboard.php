<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
}
?>

<h1>Welcome Admin</h1>

<ul>
    <li><a href="add_teacher.php">Add Teacher</a></li>
    <li><a href="view_teachers.php">View Teachers</a></li>
    <li><a href="add_student.php">Add Student</a></li>
    <li><a href="view_students.php">View Students</a></li>
    <li><a href="attendance.php">Mark Attendance</a></li>
    <li><a href="view_attendance.php">View Attendance</a></li>
    <li><a href="add_fees.php">Add Fees</a></li>
    <li><a href="view_fees.php">View Fees</a></li>
    <li><a href="../logout.php">Logout</a></li>
</ul>



