
<!-- begin header here -->
<?php include 'partials/header.php'?>
<!-- end header here -->

        <!-- Page Header End -->
        <div class="container-xxl py-5 page-header position-relative mb-5">
            <div class="container py-5">
                <h1 class="display-2 text-white animated slideInDown mb-4">Teachers</h1>
                <nav aria-label="breadcrumb animated slideInDown">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Pages</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Teachers</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Header End -->
<?php
include 'admin/config/dbC.php';

// Fetch popular teachers (latest 6)
$popular_teachers = $conn->query("SELECT * FROM teachers ORDER BY id DESC LIMIT 6");
?>

<!-- Team Start -->
<div class="container-xxl py-5">
    <div class="container">
        <!-- Section header -->
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h1 class="mb-3">Popular Teachers</h1>
            <p>Eirmod sed ipsum dolor sit rebum labore magna erat. Tempor ut dolore lorem kasd vero ipsum sit
                eirmod sit. Ipsum diam justo sed rebum vero dolor duo.</p>
        </div>

        <div class="row g-4">
            <?php if ($popular_teachers && $popular_teachers->num_rows > 0): ?>
                <?php while($row = $popular_teachers->fetch_assoc()): ?>
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="team-item position-relative text-center p-4 shadow-sm rounded bg-white h-100">
                            <!-- Image -->
                            <div class="position-relative overflow-hidden rounded-circle mx-auto mb-3" style="width:180px; height:180px;">
                                <img class="img-fluid w-100 h-100 rounded-circle" 
                                     src="admin/uploads/<?= !empty($row['image']) ? htmlspecialchars($row['image']) : 'admin/uploads/default.png'; ?>" 
                                     alt="<?= htmlspecialchars($row['name']); ?>" 
                                     style="object-fit: cover; transition: transform 0.4s;">
                                <!-- Social icons overlay -->
                                <div class="position-absolute top-50 start-50 translate-middle d-flex gap-2 opacity-0 hover-opacity" style="transition: opacity 0.3s;">
                                    <?php if(!empty($row['facebook_link'])): ?>
                                        <a class="btn btn-square btn-primary" href="<?= htmlspecialchars($row['facebook_link']); ?>" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                                    <?php endif; ?>
                                    <?php if(!empty($row['twitter_link'])): ?>
                                        <a class="btn btn-square btn-primary" href="<?= htmlspecialchars($row['twitter_link']); ?>" target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a>
                                    <?php endif; ?>
                                    <?php if(!empty($row['instagram_link'])): ?>
                                        <a class="btn btn-square btn-primary" href="<?= htmlspecialchars($row['instagram_link']); ?>" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Name & Designation -->
                            <h3 class="mb-0"><?= htmlspecialchars($row['name']); ?></h3>
                             <p class="text-muted mb-2"><?= htmlspecialchars($row['designation'] ?? ''); ?></p>

                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-muted text-center">No teachers found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Hover styling -->
<style>
.team-item {
    border: 2px solid transparent;
    transition: all 0.4s ease;
}

.team-item:hover {
    border-color: #ff8c00;
    box-shadow: 0 8px 20px rgba(255, 140, 0, 0.3);
    transform: translateY(-6px);
}

.team-item img:hover {
    transform: scale(1.08);
}

.team-item:hover .hover-opacity {
    opacity: 1 !important;
}
</style>

<!-- Hover effect CSS -->
<style>
.team-item .hover-opacity:hover {
    opacity: 1 !important;
}
.team-item img:hover {
    transform: scale(1.05);
}
</style>
<!-- Team End -->


       
<!-- begin footer here -->
     <?php include 'partials/footer.php' ?>
    <!-- end footer here -->
