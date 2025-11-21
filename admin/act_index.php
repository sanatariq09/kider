<?php
session_start();
require 'config/dbc.php'; // This defines $conn

// Ensure request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validate inputs
if ($email === '' || $password === '') {
    header("Location: index.php?error=empty");
    exit();
}

// Prepare SQL statement
$sql = "SELECT id, fullname, email, password, status FROM member WHERE email = ? LIMIT 1";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// If user not found
if ($result->num_rows === 0) {
    header("Location: index.php?error=invalid");
    exit();
}

$row = $result->fetch_assoc();

// Check account status
if (strtoupper(trim($row['status'])) !== 'ACTIVE') {
    header("Location: index.php?error=inactive");
    exit();
}

// Password check (hashed or plain)
if (!password_verify($password, $row['password']) && $password !== $row['password']) {
    header("Location: index.php?error=invalid");
    exit();
}

// If login successful
$_SESSION['isValid'] = true;
$_SESSION['fullname'] = $row['fullname'] ?: $row['email'];
$_SESSION['email'] = $row['email'];
$_SESSION['member_id'] = $row['id'];

// Redirect to admin page (no output before header)
header("Location: sliders.php");
exit();
?>
