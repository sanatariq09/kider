<!-- begin header here -->
<?php include 'partials/header.php'?>
<!-- end header here -->


        <!-- Page Header End -->
        <div class="container-xxl py-5 page-header position-relative mb-5">
            <div class="container py-5">
                <h1 class="display-2 text-white animated slideInDown mb-4">Classes</h1>
                <nav aria-label="breadcrumb animated slideInDown">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Pages</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Classes</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Header End -->

<?php
include 'admin/config/dbC.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fetch 9 active classes with teacher name and image
$query = "SELECT c.*, t.name AS teacher_name, t.image AS teacher_image
          FROM classes c 
          LEFT JOIN teachers t ON c.teacher_id = t.id 
          ORDER BY c.id DESC 
          LIMIT 9";
$classes = $conn->query($query);
?>

<!-- Classes Start -->
<div class="container-xxl py-5">
  <div class="container">
    <div class="text-center mx-auto mb-5" style="max-width: 600px;">
      <h1 class="mb-3">School Classes</h1>
      <p>
        Eirmod sed ipsum dolor sit rebum labore magna erat. Tempor ut dolore
        lorem kasd vero ipsum sit eirmod sit. Ipsum diam justo sed rebum vero
        dolor duo.
      </p>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 justify-content-center">
      <?php if ($classes && $classes->num_rows > 0): ?>
        <?php while($row = $classes->fetch_assoc()): ?>
          <?php
            // Class image
            $class_image = (!empty($row['image']) && file_exists('admin/uploads/' . $row['image'])) 
                          ? 'admin/uploads/' . $row['image'] 
                          : 'assets/img/default-class.jpg';

            // Teacher image
            $teacher_image = (!empty($row['image']) && file_exists('admin/uploads/' . $row['image']))
                             ? 'admin/uploads/' . $row['image']
                             : 'assets/img/user.jpg';
          ?>
          <div class="col">
            <div class="classes-item card-hover h-100 shadow-sm rounded bg-white">
              
              <!-- Circle Image -->
              <div class="bg-light rounded-circle w-75 mx-auto p-3 mt-3 img-hover position-relative">
                <img src="<?= htmlspecialchars($class_image); ?>" alt="<?= htmlspecialchars($row['title']); ?>" class="img-fluid rounded-circle">
                <span class="position-absolute top-0 end-0 bg-primary text-white px-2 py-1 rounded-bottom-start">
                  $<?= htmlspecialchars($row['price']); ?>
                </span>
              </div>

              <!-- Card Content -->
              <div class="bg-light rounded p-4 pt-5 mt-n5 border-animate text-center">
                <a class="d-block h4 fw-bold text-dark mb-3" href="#"><?= htmlspecialchars($row['title']); ?></a>
                
                <!-- Teacher Info -->
                <div class="d-flex align-items-center justify-content-center mb-4">
                  <img src="<?= htmlspecialchars($teacher_image); ?>" alt="<?= htmlspecialchars($row['teacher_name']); ?>" class="rounded-circle flex-shrink-0" style="width:45px; height:45px;">
                  <div class="ms-3 text-start">
                    <h6 class="text-primary mb-1"><?= htmlspecialchars($row['teacher_name'] ?? 'N/A'); ?></h6>
                    <small>Teacher</small>
                  </div>
                </div>

                <!-- Age, Time, Capacity -->
                <div class="row g-1 text-center">
                  <div class="col-4 border-top border-3 border-primary pt-2">
                    <h6 class="text-primary mb-1">Age</h6>
                    <small><?= htmlspecialchars($row['age_min']); ?>-<?= htmlspecialchars($row['age_max']); ?> yrs</small>
                  </div>
                  <div class="col-4 border-top border-3 border-success pt-2">
                    <h6 class="text-success mb-1">Time</h6>
                    <small><?= htmlspecialchars($row['start_time']); ?></small>
                  </div>
                  <div class="col-4 border-top border-3 border-warning pt-2">
                    <h6 class="text-warning mb-1">Capacity</h6>
                    <small><?= htmlspecialchars($row['capacity']); ?> Kids</small>
                  </div>
                </div>
              </div>

            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="col-12 text-center text-muted">No classes found!</div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Classes Custom Styles -->
<style>
.classes-item {
  transition: all 0.3s ease;
  border-radius: 15px;
}
.classes-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 0 15px rgba(0,0,0,0.1);
}
.img-hover img {
  object-fit: cover;
  height: 120px;
  width: 120px;
}
.border-animate {
  transition: all 0.3s ease;
}
.border-animate:hover {
  border-color: #ff9800 !important;
}
</style>

               <!-- Testimonial End -->
<!-- begin footer here -->
     <?php include 'partials/footer.php' ?>
    <!-- end footer here -->
