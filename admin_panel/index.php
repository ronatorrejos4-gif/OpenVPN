<?php
// Start session
session_start();

// Check if the user is logged in, otherwise redirect to login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: login.php');
    exit;
}

// Include the database connection file
require_once 'db_config.php';

// Fetch users from the database
$sql = 'SELECT id, username, login_code, device_id FROM users';
$users = $pdo->query($sql);

?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <title>Admin Panel</title>
    <link rel='stylesheet' href='style.css'>
</head>
<body>
    <div class='container'>
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <h2>User Management</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Login Code</th>
                    <th>Device ID</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user) : ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['login_code']); ?></td>
                        <td><?php echo htmlspecialchars($user['device_id']); ?></td>
                        <td>
                            <a href='edit_user.php?id=<?php echo $user['id']; ?>'>Edit</a>
                            <a href='delete_user.php?id=<?php echo $user['id']; ?>'>Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p>
            <a href='add_user.php'>Add New User</a>
            <a href='monitoring.php'>VPN Monitoring</a>
            <a href='logout.php'>Logout</a>
        </p>
    </div>
</body>
</html>
