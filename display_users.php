
<?php
session_start();
include 'db_connect.php';

// Require login
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT matric, name, role FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Users</title>
</head>
<body>

<h2>Registered Users</h2>
<p>Logged in as: <?php echo htmlspecialchars($_SESSION['matric']); ?></p>
<p><a href="logout.php">Logout</a></p>
<table border="1" cellpadding="10">
    <tr>
    <th>Matric Number</th>
    <th>Name</th>
    <th>Access Level</th>
    <th>Actions</th>
</tr>

    <?php while ($user = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo htmlspecialchars($user['matric']); ?></td>
        <td><?php echo htmlspecialchars($user['name']); ?></td>
        <td><?php echo htmlspecialchars($user['role']); ?></td>
    <td>
    <a href="edit_user.php?matric=<?php echo urlencode($user['matric']); ?>">Edit</a>

    <form action="delete_user.php" method="POST" style="display:inline;">
        <input type="hidden" name="matric" value="<?php echo htmlspecialchars($user['matric']); ?>">
        <button type="submit" onclick="return confirm('Are you sure you want to delete this user?');">
            Delete
        </button>
    </form>
</td>
</tr>
    <?php } ?>
       
</table>

</body>
</html>
