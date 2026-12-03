<?php
// Disable error reporting to avoid PHP errors being shown in the browser
error_reporting(0);  // Disable error reporting
ini_set('display_errors', 0);  // Hide errors
include('auth.php');

// Include SweetAlert2 library from CDN (above your script)
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.10/dist/sweetalert2.all.min.js"></script>';

// Database connection (replace with your actual connection details)
$host = 'localhost'; // Database host
$username = 'root';  // Database username
$password = '';  // Database password
$dbname = 'skilledu_dummy';    // Your database name


$conn = new mysqli($host, $username, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    // Show SweetAlert2 error message and stop execution
    echo '<script>
    window.onload = function() {
        Swal.fire({
            toast: true,
            icon: "error",
            title: "Database Connection Failed",
            position: "top-end", 
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        }).then(function() {
            window.location.href = "certificate-form.php"; // Redirect to the form page
        });
    }
</script>
';
    exit(); // Stop further execution after showing the alert
}

// Handle the form data after it's posted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input to prevent SQL injection
    $certificate_number = mysqli_real_escape_string($conn, $_POST['certificate_number']);
 $check_sql = "SELECT * FROM certifications WHERE certificate_id = '$certificate_number'";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        // Certificate ID already exists, show error message and stop execution
        echo '<script>
    window.onload = function() {
        Swal.fire({
            toast: true,
            icon: "error",
            title: "Certificate ID Already Exists",
            position: "top-end", // Position of the Toast
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        }).then(function() {
            window.location.href = "certificate-form.php"; // Redirect to the form page
        });
    }
</script>';
        exit(); // Stop further execution after showing the alert
    }
    // Handle file upload
    if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] == 0) {
        $file_name = $_FILES['certificate']['name'];  // Fixed issue with extra spaces
        $file_tmp = $_FILES['certificate']['tmp_name'];
        $file_size = $_FILES['certificate']['size'];
        $file_error = $_FILES['certificate']['error'];

        // Debugging: Check file upload error
        if ($file_error !== 0) {
            // echo 'File upload error: ' . $file_error;
            exit();
        }

        // Specify the directory to store uploaded files
        $upload_dir = 'uploads/';  // Relative path to the uploads folder
        $upload_path = $upload_dir . basename($file_name);

        // Check if the upload directory exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);  // Create the directory if it doesn't exist
        }

        // Debugging: Print out the temporary and final paths
        // echo 'Temporary File: ' . $file_tmp . '<br>';
        // echo 'Upload Path: ' . $upload_path . '<br>';

        // Move the uploaded file to the desired directory
        if (move_uploaded_file($file_tmp, $upload_path)) {
            // Only store the relative path (e.g., 'uploads/filename.pdf')
            $relative_path = $upload_path;
            // print_r($relative_path);  // Debugging: Check the path

            // Prepare the SQL query to insert the data (certificate_number and file path)
            $sql = "INSERT INTO certifications (pdf, certificate_id, status)
                    VALUES ('$relative_path', '$certificate_number', 1)";

            // Execute the query and check for success
            if ($conn->query($sql) === TRUE) {
                // Success: Show SweetAlert2 success message and redirect
                echo '<script>
    window.onload = function() {
        Swal.fire({
            toast: true,
            icon: "success",
            title: "Certification Created Successfully",
            position: "top-end", // Position of the Toast
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        }).then(function() {
            window.location.href = "certificate-form.php"; // Redirect to another page or the same form page
        });
    }
</script>';
                exit(); // Stop further execution after showing the alert
            } else {
                // SQL error: Show SweetAlert2 error message and stop execution
                echo '<script>
    window.onload = function() {
        Swal.fire({
            icon: "error",
            title: "Database Error",
            text: "<?php echo addslashes($conn->error); ?>", // Injecting PHP error message
            showConfirmButton: false,
            timer: 1500
        }).then(function() {
            window.location.href = "certificate-form.php"; // Redirect to the form page
        });
    }
</script>
';
                exit(); // Stop further execution after showing the alert
            }
        } else {
            // File upload failed: Show SweetAlert2 error message and stop execution
            echo '<script>
    window.onload = function() {
        Swal.fire({
            toast: true,
            icon: "error",
            title: "File Upload Failed",
            text: "There was an issue uploading your file. Please try again.",
            position: "top-end", // Adjust the position if necessary
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true
        }).then(function() {
            window.location.href = "certificate-form.php"; // Redirect to the form page
        });
    }
</script>
';
            exit(); // Stop further execution after showing the alert
        }
    } else {
        // No file uploaded or file error: Show SweetAlert2 error message and stop execution
        echo '<script>
    window.onload = function() {
        Swal.fire({
            toast: true,
            icon: "error",
            title: "No File Uploaded",
            text: "Please upload a certificate file.",
            position: "top-end", // You can adjust the position as needed
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true
        }).then(function() {
            window.location.href = "certificate-form.php"; // Redirect to the form page
        });
    }
</script>
';
        exit(); // Stop further execution after showing the alert
    }
}

// Close the database connection
$conn->close();
?>


<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Skilled.u - Generate Certificate</title>
   <meta name="keywords" content="education, future skills, programming, coding, skill development, HTML, CSS, ReactJS, in Ujjain, full stack development course, website development course, mobile app development">
    <meta name="description" content="Skilled.u - Empowering Future Developers">
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon/skilledU_Icon.png">
    <!-- Place favicon.ico in the root directory -->

    <!-- CSS here -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/flaticon-skillgro.css">
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/css/default-icons.css">
    <link rel="stylesheet" href="assets/css/select2.min.css">
    <link rel="stylesheet" href="assets/css/odometer.css">
    <link rel="stylesheet" href="assets/css/aos.css">
    <link rel="stylesheet" href="assets/css/spacing.css">
    <link rel="stylesheet" href="assets/css/tg-cursor.css">
    <link rel="stylesheet" href="assets/css/main.css">

    <!-- additional css  -->
    <link rel="stylesheet" href="assets/css/my_css.css">

    <!-- font awesome icons  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.10/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
          .footer__content .list-wrap li a.f_contact {
            color: #ffc224 !important;
        }
        .footer__content .list-wrap li a.f_contact:hover {
            color: #1c1ab8 !important;
        }
    </style>
  <link rel="stylesheet" href="assets/css/global-header-footer.css" />
</head>

<body>
<?php
?>
    <!--Preloader-->
    <div id="preloader">
        <div id="loader" class="loader">
            <div class="loader-container">
                <div class="loader-icon"><img src="assets/img/logo/skilledU_Logo.png" alt="Preloader"></div>
            </div>
        </div>
    </div>
    <!--Preloader-end -->

    <!-- Scroll-top -->
    <button class="scroll__top scroll-to-target" data-target="html">
        <i class="tg-flaticon-arrowhead-up"></i>
    </button>
    <!-- Scroll-top-end-->

    <!-- header-area -->

    <header>
    <div class="tg-header__top">
      <div class="container custom-container">
        <div class="row">
          <div class="col-lg-6">
            <ul class="tg-header__top-info list-wrap" style="margin-left: 20px;">
              <li>
                <img src="assets/img/icons/map_marker.svg" alt="Icon" />
                <span><a href="https://maps.app.goo.gl/TMc6gjPbDTMm1KPX7" target="_blank">201 , Navkar Complex ,Teen
                    Batti Chauraha , Ujjain, MP</a></span>
              </li>
              <li>
                <img src="assets/img/icons/envelope.svg" alt="Icon" />
                <a href="mailto:info@skilledu.in">info@skilledu.in</a>
              </li>
            </ul>
          </div>
          <div class="col-lg-6">
            <div class="tg-header__top-right" style="margin-right: 20px;">
              <div class="tg-header__phone">
                <img src="assets/img/icons/phone.svg" alt="Icon" />Call us:
                <a href="tel:+918989099962">+91 89890 99962</a>
              </div>
              <ul class="tg-header__top-social list-wrap">
                <li>Follow Us On :</li>
                <li>
                  <a href="https://www.facebook.com/profile.php?id=61556212776038&sfnsn=wa"><i
                      class="fab fa-facebook-f"></i></a>
                </li>
                <li>
                  <a href="https://wa.me/+918989099962?text=I%20want%20to%20code" target="_blank"><i
                      class="fab fa-whatsapp"></i></a>
                </li>
                <li>
                  <a href="https://www.linkedin.com/company/skilled-u/" aria-label="SkillEdU on LinkedIn"><i
                      class="fab fa-linkedin-in"></i></a>
                </li>
                <li>
                  <a href="https://www.instagram.com/skilled.u_" aria-label="SkillEdU on Instagram"><i
                      class="fab fa-instagram"></i></a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div id="header-fixed-height"></div>
    <div id="sticky-header" class="tg-header__area py-1">
      <div class="container custom-container">
        <div class="row">
          <div class="col-12">
            <div class="tgmenu__wrap">
              <nav class="tgmenu__nav">
                <div class="logo">
                  <a href="index.html"><img src="assets/img/logo/skilledU_Logo.png" alt="Logo"
                      style="margin-left: 20px;" /></a>
                </div>
                <div class="tgmenu__navbar-wrap tgmenu__navbar-wrap-my tgmenu__main-menu d-none d-xl-flex">
                  <ul class="navigation">
                    <li class="menu-item"><a href="all-courses.html">All Courses</a></li>
                    <li class="menu-item">
                      <a href="contact.html">Contact US</a>
                    </li>
                    <li class="menu-item">
                      <a href="ceremony.html">Events</a>
                    </li>
                    <li class="menu-item">
                      <a href="About.html">About Us</a>
                    </li>
                  </ul>
                </div>

                <div class="tgmenu__action">
                  <ul class="list-wrap" style="margin-right: 20px;">

                    <li class="header-btn login-btn">
                      <a href="tel:+918989099962" class="btn">
                        <i class="fa fa-phone px-2"></i>Call Us</a>
                    </li>

                    <li class="header-btn login-btn">
                      <a href="https://wa.me/+918989099962?text=I%20want%20to%20code" target="_blank" class="btn"><i
                          class="fab fa-whatsapp px-2"></i>whatsApp Us</a>
                    </li>
                  </ul>
                </div>
                <div class="mobile-nav-toggler" role="button" tabindex="0" aria-label="Toggle navigation menu">
                  <i class="tg-flaticon-menu-1"></i>
                </div>
              </nav>
            </div>
            <!-- Mobile Menu  -->
            <div class="tgmobile__menu">
              <nav class="tgmobile__menu-box">
                <div class="close-btn" role="button" tabindex="0" aria-label="Close navigation menu">
                  <i class="tg-flaticon-close-1"></i>
                </div>
                <div class="nav-logo"><a href="index.html"><img src="assets/img/logo/skilledU_Logo.png"
                      alt="Logo" /></a>
                </div>
                <!--<div class="tgmobile__search">-->
                <!--    <form action=" #">-->
                <!--        <input type="text" placeholder="Search here...">-->
                <!--        <button><i class="fas fa-search"></i></button>-->
                <!--    </form>-->
                <!--</div>-->
                <div class="tgmobile__menu-outer">
                  <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                </div>
                <div class="social-links">
                  <ul class="list-wrap">
                    <li><a href="https://www.facebook.com/profile.php?id=61556212776038&sfnsn=wa"><i
                          class="fab fa-facebook-f"></i></a></li>
                    <li><a href="https://wa.me/+918989099962?text=I%20want%20to%20code" target="_blank"><i
                          class="fab fa-whatsapp"></i></a></li>
                    <li><a href="https://www.instagram.com/skilled.u_?igsh=M2Y4djB6dXVzb2xx"><i
                          class="fab fa-instagram"></i></a></li>
                    <li><a href="https://www.linkedin.com/company/skilled-u/" aria-label="SkillEdU on LinkedIn"><i
                          class="fab fa-linkedin-in"></i></a>
                    </li>
                    <!--<li><a href="#"><i class="fab fa-youtube"></i></a></li>-->
                  </ul>
                </div>
              </nav>
            </div>
            <div class="tgmobile__menu-backdrop"></div>
            <!-- End Mobile Menu -->
          </div>
        </div>
      </div>
    </div>
  </header>
    <!-- header-area-end -->



    <!-- main-area -->
    <main class="main-area fix">

        <!-- breadcrumb-area -->
        <section class="breadcrumb__area breadcrumb__bg bread_bg" >
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumb__content">
                            <h3 class="title">Create Certificate</h3>
                            <nav class="breadcrumb">
                                <span property="itemListElement" typeof="ListItem">
                                    <a href="index.html">Home</a>
                                </span>
                                <span class="breadcrumb-separator"><i class="fas fa-angle-right"></i></span>
                                <span property="itemListElement" typeof="ListItem">Create Certificate</span>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="breadcrumb__shape-wrap">
                <img src="assets/img/others/breadcrumb_shape01.svg" alt="img" class="alltuchtopdown">
                <img src="assets/img/others/breadcrumb_shape02.svg" alt="img" data-aos="fade-right" data-aos-delay="300">
                <img src="assets/img/others/breadcrumb_shape03.svg" alt="img" data-aos="fade-up" data-aos-delay="400">
                <img src="assets/img/others/breadcrumb_shape04.svg" alt="img" data-aos="fade-down-left" data-aos-delay="400">
                <img src="assets/img/others/breadcrumb_shape05.svg" alt="img" data-aos="fade-left" data-aos-delay="400">
            </div>
        </section>
        <!-- breadcrumb-area-end -->

        <!-- Add Certificate form code here -->

        <section id="certification-form" class="certification-area pt-120 pb-120">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 offset-lg-3">
                        <div class="section-title text-center mb-60">
                            <h2>Stunning Certificates Instantly!</h2>
                            <p>Design and personalize certificates effortlessly. 
                            Perfect for achievements, events, and special recognitions!</p>
                        </div>
                        <div class="certification-form-wrapper">
                           
        
                            <form action="certificate-form.php" method="POST" id="certification_form" enctype="multipart/form-data">
                                <!-- Certificate Number -->
                                <div class="form-group">
                                    <label for="recipient-name">Certificate Number</label>
                                    <input type="text" id="recipient-name" name="certificate_number" class="form-control" placeholder="Enter Certificate Number">
                                    <small id="certificate-number-error" class="text-danger"></small>
                                </div>
                            
                                <!-- Certificate File -->
                                <div class="form-group">
                                    <label for="certificate-name">Certificate</label>
                                    <input type="file" id="certificate-name" name="certificate" class="form-control" accept=".pdf">
                                    <small id="certificate-error" class="text-danger"></small>
                                </div>
                            
                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
        
        
        
        
        
        
        
        
        
                        </div>
                    </div>
                </div>
            </div>
        </section>



    </main>
    <!-- main-area-end -->



    <!-- footer-area -->
    <footer class="footer__area">
    <div class="footer__top">
      <div class="container">
        <div class="row">
          <!-- Col 1: About Skilled.u -->
          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
            <div class="footer__widget">
              <div class="logo logo_footer">
                <a href="index.html"><img src="assets/img/logo/Skilledu_Logo_White2.png" alt="Skilled.u Logo"
                    style="height: 120px;" /></a>
              </div>
              <div class="footer__content">
                <p>
                  Skilled.u aims to empower learners nationwide in frontend,
                  backend development, machine learning, and more.
                </p>
              </div>
            </div>
          </div>

          <!-- Col 2: Quick Links -->
          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
            <div class="footer__widget">
              <h4 class="footer__widget-title">Quick Links</h4>
              <div class="footer__link">
                <ul class="list-wrap">
                  <li><a href="contact.html">Contact Us</a></li>
                  <li><a href="About.html">About Us</a></li>
                  <li><a href="career-internship.html">Career & Internship</a></li>
                  <li><a href="index.html#faq">FAQ</a></li>
                  <li><a href="https://sss.skilledu.in">SSS</a></li>
                  <li><a href="certificate-detail.php">Verify Certificate</a></li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Col 3: Get In Touch -->
          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
            <div class="footer__widget">
              <h4 class="footer__widget-title">Get In Touch</h4>
              <div class="footer__contact-content">
                <div class="footer__content">
                  <ul class="list-wrap">
                    <li>
                      <a class="f_contact" href="https://maps.app.goo.gl/TMc6gjPbDTMm1KPX7" target="_blank">201, Navkar
                        Complex, Teen Batti Chauraha, Ujjain MP 456010</a>
                    </li>
                    <li>
                      <a class="f_contact" href="tel:+918989099962">+91 89890 99962</a>
                    </li>
                    <li>
                      <a class="f_contact" href="mailto:info@skilledu.in">info@skilledu.in</a>
                    </li>
                  </ul>
                </div>

                <ul class="list-wrap footer__social">
                  <li>
                    <a href="https://www.linkedin.com/company/skilled-u/" target="_blank" aria-label="LinkedIn"><i
                        class="fab fa-linkedin-in"></i></a>
                  </li>
                  <li>
                    <a href="https://www.facebook.com/profile.php?id=61556212776038&sfnsn=wa" target="_blank"
                      aria-label="Facebook">
                      <svg width="8" height="17" viewBox="0 0 8 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                          d="M5 5.65773V3.60037C5 3.03254 5.448 2.5717 6 2.5717H7V0H5C3.343 0 2 1.38152 2 3.08603V5.65773H0V8.22943H2V16.4589H5V8.22943H7L8 5.65773H5Z"
                          fill="currentColor" />
                      </svg>
                    </a>
                  </li>
                  <li>
                    <a href="https://wa.me/+918989099962?text=I%20want%20to%20code" target="_blank"
                      aria-label="WhatsApp">
                      <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                          d="M7.50187 0H7.49813C3.36281 0 0 3.36375 0 7.5C0 9.14062 0.52875 10.6613 1.42781 11.8959L0.493125 14.6822L3.37594 13.7606C4.56187 14.5463 5.97656 15 7.50187 15C11.6372 15 15 11.6353 15 7.5C15 3.36469 11.6372 0 7.50187 0ZM11.8659 10.5909C11.685 11.1019 10.9669 11.5256 10.3941 11.6494C10.0022 11.7328 9.49031 11.7994 7.76719 11.085C5.56312 10.1719 4.14375 7.93219 4.03312 7.78687C3.92719 7.64156 3.1425 6.60094 3.1425 5.52469C3.1425 4.44844 3.68906 3.92438 3.90938 3.69938C4.09031 3.51469 4.38937 3.43031 4.67625 3.43031C4.76906 3.43031 4.8525 3.435 4.9275 3.43875C5.14781 3.44812 5.25844 3.46125 5.40375 3.80906C5.58469 4.245 6.02531 5.32125 6.07781 5.43188C6.13125 5.5425 6.18469 5.6925 6.10969 5.83781C6.03938 5.98781 5.9775 6.05437 5.86687 6.18187C5.75625 6.30937 5.65125 6.40688 5.54062 6.54375C5.43937 6.66281 5.325 6.79031 5.4525 7.01063C5.58 7.22625 6.02063 7.94531 6.66937 8.52281C7.50656 9.26812 8.18531 9.50625 8.42812 9.6075C8.60906 9.6825 8.82469 9.66469 8.95687 9.52406C9.12469 9.34313 9.33187 9.04313 9.54281 8.74781C9.69281 8.53594 9.88219 8.50969 10.0809 8.58469C10.2834 8.655 11.355 9.18469 11.5753 9.29437C11.7956 9.405 11.9409 9.4575 11.9944 9.55031C12.0469 9.64313 12.0469 10.0791 11.8659 10.5909Z"
                          fill="currentColor" />
                      </svg>
                    </a>
                  </li>
                  <li>
                    <a href="https://www.instagram.com/skilled.u_/" target="_blank" aria-label="Instagram"><i
                        class="fab fa-instagram"></i></a>
                  </li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Col 4: Our Location & Map -->
          <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
            <div class="footer__widget">
              <h4 class="footer__widget-title">Our Location</h4>
              <div class="footer__map-wrapper">
                <iframe
                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3667.8126686437645!2d75.78882589999999!3d23.177036299999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xde22d6ed4c1dceb%3A0x386b788349ba3f7b!2sSkilled.u!5e0!3m2!1sen!2sin!4v1733901595669!5m2!1sen!2sin"
                  allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer__bottom">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-7 col-12 text-center text-md-start mb-2 mb-md-0">
            <div class="copy-right-text">
              <p>
                &copy; 2026 <a href="index.html">Skilled.u</a> All rights reserved.
              </p>
            </div>
          </div>
          <div class="col-md-5 col-12 text-center text-md-end">
            <div class="footer__bottom-menu">
              <ul class="list-wrap">
                <li><a href="Term-of-Use.html">Term of Use</a></li>
                <li><a href="Privacy-Policy.html">Privacy Policy</a></li>
                <li><a href="Refund-Policy.html">Refund Policy</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>
    <!-- footer-area-end -->
 <script>
        // Check if the current URL path is '/certificate-form'
        // if (window.location.pathname === '/certificate-form') {
        //     // Redirect to the correct URL
        //     window.location.href = "https://skilledu.in/certificate-form.php";
        // }
    </script>

<script>
document.getElementById('certification_form').addEventListener('submit', function(event) {
    event.preventDefault();  // Prevent the form from submitting immediately

    // Get form elements
    let certificateNumber = document.getElementById('recipient-name').value.trim();
    let certificateFile = document.getElementById('certificate-name').files.length;

    // Clear previous error messages
    document.getElementById('certificate-number-error').innerText = '';
    document.getElementById('certificate-error').innerText = '';

    let isValid = true;

    // Validate Certificate Number
     if (certificateNumber === "") {
        document.getElementById('certificate-number-error').innerText = "Certificate Number is required.";
        isValid = false;
    }
    // Step 2: Validate first two digits are 'SU'
    else if (!certificateNumber.startsWith('SU')) {
        document.getElementById('certificate-number-error').innerText = "Certificate Number must start with 'SU'.";
        isValid = false;
    }
    // Step 3: Check if the part after 'SU' is at least 3 digits long
    else {
        var remainingDigits = certificateNumber.slice(2);  // Remove 'SU' from the start
        
        // Check if the remaining part has at least 3 digits
        if (remainingDigits.length < 3 || isNaN(remainingDigits.slice(0, 3))) {
            document.getElementById('certificate-number-error').innerText = "Certificate Number should have at least 3 digits after 'SU'.";
            isValid = false;
        } else {
            // Step 4: Validate total length (should be exactly 7 characters)
            if (certificateNumber.length <= 7) {
                document.getElementById('certificate-number-error').innerText = "Certificate Number should be grather than 7.";
                isValid = false;
            }
        }
    }
    

    // Validate Certificate File
    if (certificateFile === 0) {
        document.getElementById('certificate-error').innerText = "Certificate file is required.";
        isValid = false;
    }

    // If validation passes, manually submit the form
    if (isValid) {
        var form = document.getElementById('certification_form');
        form.submit();  // This triggers the form submission to "submit_certification.php"
    }
});
</script>


    <!-- JS here -->
    <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/imagesloaded.pkgd.min.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/jquery.odometer.min.js"></script>
    <script src="assets/js/jquery.appear.js"></script>
    <script src="assets/js/tween-max.min.js"></script>
    <script src="assets/js/select2.min.js"></script>
    <script src="assets/js/swiper-bundle.min.js"></script>
    <script src="assets/js/jquery.marquee.min.js"></script>
    <script src="assets/js/tg-cursor.min.js"></script>
    <script src="assets/js/vivus.min.js"></script>
    <script src="assets/js/ajax-form.js"></script>
    <script src="assets/js/svg-inject.min.js"></script>
    <script src="assets/js/jquery.circleType.js"></script>
    <script src="assets/js/jquery.lettering.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/aos.js"></script>
    <script src="assets/js/main.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.10/dist/sweetalert2.all.min.js"></script>
    <script>
        SVGInject(document.querySelectorAll("img.injectable"));
    </script>
</body>

</html>