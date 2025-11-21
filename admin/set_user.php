<?php
require 'config/dbc.php';

$email = 'sana@gmail.com';
$password_plain = 'sana12345';
$fullname = 'Sana Tariq';
$status = 'ACTIVE';

$hashed = password_hash($password_plain, PASSWORD_BCRYPT);

$check = mysqli_query($connection, "SELECT id FROM member WHERE email='".mysqli_real_escape_string($connection,$email)."'");
if (mysqli_num_rows($check) > 0) {
    $update = "UPDATE member SET fullname=?, password=?, status=? WHERE email=?";
    $stmt = mysqli_prepare($connection, $update);
    mysqli_stmt_bind_param($stmt, "ssss", $fullname, $hashed, $status, $email);
    mysqli_stmt_execute($stmt);
    echo "Existing user updated: $email";
} else {
    $insert = "INSERT INTO member (fullname, email, password, status) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($connection, $insert);
    mysqli_stmt_bind_param($stmt, "ssss", $fullname, $email, $hashed, $status);
    mysqli_stmt_execute($stmt);
    echo "New user created: $email";
}
mysqli_stmt_close($stmt);
?>
