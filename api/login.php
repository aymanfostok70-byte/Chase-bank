<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    header('Location: ../index.php?error=Please enter email and password');
    exit;
}

$users_file = __DIR__ . '/../data/users.json';
$users_data = json_decode(file_get_contents($users_file), true);

$user = null;
foreach ($users_data as $u) {
    if ($u['email'] === $email) {
        $user = $u;
        break;
    }
}

if (!$user) {
    header('Location: ../index.php?error=Invalid email or password');
    exit;
}

if ($password === 'demo123') {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['accounts'] = $user['accounts'];
    header('Location: ../dashboard.php');
    exit;
} else {
    header('Location: ../index.php?error=Invalid email or password');
    exit;
}
