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
      <h2 class="fw-bold mb-0">All Classes</h2>

      <a href="add_class.php" 
         class="btn btn-success btn-cons fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center px-4 py-2 rounded-2 transition-all"
         style="gap: 8px; line-height: 1;">
         <i class="fa fa-plus" style="font-size:15px; vertical-align:middle;"></i>
         <span class="fs-6" style="vertical-align:middle;">Add New Class</span>
      </a>
    </div>

    <?php
      $query = "SELECT c.*, t.name AS teacher_name 
                FROM classes c 
                LEFT JOIN teachers t ON c.teacher_id = t.id 
                ORDER BY c.id DESC";
      $classes = $conn->query($query);
    ?>

    <!-- CLASS LIST CARD -->
    <div class="col-md-12 mt-4">
      <div class="grid simple card shadow-sm border-0">
        <div class="grid-title bg-light px-4 py-3 d-flex justify-content-between align-items-center">
          <h4 class="mb-0 text-primary">Classes <span class="semi-bold">List</span></h4>
        </div>

        <div class="grid-body p-4">
         <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-primary">
              <tr>
                <th>#</th>
                <th>Image</th>
                <th>Title</th>
                <th>Teacher</th>
                <th>Age Group</th>
                <th>Start Time</th>
                <th>Duration</th>
                <th>Capacity</th>
                <th>Price</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($classes->num_rows > 0): $i=1; while($row = $classes->fetch_assoc()): ?>
              <tr>
                <td><?= $i++; ?></td>

                <td>
                  <?php if (!empty($row['image']) && file_exists('uploads/' . $row['image'])): ?>
                    <img src="uploads/<?php echo $row['image']; ?>" width="70" height="70" style="border-radius: 8px; object-fit: cover;">
                  <?php else: ?>
                    <span class="text-muted">No Image</span>
                  <?php endif; ?>
                </td>

                <td><?= htmlspecialchars($row['title']); ?></td>
                <td><?= htmlspecialchars($row['teacher_name'] ?? 'N/A'); ?></td>
                <td><?= htmlspecialchars($row['age_min']); ?> - <?= htmlspecialchars($row['age_max']); ?></td>
                <td><?= htmlspecialchars($row['start_time']); ?></td>
                <td><?= htmlspecialchars($row['duration_minutes']); ?> min</td>
                <td><?= htmlspecialchars($row['capacity']); ?></td>
                <td>$<?= htmlspecialchars($row['price']); ?></td>

                <td>
                  <div class="d-flex justify-content-center align-items-center" style="gap: 8px;">
                    <a href="edit_class.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info shadow-sm px-5">
                      <i class="fa fa-edit"></i> <br>
                    </a>
                    <a href="delete_class.php?id=<?= $row['id']; ?>"
                      class="btn btn-sm btn-danger shadow-sm px-3"
                      onclick="return confirm('Are you sure you want to delete this class?')">
                      <i class="fa fa-trash"></i> <br>
                    </a>
                  </div>
                </td>
              </tr>
              <?php endwhile; else: ?>
              <tr><td colspan="10" class="text-center text-muted">No classes found!</td></tr>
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
