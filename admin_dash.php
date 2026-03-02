<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: login.php");
    exit();
}
?>

<h2>Admin Dashboard</h2>
<p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
<a href="logout.php">Logout</a>

<!-- Optional: link to user dashboard if admin wants to access it -->
<a href="user_dash.php">Go to User Dashboard</a>