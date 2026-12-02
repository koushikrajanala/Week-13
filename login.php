
<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $u = $_POST["username"];
    $p = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username='$u' AND password='$p'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $_SESSION["user"] = $u;  // Store user in session

        header("Location: welcome.php");
        exit;

    } else {

        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>

<body>

    <h2>Login</h2>

    <form method="post">

        Username:
        <input type="text" name="username">
        <br><br>

        Password:
        <input type="password" name="password">
        <br><br>

        <input type="submit" value="Login">

    </form>

    <p style="color:red;">
        <?php echo $error; ?>
    </p>

</body>
</html>
