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
      <h2 class="fw-bold mb-0">All Testimonials</h2>

      <a href="add_testimonial.php" 
         class="btn btn-success btn-cons fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center px-4 py-2 rounded-2 transition-all"
         style="gap: 8px; line-height: 1;">
         <i class="fa fa-plus" style="font-size:15px; vertical-align:middle;"></i>
         <span class="fs-6" style="vertical-align:middle;">Add New Testimonial</span>
      </a>
    </div>

    <?php
      $testimonials = $conn->query("SELECT * FROM testimonials ORDER BY id DESC");
    ?>

    <!-- TESTIMONIAL LIST CARD -->
    <div class="col-md-12 mt-4">
      <div class="grid simple card shadow-sm border-0" 
           style="background: #f9fafc; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        <div class="grid-title bg-light px-4 py-3 d-flex justify-content-between align-items-center"
             style="border-radius: 6px;">
          <h4 class="mb-0 text-primary">Testimonials <span class="semi-bold">List</span></h4>
        </div>

        <div class="grid-body p-4">
          <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center" style="font-size:14px; border:1px solid #dee2e6;">
              <thead class="table-light">
                <tr>
                  <th style="width:4%;">ID</th>
                  <th style="width:10%;">Image</th>
                  <th style="width:15%;">Name</th>
                  <th style="width:15%;">Profession</th>
                  <th style="width:30%;">Message</th>
                  <th style="width:8%;">Rating</th>
                  <th style="width:8%;">Status</th>
                  <th style="width:10%;">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($testimonials->num_rows > 0): $i=1; while($row = $testimonials->fetch_assoc()): ?>
                <tr style="transition: background 0.3s;">
                  <td><?= $i++; ?></td>

                  <td>
                    <?php if(!empty($row['image'])): ?>
                      <img src="../uploads/testimonials/<?= htmlspecialchars($row['image']); ?>" 
                           width="60" height="60" 
                           alt="Testimonial Image"
                           style="border-radius:6px; object-fit:cover;">
                    <?php else: ?>
                      <span class="text-muted">No Image</span>
                    <?php endif; ?>
                  </td>

                  <td><?= htmlspecialchars($row['name'] ?? ''); ?></td>
                  <td><?= htmlspecialchars($row['profession'] ?? ''); ?></td>
                  
                  <td style="max-width: 350px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    <?= htmlspecialchars($row['message'] ?? ''); ?>
                  </td>
                  
                  <td>
                    <?php
                      $rating = intval($row['rating']);
                      if ($rating > 0) {
                          for ($r = 1; $r <= 5; $r++) {
                              if ($r <= $rating) {
                                  echo '<i class="fa fa-star text-warning"></i>';
                              } else {
                                  echo '<i class="fa fa-star-o text-muted"></i>';
                              }
                          }
                      } else {
                          echo '<span class="text-muted">N/A</span>';
                      }
                    ?>
                  </td>
                  
                  <td>
                    <?= ($row['status'] == 1) ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'; ?>
                  </td>

                  <td>
                    <a href="edit_testimonial.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info me-1" title="Edit">
                      <i class="fa fa-edit"></i>
                    </a>
                    <a href="delete_testimonial.php?id=<?= $row['id']; ?>" 
                       class="btn btn-sm btn-danger" title="Delete"
                       onclick="return confirm('Are you sure you want to delete this testimonial?')">
                      <i class="fa fa-trash"></i>
                    </a>
                  </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                  <td colspan="8" class="text-center text-muted">No testimonials found!</td>
                </tr>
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
