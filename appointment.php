 <!-- begin header here -->
<?php include 'partials/header.php'?>
<!-- end header here -->

        <!-- Appointment Start -->
<?php
// require 'config/db.php';
include 'admin/config/dbC.php';

// Handle form submission
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $child_name  = trim($_POST['child_name'] ?? '');
    $child_age   = trim($_POST['child_age'] ?? '');
    $message     = trim($_POST['message'] ?? '');
    $created_name = 'Website User';
    $created_at  = date('Y-m-d H:i:s');

    // Add child_age column in your database or remove from SQL if not exists
    $stmt = $conn->prepare("INSERT INTO appointments (name, email, phone, child_name, child_age, message, created_name, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $email, $phone, $child_name, $child_age, $message, $created_name, $created_at);

    if ($stmt->execute()) {
        $success = true;
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch all appointments
// Fetch latest appointment
$query = $conn->query("SELECT * FROM appointments ORDER BY created_at DESC LIMIT 1");
$latest = $query->fetch_assoc();
?>

<div class="container-xxl py-5">
    <div class="container">
        <div class="bg-light rounded overflow-hidden">
            <div class="row g-0 align-items-stretch">

                <!-- Left side: Form -->
                <div class="col-lg-6 p-5 d-flex align-items-center">
                    <div class="w-100">
                        <h1 class="mb-4">Make Appointment</h1>

                        <?php if($success): ?>
                            <div class="alert alert-success">Appointment submitted successfully!</div>
                        <?php endif; ?>

                        <form action="" method="POST">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" name="name" placeholder="Guardian Name" required>
                                </div>
                                <div class="col-sm-6">
                                    <input type="email" class="form-control" name="email" placeholder="Guardian Email" required>
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" name="child_name" placeholder="Child Name" required>
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" name="child_age" placeholder="Child Age">
                                </div>
                                <div class="col-12">
                                    <textarea class="form-control" name="message" placeholder="Message" rows="4"></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 py-3">Submit Appointment</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right side: Image -->
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <div class="h-100">
                        <img class="img-fluid w-100 h-100" src="img/appointments.jpg" alt="Appointment" style="object-fit: cover;">
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


        <!-- Dynamic Appointments List -->
<?php
// Fetch latest appointment
$query = $conn->query("SELECT * FROM appointments ORDER BY created_at DESC LIMIT 1");
$latest = $query->fetch_assoc();
?>
<h2 class="mt-5 mb-4 text-primary fw-bold">Latest Appointment</h2>

<?php if($latest): ?>
<div class="row g-4 justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-lg border-0 overflow-hidden">
            
            <!-- Image (slightly smaller with hover effect) -->
            <div class="position-relative">
                <img src="admin/<?= htmlspecialchars($latest['image']) ?>" 
                     class="card-img-top rounded-top"  
                     alt="Appointment Image"
                     style="height: 250px; object-fit: cover; transition: transform 0.4s;"
                     onmouseover="this.style.transform='scale(1.05)';"
                     onmouseout="this.style.transform='scale(1)';">
            </div>

            <!-- Card Body -->
            <div class="card-body bg-light">
                <h5 class="card-title text-dark fw-bold mb-3">
                    <?= htmlspecialchars($latest['name'] ?? 'N/A'); ?> 
                    (<span class="text-secondary"><?= htmlspecialchars($latest['child_name'] ?? 'N/A'); ?></span>)
                </h5>

                <div class="mb-2"><strong>Email:</strong> <?= htmlspecialchars($latest['email'] ?? 'N/A'); ?></div>
                <div class="mb-2"><strong>Phone:</strong> <?= htmlspecialchars($latest['phone'] ?? 'N/A'); ?></div>
                <div class="mb-2"><strong>Child Age:</strong> <?= htmlspecialchars($latest['child_age'] ?? 'N/A'); ?></div>
                <div class="mb-3"><strong>Message:</strong><br><?= nl2br(htmlspecialchars($latest['message'] ?? '')); ?></div>

                <div class="text-muted small border-top pt-2">
                    <p class="mb-0"><strong>Submitted By:</strong> <?= htmlspecialchars($latest['created_name'] ?? 'N/A'); ?></p>
                    <p class="mb-0"><strong>Submitted At:</strong> <?= htmlspecialchars($latest['created_at'] ?? 'N/A'); ?></p>
                </div>
            </div>

        </div>
    </div>
</div>
<?php else: ?>
<p class="text-muted">No appointments submitted yet!</p>
<?php endif; ?>

        <!-- Appointment End -->
      <!-- begin footer here -->
     <?php include 'partials/footer.php' ?>
    <!-- end footer here -->
