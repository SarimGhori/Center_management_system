<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
}

$data = mysqli_query($conn,
    "SELECT students.name, students.class, fees.amount,
            fees.date, fees.status
     FROM fees
     JOIN students ON fees.student_id = students.id
     ORDER BY fees.date DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Fees Report</title>
</head>
<body>

<h2>Fees Report</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Student</th>
    <th>Class</th>
    <th>Amount</th>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['name'] ?></td>
    <td><?= $row['class'] ?></td>
    <td><?= $row['amount'] ?></td>
    <td><?= $row['date'] ?></td>
    <td><?= $row['status'] ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="dashboard.php">Back</a>

</body>
</html>
