<?php
session_start();
require 'db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);


    $is_admin = 0;

    if (empty($username) || empty($password)) {
        $message = "All fields are required.";
    } else {

        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $message = "Username already taken.";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insert = mysqli_prepare($conn, 
                "INSERT INTO users (username, password, is_admin) VALUES (?, ?, ?)"
            );
            mysqli_stmt_bind_param($insert, "ssi", $username, $hashedPassword, $is_admin);
            mysqli_stmt_execute($insert);

            header("Location: login.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register</h2>

<?php if ($message): ?>
    <p style="color:red;"><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="login.php">Login</a></p>

</body>
</html>