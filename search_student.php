<?php
// Implemented by: Tayar Amal
$conn = mysqli_connect("localhost", "root", "", "attendance");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['search_name'])) {
    $search = mysqli_real_escape_string($conn, trim($_POST['search_name']));

    $query = "SELECT user_id, username, email, role FROM user_account 
              WHERE username LIKE '%$search%' AND role = 'student'";
              
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        echo "<table border='1' cellpadding='8' cellspacing='0'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['user_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['username']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>" . htmlspecialchars($row['role']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No matching student records found.</p>";
    }
}

mysqli_close($conn);
?>