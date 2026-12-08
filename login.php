
<?php
session_start();
include 'db_connect.php';

$message = "";

if (isset($_POST['login'])) {

    $matric = trim($_POST['matric']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $matric);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $user['password'])) {

                $_SESSION['matric'] = $user['matric'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                header("Location: display_users.php");
                exit();

            } else {
                $message = "Incorrect password!";
            }

        } else {
            $message = "User not found!";
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "Database query failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
</head>
<body>

<h2>User Login</h2>

<form method="POST">

    Matric Number:
    <input type="text" name="matric" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    <button type="submit" name="login">Login</button>

</form>

<p><?php echo $message; ?></p>
<p>Don't have an account? <a href="register.php">Register here</a></p>
</body>
</html>

 
