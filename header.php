<?php require_once("action.php");
$where = array(
    "id" => 1,
);
$admin = $obj->selectData("admin", $where);
$meta_desc_admin = $admin["meta_desc"];
$meta_keys_admin = $admin["meta_keys"];
?>
<!doctype html>
<html>

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="Description" content="physiotherapy in punjab, physiotherapist, physiotherapist, in moga, best physiotherapist in moga, dr saifi is best physiotherapist in moga, saifi physiotherapist in moga, physiotherapy in moga, Physiomedindia is best physitherapy clinic in moga" />
    <meta name="Keywords" content="physiotherapist, physiotherapist, in moga, best physiotherapist in moga, dr saifi is best physiotherapist in moga, saifi physiotherapist in moga,physiotherapy in moga, best physiotherapy center in moga, physio in moga, Dr m.s.saifi, physiotherapy in punjab, physiotherapy punjab, Saifi, Physiomedindia, physiotherapy india,physio websites, local physiotherapists, 
physiotherapists in india, good physiotherapy, Physiomed, Physio, Sports Physio, Physiotherapy in moga , Physiotherapy moga, Physiotherapy, Dr Saifi, Spinal, Injury, Back pain, Neck pain, 
Knee injury, Low back pain, Sports massage, Ardbryan Medical Centre,  Exercise Programmes, Manual Therapy ,Orthotics, Post Surgery, Rehab Equipment, Acupuncture, Womens Health, 
sports physiotherapy,Posture, physiotherapy exercises, physiotherapy treatment, physiotherapy websites, physiotherapy for back pain, pediatric physiotherapy, physiotherapy services,
 physiotherapy for knee pain, dynamic physiotherapy, physiotherapy at home, physiotherapy exercises for lower back, lifecare physiotherapy, physiotherapy for neck pain, knee physiotherapy exercise, 
 sports therapy, physiotherapy assistant,physiotherapy treatment, exercise for kids,physiotherapy for cp child, kids development, physiotherapy in children, child health, fitness for kids, 
 fun exercises for kids, child hospital, kids fitness, health tips for kids,child development assessment,neuro physiotherapy, neurological physical therapy, neuro physiotherapy exercises, 
 neuro treatment, neurotherapy healthcare, neurological treatment,womens health physiotherapy, physiotherapy for women,physiotherapy associates, chest physiotherapy positions, 
 chest physiotherapy equipment, chest therapy, percussion of chest, chest physiotherapy exercises, chest vibration therapy, physiotherapy in geriatrics, geriatric services, 
 treatment of physiotherapy, physio knee, hip physiotherapy, geriatric treatment, older adults physical activity, bad body postures, good body postures, testimonials , testimonials of patients, postures, fields of physiotherapy, ." />
    <meta name="author" content="physiomedindia" />

    <!-- Bootstrap Min CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Owl Theme Default Min CSS -->
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css">
    <!-- Owl Carousel Min CSS -->
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <!-- Boxicons Min CSS -->
    <link rel="stylesheet" href="assets/css/boxicons.min.css">
    <!-- Flaticon CSS -->
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <!-- Meanmenu Min CSS -->
    <link rel="stylesheet" href="assets/css/meanmenu.min.css">
    <!-- Animate Min CSS -->
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <!-- Nice Select Min CSS -->
    <link rel="stylesheet" href="assets/css/nice-select.min.css">
    <!-- Date Picker CSS-->
    <link rel="stylesheet" href="assets/css/date-picker.min.css">
    <!-- Magnific Popup Min CSS -->
    <link rel="stylesheet" href="assets/css/magnific-popup.min.css">
    <!-- Style CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="assets/css/responsive.css">

    <!-- Title -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <?php $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>

    <meta property="og:url" content="<?php echo $actual_link; ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="<?php echo isset($admin["admin_name"]) ? $admin["admin_name"] : ""; ?>" />
    <meta property="og:description" content="Uprala Foundaion" />
    <?php if (isset($_GET["img"])) { ?>
        <meta property="og:image" content="<?php echo $siteUrlMain . "images/" . $_GET["img"]; ?>" />
    <?php } ?>
    <!-- Favicon and Touch Icons -->
    <link href="images/<?php echo isset($admin["icon_logo"]) ? $admin["icon_logo"] : ""; ?>" rel="shortcut icon" type="image/png">
    <link href="images/<?php echo isset($admin["icon_logo"]) ? $admin["icon_logo"] : ""; ?>" rel="apple-touch-icon">
    <link href="images/<?php echo isset($admin["icon_logo"]) ? $admin["icon_logo"] : ""; ?>" rel="apple-touch-icon" sizes="72x72">
    <link href="images/<?php echo isset($admin["icon_logo"]) ? $admin["icon_logo"] : ""; ?>" rel="apple-touch-icon" sizes="114x114">
    <link href="images/<?php echo isset($admin["icon_logo"]) ? $admin["icon_logo"] : ""; ?>" rel="apple-touch-icon" sizes="144x144">


    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v13.0&appId=306345470409174&autoLogAppEvents=1" nonce="qRjhbCtB"></script>

    <title>
        Dr Saifi's Physiotherapy centre,Dr m.s.saifi, physiotherapy in punjab, physiotherapy punjab, Saifi, Physiomedindia, physiotherapy india,physio websites, local physiotherapists, physiotherapists in india, good physiotherapy, Physiomed, Physio, Sports Physio, Physiotherapy in moga , Physiotherapy moga, Physiotherapy, Dr Saifi, Spinal, Injury, Back pain, Neck pain, Knee injury, Low back pain, Sports massage, Ardbryan Medical Centre, Exercise Programmes, Manual Therapy ,Orthotics, Post Surgery, Rehab Equipment, Acupuncture, Womens Health, sports physiotherapy,Posture, physiotherapy exercises, physiotherapy treatment, physiotherapy websites, physiotherapy for back pain, pediatric physiotherapy, physiotherapy services, physiotherapy for knee pain, dynamic physiotherapy, physiotherapy at home, physiotherapy exercises for lower back, lifecare physiotherapy, physiotherapy for neck pain, knee physiotherapy exercise, sports therapy, physiotherapy assistant,physiotherapy treatment, exercise for kids,physiotherapy for cp child, kids development, physiotherapy in children, child health, fitness for kids, fun exercises for kids, child hospital, kids fitness, health tips for kids,child development assessment,neuro physiotherapy, neurological physical therapy, neuro physiotherapy exercises, neuro treatment, neurotherapy healthcare, neurological treatment,womens health physiotherapy, physiotherapy for women,physiotherapy associates, chest physiotherapy positions, chest physiotherapy equipment, chest therapy, percussion of chest, chest physiotherapy exercises, chest vibration therapy, physiotherapy in geriatrics, geriatric services, treatment of physiotherapy, physio knee, hip physiotherapy, geriatric treatment, older adults physical activity.
    </title>

</head>

<body>
    <!-- Start Preloader Area -->
    <div class="preloader">
        <div class="lds-ripple">
            <span class="loader-inner-1"></span>
            <span class="loader-inner-2"></span>
            <span class="loader-inner-3"></span>
            <span class="loader-inner-4"></span>
        </div>
    </div>
    <!-- End Preloader Area -->

    <!-- Start Header Area -->
    <header class="header-area notranslate">
        <!-- Start Top Header -->
        <div class="top-header">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-6">
                        <div class="header-left-content">
                            <ul class="contact-info">
                                <li>
                                    <i class="bx bx-phone-call"></i>
                                    <a href="tel:<?php echo isset($admin["phone"]) ? $admin["phone"] : ""; ?>"><?php echo isset($admin["phone"]) ? $admin["phone"] : ""; ?></a>
                                </li>
                                <li>
                                    <i class="bx bx-envelope"></i>
                                    <a href="mailto:<?php echo isset($admin["email2"]) ? $admin["email2"] : ""; ?>"><?php echo isset($admin["email2"]) ? $admin["email2"] : ""; ?></a>
                                </li>

                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="header-right-content">


                            <ul class="my-account">

                                <?php if (!empty($admin["facebook"])) { ?> <li><a href="<?php echo $admin["facebook"] ?>" data-bg-color="#3B5998"><i class="bx bxl-facebook"></i></a></li>
                                <?php } ?>

                                <?php if (!empty($admin["insta"])) { ?> <li><a href="<?php echo $admin["insta"] ?>" data-bg-color="#02B0E8"><i class="bx bxl-instagram"></i></a></li><?php } ?>

                                <?php if (!empty($admin["youtube"])) { ?> <li><a href="<?php echo $admin["youtube"] ?>" data-bg-color="#C22E2A"><i class="bx bxl-youtube"></i></a></li><?php } ?>
                                <li><a class="btn" style="background-color: green;color:white;" href="birth-constitution.php">Birth Constitution</a></li>
                              

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Start Top Header -->

        <!-- Start Navbar Area -->
        <div class="navbar-area">
            <div class="mobile-nav">
                <div class="container">
                    <div class="mobile-menu">
                        <div class="logo">
                            <a href="index.php">
                                <img src="images/<?php echo isset($admin["logo"]) ? $admin["logo"] : ""; ?>" alt="logo">
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="desktop-nav">
                <div class="container">
                    <nav class="navbar navbar-expand-md navbar-light">
                        <a class="navbar-brand" href="index.php">
                            <img style="width: 200px;" src="images/<?php echo isset($admin["logo"]) ? $admin["logo"] : ""; ?>" alt="logo">
                        </a>

                        <div class="collapse navbar-collapse mean-menu">
                            <ul class="navbar-nav m-auto notranslate">

                                <li class="nav-item">
                                    <a href="index.php" class="nav-link">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a href="about-us.php" class="nav-link">About Us</a>
                                </li>
                                <li class="nav-item">
                                    <a href="physiotherapy.php" class="nav-link">Physiotherapy</a>
                                </li>
                                <li class="nav-item">
                                    <a href="postures.php" class="nav-link">Body Postures</a>
                                </li>
                                <li class="nav-item">
                                    <a href="badpostures.php" class="nav-link">Bad Postures</a>
                                </li>

                                <li class="nav-item">
                                    <a href="#" class="nav-link active">
                                        Skin P.T.
                                        <i class="bx bx-chevron-down"></i>
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li class="nav-item">
                                            <a href="hyper.php" class="nav-link">Hyper Hydrosis</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="chiliblian.php" class="nav-link">Chiliblian</a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a href="#" class="nav-link active">
                                        Fitness
                                        <i class="bx bx-chevron-down"></i>
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li class="nav-item">
                                            <a href="diet.php" class="nav-link">Diet</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="health.php" class="nav-link">Health</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="exercises.php" class="nav-link">Exercises</a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a href="#" class="nav-link active">
                                        Gallery
                                        <i class="bx bx-chevron-down"></i>
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li class="nav-item">
                                            <a href="photos.php" class="nav-link">Photos</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="videos.php" class="nav-link">Videos</a>
                                        </li>

                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a href="contact-us.php" class="nav-link">Contact Us</a>
                                </li>

                            </ul>


                        </div>
                    </nav>
                </div>
            </div>

            <div class="others-option-for-responsive">
                <div class="container">
                    <div class="dot-menu">
                        <div class="inner">
                            <div class="circle circle-one"></div>
                            <div class="circle circle-two"></div>
                            <div class="circle circle-three"></div>
                        </div>
                    </div>

                    <div class="container">
                        <div class="option-inner">
                            <div class="others-option justify-content-center d-flex align-items-center">
                                <div class="option-item">
                                    <i class="search-btn bx bx-search"></i>
                                    <i class="close-btn bx bx-x"></i>

                                    <div class="search-overlay search-popup">
                                        <div class='search-box'>
                                            <form class="search-form">
                                                <input class="search-input" name="search" placeholder="Search" type="text">

                                                <button class="search-button" type="submit">
                                                    <i class="bx bx-search"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="get-quote">
                                    <a href="appointment.html" class="default-btn">
                                        Get Appointment
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Navbar Area -->
    </header>
    <!-- End Header Area -->