<?php
// Implemented by: Yahiat Lydia 
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
} elseif ($_SESSION['role'] !== 'prof') {
    echo "<p style='color:red;'>Access Denied: Professor permissions required.</p>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Professor Session Management</title>
</head>
<body>
    <h1>Welcome, Professor <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
    <p>You have access to the attendance session management page.</p>
    <a href="logout.php">Logout</a>
</body>
</html>