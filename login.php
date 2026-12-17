<?php

session_start();

$host = 'localhost';
$username = 'root';  // Database username
$password = '';  // Database password
$dbname = 'skilledu_dummy';    // Your database name


$conn = new mysqli($host, $username, $password, $dbname);

$errorMessage = '';  // Initialize error message
$passwordError = ''; // Initialize password error message

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validate the input
    if (empty($username) || empty($password)) {
        $errorMessage = "Username and password are required.";
    } else {
    
        $query = "SELECT id, email, password FROM users WHERE email = ?";
        if ($stmt = $conn->prepare($query)) {
            $stmt->bind_param("s", $username); 
            $stmt->execute();
            $stmt->store_result();

            
            if ($stmt->num_rows > 0) {
                $stmt->bind_result($id, $db_email, $db_password);
                $stmt->fetch();

              
                if (password_verify($password, $db_password)) {
                    // Successful login
                    $_SESSION['user_id'] = $id;    
                    $_SESSION['email'] = $db_email;
                    
                    header("Location: certificate-form.php");
                    exit();
                } else {
                    // Incorrect password
                    $passwordError = "Invalid password.";
                }
            } else {
                // User not found in database
                $errorMessage = "No user found with that username.";
            }

            // Close the prepared statement
            $stmt->close();
        } else {
            // Database query failed
            $errorMessage = "Database query failed.";
        }
    }
}

// Close the connection
$conn->close();
?>




<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Skilled.U - Admin Login</title>
     <meta name="keywords" content="education, future skills, programming, coding, skill development, HTML, CSS, ReactJS, in Ujjain, full stack development course, website development course, mobile app development">
    <meta name="description" content="Skilled.U - Empowering Future Developers">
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


        <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="assets/css/global-header-footer.css">
</head>

<body>

    <!--Preloader-->
    <div id="preloader">
        <div id="loader" class="loader">
            <div class="loader-container">
                <div class="loader-icon"><img src="assets/img/logo/skilledU_Logo.png" alt="Preloader" decoding="async"></div>
            </div>
        </div>
    </div>
    <!--Preloader-end -->

    <!-- Scroll-top -->
    <button class="scroll__top scroll-to-target" data-target="html">
        <i class="tg-flaticon-arrowhead-up"></i>
    </button>
    <header>
      <div class="tg-header__top">
        <div class="container custom-container">
          <div class="row">
            <div class="col-lg-6">
              <ul class="tg-header__top-info list-wrap">
                <li>
                  <img src="assets/img/icons/map_marker.svg" alt="Icon" decoding="async" />
                  <span
                    ><a href="https://maps.app.goo.gl/TMc6gjPbDTMm1KPX7" target="_blank" rel="noopener">201 , Navkar Complex ,Teen Batti Chauraha , Ujjain, MP</a
                    ></span
                  >
                </li>
                <li>
                  <img src="assets/img/icons/envelope.svg" alt="Icon" decoding="async" />
                  <a href="mailto:info@skilledu.in">info@skilledu.in</a>
                </li>
              </ul>
            </div>
            <div class="col-lg-6">
              <div class="tg-header__top-right">
                <div class="tg-header__phone">
                  <img src="assets/img/icons/phone.svg" alt="Icon" decoding="async" />Call us:
                  <a href="tel:+918989099962">+91 89890 99962</a>
                </div>
                <ul class="tg-header__top-social list-wrap">
                  <li>Follow Us On :</li>
                  <li>
                    <a
                      href="https://www.facebook.com/profile.php?id=61556212776038&mibextid=ZbWKwL" aria-label="Facebook" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i
                    ></a>
                  </li>
                  <li>
                    <a href="https://wa.me/+918989099962?text=I%20want%20to%20code" target="_blank" aria-label="WhatsApp" rel="noopener"><i class="fab fa-whatsapp"></i
                    ></a>
                  </li>
                  <li>
                    <a href="https://www.linkedin.com/company/skilled-u/" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i
                    ></a>
                  </li>
                  <li>
                    <a
                      href="https://www.instagram.com/SkilledU24?igsh=M2Y4djB6dXVzb2xx" aria-label="Instagram" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i
                    ></a>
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
                      style="margin-left: 20px;" decoding="async" /></a>
                </div>
                <div class="tgmenu__navbar-wrap tgmenu__navbar-wrap-my tgmenu__main-menu d-none d-xl-flex">
                  <ul class="navigation">
                    <li class="menu-item"><a href="all-courses.html">All Courses</a></li>
                    <li class="menu-item">
                      <a href="contact.html">Contact Us</a>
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
                      <a href="https://wa.me/+918989099962?text=I%20want%20to%20code" target="_blank" class="btn" rel="noopener"><i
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
                <div class="nav-logo"><a href="index.html"><img src="assets/img/logo/skilledU_Logo.png" alt="Logo"
                      decoding="async" /></a>
                </div>
                <div class="tgmobile__menu-outer">
                  <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                </div>
                <div class="social-links">
                  <ul class="list-wrap">
                    <li><a href="https://www.facebook.com/profile.php?id=61556212776038&sfnsn=wa"
                        aria-label="Facebook" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a></li>
                    <li><a href="https://wa.me/+918989099962?text=I%20want%20to%20code" target="_blank"
                        aria-label="WhatsApp" rel="noopener"><i class="fab fa-whatsapp"></i></a></li>
                    <li><a href="https://www.instagram.com/skilled.u_?igsh=M2Y4djB6dXVzb2xx" aria-label="Instagram" target="_blank" rel="noopener noreferrer"><i
                          class="fab fa-instagram"></i></a></li>
                    <li><a href="https://www.linkedin.com/company/skilled-u/" aria-label="Skilled.U on LinkedIn" target="_blank" rel="noopener noreferrer"><i
                          class="fab fa-linkedin-in"></i></a>
                    </li>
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
    <!-- main-area -->
    
    
    <section class="vh-100">
		<div class="container py-5 h-100">
			<div class="row d-flex align-items-center justify-content-center h-100">
				<div class="col-lg-6 wow fadeInLeft  hello-img" data-wow-delay="0.1s">
					<div class="feature-img RotateMoveLeft h-100" style="object-fit: cover;">
					
						<img src="assets/img/new-course-img/Mobile-login.jpg" class="img-fluid" alt="Phone image" loading="lazy" decoding="async">
					</div>
				</div>
				<div class="col-md-7 col-lg-5 col-xl-5 offset-xl-1">
					<div class="text-start wow fadeInDown" data-wow-delay="0.1s">
						<h6 class="text-uppercase font-weight-bold wb-txt pb-2">WElcome Back! </h6>
						<h2 class="font-weight-bold pb-3 bordered-text">Admin's Login
						</h2>
					</div>

					<form action="login.php" method="POST" id="loginForm">
						<div class="form-group mb-4">
							<input type="email" id="username" name="username" class="form-control"
								placeholder="Email" />
								 <small id="username-error" class="text-danger"></small>
        <?php if (!empty($errorMessage) && strpos($errorMessage, 'username') !== false): ?>
                                        <small class="error-message"><?php echo $errorMessage; ?></small>
                                    <?php endif; ?>

						</div>

						<div class="form-group mb-2">
							<input type="password"  id="password" name="password"
								class="form-control" placeholder="Password" />
								  <small id="password-error" class="text-danger"></small>
        <?php if (!empty($passwordError)): ?>
                                        <small class="error-message"><?php echo $passwordError; ?></small>
                                    <?php endif; ?>
						</div>

					

					<button type="submit" class="btn btn-two arrow-btn mt-3">SIGN IN<img src="assets/img/icons/right_arrow.svg" alt="img" class="injectable" loading="lazy" decoding="async"></button>
			
					</form>
				</div>
			</div>
		</div>
	</section>
    
    <!--OLD LOGIN FORM-->
<!--    <main class="main-area fix">-->
<!--        <section id="certification-form" class="singUp-area ">-->
<!--            <div class="container">-->
            
<!--                <div class="row">-->
<!--                    <div class="col-lg-6 offset-lg-3">-->
<!--                        <div  class="text-center pb-40">-->
<!--                            <img src="assets/img/logo/skilledU_Logo.png" alt="Skilled.u logo">-->
<!--                       </div>-->
<!--                        <div class="certification-form-wrapper singUp-wrap">-->
                           
<!--                            <h2 class="text-center">Login</h2>-->
<!--                <form action="login.php" method="POST" id="loginForm">-->
   
<!--    <div class="form-group text-start">-->
<!--        <label for="username">Username</label>-->
<!--        <input type="text" class="form-control" id="username" name="username">-->
<!--        <small id="username-error" class="text-danger"></small>-->
<!--        <?php if (!empty($errorMessage) && strpos($errorMessage, 'username') !== false): ?>-->
<!--                                        <small class="error-message"><?php echo $errorMessage; ?></small>-->
<!--                                    <?php endif; ?>-->
<!--    </div>-->
 
<!--    <div class="form-group text-start">-->
<!--        <label for="password">Password</label>-->
<!--        <input type="password" class="form-control" id="password" name="password">-->
<!--        <small id="password-error" class="text-danger"></small>-->
<!--        <?php if (!empty($passwordError)): ?>-->
<!--                                        <small class="error-message"><?php echo $passwordError; ?></small>-->
<!--                                    <?php endif; ?>-->
<!--    </div>-->
 
<!--    <button type="submit" class="btn btn-two arrow-btn">Sign In<img src="assets/img/icons/right_arrow.svg" alt="img" class="injectable"></button>-->

<!--</form>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </section>-->



<!--    </main>-->




    <!-- main-area-end -->
  <footer class="footer__area">
      <div class="footer__top">
        <div class="container">
          <div class="row">
            <div class="col-xl-3 col-lg-4 col-md-6">
              <div class="footer__widget">
                <div class="logo logo_footer">
                  <a href="index.html"
                    ><img src="assets/img/logo/Skilledu_Logo_White2.png" alt="img" loading="lazy" decoding="async" /></a>
                </div>
                <div class="footer__content">
                  <p>
                    Skilled.U aims to empower learners nationwide in frontend,
                    backend development, machine learning, and more.
                  </p>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
              <div class="footer__widget">
                <h2 class="footer__widget-title">Quick Links</h2>
                <div class="footer__link">
                  <ul class="list-wrap">
                    <li><a href="contact.html">Contact Us</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="career-internship.html">Career &amp; Internship</a></li>
                    <li><a href="#faq">FAQ</a></li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6">
              <div class="footer__widget">
                <h2 class="footer__widget-title">Get In Touch</h2>
                <div class="footer__contact-content">
                  <!-- <p>Reach out to us for inquiries, <br> assistance, or collaborations. </p> -->
                  <div class="footer__content">
                    <ul class="list-wrap">
                      <li>                         
                        <a class="f_contact" href="https://maps.app.goo.gl/TMc6gjPbDTMm1KPX7" target="_blank" rel="noopener">201 , Navkar Complex ,Teen Batti Chauraha , Ujjain MP 456010</a
                        >
                      </li>
                      <li>
                        <a class="f_contact" href="tel:+918989099962"
                          >+91 89890 99962
                        </a>
                      </li>
                      <li>
                        <a class="f_contact" href="mailto:info@skilledu.in"
                          >info@skilledu.in</a
                        >
                      </li>
                    </ul>
                  </div>

                  <ul class="list-wrap footer__social">
                    <li>
                      <a href="https://www.linkedin.com/company/skilled-u/" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i
                      ></a>
                    </li>
                    <li>
                      <a
                        href="https://www.facebook.com/profile.php?id=61556212776038&mibextid=ZbWKwL"
                        target="_blank" aria-label="Facebook" rel="noopener">
                        <svg
                          width="8"
                          height="17"
                          viewBox="0 0 8 17"
                          fill="none"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M5 5.65773V3.60037C5 3.03254 5.448 2.5717 6 2.5717H7V0H5C3.343 0 2 1.38152 2 3.08603V5.65773H0V8.22943H2V16.4589H5V8.22943H7L8 5.65773H5Z"
                            fill="currentcolor"
                          />
                        </svg>
                      </a>
                    </li>
                    <!--<li>-->
                    <!--    <a href="#" target="_blank">-->
                    <!--        <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                    <!--            <path d="M16 1.68868C15.405 1.97506 14.771 2.16489 14.11 2.25706C14.79 1.81157 15.309 1.11152 15.553 0.267731C14.919 0.682494 14.219 0.975461 13.473 1.13895C12.871 0.435611 12.013 0 11.077 0C9.261 0 7.799 1.61736 7.799 3.6001C7.799 3.88539 7.821 4.1597 7.875 4.42085C5.148 4.27491 2.735 2.8408 1.114 0.65616C0.831 1.19491 0.665 1.81157 0.665 2.47541C0.665 3.7219 1.25 4.82683 2.122 5.46653C1.595 5.45556 1.078 5.28768 0.64 5.02324C0.64 5.03421 0.64 5.04848 0.64 5.06274C0.64 6.81177 1.777 8.26454 3.268 8.5992C3.001 8.6793 2.71 8.71771 2.408 8.71771C2.198 8.71771 1.986 8.70454 1.787 8.65626C2.212 10.0816 3.418 11.1295 4.852 11.1635C3.736 12.1214 2.319 12.6986 0.785 12.6986C0.516 12.6986 0.258 12.6854 0 12.6492C1.453 13.6773 3.175 14.2643 5.032 14.2643C11.068 14.2643 14.368 8.77806 14.368 4.02254C14.368 3.86344 14.363 3.70983 14.356 3.55731C15.007 3.05037 15.554 2.41726 16 1.68868Z" fill="currentcolor"/>-->
                    <!--            </svg>-->

                    <!--    </a>-->
                    <!--</li>-->
                    <li>
                      <a href="https://wa.me/+918989099962?text=I%20want%20to%20code" target="_blank"  target="_blank" aria-label="WhatsApp" rel="noopener">
                        <svg
                          width="15"
                          height="15"
                          viewBox="0 0 15 15"
                          fill="none"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M7.50187 0H7.49813C3.36281 0 0 3.36375 0 7.5C0 9.14062 0.52875 10.6613 1.42781 11.8959L0.493125 14.6822L3.37594 13.7606C4.56187 14.5463 5.97656 15 7.50187 15C11.6372 15 15 11.6353 15 7.5C15 3.36469 11.6372 0 7.50187 0ZM11.8659 10.5909C11.685 11.1019 10.9669 11.5256 10.3941 11.6494C10.0022 11.7328 9.49031 11.7994 7.76719 11.085C5.56312 10.1719 4.14375 7.93219 4.03312 7.78687C3.92719 7.64156 3.1425 6.60094 3.1425 5.52469C3.1425 4.44844 3.68906 3.92438 3.90938 3.69938C4.09031 3.51469 4.38937 3.43031 4.67625 3.43031C4.76906 3.43031 4.8525 3.435 4.9275 3.43875C5.14781 3.44812 5.25844 3.46125 5.40375 3.80906C5.58469 4.245 6.02531 5.32125 6.07781 5.43188C6.13125 5.5425 6.18469 5.6925 6.10969 5.83781C6.03938 5.98781 5.9775 6.05437 5.86687 6.18187C5.75625 6.30937 5.65125 6.40688 5.54062 6.54375C5.43937 6.66281 5.325 6.79031 5.4525 7.01063C5.58 7.22625 6.02063 7.94531 6.66937 8.52281C7.50656 9.26812 8.18531 9.50625 8.42812 9.6075C8.60906 9.6825 8.82469 9.66469 8.95687 9.52406C9.12469 9.34313 9.33187 9.04313 9.54281 8.74781C9.69281 8.53594 9.88219 8.50969 10.0809 8.58469C10.2834 8.655 11.355 9.18469 11.5753 9.29437C11.7956 9.405 11.9409 9.4575 11.9944 9.55031C12.0469 9.64313 12.0469 10.0791 11.8659 10.5909Z"
                            fill="currentcolor"
                          />
                        </svg>
                      </a>
                    </li>
                    <li>
                      <a
                        href="https://www.instagram.com/SkilledU24?igsh=M2Y4djB6dXVzb2xx"
                        target="_blank" aria-label="Instagram" rel="noopener">
                        <svg
                          width="15"
                          height="15"
                          viewBox="0 0 15 15"
                          fill="none"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            d="M10.3125 0H4.6875C2.09906 0 0 2.09906 0 4.6875V10.3125C0 12.9009 2.09906 15 4.6875 15H10.3125C12.9009 15 15 12.9009 15 10.3125V4.6875C15 2.09906 12.9009 0 10.3125 0ZM13.5938 10.3125C13.5938 12.1219 12.1219 13.5938 10.3125 13.5938H4.6875C2.87813 13.5938 1.40625 12.1219 1.40625 10.3125V4.6875C1.40625 2.87813 2.87813 1.40625 4.6875 1.40625H10.3125C12.1219 1.40625 13.5938 2.87813 13.5938 4.6875V10.3125Z"
                            fill="currentcolor"
                          />
                          <path
                            d="M7.5 3.75C5.42906 3.75 3.75 5.42906 3.75 7.5C3.75 9.57094 5.42906 11.25 7.5 11.25C9.57094 11.25 11.25 9.57094 11.25 7.5C11.25 5.42906 9.57094 3.75 7.5 3.75ZM7.5 9.84375C6.20813 9.84375 5.15625 8.79187 5.15625 7.5C5.15625 6.20719 6.20813 5.15625 7.5 5.15625C8.79187 5.15625 9.84375 6.20719 9.84375 7.5C9.84375 8.79187 8.79187 9.84375 7.5 9.84375Z"
                            fill="currentcolor"
                          />
                          <path
                            d="M11.5313 3.96844C11.8072 3.96844 12.031 3.74472 12.031 3.46875C12.031 3.19278 11.8072 2.96906 11.5313 2.96906C11.2553 2.96906 11.0316 3.19278 11.0316 3.46875C11.0316 3.74472 11.2553 3.96844 11.5313 3.96844Z"
                            fill="currentcolor"
                          />
                        </svg>
                      </a>
                    </li>
                    <!--<li>-->
                    <!--    <a href="#" target="_blank">-->
                    <!--        <svg width="21" height="17" viewBox="0 0 21 17" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                    <!--            <path d="M20.1075 1.58603C19.5379 0.430923 18.9197 0.218454 17.661 0.137656C16.4036 0.040399 13.2418 0 10.5026 0C7.75819 0 4.59506 0.0403991 3.339 0.13616C2.08294 0.218454 1.46344 0.429426 0.888563 1.58603C0.301875 2.73965 0 4.72668 0 8.22494C0 8.22793 0 8.22943 0 8.22943C0 8.23242 0 8.23392 0 8.23392V8.23691C0 11.7202 0.301875 13.7222 0.888563 14.8638C1.46344 16.019 2.08162 16.2284 3.33769 16.3257C4.59506 16.4095 7.75819 16.4589 10.5026 16.4589C13.2418 16.4589 16.4036 16.4095 17.6623 16.3272C18.921 16.2299 19.5392 16.0204 20.1088 14.8653C20.7008 13.7237 21 11.7217 21 8.2384C21 8.2384 21 8.23392 21 8.23092C21 8.23092 21 8.22793 21 8.22643C21 4.72668 20.7008 2.73965 20.1075 1.58603ZM7.875 12.7182V3.74065L14.4375 8.22943L7.875 12.7182Z" fill="currentcolor"/>-->
                    <!--            </svg>-->
                    <!--                                                    </a>-->
                    <!--</li>-->
                  </ul>
                </div>
                <!-- <div class="app-download">
                                <a href="#"><img src="assets/img/others/google-play.svg" alt="img"></a>
                                <a href="#"><img src="assets/img/others/apple-store.svg" alt="img"></a>
                            </div> -->
              </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
              <div class="footer__widget">
                <h2 class="footer__widget-title">Our Location</h2>
                <div class="footer__link">
                  <ul class="list-wrap">
                    <div class="contact-map contact-map-my2 mt-0">
                      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3667.8126686437645!2d75.78882589999999!3d23.177036299999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xde22d6ed4c1dceb%3A0x386b788349ba3f7b!2sSkilled.u!5e0!3m2!1sen!2sin!4v1733901595669!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Skilled.U Academy location map"></iframe>
                    </div>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="footer__bottom">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-md-7">
              <div class="copy-right-text">
                <p>
                  © 2024 <a href="index.html">Skilled.U</a> All rights
                  reserved.
                </p>
              </div>
            </div>
            <div class="col-md-5">
              <div class="footer__bottom-menu">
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
        </div>
      </div>
    </footer>


<script src="assets/js/login.js"></script>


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
    <script src="assets/js/React-Native-development.js"></script>
</body>

</html>
