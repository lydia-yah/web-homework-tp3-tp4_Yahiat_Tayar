<!-- Implemented by: Yahiat Lydia -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Attendance System</title>
</head>
<body>
    <h2>User Login</h2>
    <form action="check_login.php" method="POST">
        <div>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div style="margin-top: 10px;">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div style="margin-top: 15px;">
            <button type="submit">Login</button>
        </div>
    </form>
</body>
</html>