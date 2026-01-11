<?php
session_start();
include '../config/db.php';

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM teachers WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($row = $result->fetch_assoc()){

        // DEBUG LINE (temporary)
        // echo $row['password']; exit;

        if(password_verify($password, $row['password'])){
            $_SESSION['teacher_id']   = $row['id'];
            $_SESSION['teacher_name'] = $row['name'];
            header("Location: dashboard.php");
            exit;
        }
    }

    $error = "Invalid Login";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Login</title>
</head>
<body>

<h2>Teacher Login</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>

<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

</body>
</html>
