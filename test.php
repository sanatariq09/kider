<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'admin/config/dbc.php';

if (!$conn) {
    die('DB not connected');
}

$result = $conn->query("SELECT * FROM sliders ORDER BY id DESC LIMIT 1");
if (!$result) {
    die('Query failed: ' . $conn->error);
}

$row = $result->fetch_assoc();
echo "<pre>";
print_r($row);
echo "</pre>";
?>
