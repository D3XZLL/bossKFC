<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



$dbFile = __DIR__ . '/data/kfc.sqlite';
$db = new PDO('sqlite:' . $dbFile);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Create users table if it doesn't exist
$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY,
    username TEXT UNIQUE,
    email TEXT UNIQUE,
    password TEXT,
    role TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Create default admin user if not exists
$adminCheck = $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'manager'")->fetch();
if ($adminCheck['count'] == 0) {
    $stmt = $db->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['admin', 'admin@bosskfc.ee', password_hash('admin123', PASSWORD_DEFAULT), 'manager']);
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUser() {
    if (!isLoggedIn()) {
        return null;
    }
    $dbFile = __DIR__ . '/data/kfc.sqlite';
    $db = new PDO('sqlite:' . $dbFile);
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function logout() {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
