<?php
include 'partials/header.php';
include 'partials/sidebar.php';
include '../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: Contact.php');
    exit;
}

$error = '';
// Fetch existing message data
$sql = "SELECT * FROM contact_message WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$message = $result->fetch_assoc();

if (!$message) {
    // Invalid ID
    header('Location: Contact.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name'] ?? '');
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $subject = $conn->real_escape_string($_POST['subject'] ?? '');
    $msg = $conn->real_escape_string($_POST['message'] ?? '');

    if (!$name || !$email || !$msg) {
        $error = "Name, Email and Message fields are required.";
    } else {
        $update_sql = "UPDATE contact_message SET name=?, email=?, subject=?, message=? WHERE id=?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param('ssssi', $name, $email, $subject, $msg, $id);
        if ($stmt->execute()) {
            header('Location: Contact.php');
            exit;
        } else {
            $error = "Update failed: " . $conn->error;
        }
    }
}
?>

<div class="page-content">
  <div class="content">
    <div class="page-title">
      <h2>Edit Contact Message</h2>
    </div>

    <div class="col-md-12">
      <div class="grid simple">
        <div class="grid-body no-border">

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

            <form method="POST" action="update_message.php">
             <input type="hidden" name="id" value="<?= htmlspecialchars($message['id']); ?>">
  <!-- other inputs -->

            <div class="mb-3">
              <label>Name</label>
              <input type="text" name="name" required class="form-control" value="<?= htmlspecialchars($message['name'] ?? '') ?>" />
            </div>
            <div class="mb-3">
              <label>Email</label>
              <input type="email" name="email" required class="form-control" value="<?= htmlspecialchars($message['email'] ?? '') ?>" />
            </div>
            <div class="mb-3">
              <label>Subject</label>
              <input type="text" name="subject" class="form-control" value="<?= htmlspecialchars($message['subject'] ?? '') ?>" />
            </div>
            <div class="mb-3">
              <label>Message</label>
              <textarea name="message" required class="form-control" rows="5"><?= htmlspecialchars($message['message'] ?? '') ?></textarea>
            </div>
            <button class="btn btn-success" type="submit">Update Message</button>
            <a href="Contact.php" class="btn btn-secondary ms-2">Cancel</a>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'partials/footer.php'; ?>
