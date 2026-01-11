<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
}

// Students fetch
$students = mysqli_query($conn, "SELECT * FROM students");

if(isset($_POST['save'])){
    $student_id = $_POST['student_id'];
    $amount     = $_POST['amount'];
    $date       = $_POST['date'];
    $status     = $_POST['status'];

    mysqli_query($conn,
        "INSERT INTO fees (student_id,amount,date,status)
         VALUES ('$student_id','$amount','$date','$status')"
    );

    $msg = "Fees Added Successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Fees</title>
</head>
<body>

<h2>Add Fees</h2>

<form method="POST">
    <label>Student:</label>
    <select name="student_id" required>
        <option value="">Select Student</option>
        <?php while($row = mysqli_fetch_assoc($students)) { ?>
            <option value="<?= $row['id'] ?>">
                <?= $row['name'] ?> (<?= $row['class'] ?>)
            </option>
        <?php } ?>
    </select><br><br>

    <input type="number" name="amount" placeholder="Fees Amount" required><br><br>

    <input type="date" name="date" required><br><br>

    <select name="status" required>
        <option value="Paid">Paid</option>
        <option value="Pending">Pending</option>
    </select><br><br>

    <button name="save">Save Fees</button>
</form>

<?php if(isset($msg)) echo $msg; ?>

<br><br>
<a href="dashboard.php">Back</a>

</body>
</html>
