<?php
// Implemented by: Tayar Amal
require_once 'professor_session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Professor Page</title>
</head>
<body>
    <h2>Professor Area</h2>
    <p>Session active for: <?php echo htmlspecialchars($_SESSION['username'] ?? 'prof1'); ?></p>
</body>
</html>