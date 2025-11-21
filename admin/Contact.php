<!-- begin header here -->
<?php include 'partials/header.php'; ?>
<!-- end header here -->

<!-- begin sidebar here -->
<?php include 'partials/sidebar.php'; ?>
<!-- end sidebar here -->

<?php include '../config/db.php'; ?>

<!-- BEGIN PAGE CONTAINER-->
<div class="page-content">
  <div class="content">
    <!-- PAGE TITLE -->
    <div class="page-title d-flex justify-content-between align-items-center">
      <h2 class="fw-bold mb-0">All Contact Messages</h2>
      <a href="add_message.php" class="btn btn-success btn-cons fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center px-4 py-2 rounded-2 transition-all" style="gap: 8px; line-height: 1;">
         <i class="fa fa-plus" style="font-size:15px; vertical-align:middle;"></i>
         <span class="fs-6" style="vertical-align:middle;">Add New Message</span>
      </a>
    </div>

    <?php
      $query = "SELECT * FROM contact_message ORDER BY created_at DESC";
      $messages = $conn->query($query);
    ?>

    <!-- MESSAGES LIST CARD -->
    <div class="col-md-12 mt-4">
      <div class="grid simple card shadow-sm border-0">
        <div class="grid-title bg-light px-4 py-3 d-flex justify-content-between align-items-center">
          <h4 class="mb-0 text-primary">Messages <span class="semi-bold">List</span></h4>
        </div>

        <div class="grid-body p-4">
          <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
              <thead class="table-primary">
                <tr>
                  <th>#</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Subject</th>
                  <th>Message</th>
                  <th>Received At</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($messages->num_rows > 0): $i=1; while($row = $messages->fetch_assoc()): ?>
                <tr>
                  <td><?= $i++; ?></td>
                  <td><?= htmlspecialchars($row['name']); ?></td>
                  <td><?= htmlspecialchars($row['email']); ?></td>
                  <td><?= htmlspecialchars($row['subject']); ?></td>
                  <td style="max-width: 300px; white-space: pre-wrap;"><?= htmlspecialchars($row['message']); ?></td>
                  <td><?= htmlspecialchars($row['name'] ?? ''); ?></td>

                  <td>
                    <div class="d-flex justify-content-center align-items-center" style="gap: 8px;">
                      <a href="edit_message.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info shadow-sm px-3" title="Edit">
                        <i class="fa fa-edit"></i>
                      </a>
                      <a href="delete_message.php?id=<?= $row['id']; ?>"
                        class="btn btn-sm btn-danger shadow-sm px-3"
                        onclick="return confirm('Are you sure you want to delete this message?')"
                        title="Delete">
                        <i class="fa fa-trash"></i>
                      </a>
                    </div>
                  </td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="7" class="text-center text-muted">No messages found!</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
<!-- END PAGE CONTAINER -->
</div>
<!-- END CONTENT -->
</body>
</html>
