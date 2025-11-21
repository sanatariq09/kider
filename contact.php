 <!-- begin header here -->
<?php include 'partials/header.php'?>
<!-- end header here -->

<?php
include 'config/db.php'; // adjust if your db path is different

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $subject  = trim($_POST['subject']);
    $message  = trim($_POST['message']);

    if ($name && $email && $subject && $message) {
        $stmt = $conn->prepare("INSERT INTO contact_message (name, email, subject, message, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        if ($stmt->execute()) {
            $success = "✅ Your message has been sent successfully!";
        } else {
            $error = "❌ Something went wrong! Please try again later.";
        }
        $stmt->close();
    } else {
        $error = "⚠️ Please fill all required fields.";
    }
}
?>

<!-- Contact Start -->
<div class="container-xxl py-5">
  <div class="container">
    <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
      <h1 class="mb-3">Get In Touch</h1>
      <p>Eirmod sed ipsum dolor sit rebum labore magna erat. Tempor ut dolore lorem kasd vero ipsum sit
        eirmod sit. Ipsum diam justo sed rebum vero dolor duo.</p>
    </div>

    <!-- Dynamic success/error alerts -->
    <?php if ($success): ?>
      <div class="alert alert-success text-center fw-semibold"><?= $success; ?></div>
    <?php elseif ($error): ?>
      <div class="alert alert-danger text-center fw-semibold"><?= $error; ?></div>
    <?php endif; ?>

    <div class="row g-4 mb-5">
      <div class="col-md-6 col-lg-4 text-center wow fadeInUp" data-wow-delay="0.1s">
        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 75px; height: 75px;">
          <i class="fa fa-map-marker-alt fa-2x text-primary"></i>
        </div>
        <h6>Al-Fateem Academy, Post Office karachi</h6>
      </div>
      <div class="col-md-6 col-lg-4 text-center wow fadeInUp" data-wow-delay="0.3s">
        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 75px; height: 75px;">
          <i class="fa fa-envelope-open fa-2x text-primary"></i>
        </div>
        <h6>AL-fateemAcademy@gmail.com</h6>
      </div>
      <div class="col-md-6 col-lg-4 text-center wow fadeInUp" data-wow-delay="0.5s">
        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 75px; height: 75px;">
          <i class="fa fa-phone-alt fa-2x text-primary"></i>
        </div>
        <h6>+012 345 6789</h6>
      </div>
    </div>

    <div class="bg-light rounded">
      <div class="row g-0">
        <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
          <div class="h-100 d-flex flex-column justify-content-center p-5">
            <p class="mb-4">Fill out the form below and we’ll get back to you soon.</p>

            <!-- Dynamic contact form -->
            <form method="POST" action="">
              <div class="row g-3">
                <div class="col-sm-12">
                  <div class="form-floating">
                    <input type="text" class="form-control border-0" id="name" name="name" placeholder="Your Name" required>
                    <label for="name">Your Name</label>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-floating">
                    <input type="email" class="form-control border-0" id="email" name="email" placeholder="Your Email" required>
                    <label for="email">Your Email</label>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-floating">
                    <input type="text" class="form-control border-0" id="subject" name="subject" placeholder="Subject" required>
                    <label for="subject">Subject</label>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-floating">
                    <textarea class="form-control border-0" placeholder="Leave a message here" id="message" name="message" style="height: 100px" required></textarea>
                    <label for="message">Message</label>
                  </div>
                </div>
                <div class="col-12">
                  <button class="btn btn-primary w-100 py-3" type="submit">Send Message</button>
                </div>
              </div>
            </form>

          </div>
        </div>

        <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.404497976901!2d66.99895027460164!3d24.85003077793612!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e01777bd7b3%3A0x894b5cdbd0d13dc3!2sAl-Fateem%20Academy%20-%20Web%20Development%20Course%20Training%20Institute!5e0!3m2!1sen!2s!4v1761339696011!5m2!1sen!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Contact End -->
                       <!-- <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s" style="min-height: 400px;">
  <div class="position-relative h-100">
    <iframe 
      class="position-relative rounded w-100 h-100"
      src="Al-Fateem Academy, Post Office, Office #91, Falak Corporate City, Near Pakistan, Railway Rd, کراچی 72500" 
      style="border:0; min-height: 400px;" 
      allowfullscreen="" 
      loading="lazy" 
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </div>
</div> -->

                    </div>
                </div>
            </div>
        </div>
        <!-- Contact End -->
<!-- begin footer here -->
     <?php include 'partials/footer.php' ?>
    <!-- end footer here -->
