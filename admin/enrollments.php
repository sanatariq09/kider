<!-- begin header -->
<?php include 'partials/header.php'; ?>
<!-- end header -->

<!-- begin sidebar -->
<?php include 'partials/sidebar.php'; ?>
<!-- end sidebar -->

<?php include '../config/db.php'; ?>

<div class="page-content">
  <div class="content">
    <div class="page-title d-flex justify-content-between align-items-center">
      <h2 class="fw-bold mb-0">All Enrollments</h2>

      <a href="add_enrollment.php" 
         class="btn btn-success btn-cons fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center px-4 py-2 rounded-2 transition-all"
         style="gap: 8px; line-height: 1;">
         <i class="fa fa-plus" style="font-size:15px; vertical-align:middle;"></i>
         <span class="fs-6" style="vertical-align:middle;">Add New Enrollment</span>
      </a>
    </div>

    <?php
      $query = "
        SELECT e.*, s.first_name AS student_name, c.title AS class_name
        FROM enrollments e
        JOIN students s ON e.student_id = s.id
        JOIN classes c ON e.class_id = c.id
        ORDER BY e.id DESC
      ";
      $enrollments = $conn->query($query);
    ?>

    <div class="col-md-12 mt-4">
      <div class="grid simple card shadow-sm border-0">
        <div class="grid-title bg-light px-4 py-3 d-flex justify-content-between align-items-center">
          <h4 class="mb-0 text-primary">Enrollments <span class="semi-bold">List</span></h4>
        </div>

        <div class="grid-body p-4">
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Student</th>
                  <th>Class</th>
                  <th>Status</th>
                  <th>Enrolled At</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($enrollments->num_rows > 0): $i=1; while($row = $enrollments->fetch_assoc()): ?>
                <tr>
                  <td><?= $i++; ?></td>
                  <td><?= htmlspecialchars($row['student_name']); ?></td>
                  <td><?= htmlspecialchars($row['class_name']); ?></td>
                  <td><?= htmlspecialchars($row['status']); ?></td>
                  <td><?= htmlspecialchars($row['enrolled_at']); ?></td>
                  <td>
                    <a href="edit_enrollment.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info me-1">
                      <i class="fa fa-edit"></i>
                    </a>
                    <a href="delete_enrollment.php?id=<?= $row['id']; ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure you want to delete this enrollment?')">
                      <i class="fa fa-trash"></i>
                    </a>
                  </td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="6" class="text-center text-muted">No enrollments found!</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
