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
      <h2 class="fw-bold mb-0">All Students</h2>

      <a href="add_student.php" 
         class="btn btn-success btn-cons fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center px-4 py-2 rounded-2 transition-all"
         style="gap: 8px; line-height: 1;">
         <i class="fa fa-plus" style="font-size:15px; vertical-align:middle;"></i>
         <span class="fs-6" style="vertical-align:middle;">Add New Student</span>
      </a>
    </div>

    <?php
      $query = "SELECT * FROM students ORDER BY id DESC";
      $students = $conn->query($query);
    ?>

    <!-- STUDENTS LIST CARD -->
    <div class="col-md-12 mt-4">
      <div class="grid simple card shadow-sm border-0">
        <div class="grid-title bg-light px-4 py-3 d-flex justify-content-between align-items-center">
          <h4 class="mb-0 text-primary">Students <span class="semi-bold">List</span></h4>
        </div>

        <div class="grid-body p-4">
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>First Name</th>
                  <th>Last Name</th>
                  <th>Date of Birth</th>
                  <th>Parent Email</th>
                  <th>Parent Phone</th>
                  <th>Created At</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($students->num_rows > 0): $i=1; while($row = $students->fetch_assoc()): ?>
                <tr>
                  <td><?= $i++; ?></td>
                  <td><?= htmlspecialchars($row['first_name']); ?></td>
                  <td><?= htmlspecialchars($row['last_name']); ?></td>
                  <td><?= htmlspecialchars($row['dob']); ?></td>
                  <td><?= htmlspecialchars($row['parent_email']); ?></td>
                  <td><?= htmlspecialchars($row['parent_phone']); ?></td>
                  <td><?= htmlspecialchars($row['created_at']); ?></td>
                  <td>
                    <a href="edit_student.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info me-1">
                      <i class="fa fa-edit"></i>
                    </a>
                    <a href="delete_student.php?id=<?= $row['id']; ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure you want to delete this student?')">
                      <i class="fa fa-trash"></i>
                    </a>
                  </td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="8" class="text-center text-muted">No students found!</td></tr>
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
