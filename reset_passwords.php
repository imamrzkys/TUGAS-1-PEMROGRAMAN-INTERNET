<?php
require_once 'config/database.php';

echo "<h2>Reset Passwords</h2>";

$conn = getDBConnection();

// Reset admin password to 'admin123'
$new_password = 'admin123';
$hashed = password_hash($new_password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
$stmt->bind_param("s", $hashed);
if ($stmt->execute()) {
    echo "✅ Admin password reset to: <strong>admin123</strong><br>";
} else {
    echo "❌ Failed to reset admin password<br>";
}

// Reset imam_rizki password to 'imam123'
$new_password = 'imam123';
$hashed = password_hash($new_password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'imam_rizki'");
$stmt->bind_param("s", $hashed);
if ($stmt->execute()) {
    echo "✅ imam_rizki password reset to: <strong>imam123</strong><br>";
} else {
    echo "❌ Failed to reset imam_rizki password<br>";
}

$stmt->close();
closeDBConnection($conn);

echo "<br><br>";
echo "<h3>Try Login Again:</h3>";
echo "<ul>";
echo "<li>Admin: username <strong>admin</strong> / password <strong>admin123</strong></li>";
echo "<li>User: username <strong>imam_rizki</strong> / password <strong>imam123</strong></li>";
echo "</ul>";
echo "<br>";
echo "<a href='login.php' style='padding: 10px 20px; background: #000; color: #fff; text-decoration: none; font-weight: bold;'>Go to Login Page</a>";
?>
