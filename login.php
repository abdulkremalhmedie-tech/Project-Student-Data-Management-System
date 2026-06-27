<?php
include_once 'inc/config.php';
session_start();
ob_start();
if (isset($_SESSION['u_id'])) { // اذا كان مسجل دخول لاتعرض له صفحة التسجيل
  header("location: index.php"); // انقله لصفحة ٤٠٤
    die(); 
   exit(); // ولاتسمح له بذلك

}
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="rtl">
<!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="author" content="PIXINVENT">
    <title> تسجيل الدخول </title>
    <link rel="apple-touch-icon" href="../assets/images/logo.png">
    <link rel="shortcut icon" type="image/x-icon" href="../assets/images/logo.png">
    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500,600%7CIBM+Plex+Sans:300,400,500,600,700"
        rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors-rtl.min.css">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/css-rtl/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css-rtl/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css-rtl/colors.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css-rtl/components.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css-rtl/themes/dark-layout.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css-rtl/themes/semi-dark-layout.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css-rtl/custom-rtl.css">
    <!-- END: Theme CSS-->

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/css-rtl/core/menu/menu-types/vertical-menu.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css-rtl/pages/authentication.css">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="assets/css/style-rtl.css">
    <!-- END: Custom CSS-->

</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body
    class="vertical-layout vertical-menu-modern boxicon-layout no-card-shadow 1-column  navbar-sticky footer-static bg-full-screen-image  blank-page blank-page"
    data-open="click" data-menu="vertical-menu-modern" data-col="1-column">
    <!-- BEGIN: Content-->
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <!-- login page start -->
                <section id="auth-login" class="row flexbox-container">
                    <div class="col-xl-8 col-11">
                        <div class="card bg-authentication mb-0">
                            <div class="row m-0">
                                <!-- left section-login -->
                                <div class="col-md-12 col-12 px-0">
                                    <div
                                        class="card disable-rounded-right mb-0 p-2 h-100 d-flex justify-content-center">
                                        <div class="card-header pb-1">
                                            <div class="card-title">
                                                <h4 class="text-center mb-2"> تسجيل الدخول </h4>
                                            </div>
                                        </div>
                                        <div class="card-content">
                                            <div class="card-body">
                                                <form method="POST" enctype="multipart/form-data" action="">
                                                    <?php
                                      mysqli_query($conn , "set names 'utf8'");
                                      error_reporting(E_ALL ^ E_NOTICE); /*كود مايطلع الاشعارات او الاخطاء*/
                                      $u_name = '';
                                      if (isset($_POST['sub'])){// اذا تم الضغط على زر sub
                                      $u_name = stripcslashes($_POST['u_name']); // متغير الايميل مع دالة الحماية من حقن sql
                                      $u_pass = $_POST['u_pass']; // متغير الرمز بدون تشفير
                                    //   $u_admin = "2"; // رمز الادمن
                                      $u_pass_hash = md5($_POST['u_pass']); // متغير الرمز مع التشفير
                                        if(empty($u_name) OR empty ($u_pass)) { // اذا كان احد الحقول فارغ
                                        echo "<div class='alert alert-danger mb-2' role='alert'> الرجاء ملئ جميع الحقول </div>";
                                      }else{ // اذا تحقق الشرط الاول انتقل للشرط هذا
                                        $sql = mysqli_query($conn , "SELECT * FROM users WHERE u_name = '$u_name' AND u_pass = '$u_pass_hash'"); // تاكد من قاعدة البيانات اذا يوجد ايميل او باوسرد نفس المدخل
                                        // $sqladmins = mysqli_query($conn ,"SELECT * FROM users WHERE u_email = '$u_email' AND u_admin = '$u_admin'"); // تاكد من قاعدة البيانات اذا يوجد ايميل او باوسرد نفس المدخل
                                          if(mysqli_num_rows($sql) != 1) { // اذا لم تكن المعلومات صحيحة
                                            echo "<div class='alert alert-danger mb-2' role='alert'> اسم المستخدم او كلمة المرور غير صحيحة </div>";
                                          }else{ // اذا تم التكاد من المعلومات
                                            $user = mysqli_fetch_assoc($sql);
                                            $_SESSION['u_id'] = $user['u_id'];
                                            $_SESSION['u_name'] = $user['u_name'];
                                            // $_SESSION['u_email'] = $user['u_email'];
                                            // $_SESSION['u_admin'] = $user['u_admin'];
                                            echo "<div class='alert alert-success mb-2' role='alert'> تم تسجيل الدخول بنجاح ، سيتم نقلك للوحة التحكم  </div>";
                                            header("location: index.php");
                                              }
                                            }
                                          }
                                      ?>
                                                    <div class="form-group mb-50">
                                                        <label class="text-bold-600" for="exampleInputEmail1"> اسم
                                                            المستخدم </label>
                                                        <input type="text" class="form-control" name="u_name"
                                                            id="exampleInputEmail1" placeholder="User name">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="text-bold-600" for="exampleInputPassword1">كلمة
                                                            المرور</label>
                                                        <input type="password" class="form-control" name="u_pass"
                                                            id="exampleInputPassword1" placeholder="Password">
                                                    </div>
                                                    <!-- <div class="form-group">
                                                        <img class='image' src="Captcha.php"
                                                            style="max-width: 100px;max-height:40px;height:30px;width:100px;" />
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="text-bold-600" for="exampleInputPassword1">كود
                                                            التحقق</label>
                                                        <input type="number" class="form-control" name="cap"
                                                            id="exampleInputPassword1" placeholder="كود التحقق">
                                                    </div> -->
                                                    <div
                                                        class="form-group d-flex flex-md-row flex-column justify-content-between align-items-center">
                                                        <div class="text-left">

                                                        </div>
                                                    </div>
                                                    <button type="submit" name="sub"
                                                        class="btn btn-primary glow w-100 position-relative"> تسجيل
                                                        الدخول <i id="icon-arrow"
                                                            class="bx bx-right-arrow-alt"></i></button>
                                                </form>
                                                <hr>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- right section image -->
                                <!-- <div class="col-md-6 d-md-block d-none text-center align-self-center p-3">
                                    <div class="card-content">
                                        <img class="img-fluid" src="../assets/images/logo.png" alt="branding logo">
                                    </div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </section>
                <!-- login page ends -->

            </div>
        </div>
    </div>
    <!-- BEGIN: Vendor JS-->
    <script src="app-assets/vendors/js/vendors.min.js"></script>
    <script src="app-assets/fonts/LivIconsEvo/js/LivIconsEvo.tools.js"></script>
    <script src="app-assets/fonts/LivIconsEvo/js/LivIconsEvo.defaults.js"></script>
    <script src="app-assets/fonts/LivIconsEvo/js/LivIconsEvo.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="app-assets/js/core/app-menu.js"></script>
    <script src="app-assets/js/core/app.js"></script>
    <script src="app-assets/js/scripts/components.js"></script>
    <script src="app-assets/js/scripts/footer.js"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <!-- END: Page JS-->

</body>
<!-- END: Body-->

</html>