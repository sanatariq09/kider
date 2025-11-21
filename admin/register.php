<?php
// admin/register.php
session_start();
require 'config/dbc.php';

// helper
function post($k){ return isset($_POST[$k]) ? trim($_POST[$k]) : ''; }

$fullname = post('fullname');
$email = post('email');
$password = post('password');
$password_confirm = post('password_confirm');

if ($fullname === '' || $email === '' || $password === '') {
    die("Missing fields. <a href='index.php'>Back</a>");
}
if ($password !== $password_confirm) {
    die("Passwords do not match. <a href='index.php'>Back</a>");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email. <a href='index.php'>Back</a>");
}

// check existing
$checkSql = "SELECT id FROM member WHERE email = ? LIMIT 1";
$checkStmt = mysqli_prepare($connection, $checkSql);
mysqli_stmt_bind_param($checkStmt, "s", $email);
mysqli_stmt_execute($checkStmt);
$checkRes = mysqli_stmt_get_result($checkStmt);

$hashed = password_hash($password, PASSWORD_BCRYPT);

if ($checkRes && mysqli_num_rows($checkRes) > 0) {
    $row = mysqli_fetch_assoc($checkRes);
    $member_id = (int)$row['id'];
    $updateSql = "UPDATE member SET fullname = ?, password = ?, status = 'ACTIVE' WHERE id = ?";
    $updStmt = mysqli_prepare($connection, $updateSql);
    mysqli_stmt_bind_param($updStmt, "ssi", $fullname, $hashed, $member_id);
    mysqli_stmt_execute($updStmt);
    mysqli_stmt_close($updStmt);
    $message = "updated";
} else {
    $insertSql = "INSERT INTO member (fullname, email, password, status) VALUES (?, ?, ?, 'ACTIVE')";
    $insStmt = mysqli_prepare($connection, $insertSql);
    mysqli_stmt_bind_param($insStmt, "sss", $fullname, $email, $hashed);
    mysqli_stmt_execute($insStmt);
    $member_id = mysqli_insert_id($connection);
    mysqli_stmt_close($insStmt);
    $message = "created";
}

// log registration
$logSql = "INSERT INTO login_history (member_id, email, status) VALUES (?, ?, 'registered')";
if ($logStmt = mysqli_prepare($connection, $logSql)) {
    mysqli_stmt_bind_param($logStmt, "is", $member_id, $email);
    mysqli_stmt_execute($logStmt);
    mysqli_stmt_close($logStmt);
}

// Prepare Gmail compose (opens for user)
$subject = rawurlencode("Account created for Kider School");
$body = rawurlencode("Hello $fullname,\n\nYour account has been $message on Kider School.\n\nEmail: $email\n\nPlease login at: http://localhost/kider/admin/index.php\n\nRegards,\nKider Admin");
$gmail_url = "https://mail.google.com/mail/?view=cm&fs=1&to=".rawurlencode($email)."&su={$subject}&body={$body}";

?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Account <?=htmlspecialchars($message)?></title></head>
<body>
  <p>User <?=htmlspecialchars($email)?> has been <?=htmlspecialchars($message)?>. Opening Gmail compose...</p>
  <script>
    var gmail = <?= json_encode($gmail_url) ?>;
    try {
      window.open(gmail, '_blank');
    } catch(e) {
      window.location.href = "mailto:<?= rawurlencode($email) ?>?subject=<?= rawurlencode('Account created for Kider School') ?>";
    }
    setTimeout(function(){
      window.location.href = 'index.php?msg=account_<?= $message ?>';
    }, 2000);
  </script>
  <noscript>
    <p><a href="<?= htmlspecialchars($gmail_url) ?>" target="_blank">Open Gmail compose</a></p>
    <p><a href="index.php">Back to login</a></p>
  </noscript>
</body>
</html>
