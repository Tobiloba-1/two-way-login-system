<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<h2>User Dashboard</h2>
<p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
<a href="logout.php">Logout</a>

<?php if ($_SESSION['is_admin'] == 1): ?>
    <a href="admin_dash.php">Go to Admin Dashboard</a>
<?php endif; ?>