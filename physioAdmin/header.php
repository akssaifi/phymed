<?php
require_once("action.php");
if (!isset($_SESSION["admin_email"])) {
    echo "<script>
    window.location.assign('index.php');
    </script>";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <meta name="description" content="Admin Panel">
    <meta name="author" content="Admin">

    <title>Admin Panel</title>
    <link href="../images/<?php echo isset($_SESSION["logo"]) ? $_SESSION["logo"] : ""; ?>" rel="shortcut icon" type="image/png">
    <!-- Main Styles -->
    <link rel="stylesheet" href="assets/styles/style.min.css">

    <!-- Material Design Icon -->
    <link rel="stylesheet" href="assets/fonts/material-design/css/materialdesignicons.css">

    <!-- mCustomScrollbar -->
    <link rel="stylesheet" href="assets/plugin/mCustomScrollbar/jquery.mCustomScrollbar.min.css">
    <!-- Dropify -->
    <link rel="stylesheet" href="assets/plugin/dropify/css/dropify.min.css">
    <!-- TinyMCE -->
    <link rel="stylesheet" href="assets/plugin/tinymce/skins/lightgray/skin.min.css">
    <!-- Must include this script FIRST -->
    <script src="assets/plugin/tinymce/tinymce.min.js"></script>
    <!-- Waves Effect -->
    <link rel="stylesheet" href="assets/plugin/waves/waves.min.css">

    <!-- Sweet Alert -->
    <link rel="stylesheet" href="assets/plugin/sweet-alert/sweetalert.css">
    <!-- Lightview -->
    <link rel="stylesheet" href="assets/plugin/lightview/css/lightview/lightview.css">
    <!-- Color Picker -->
    <link rel="stylesheet" href="assets/color-switcher/color-switcher.min.css">

    <link rel="stylesheet" href="https://unpkg.com/toastmejs@latest/dist/css/toastme.css" />
    <script src="https://unpkg.com/toastmejs@latest/dist/js/toastme.min.js"></script>
    <!-- Data Tables -->
    <link rel="stylesheet" href="assets/plugin/datatables/media/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="assets/plugin/datatables/extensions/Responsive/css/responsive.bootstrap.min.css">
</head>

<body>

    <script>
        //Customize your Notification
        const config = {
            timeout: 15000,
            positionY: "bottom", // top or bottom
            positionX: "right", // right left, center
            distanceY: 20, // Integer value
            distanceX: 20, // Integer value
            zIndex: 100, // Integer value
            theme: "default", // default, ligh or  dark (leave empty for "default" theme)
            duplicates: false, // true or false - by default it's false
        };
        //Create a new Toastmejs class instance
        const mytoast = new Toastme(config);
        //Call it whenever you want!
    </script>

    <?php
    if (isset($_SESSION["msg"])) {
    ?>
        <script>
            mytoast.<?php echo $_SESSION['status']; ?>("<?php echo $_SESSION['msg']; ?>");
        </script>
    <?php
        unset($_SESSION["msg"]);
        unset($_SESSION["status"]);
    } ?>

    <div class="main-menu">
        <header class="header">
            <a href="dashboard.php" class="logo">Admin</a>
            <button type="button" class="button-close fa fa-times js__menu_close"></button>
        </header>
        <!-- /.header -->
        <div class="content">

            <div class="navigation">
                <ul class="menu js__accordion">
                    <li class="<?php if ($page == 'dashboard.php') echo 'current'; ?>">
                        <a class="waves-effect" href="dashboard.php"><i class="menu-icon fa fa-dashboard"></i><span>Dashboard</span></a>
                    </li>
                    <li class="<?php if ($page == 'admin_details.php') echo 'current'; ?>">
                        <a class="waves-effect" href="admin_details.php"><i class="menu-icon fa fa-cogs"></i><span>Admin
                                Details</span></a>
                    </li>
                    <li class="<?php if ($page == 'pages.php') echo 'current'; ?>">
                        <a class="waves-effect" href="pages.php"><i class="menu-icon fa fa-sliders"></i><span>Page
                                Settings</span></a>
                    </li>


                    <li class="<?php if ($page == 'members.php' || $page == 'add_member.php' || $page == "member_cat.php" || $page == "member_sub_cat.php") echo 'current active'; ?>">
                        <a class="waves-effect parent-item js__control" href="#"><i class="menu-icon mdi mdi-image"></i><span>Members</span><span class="menu-arrow fa fa-angle-down"></span></a>
                        <ul class="sub-menu js__content">
                            <li class="<?php if ($page == 'members.php') echo 'current'; ?>"><a href="members.php">Members</a></li>
                            <li class="<?php if ($page == 'add_member.php') echo 'current'; ?>"><a href="add_member.php">Add Members</a></li>
                            <li class="<?php if ($page == 'member_cat.php') echo 'current'; ?>"><a href="member_cat.php">Category</a></li>
                            <!-- <li class="<?php if ($page == 'video.php') echo 'current'; ?>"><a href="video.php">category</a></li> -->
                            <li class="<?php if ($page == 'member_sub_cat.php') echo 'current'; ?>"><a href="member_sub_cat.php">Sub Category</a></li>

                        </ul>
                        <!-- /.sub-menu js__content -->
                    </li>

                    <li class="<?php if ($page == 'gallery.php' || $page == "gallery_cat.php" || $page == "video.php") echo 'current active'; ?>">
                        <a class="waves-effect parent-item js__control" href="#"><i class="menu-icon mdi mdi-image"></i><span>Gallery</span><span class="menu-arrow fa fa-angle-down"></span></a>
                        <ul class="sub-menu js__content">
                            <li class="<?php if ($page == 'gallery.php') echo 'current'; ?>"><a href="gallery.php">Gallery</a></li>
                            <li class="<?php if ($page == 'gallery_cat.php') echo 'current'; ?>"><a href="gallery_cat.php">Category</a></li>
                            <!-- <li class="<?php if ($page == 'video.php') echo 'current'; ?>"><a href="video.php">Videos</a></li> -->
                            <li class="<?php if ($page == 'video.php') echo 'current'; ?>"><a href="video.php">Video</a></li>

                        </ul>
                        <!-- /.sub-menu js__content -->
                    </li>

                    <li class="<?php if ($page == 'media.php') echo 'current active'; ?>">
                        <a class="waves-effect" href="media.php"><i class="menu-icon fa fa-flag"></i><span>Media</span></a>
                    </li>

                    <li class="<?php if ($page == 'banners.php') echo 'current active'; ?>">
                        <a class="waves-effect" href="banners.php"><i class="menu-icon fa fa-flag"></i><span>Banners</span></a>
                    </li>
                    <li class="<?php if ($page == 'faq.php') echo 'current active'; ?>">
                        <a class="waves-effect" href="faq.php"><i class="menu-icon fa fa-flag"></i><span>Physiotherapy</span></a>
                    </li>
                    <li class="<?php if ($page == 'postures.php') echo 'current active'; ?>">
                        <a class="waves-effect" href="postures.php"><i class="menu-icon fa fa-flag"></i><span>Postures</span></a>
                    </li>



                    <li class="<?php if ($page == 'services.php' || $page == "add_services.php") echo 'current active'; ?>">
                        <a class="waves-effect parent-item js__control" href="#"><i class="menu-icon fa fa-gears"></i><span>Projects</span><span class="menu-arrow fa fa-angle-down"></span></a>
                        <ul class="sub-menu js__content">
                            <li class="<?php if ($page == 'services.php') echo 'current'; ?>"><a href="services.php">Projects</a></li>
                            <li class="<?php if ($page == 'add_services.php') echo 'current'; ?>"><a href="add_services.php">Add Project</a></li>
                        </ul>
                        <!-- /.sub-menu js__content -->
                    </li>

                    <!-- <li class="<?php if ($page == 'blog.php' || $page == "add_blog.php") echo 'current active'; ?>">
                        <a class="waves-effect parent-item js__control" href="#"><i class="menu-icon fa fa-gears"></i><span>Blogs</span><span class="menu-arrow fa fa-angle-down"></span></a>
                        <ul class="sub-menu js__content">
                            <li class="<?php if ($page == 'blog.php') echo 'current'; ?>"><a href="blog.php">Blogs</a>
                            </li>
                            <li class="<?php if ($page == 'add_blog.php') echo 'current'; ?>"><a href="add_blog.php">Add
                                    Blog</a></li>
                        </ul>
                    </li>
                    <li class="<?php if ($page == 'event.php' || $page == "add_event.php") echo 'current active'; ?>">
                        <a class="waves-effect parent-item js__control" href="#"><i class="menu-icon fa fa-gears"></i><span>events</span><span class="menu-arrow fa fa-angle-down"></span></a>
                        <ul class="sub-menu js__content">
                            <li class="<?php if ($page == 'event.php') echo 'current'; ?>"><a href="event.php">events</a>
                            </li>
                            <li class="<?php if ($page == 'add_event.php') echo 'current'; ?>"><a href="add_event.php">Add
                                    event</a></li>
                        </ul>
                    </li> -->

                    <li class="<?php if ($page == 'features.php') echo 'current'; ?>">
                        <a class="waves-effect" href="features.php"><i class="menu-icon fa fa-sliders"></i><span>Features</span></a>
                    </li>
                    <li class="<?php if ($page == 'testimonials.php') echo 'current'; ?>">
                        <a class="waves-effect" href="testimonials.php"><i class="menu-icon fa fa-sliders"></i><span>Testimonials</span></a>
                    </li>

                    <li class="<?php if ($page == 'customer_details.php') echo 'current'; ?>">
                        <a class="waves-effect" href="customer_details.php"><i class="menu-icon fa fa-sliders"></i><span>Customer Details</span></a>
                    </li>

                    <li class="<?php if ($page == 'question_cat.php' || $page == "questions.php") echo 'current active'; ?>">
                        <a class="waves-effect parent-item js__control" href="#"><i class="menu-icon fa fa-gears"></i><span>Questions</span><span class="menu-arrow fa fa-angle-down"></span></a>
                        <ul class="sub-menu js__content">
                            <li class="<?php if ($page == 'question_cat.php') echo 'current'; ?>"><a href="question_cat.php">Sections</a></li>
                            <li class="<?php if ($page == 'questions.php') echo 'current'; ?>"><a href="questions.php">Questions</a></li>
                        </ul>
                        <!-- /.sub-menu js__content -->
                    </li>


                </ul>
                <!-- /.menu js__accordion -->
            </div>
            <!-- /.navigation -->
        </div>
        <!-- /.content -->
    </div>
    <!-- /.main-menu -->

    <div class="fixed-navbar">
        <div class="pull-left">
            <button type="button" class="menu-mobile-button glyphicon glyphicon-menu-hamburger js__menu_mobile"></button>
            <h1 class="page-title"><?php echo strtoupper($_SESSION['admin_name']); ?></h1>
            <!-- /.page-title -->
        </div>
        <!-- /.pull-left -->
        <div class="pull-right">

            <!-- /.ico-item -->
            <div class="ico-item fa fa-arrows-alt js__full_screen"></div>
            <div class="ico-item">
               <i class="fa fa-sign-out"></i>
                <ul class="sub-ico-item">
                    <li><a class="" href="logout.php"><i class="fa fa-sign-out"></i> Log Out</a></li>
                </ul>
                <!-- /.sub-ico-item -->
            </div>
            <!-- /.ico-item -->
        </div>
        <!-- /.pull-right -->
    </div>
    <!-- /.fixed-navbar -->


    <div id="wrapper">
        <div class="main-content">