<?php 
include 'partials/header.php'; 
include 'partials/sidebar.php'; 
include 'config/dbc.php'; 
?>

<div class="page-content container-fluid py-4">
    <div class="content">
        <!-- PAGE TITLE -->
        <div class="page-title mb-3 d-flex justify-content-between align-items-center">
            <h2 class="fw-bold fs-4 mb-0">All Appointments</h2>
            <a href="add_appointment.php" class="btn btn-success btn-sm fw-semibold shadow-sm d-inline-flex align-items-center" style="gap:6px;">
                <i class="fa fa-plus"></i> 
                <span>Add New Appointment</span>
            </a>
        </div>

        <!-- APPOINTMENTS TABLE -->
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-3 bg-white">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-nowrap bg-white">
                            <thead class="table-light small text-uppercase text-center">
                                <tr>
                                    <th>#</th>
                                    <th>Parent Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Child Name</th>
                                    <th>Child Age</th>
                                    <th>Image</th>
                                    <th>Message</th>
                                    <th>Created Name</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody class="small text-center">
                                <?php
                                $query = "SELECT * FROM appointments ORDER BY id DESC";
                                $result = $conn->query($query);
                                if($result && $result->num_rows > 0):
                                    $i = 1;
                                    while($row = $result->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= htmlspecialchars($row['name'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['email'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['phone'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['child_name'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['child_age'] ?? ''); ?></td>
                                    <td>
                                        <?php if(!empty($row['image'])): ?>
                                            <img src="<?= htmlspecialchars($row['image']); ?>" 
                                                 class="rounded border" style="width:50px;height:50px;object-fit:cover;">
                                        <?php else: ?>
                                            N/A
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-start"><?= nl2br(htmlspecialchars($row['message'] ?? '')); ?></td>
                                    <td><?= htmlspecialchars($row['created_name'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['created_at'] ?? ''); ?></td>
                                    <td>
                                        <a href="edit_appointment.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info me-1">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <a href="delete_appointment.php?id=<?= $row['id'] ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this appointment?');">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php 
                                    endwhile;
                                else: ?>
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-3">No appointments found!</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div> <!-- table-responsive -->
                </div> <!-- card-body -->
            </div> <!-- card -->
        </div> <!-- col-md-12 -->
    </div>
</div>

<?php include 'partials/footer.php'; ?>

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
    background-color: #ffe6f0 !important; /* pink hover */
  }
</style>
