<?php
$host = "localhost";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS task_manager";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully or already exists<br>";
} else {
    echo "Error creating database: " . $conn->error;
}

$conn->select_db("task_manager");

$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_token_expiry DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Users table created successfully or already exists<br>";
} else {
    echo "Error creating users table: " . $conn->error;
}

$sql = "CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    priority VARCHAR(50),
    status VARCHAR(50) DEFAULT 'pending',
    due_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === TRUE) {
    echo "Tasks table created successfully or already exists<br>";
} else {
    echo "Error creating tasks table: " . $conn->error;
}

$conn->query("ALTER TABLE users ADD COLUMN reset_token VARCHAR(255) DEFAULT NULL");
$conn->query("ALTER TABLE users ADD COLUMN reset_token_expiry DATETIME DEFAULT NULL");
echo "Password reset columns added (or already exist)<br>";

$test_email = 'test@example.com';
$test_password = password_hash('password123', PASSWORD_DEFAULT);
$test_name = 'Test User';

$columns_result = $conn->query("DESCRIBE users");
$columns = [];
while ($row = $columns_result->fetch_assoc()) {
    $columns[] = $row['Field'];
}

if (in_array('name', $columns)) {
    $stmt = $conn->prepare("INSERT INTO users (email, password, name) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE id=id");
    $stmt->bind_param("sss", $test_email, $test_password, $test_name);
} elseif (in_array('username', $columns)) {
    $stmt = $conn->prepare("INSERT INTO users (email, password, username) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE id=id");
    $stmt->bind_param("sss", $test_email, $test_password, $test_name);
} else {
    $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?) ON DUPLICATE KEY UPDATE id=id");
    $stmt->bind_param("ss", $test_email, $test_password);
}

if ($stmt->execute()) {
    echo "Test user created successfully or already exists<br>";
} else {
    if ($conn->errno != 1062) {
        echo "Error inserting test user: " . $conn->error;
    }
}
$conn->close();

echo "<br><a href='login.php'>Go to Login</a>";
?>
