<?php
// Implemented by: TAYAR Amal
$conn = mysqli_connect("localhost", "root", "", "attendance");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    $query = "SELECT user_id, username, password, role FROM user_account WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            session_start();
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'student') {
                header("Location: student.php");
                exit();
            } elseif ($user['role'] === 'prof') {
                header("Location: professor.php");
                exit();
            } elseif ($user['role'] === 'admin') {
                header("Location: admin.php");
                exit();
            }
        } else {
            echo "<p style='color:red;'>Invalid username or password.</p>";
        }
    } else {
        echo "<p style='color:red;'>Invalid username or password.</p>";
    }
} else {
    echo "<p style='color:red;'>Please complete all fields.</p>";
}

mysqli_close($conn);
?>