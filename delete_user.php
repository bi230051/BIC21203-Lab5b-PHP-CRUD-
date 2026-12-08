 <?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['matric'])) {
    $matric = $_POST['matric'];

    // Prevent deleting your own account
    if ($matric == $_SESSION['matric']) {
        die("You cannot delete your own account.");
    }

    $sql = "DELETE FROM users WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $matric);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: display_users.php");
        exit();
    } else {
        echo "Delete failed: " . mysqli_error($conn);
    }
}
?>