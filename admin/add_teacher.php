<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
}

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];

    $query = "INSERT INTO teachers (name,email,phone,subject)
              VALUES ('$name','$email','$phone','$subject')";
    mysqli_query($conn, $query);

    $msg = "Teacher Added Successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Teacher</title>
</head>
<body>

<h2>Add Teacher</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Teacher Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="text" name="phone" placeholder="Phone" required><br><br>
    <input type="text" name="subject" placeholder="Subject" required><br><br>
    <button name="add">Add Teacher</button>
</form>

<?php if(isset($msg)) echo $msg; ?>

<br><br>
<a href="dashboard.php">Back</a>

</body>
</html>
