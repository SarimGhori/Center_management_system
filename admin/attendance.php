<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
}

// Students fetch
$students = mysqli_query($conn, "SELECT * FROM students");

// Attendance Save
if(isset($_POST['save'])){
    $date = $_POST['date'];

    foreach($_POST['status'] as $student_id => $status){
        $check = mysqli_query($conn,
            "SELECT * FROM attendance 
             WHERE student_id='$student_id' AND date='$date'"
        );

        if(mysqli_num_rows($check) == 0){
            mysqli_query($conn,
                "INSERT INTO attendance (student_id,date,status)
                 VALUES ('$student_id','$date','$status')"
            );
        }
    }
    $msg = "Attendance Saved Successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Mark Attendance</title>
</head>
<body>

<h2>Mark Attendance</h2>

<form method="POST">
    <label>Select Date:</label>
    <input type="date" name="date" required><br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>Student Name</th>
            <th>Present</th>
            <th>Absent</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($students)) { ?>
        <tr>
            <td><?= $row['name']; ?></td>
            <td>
                <input type="radio"
                       name="status[<?= $row['id']; ?>]"
                       value="Present" required>
            </td>
            <td>
                <input type="radio"
                       name="status[<?= $row['id']; ?>]"
                       value="Absent">
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <button name="save">Save Attendance</button>
</form>

<?php if(isset($msg)) echo $msg; ?>

<br><br>
<a href="dashboard.php">Back</a>

</body>
</html>
