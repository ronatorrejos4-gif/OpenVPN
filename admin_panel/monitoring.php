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

// Fetch VPN sessions from the database
$sql = 'SELECT vpn_sessions.id, users.username, vpn_sessions.start_time, vpn_sessions.end_time, vpn_sessions.ip_address
        FROM vpn_sessions
        JOIN users ON vpn_sessions.user_id = users.id';
$sessions = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <title>VPN Monitoring</title>
    <link rel='stylesheet' href='style.css'>
</head>
<body>
    <div class='container'>
        <h1>VPN Monitoring</h1>
        <table>
            <thead>
                <tr>
                    <th>Session ID</th>
                    <th>Username</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sessions as $session) : ?>
                    <tr>
                        <td><?php echo $session['id']; ?></td>
                        <td><?php echo htmlspecialchars($session['username']); ?></td>
                        <td><?php echo $session['start_time']; ?></td>
                        <td><?php echo $session['end_time']; ?></td>
                        <td><?php echo htmlspecialchars($session['ip_address']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p>
            <a href='index.php'>Back to User Management</a>
        </p>
    </div>
</body>
</html>
