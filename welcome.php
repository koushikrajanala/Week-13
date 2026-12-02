<?php
session_start();

// Block access if the user is not logged in
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
</head>

<body>

    <h2>
        Welcome, <?php echo htmlspecialchars($_SESSION["user"]); ?>!
    </h2>

    <p>You have logged in successfully.</p>

    <a href="logout.php">Logout</a>

</body>
</html>
