<?php
// fix_and_debug.php  — RUN LOCALLY then DELETE
// Purpose: auto-create test user, ensure schema pieces, and print debug info to find why login failing.

ini_set('display_errors',1);
error_reporting(E_ALL);

require 'config/dbc.php';

// === config values to change if you want ===
$test_email = 'sana@gmail.com';
$test_password_plain = 'sana12345';
$test_fullname = 'Sana Tariq';

// === helper ===
function out($s){ echo $s . "<br>\n"; }
function pre($s){ echo "<pre>$s</pre>"; }

// 1) DB connection check
out("<h3>1) DB connection</h3>");
if (!isset($connection) || !($connection instanceof mysqli)) {
    out("<span style='color:red;font-weight:bold'>ERROR: \$connection not set or not mysqli. Check config/dbc.php</span>");
    exit;
}
if ($connection->connect_errno) {
    out("<span style='color:red'>Connection error: " . htmlspecialchars($connection->connect_error) . "</span>");
    exit;
}
out("<span style='color:green'>DB connection OK</span>");

// 2) Ensure member table columns exist (fullname, status)
out("<h3>2) Ensure member table has columns</h3>");
$cols_res = mysqli_query($connection, "DESCRIBE member");
if (!$cols_res) {
    out("<span style='color:red'>DESCRIBE member failed: " . mysqli_error($connection) . "</span>");
    out("If member table missing, create it or run the SQL to create columns.");
    exit;
}
$cols = [];
while ($c = mysqli_fetch_assoc($cols_res)) $cols[] = $c['Field'];
pre("Columns found: " . implode(', ', $cols));
if (!in_array('fullname', $cols)) {
    out("Adding column <strong>fullname</strong>...");
    $r = mysqli_query($connection, "ALTER TABLE member ADD COLUMN fullname VARCHAR(100) NULL");
    out($r ? "OK" : "Failed: " . mysqli_error($connection));
}
if (!in_array('status', $cols)) {
    out("Adding column <strong>status</strong>...");
    $r = mysqli_query($connection, "ALTER TABLE member ADD COLUMN status VARCHAR(20) DEFAULT 'ACTIVE'");
    out($r ? "OK" : "Failed: " . mysqli_error($connection));
}

// 3) Ensure login_history.id is AUTO_INCREMENT PRIMARY KEY
out("<h3>3) Ensure login_history.id is AUTO_INCREMENT</h3>");
$r = mysqli_query($connection, "DESCRIBE login_history");
if (!$r) {
    out("<span style='color:orange'>login_history table not found or DESCRIBE failed: " . mysqli_error($connection) . "</span>");
    out("You can create it with:\nCREATE TABLE login_history (id INT AUTO_INCREMENT PRIMARY KEY, member_id INT NOT NULL, email VARCHAR(100), login_time DATETIME DEFAULT CURRENT_TIMESTAMP, status VARCHAR(20) DEFAULT 'success');");
} else {
    $has_ai = false;
    while ($row = mysqli_fetch_assoc($r)) {
        if ($row['Field'] === 'id' && strpos($row['Extra'],'auto_increment') !== false) $has_ai = true;
    }
    if ($has_ai) out("<span style='color:green'>login_history.id is AUTO_INCREMENT</span>");
    else {
        out("Making login_history.id AUTO_INCREMENT PRIMARY KEY...");
        $q = "ALTER TABLE login_history MODIFY id INT AUTO_INCREMENT PRIMARY KEY";
        $res = @mysqli_query($connection, $q);
        out($res ? "OK" : "Failed: " . mysqli_error($connection));
    }
}

// 4) Insert or update test user (hashed password)
out("<h3>4) Create/Update test user: " . htmlspecialchars($test_email) . "</h3>");
$hashed = password_hash($test_password_plain, PASSWORD_BCRYPT);
$check = mysqli_query($connection, "SELECT id FROM member WHERE email='".mysqli_real_escape_string($connection,$test_email)."' LIMIT 1");
if ($check && mysqli_num_rows($check) > 0) {
    $row = mysqli_fetch_assoc($check);
    $member_id = (int)$row['id'];
    out("User exists (id={$member_id}), updating fullname/password/status...");
    $stmt = mysqli_prepare($connection, "UPDATE member SET fullname=?, password=?, status='ACTIVE' WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssi", $test_fullname, $hashed, $member_id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    out($ok ? "Update OK" : "Update failed: " . mysqli_error($connection));
} else {
    out("User not found, creating new user...");
    $stmt = mysqli_prepare($connection, "INSERT INTO member (fullname, email, password, status) VALUES (?, ?, ?, 'ACTIVE')");
    mysqli_stmt_bind_param($stmt, "sss", $test_fullname, $test_email, $hashed);
    $ok = mysqli_stmt_execute($stmt);
    $member_id = mysqli_insert_id($connection);
    mysqli_stmt_close($stmt);
    out($ok ? "Insert OK (id={$member_id})" : "Insert failed: " . mysqli_error($connection));
}

// 5) Show member row now
out("<h3>5) Current member row</h3>");
$res = mysqli_query($connection, "SELECT id, fullname, email, password, status FROM member WHERE email='".mysqli_real_escape_string($connection,$test_email)."' LIMIT 1");
if (!$res || mysqli_num_rows($res) === 0) {
    out("<span style='color:red'>Could not fetch member after create/update: " . mysqli_error($connection) . "</span>");
    exit;
}
$r = mysqli_fetch_assoc($res);
pre(print_r($r, true));

// 6) Test password verify for '{$test_password_plain}'
out("<h3>6) Test password verification</h3>");
$stored = $r['password'] ?? '';
$pw_ok = false;
$method = '';
if (password_verify($test_password_plain, $stored)) {
    $pw_ok = true;
    $method = 'password_verify (hashed)';
} elseif ($test_password_plain === $stored) {
    $pw_ok = true;
    $method = 'plain-text match';
}
out("Password test for '{$test_password_plain}': " . ($pw_ok ? "<span style='color:green'>MATCH</span>" : "<span style='color:red'>NO MATCH</span>") . "  (method: {$method})");

// 7) Show recent login_history
out("<h3>7) Recent login_history (last 10)</h3>");
$res2 = @mysqli_query($connection, "SELECT id, member_id, email, status, login_time FROM login_history ORDER BY id DESC LIMIT 10");
if ($res2) {
    echo "<table border='1' cellpadding='6'><tr><th>id</th><th>member_id</th><th>email</th><th>status</th><th>login_time</th></tr>";
    while ($rr = mysqli_fetch_assoc($res2)) {
        echo "<tr><td>{$rr['id']}</td><td>{$rr['member_id']}</td><td>{$rr['email']}</td><td>{$rr['status']}</td><td>{$rr['login_time']}</td></tr>";
    }
    echo "</table>";
} else {
    out("<span style='color:orange'>Could not read login_history: " . mysqli_error($connection) . "</span>");
}

// 8) Sanity checks for login flow files & form
out("<h3>8) Quick sanity checks</h3>");
$files = ['act_index.php','index.php'];
foreach ($files as $f) {
    $p = __DIR__ . '/' . $f;
    if (file_exists($p)) out("$f exists: <strong>YES</strong>");
    else out("$f exists: <span style='color:red'>NO</span> — expected at admin/$f");
}

out("<p>Now please test login on your login page: <a href='index.php'>Open login page</a></p>");

// 9) Extra hints based on results
out("<h3>9) Next steps / Hints</h3>");
if (!$pw_ok) {
    out("<strong>Reason likely:</strong> password in DB did not match the password you're typing. I just set the password for {$test_email} to <code>{$test_password_plain}</code> (hashed). Try logging in with that exact password.");
} else {
    out("<strong>Good:</strong> password matches. If login still fails, check following:");
    out(" - Ensure your login form uses <code>method='POST'</code> and inputs named <code>email</code> and <code>password</code>.");
    out(" - Ensure the form's <code>action</code> points to <code>act_index.php</code> in the same folder (admin/act_index.php).");
    out(" - Ensure $_SESSION works (session_start present in act_index.php).");
    out(" - Keep \$DEBUG = true in act_index.php temporarily to see debug messages.");
}

out("<hr><p style='color:blue'>When done, DELETE this file admin/fix_and_debug.php for security.</p>");
?>
