<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Kider - Preschool Website Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@600&family=Lobster+Two:wght@700&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg bg-white navbar-light shadow-sm sticky-top px-4 px-lg-5 py-lg-0">
  <a href="index.php" class="navbar-brand">
      <a href="index.php" class="navbar-brand logo-text d-flex align-items-center">
  <i class="fa fa-book-reader me-3 text-warning"></i>
  <h1 class="m-0 text-primary">Kider</h1>
</a>
  <button
    type="button"
    class="navbar-toggler"
    data-bs-toggle="collapse"
    data-bs-target="#navbarCollapse"
  >
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarCollapse">
    <div class="navbar-nav mx-auto">
      <a href="index.php" class="nav-item nav-link active">Home</a>
      <a href="about.php" class="nav-item nav-link">About Us</a>
      <a href="classes.php" class="nav-item nav-link">Classes</a>
      <div class="nav-item dropdown">
        <a
          href="#"
          class="nav-link dropdown-toggle"
          data-bs-toggle="dropdown"
        >
          Pages
        </a>
        <div
          class="dropdown-menu rounded-0 rounded-bottom border-0 shadow-sm m-0"
        >
          <a href="facility.php" class="dropdown-item">School Facilities</a>
          <a href="team.php" class="dropdown-item">Popular Teachers</a>
          <a href="call-to-action.php" class="dropdown-item"
            >Become A Teacher</a
          >
          <a href="appointment.php" class="dropdown-item">Make Appointment</a>
          <a href="testimonial.php" class="dropdown-item">Testimonial</a>
          <a href="404.php" class="dropdown-item">404 Error</a>
        </div>
      </div>
      <a href="contact.php" class="nav-item nav-link">Contact Us</a>
    </div>
    <a
      href="https://youtu.be/j39pxAWvYek?si=ToWF9zb-fYzWzUVZ"
        class="btn btn-warning text-white rounded-pill px-3 d-none d-lg-block join-btn"            >
          Join Us<i class="fa fa-arrow-right ms-3"></i>
     </a>
  </div>
</nav>
<!-- Navbar End -->

<!-- Custom CSS -->
<style>
  /* Smooth hover color transition */
  .navbar-nav .nav-link {
    color: #333 !important;
    font-weight: 500;
    transition: all 0.3s ease;
  }

  .navbar-nav .nav-link:hover,
  .navbar-nav .nav-link.active {
    color: #ff8800 !important; /* Orange hover */
  }

  /* Dropdown hover styling */
  .dropdown-menu .dropdown-item:hover {
    background-color: #ffe5cc;
    color: #ff6600 !important;
  }

  /* Button hover effect */
  .btn-warning:hover {
    background-color: #ff6600 !important;
    color: #fff !important;
  }

  /* Navbar shadow & spacing */
  .navbar {
    border-bottom: 2px solid #ff8800;
  }
    /* Logo hover orange effect */
  .logo-text {
    text-decoration: none;
    transition: all 0.3s ease;
  }

  .logo-text h1 {
    transition: color 0.3s ease;
  }

  .logo-text:hover h1 {
    color: #ff8800 !important; /* orange hover */
  }

  .logo-text:hover i {
    color: #ff8800 !important; /* icon also orange on hover */
  }
   /* Base button animation setup */
  .join-btn {
    position: relative;
    overflow: hidden;
    font-weight: 500;
    letter-spacing: 0.5px;
    transition: all 0.4s ease-in-out;
    box-shadow: 0 4px 10px rgba(255, 136, 0, 0.3);
  }

  /* Orange gradient background hover */
  .join-btn:hover {
    background: linear-gradient(90deg, #ff8800, #ff6600);
    color: #fff !important;
    box-shadow: 0 6px 15px rgba(255, 136, 0, 0.5);
    transform: translateY(-2px);
  }

  /* Smooth arrow slide animation */
  .join-btn i {
    transition: transform 0.4s ease;
  }

  .join-btn:hover i {
    transform: translateX(6px);
  }

  /* Optional subtle glow pulse */
  @keyframes pulse-glow {
    0% {
      box-shadow: 0 0 0 rgba(255, 136, 0, 0.5);
    }
    50% {
      box-shadow: 0 0 20px rgba(255, 136, 0, 0.7);
    }
    100% {
      box-shadow: 0 0 0 rgba(255, 136, 0, 0.5);
    }
  }

  .join-btn:hover {
    animation: pulse-glow 1.2s infinite;
  }
</style>




