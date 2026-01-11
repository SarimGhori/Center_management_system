<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Attendance</title>
</head>
<body>

<h2>View Attendance</h2>

<form method="GET">
    <input type="date" name="date" required>
    <button type="submit">View</button>
</form>

<br>

<?php
if(isset($_GET['date'])){
    $date = $_GET['date'];

    $query = mysqli_query($conn,
        "SELECT students.name, attendance.status
         FROM attendance
         JOIN students ON attendance.student_id = students.id
         WHERE attendance.date = '$date'"
    );

    echo "<h3>Date: $date</h3>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Student</th><th>Status</th></tr>";

    while($row = mysqli_fetch_assoc($query)){
        echo "<tr>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['status']."</td>";
        echo "</tr>";
    }

    echo "</table>";
}
?>

<br>
<a href="dashboard.php">Back</a>

</body>
</html>
