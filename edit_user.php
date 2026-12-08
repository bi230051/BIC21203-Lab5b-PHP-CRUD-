 
<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['matric'])) {
    die("Matric number not provided.");
}

$matric = $_GET['matric'];

// Update user details
if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $role = $_POST['role'];

    if (!in_array($role, ['admin', 'student'])) {
        die("Invalid access level.");
    }

    $sql = "UPDATE users SET name = ?, role = ? WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $name, $role, $matric);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: display_users.php");
        exit();
    } else {
        echo "Update failed: " . mysqli_error($conn);
    }
}

// Get user details
$sql = "SELECT * FROM users WHERE matric = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $matric);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form method="POST">
    Name:
    <input type="text" name="name"
    value="<?php echo htmlspecialchars($user['name']); ?>" required>
    <br><br>

    Access Level:
    <select name="role">
        <option value="admin" <?php if ($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
        <option value="student" <?php if ($user['role'] == 'student') echo 'selected'; ?>>Student</option>
    </select>
    <br><br>

    <button type="submit" name="update">Update User</button>
</form>

</body>
</html>
 