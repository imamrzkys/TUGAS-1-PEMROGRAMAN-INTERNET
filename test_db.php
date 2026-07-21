<?php
require_once 'config/database.php';

echo "<h2>Database Connection Test</h2>";

try {
    $conn = getDBConnection();
    echo "✅ Database connected!<br><br>";
    
    // Check if users table exists
    $result = $conn->query("SHOW TABLES LIKE 'users'");
    if ($result->num_rows > 0) {
        echo "✅ Users table exists<br><br>";
        
        // Get all users
        $result = $conn->query("SELECT id, username, email, full_name, is_admin FROM users");
        echo "<h3>Users in database:</h3>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Full Name</th><th>Is Admin</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['username'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['full_name'] . "</td>";
            echo "<td>" . ($row['is_admin'] ? 'Admin' : 'User') . "</td>";
            echo "</tr>";
        }
        echo "</table><br>";
        
        // Test password verification for admin
        $stmt = $conn->prepare("SELECT password FROM users WHERE username = 'admin'");
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            echo "<h3>Admin Password Test:</h3>";
            echo "Password hash: " . substr($admin['password'], 0, 50) . "...<br>";
            
            // Test password_verify
            $test_password = 'admin123';
            if (password_verify($test_password, $admin['password'])) {
                echo "✅ Password 'admin123' is CORRECT<br>";
            } else {
                echo "❌ Password 'admin123' is WRONG<br>";
                echo "Hash type: " . (strpos($admin['password'], '$2y$') === 0 ? 'bcrypt' : 'unknown') . "<br>";
            }
        }
        
        // Test for imam_rizki
        $stmt = $conn->prepare("SELECT password FROM users WHERE username = 'imam_rizki'");
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            echo "<h3>imam_rizki Password Test:</h3>";
            echo "Password hash: " . substr($user['password'], 0, 50) . "...<br>";
            
            $test_password = 'imam123';
            if (password_verify($test_password, $user['password'])) {
                echo "✅ Password 'imam123' is CORRECT<br>";
            } else {
                echo "❌ Password 'imam123' is WRONG<br>";
            }
        }
        
    } else {
        echo "❌ Users table NOT found<br>";
        echo "Please import database/schema.sql first!<br>";
    }
    
    closeDBConnection($conn);
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
