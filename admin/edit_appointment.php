<?php 
require 'config/dbc.php'; // Ensure this path is correct

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    die("Invalid appointment ID");
}



// Fetch appointment record safely
$query = mysqli_query($connection, "SELECT * FROM appointments WHERE id = $id") or die(mysqli_error($connection));
$row = mysqli_fetch_assoc($query);


if (!$row) {
    die("Appointment not found.");
}
?>

<!-- begin header -->
<?php include 'partials/header.php'; ?>
<!-- end header -->

<!-- begin sidebar -->
<?php include 'partials/sidebar.php'; ?>
<!-- end sidebar -->

<div class="page-content">
    <div class="content">
        <div class="page-title">
            <h2>Edit Appointment</h2>
        </div>

        <form method="POST" action="update_appointment.php" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $id ?>">

            <div class="col-md-14">
                <div class="grid simple">
                    <div class="grid-body no-border">
                        <div class="row column-seperation">

                            <!-- LEFT SIDE -->
                            <div class="col-md-6">
                                <h4>Parent / Client Info</h4>

                                <div class="form-row mb-2">
                                    <label>Parent Name</label>
                                    <input type="text" name="name" class="form-control" 
                                           value="<?= htmlspecialchars($row['name'] ?? '') ?>" required>
                                </div>

                                <div class="form-row mb-2">
                                    <label>Parent Email</label>
                                    <input type="email" name="email" class="form-control" 
                                           value="<?= htmlspecialchars($row['email'] ?? '') ?>">
                                </div>

                                <div class="form-row mb-2">
                                    <label>Parent Phone</label>
                                    <input type="text" name="phone" class="form-control" 
                                           value="<?= htmlspecialchars($row['phone'] ?? '') ?>">
                                </div>

                                <div class="form-row mb-2">
                                    <label>Child Name</label>
                                    <input type="text" name="child_name" class="form-control" 
                                           value="<?= htmlspecialchars($row['child_name'] ?? '') ?>" required>
                                </div>

                                <div class="form-row mb-2">
                                    <label>Child Age</label>
                                    <input type="text" name="child_age" class="form-control" 
                                           value="<?= htmlspecialchars($row['child_age'] ?? '') ?>">
                                </div>
                               <!-- Image Upload -->
                                <div class="form-row mb-2">
                                    <label>Appointment Image</label>
                                    <?php if(!empty($row['image'])): ?>
                                        <img src="<?= htmlspecialchars($row['image']); ?>" 
                                            style="width:80px;height:80px;object-fit:cover;margin-bottom:5px;">
                                    <?php endif; ?>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                </div>


                                <div class="form-row mb-2">
                                    <label>Created By</label>
                                    <input type="text" name="created_name" class="form-control" 
                                           value="<?= htmlspecialchars($row['created_name'] ?? '') ?>" readonly>
                                </div>
                            </div>

                            <!-- RIGHT SIDE -->
                            <div class="col-md-6">
                                <h4>Appointment Details</h4>

                                <div class="form-row mb-2">
                                    <label>Message / Notes</label>
                                    <textarea name="message" class="form-control" rows="5"><?= htmlspecialchars($row['message'] ?? '') ?></textarea>
                                </div>

                                <div class="form-row mb-2">
                                    <label>Appointment Date & Time</label>
                                    <input type="datetime-local" name="appointment_time" class="form-control"
                                           value="<?= isset($row['appointment_time']) ? date('Y-m-d\TH:i', strtotime($row['appointment_time'])) : '' ?>" required>
                                </div>

                                <div class="form-row mb-2">
                                    <label>Status</label>
                                    <select name="status" class="form-control" required>
                                        <option value="Pending" <?= ($row['status'] ?? '') == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="Confirmed" <?= ($row['status'] ?? '') == 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                        <option value="Completed" <?= ($row['status'] ?? '') == 'Completed' ? 'selected' : '' ?>>Completed</option>
                                        <option value="Cancelled" <?= ($row['status'] ?? '') == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                    </select>
                                </div>

                                <div class="form-row mb-2">
                                    <label>Additional Notes</label>
                                    <textarea name="notes" class="form-control" rows="3"><?= htmlspecialchars($row['notes'] ?? '') ?></textarea>
                                </div>
                            </div>

                        </div>

                        <div class="form-actions mt-3">
                            <button type="submit" class="btn btn-danger btn-cons">
                                <i class="fa fa-save"></i> Update
                            </button>
                            <a href="appointments.php" class="btn btn-primary btn-cons">
                                <i class="fa fa-times"></i> Cancel
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
