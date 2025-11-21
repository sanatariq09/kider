<!-- begin header here -->
<?php include 'partials/header.php'?>
<!-- end header here -->

<?php
// Include DB connection
include __DIR__ . '/admin/config/dbc.php';

// Fetch active testimonials
$testimonials = $conn->query("SELECT * FROM testimonials WHERE status=1 ORDER BY id DESC");
?>
<!-- Testimonial Start -->
<!-- Testimonial Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h1 class="mb-3">Our Clients Say!</h1>
            <p>Eirmod sed ipsum dolor sit rebum labore magna erat. Tempor ut dolore lorem kasd vero ipsum sit eirmod sit. Ipsum diam justo sed rebum vero dolor duo.</p>
        </div>

        <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">

            <?php if ($testimonials && $testimonials->num_rows > 0): ?>
                <?php while($row = $testimonials->fetch_assoc()): ?>

                    <?php
                    // Fix for browser image display (no PHP logic change)
                    $img_path = 'admin/uploads/' . htmlspecialchars($row['image']);
                    if (empty($row['image']) || !file_exists($img_path)) {
                        $img_path = 'img/testimonial-1.jpg';
                    }
                    ?>

                    <div class="testimonial-item bg-light rounded p-5 shadow-sm border-0">
                        <p class="fs-5 mb-4 text-secondary"><?= htmlspecialchars($row['message']); ?></p>
                        <div class="d-flex align-items-center bg-white px-3 py-2 rounded-pill shadow-sm">
                            <img class="img-fluid flex-shrink-0 rounded-circle border border-3 border-warning"
                                 src="<?= $img_path; ?>" 
                                 alt="<?= htmlspecialchars($row['name']); ?>"
                                 style="width: 85px; height: 85px; object-fit: cover;">
                            <div class="ps-3">
                                <h5 class="mb-0 text-dark"><?= htmlspecialchars($row['name']); ?></h5>
                                <small class="text-muted"><?= htmlspecialchars($row['profession']); ?></small>
                            </div>
                            <i class="fa fa-quote-right fa-2x text-warning ms-auto"></i>
                        </div>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center text-muted">
                    <p>No testimonials found!</p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>


<!-- Additional Styling -->
<style>
.testimonial-item {
    transition: all 0.4s ease;
}
.testimonial-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(255, 165, 0, 0.3);
}
</style>
<!-- Testimonial End -->

<!-- Testimonial End -->

<!-- begin footer here -->
     <?php include 'partials/footer.php' ?>
    <!-- end footer here -->
