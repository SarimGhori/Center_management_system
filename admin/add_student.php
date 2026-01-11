<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
}

if(isset($_POST['add'])){
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $class = $_POST['class'];

    $query = "INSERT INTO students (name,email,phone,class)
              VALUES ('$name','$email','$phone','$class')";
    mysqli_query($conn, $query);

    $msg = "Student Added Successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
</head>
<body>

<h2>Add Student</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Student Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="text" name="phone" placeholder="Phone" required><br><br>
    <input type="text" name="class" placeholder="Class" required><br><br>
    <button name="add">Add Student</button>
</form>

<?php if(isset($msg)) echo $msg; ?>

<br><br>
<a href="dashboard.php">Back</a>

</body>
</html>
