    <!-- begin header here -->
<?php include 'partials/header.php'?>
<!-- end header here -->
<?php
include 'admin/config/dbC.php'; // Make sure path is correct

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fetch all active sliders
$query = "SELECT * FROM sliders WHERE status = 1 ORDER BY id DESC";
$sliders = $conn->query($query);
?>

<!-- Hero Slider Section -->
<section id="hero">
  <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

      <?php 
      if ($sliders && $sliders->num_rows > 0): 
        $first = true;
        while ($row = $sliders->fetch_assoc()): 
      ?>
        <div class="carousel-item <?= $first ? 'active' : ''; ?>">
          <img src="admin/uploads/<?= htmlspecialchars($row['image']); ?>" 
               class="d-block w-100" 
               alt="Slider Image" 
               style="object-fit: cover; height: 600px;">

          <div class="carousel-caption d-none d-md-block fadeInUp">
            <h1 class="text-white fw-bold display-4 mb-3"><?= htmlspecialchars($row['title']); ?></h1>
            <p class="lead mb-4"><?= htmlspecialchars($row['subtitle']); ?></p>

            <?php if (!empty($row['btn_text1'])): ?>
              <a href="<?= htmlspecialchars($row['btn_link1'] ?? '#'); ?>" 
                 class="btn btn-warning btn-lg px-4 py-2 me-3 hero-btn">
                 <?= htmlspecialchars($row['btn_text1']); ?>
              </a>
            <?php endif; ?>

            <?php if (!empty($row['btn_text2'])): ?>
              <a href="<?= htmlspecialchars($row['btn_link2'] ?? '#'); ?>" 
                 class="btn btn-outline-light btn-lg px-4 py-2 hero-btn-outline">
                 <?= htmlspecialchars($row['btn_text2']); ?>
              </a>
            <?php endif; ?>
          </div>
        </div>
      <?php 
          $first = false;
        endwhile;
      else: 
      ?>
        <!-- Default Slide (if no data found) -->
        <div class="carousel-item active">
          <img src="assets/img/default-slider.jpg" class="d-block w-100" alt="Default" style="object-fit: cover; height: 600px;">
          <div class="carousel-caption d-none d-md-block fadeInUp">
            <h1 class="text-white fw-bold display-4 mb-3">Welcome to Our School</h1>
            <p class="lead mb-4">Default subtitle goes here.</p>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Carousel Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</section>

<!-- Custom Slider Styling -->
<style>
  /* Fade-in animation for captions */
  @keyframes fadeInUp {
    from {opacity: 0; transform: translateY(40px);}
    to {opacity: 1; transform: translateY(0);}
  }
  .fadeInUp {
    animation: fadeInUp 1.5s ease-in-out;
  }

  /* Caption positioning */
  .carousel-caption {
    bottom: 20%;
    text-shadow: 0 2px 8px rgba(0,0,0,0.6);
  }

  /* Main button style inside slider */
  .hero-btn {
    background: linear-gradient(90deg, #ff8800, #ff6600);
    border: none;
    font-weight: 500;
    color: #fff;
    transition: all 0.4s ease;
    box-shadow: 0 4px 12px rgba(255, 136, 0, 0.4);
  }
  .hero-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(255, 136, 0, 0.6);
    background: linear-gradient(90deg, #ff6600, #ff4400);
    color: #fff;
  }

  /* Outline button style */
  .hero-btn-outline {
    border: 2px solid #fff;
    color: #fff;
    transition: all 0.4s ease;
  }
  .hero-btn-outline:hover {
    background-color: #ff8800;
    border-color: #ff8800;
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(255, 136, 0, 0.6);
  }

  /* Optional control button style */
  .carousel-control-prev-icon,
  .carousel-control-next-icon {
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.4));
  }

  /* For smoother transition between slides */
  .carousel-item {
    transition: opacity 1s ease-in-out;
  }
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    <!-- Facilities Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                    <h1 class="mb-3">School Facilities</h1>
                    <p>Eirmod sed ipsum dolor sit rebum labore magna erat. Tempor ut dolore lorem kasd vero ipsum sit eirmod sit. Ipsum diam justo sed rebum vero dolor duo.</p>
                </div>
                <div class="row g-4">
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="facility-item">
                            <div class="facility-icon bg-primary">
                                <span class="bg-primary"></span>
                                <i class="fa fa-bus-alt fa-3x text-primary"></i>
                                <span class="bg-primary"></span>
                            </div>
                            <div class="facility-text bg-primary">
                                <h3 class="text-primary mb-3">School Bus</h3>
                                <p class="mb-0">Eirmod sed ipsum dolor sit rebum magna erat lorem kasd vero ipsum sit</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="facility-item">
                            <div class="facility-icon bg-success">
                                <span class="bg-success"></span>
                                <i class="fa fa-futbol fa-3x text-success"></i>
                                <span class="bg-success"></span>
                            </div>
                            <div class="facility-text bg-success">
                                <h3 class="text-success mb-3">Playground</h3>
                                <p class="mb-0">Eirmod sed ipsum dolor sit rebum magna erat lorem kasd vero ipsum sit</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="facility-item">
                            <div class="facility-icon bg-warning">
                                <span class="bg-warning"></span>
                                <i class="fa fa-home fa-3x text-warning"></i>
                                <span class="bg-warning"></span>
                            </div>
                            <div class="facility-text bg-warning">
                                <h3 class="text-warning mb-3">Healthy Canteen</h3>
                                <p class="mb-0">Eirmod sed ipsum dolor sit rebum magna erat lorem kasd vero ipsum sit</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                        <div class="facility-item">
                            <div class="facility-icon bg-info">
                                <span class="bg-info"></span>
                                <i class="fa fa-chalkboard-teacher fa-3x text-info"></i>
                                <span class="bg-info"></span>
                            </div>
                            <div class="facility-text bg-info">
                                <h3 class="text-info mb-3">Positive Learning</h3>
                                <p class="mb-0">Eirmod sed ipsum dolor sit rebum magna erat lorem kasd vero ipsum sit</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Facilities End -->


        <!-- About Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                        <h1 class="mb-4">Learn More About Our Work And Our Cultural Activities</h1>
                        <p>Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos. Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo magna dolore erat amet</p>
                        <p class="mb-4">Stet no et lorem dolor et diam, amet duo ut dolore vero eos. No stet est diam rebum amet diam ipsum. Clita clita labore, dolor duo nonumy clita sit at, sed sit sanctus dolor eos, ipsum labore duo duo sit no sea diam. Et dolor et kasd ea. Eirmod diam at dolor est vero nonumy magna.</p>
                        <div class="row g-4 align-items-center">
                            <div class="col-sm-6">
                                <a class="btn btn-primary rounded-pill py-3 px-5 read-btn" href="about.php">Read More</a>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center profile-hover">
                                    <img class="rounded-circle flex-shrink-0 profile-img" 
                                        src="img/userr.jpg" 
                                        alt="Profile" 
                                        style="width: 45px; height: 45px;">
                                    <div class="ms-3">
                                        <h6 class="text-primary mb-1 profile-name">Sana TARIQ</h6>
                                        <small class="text-muted profile-role">WEB DEVELOPER</small>
                                    </div>
                                    </div>

                                    <style>
                                    /* Smooth transition for all hover elements */
                                    .profile-hover {
                                        transition: all 0.3s ease;
                                    }

                                    /* Image hover zoom & glow */
                                    .profile-img {
                                        transition: transform 0.4s ease, box-shadow 0.4s ease;
                                    }

                                    .profile-hover:hover .profile-img {
                                        transform: scale(1.1);
                                        box-shadow: 0 0 10px rgba(255, 136, 0, 0.6);
                                    }

                                    /* Name styling */
                                    .profile-name {
                                        font-family: "Poppins", sans-serif;
                                        font-weight: 600;
                                        letter-spacing: 0.5px;
                                        transition: color 0.3s ease;
                                    }

                                    .profile-hover:hover .profile-name {
                                        color: #ff8800 !important; /* Orange hover */
                                    }

                                    /* Role text subtle style */
                                    .profile-role {
                                        font-size: 0.85rem;
                                        letter-spacing: 0.3px;
                                    }

                                    /* Optional: add slight lift to the whole block */
                                    .profile-hover:hover {
                                        transform: translateY(-3px);
                                    }
                                    /* button */
                                     .read-btn {
                                        background-color: #0d6efd; /* Bootstrap primary default */
                                        border: none;
                                        transition: all 0.4s ease;
                                        font-weight: 500;
                                        box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
                                    }

                                    .read-btn:hover {
                                        background: linear-gradient(90deg, #ff8800, #ff6600);
                                        color: #fff !important;
                                        transform: translateY(-4px);
                                        box-shadow: 0 6px 15px rgba(255, 136, 0, 0.6);
                                    }
                                    </style>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 about-img wow fadeInUp" data-wow-delay="0.5s">
                        <div class="row">
                            <div class="col-12 text-center">
                                <img class="img-fluid w-75 rounded-circle bg-light p-3" src="img/about-1.jpg" alt="">
                            </div>
                            <div class="col-6 text-start" style="margin-top: -150px;">
                                <img class="img-fluid w-100 rounded-circle bg-light p-3" src="img/about-2.jpg" alt="">
                            </div>
                            <div class="col-6 text-end" style="margin-top: -150px;">
                                <img class="img-fluid w-100 rounded-circle bg-light p-3" src="img/about-3.jpg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->


        <!-- Call To Action Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="bg-light rounded">
                    <div class="row g-0">
                        <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s" style="min-height: 400px;">
                            <div class="position-relative h-100">
                                <img class="position-absolute w-100 h-100 rounded" src="img/call-to-action.jpg" style="object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                            <div class="h-100 d-flex flex-column justify-content-center p-5">
                                <h1 class="mb-4">Become A Teacher</h1>
                                <p class="mb-4">Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos.
                                    Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo magna dolore erat amet
                                </p>
                                <a class="btn btn-primary rounded-pill py-3 px-5 read-btn" href="about.php">Get Started Now<i class="fa fa-arrow-right ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Call To Action End -->

 <!-- Classes start  -->
  
<?php
include 'admin/config/dbC.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fetch 9 active classes with teacher name and image
$query = "SELECT c.*, t.name AS teacher_name, t.image AS teacher_image
          FROM classes c 
          LEFT JOIN teachers t ON c.teacher_id = t.id 
          ORDER BY c.id DESC 
          LIMIT 3";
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
/* Card Container */
.card {
  background-color: #ff8800;
  border-radius: 15px;
  overflow: hidden;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

/* Class Image */
.card-img-top {
  object-fit: cover;
  height: 220px;
  width: 100%;
  transition: transform 0.3s ease;
}
.card:hover .card-img-top {
  transform: scale(1.05);
}

/* Teacher Image */
.card-body img.rounded-circle {
  object-fit: cover;
  border: 2px solid #fff;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card-body img.rounded-circle:hover {
  transform: scale(1.1);
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Enroll Button */
.btn-enroll {
  background-color: #ff4400;
  color: #fff;
  border-radius: 50px;
  font-weight: 600;
  transition: all 0.3s ease;
}
.btn-enroll:hover {
  background-color: #e68a00;
  color: #fff;
  text-decoration: none;
}

/* Card Title & Text */
.card-title {
  font-size: 1.25rem;
  font-weight: 600;
}
.card-text {
  font-size: 0.95rem;
  color: #6c757d;
}

/* Class Details (Age/Time/Capacity) */
.card-body .d-flex.justify-content-around h6 {
  background-color: #ff8800;
  font-size: 0.85rem;
  font-weight: 600;
}
.card-body .d-flex.justify-content-around small {
  font-size: 0.8rem;
  color: #6c757d;
}

/* Price Badge */
.card span.bg-primary {
  font-size: 0.85rem;
  padding: 0.35rem 0.8rem;
  font-weight: 600;
}

/* Responsive Adjustments */
@media (max-width: 767px) {
  .card-body .d-flex.justify-content-around {
    flex-direction: column;
    gap: 0.5rem;
  }
}
/* Enroll Button */
.btn-enroll {
  background-color: #ff9800; /* default orange */
  color: #fff;
  border-radius: 50px;
  font-weight: 600;
  transition: all 0.3s ease;
}

.btn-enroll:hover {
  background-color: #e68a00; /* darker orange on hover */
  color: #fff;
  text-decoration: none;
}

</style>



<!-- Classes End -->


        <!-- Appointment Start -->
<?php
// require 'config/db.php';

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
                        <img class="img-fluid w-100 h-100" src="img/aa.jpg" alt="Appointment" style="object-fit: cover;">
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
<?php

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
<?php
// Include DB connection
// include __DIR__ . '/admin/config/db.php';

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

            <!-- Testimonial End -->
<!-- begin footer here -->
     <?php include 'partials/footer.php' ?>
    <!-- end footer here -->
