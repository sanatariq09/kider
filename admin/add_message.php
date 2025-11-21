<?php
include '../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contact_message (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
    if ($conn->query($sql) === TRUE) {
        header("Location: Contact.php"); // Redirect after successful insert
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}

include 'partials/header.php';
include 'partials/sidebar.php';
?>

<div class="page-content">
  <div class="content">
    <div class="page-title">
      <h2>Add New Contact Message</h2>
    </div>

    <div class="col-md-12">
      <div class="grid simple">
        <div class="grid-body no-border">

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

          <form action="" method="POST">
            <div class="mb-3">
              <label>Name</label>
              <input type="text" name="name" required class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" />
            </div>
            <div class="mb-3">
              <label>Email</label>
              <input type="email" name="email" required class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
            </div>
            <div class="mb-3">
              <label>Subject</label>
              <input type="text" name="subject" class="form-control" value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>" />
            </div>
            <div class="mb-3">
              <label>Message</label>
              <textarea name="message" required class="form-control" rows="5"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
            </div>
            <button class="btn btn-success" type="submit">Save Message</button>
            <a href="Contact.php" class="btn btn-secondary ms-2">Cancel</a>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'partials/footer.php'; ?>
