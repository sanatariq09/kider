<!-- begin header here -->
<?php include 'partials/header.php'; ?>
<!-- end header here -->

<!-- begin sidebar here -->
<?php include 'partials/sidebar.php'; ?>
<!-- end sidebar here -->

<?php 
// Include DB connection (must come after header/sidebar)
include '../config/db.php'; 
?>

<!-- BEGIN PAGE CONTAINER -->
<div class="page-container">
  <div class="page-content">
    <div class="content">

      <!-- PAGE TITLE -->
      <div class="page-title d-flex justify-content-between align-items-center">
        <h2 class="fw-bold mb-0">All Teachers</h2>
        <a href="add_teacher.php" class="btn btn-success btn-cons fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center px-4 py-2 rounded-2" style="gap: 8px;">
          <i class="fa fa-plus" style="font-size:15px;"></i>
          <span class="fs-6">Add New Teacher</span>
        </a>
      </div>

      <?php
        $teachers = $conn->query("SELECT * FROM teachers ORDER BY id DESC");
      ?>

      <div class="col-md-12 mt-4">
        <div class="grid simple card shadow-sm border-0" style="background:#f9fafc; padding:30px; border-radius:10px;">
          <div class="grid-title bg-light px-4 py-3 d-flex justify-content-between align-items-center" style="border-radius:6px;">
            <h4 class="mb-0 text-primary">Teachers <span class="semi-bold">List</span></h4>
          </div>

          <div class="grid-body p-4">
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle text-center" style="font-size:14px; table-layout:fixed; width:100%;">
                <thead class="table-light">
                  <tr>
                    <th style="width:5%;">ID</th>
                    <th style="width:8%;">Image</th>
                    <th style="width:10%;">Name</th>
                    <th style="width:12%;">Email</th>
                    <th style="width:8%;">Phone</th>
                    <th style="width:10%;">Subject</th>
                    <th style="width:10%;">Designation</th>
                    <th style="width:10%;">Social</th>
                    <th style="width:17%; overflow:hidden;">Bio</th>
                    <th style="width:10%;">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($teachers && $teachers->num_rows > 0): $i=1; while($row = $teachers->fetch_assoc()): ?>
                  <tr>
                    <td><?= $i++; ?></td>
                    <td>
                      <img src="uploads/<?= htmlspecialchars($row['image'] ?? 'default.png'); ?>" 
                           width="50" height="50" 
                           alt="Teacher Image"
                           style="border-radius:6px; object-fit:cover;">
                    </td>
                    <td><?= htmlspecialchars($row['name'] ?? ''); ?></td>
                    <td style="word-break:break-word;"><?= htmlspecialchars($row['email'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($row['phone'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($row['subject'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($row['designation'] ?? ''); ?></td>

                    <td>
                      <?php if(!empty($row['facebook_link'])): ?>
                        <a href="<?= htmlspecialchars($row['facebook_link'] ?? ''); ?>" target="_blank" class="text-primary me-2"><i class="fab fa-facebook"></i></a>
                      <?php endif; ?>
                      <?php if(!empty($row['twitter_link'])): ?>
                        <a href="<?= htmlspecialchars($row['twitter_link'] ?? ''); ?>" target="_blank" class="text-info me-2"><i class="fab fa-twitter"></i></a>
                      <?php endif; ?>
                      <?php if(!empty($row['instagram_link'])): ?>
                        <a href="<?= htmlspecialchars($row['instagram_link'] ?? ''); ?>" target="_blank" class="text-danger me-2"><i class="fab fa-instagram"></i></a>
                      <?php endif; ?>
                    </td>

                    <td style="max-width:150px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                      <?= htmlspecialchars($row['bio'] ?? ''); ?>
                    </td>

                    <td style="white-space:nowrap;">
                      <a href="edit_teacher.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info me-1" title="Edit" style="padding:4px 6px;">
                        <i class="fa fa-edit"></i>
                      </a>
                      <a href="delete_teacher.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" title="Delete" style="padding:4px 6px;"
                         onclick="return confirm('Are you sure you want to delete this teacher?')">
                        <i class="fa fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                  <?php endwhile; else: ?>
                  <tr><td colspan="10" class="text-center text-muted">No teachers found!</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<!-- END PAGE CONTAINER -->
