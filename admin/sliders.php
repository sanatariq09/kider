<!-- begin header here -->
<?php include 'partials/header.php'; ?>
<!-- end header here -->

<!-- begin sidebar here -->
<?php include 'partials/sidebar.php'; ?>
<!-- end sidebar here -->

<?php include '../config/db.php'; ?>

<!-- BEGIN PAGE CONTAINER-->
<div class="page-content container-fluid py-4">
  <div class="content">
    
    <!-- PAGE TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="fw-bold mb-0 fs-4">All Sliders</h2>

      <a href="add_slider.php" 
         class="btn btn-success btn-sm fw-semibold shadow-sm d-inline-flex align-items-center"
         style="gap: 6px;">
         <i class="fa fa-plus"></i>
         <span>Add New Slider</span>
      </a>
    </div>

    <?php
      $sliders = $conn->query("SELECT * FROM sliders ORDER BY id DESC");
    ?>

    <!-- SLIDER LIST CARD -->
    <div class="card shadow-sm border-0">
      <div class="card-header bg-light d-flex justify-content-between align-items-center py-2 px-3">
        <h5 class="mb-0 text-primary fw-semibold fs-6">Slider <span class="text-dark">List</span></h5>
      </div>

      <div class="card-body p-3">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle text-nowrap bg-white">
            <thead class="table-light small text-uppercase text-center">
              <tr>
                <th>#</th>
                <th>Image</th>
                <th>Title</th>
                <th>Subtitle</th>
                <th>Button 1</th>
                <th>Button 2</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody class="small text-center">
              <?php if ($sliders->num_rows > 0): $i=1; while($row = $sliders->fetch_assoc()): ?>
              <tr>
                <td><?= $i++; ?></td>
                <td>
                  
                  <img src="uploads/<?= $row['image'] ?>" width="80" height="50" class="rounded border" style="object-fit:cover;">
                </td>
                <td><?= htmlspecialchars($row['title'] ?? ''); ?></td>
                <td><?= htmlspecialchars($row['subtitle'] ?? ''); ?></td> <!-- ✅ fixed missing closing </td> -->
                <td><?= htmlspecialchars($row['btn_text1'] ?? ''); ?></td>
                <td><?= htmlspecialchars($row['btn_text2'] ?? ''); ?></td>
                <td>
                  <a href="edit_slider.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info me-1">
                    <i class="fa fa-edit"></i>
                  </a>
                  <a href="delete_slider.php?id=<?= $row['id']; ?>" 
                     class="btn btn-sm btn-danger"
                     onclick="return confirm('Are you sure you want to delete this slider?')">
                    <i class="fa fa-trash"></i>
                  </a>
                </td>
              </tr>
              <?php endwhile; else: ?>
              <tr>
                <td colspan="7" class="text-center text-muted py-3">No sliders found!</td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>
<!-- END PAGE CONTAINER -->

<!-- Custom Styles -->
<style>
  body {
    background-color: #f8f9fa;
  }
  .table {
    font-size: 13px;
  }
  .table td, .table th {
    vertical-align: middle !important;
  }
  .table tbody tr {
    background-color: #fff;
    transition: all 0.3s ease;
  }
  .table tbody tr:hover {
    background-color: #ffe6f0 !important; /* light pink hover */
  }
  .btn-orange {
    background-color: #ff9800;   /* orange base */
    color: #fff;                 /* white text */
    border: none;
    font-weight: 600;
    transition: all 0.3s ease;
  }
  .btn-orange:hover {
    background-color: #e68900;   /* darker orange on hover */
    color: #fff;                 /* still white text */
    transform: translateY(-1px);
  }
  .btn-orange:focus {
    box-shadow: 0 0 0 0.2rem rgba(255, 152, 0, 0.4);
    outline: none;
  }
</style>

</body>
</html>
