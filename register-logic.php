<?php
require_once('files/function.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Form not submitted properly.");
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$password_1 = trim($_POST['password_1'] ?? '');
$phone_number = trim($_POST['phone_number'] ?? '');
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');

if (empty($email) || empty($password) || empty($password_1)) {
    die("Please fill all required fields.");
}

if ($password !== $password_1) {
    alert('danger', 'Password Did not match');
    header('Location: login.php');
    die();
    
}

// Check if email exists
$sql = "SELECT * FROM users WHERE email = '{$email}'";
$res = $conn->query($sql);

if ($res && $res->num_rows > 0) {
    alert('danger', 'User With Same Email Already Exit');
    header('Location: login.php');
    die();
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$created = time();

// Corrected INSERT query
$sql = "INSERT INTO users (
    first_name,
    last_name,
    email,
    phone_number,
    password,
    user_type,
    created
) VALUES (
    '{$first_name}',
    '{$last_name}',
    '{$email}',
    '{$phone_number}',
    '{$hashed_password}',
    'customer',
    '{$created}'
)";

if ($conn->query($sql)) {
    alert('success', 'Account Created Successfully');
    header('Location: login.php');
    die();
} else {
    alert('danger', 'Faild To Create Account');
    header('Location: login.php');
    die();
}

?>
