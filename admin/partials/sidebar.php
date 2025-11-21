 <!-- BEGIN CONTENT -->
<div class="page-container row-fluid">
    <!-- BEGIN SIDEBAR -->
    <!-- BEGIN MENU -->
    <div class="page-sidebar" id="main-menu"> 
          <div class="page-sidebar-wrapper" id="main-menu-wrapper">
        <!-- BEGIN MINI-PROFILE -->
        <div class="user-info-wrapper"> 
            <div class="profile-wrapper">
                <img src="assets/img/aa.jpeg" alt="" data-src="assets/img/aa.jpeg" data-src-retina="assets/img/aa.jpeg" width="50" height="50" />
            </div>
            <div class="user-info">
                <div class="greeting">Welcome</div>
                <div class="username"><span class="semi-bold">Sana Tariq</span></div>
            </div>
        </div>
        <!-- END MINI-PROFILE -->
        <!-- BEGIN SIDEBAR MENU --> 
        <p class="menu-title fw-18px"></p>
        <ul>
            <li class="start active"><a href="sliders.php"><i class="fa fa-users"></i><span class="title">Slider</span><span class="selected"></span></a></li>
            <!-- <li class="start active"><a href="teachers.php"><i class="fa fa-tasks"></i><span class="title">Teachers</span><span class="selected"></span></a></li>
            <li class="start active"><a href="Classes.php"><i class="fa fa-film"></i><span class="title">Classes</span><span class="selected"></span></a></li>
            <li class="start active"><a href="students.php"><i class="fa fa-check-square-o"></i><span class="title">Students</span><span class="selected"></span></a></li> -->
            <?php
                $currentPage = basename($_SERVER['PHP_SELF']);
                ?>

                <ul class="sidebar-menu">
                    <li class="start <?php echo ($currentPage == 'teachers.php' || $currentPage == 'students.php' || $currentPage == 'classes.php') ? 'active open' : ''; ?>">
                        <a href="teachers.php">
                            <i class="fa fa-tasks"></i>
                            <span class="title">Teachers</span>
                            <span class="selected"></span>
                            <span class="arrow <?php echo ($currentPage == 'teachers.php' || $currentPage == 'students.php' || $currentPage == 'classes.php') ? 'open' : ''; ?>"></span>
                        </a>
                        <ul class="sub-menu" style="<?php echo ($currentPage == 'teachers.php' || $currentPage == 'students.php' || $currentPage == 'classes.php') ? 'display: block;' : 'display: none;'; ?>">
                            <li class="<?php echo ($currentPage == 'teachers.php') ? 'active' : ''; ?>">
                                <a href="teachers.php"><i class="fa fa-tasks"></i> Teachers</a>
                            </li>
                            <li class="<?php echo ($currentPage == 'classes.php') ? 'active' : ''; ?>">
                                <a href="classes.php"><i class="fa fa-film"></i> Classes</a>
                            </li>
                            <li class="<?php echo ($currentPage == 'students.php') ? 'active' : ''; ?>">
                                <a href="students.php"><i class="fa fa-check-square-o"></i> Students</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            <li class="start active"><a href="appointments.php"><i class="fa fa-user"></i><span class="title">Appointments</span><span class="selected"></span></a></li>
            <li class="start active"><a href="enrollments.php"><i class="fa fa-user"></i><span class="title">Enrollments</span><span class="selected"></span></a></li>
            <li class="start active"><a href="testimonials.php"><i class="fa fa-user"></i><span class="title">Testimonials</span><span class="selected"></span></a></li>
            <li class="start active"><a href="Contact.php"><i class="fa fa-user"></i><span class="title">Contact Us</span><span class="selected"></span></a></li>
        </ul>
        <!-- END SIDEBAR MENU -->
    </div>
    </div>
    <!-- END MENU -->
    <!-- BEGIN SIDEBAR FOOTER WIDGET -->
    <div class="footer-widget">     
       <a href="http://www.alfateemacademy.com" target="_blank"> Al-Fateem Academy  <small>&reg;</small> </a>
    </div>
    <!-- END SIDEBAR FOOTER WIDGET -->
    <!-- END SIDEBAR --> 
 