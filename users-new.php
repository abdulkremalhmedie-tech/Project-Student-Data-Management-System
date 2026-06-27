<?php include_once("inc/header.php"); 
if(!$_SESSION['u_id']) {
    header("location: 404.php"); // انقله لصفحة ٤٠٤
    die(); 
     exit(); // ولاتسمح له بذلك

  }
?>
<?php include_once("inc/menu.php"); ?>

<div class="app-content content">
    <div class="content-overlay"></div>
    <div class="content-wrapper">
        <div class="content-header row">

        </div>
        <div class="content-body">
            <!-- Basic Vertical form layout section start -->
            <section id="basic-vertical-layouts">
                <div class="row match-height">
                    <div class="col-md-12 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"> اضافة عضو </h4>
                            </div>
                            <!-- file repeater  -->
                            <div class="col-xl-12 col-lg-12">
                                <div class="card">
                                    <div class="card-content">
                                        <div class="card-body">
                                            <form method="post" enctype='multipart/form-data'>
                                                <?php
                        
                        
                        $sel = mysqli_query($conn , "SELECT * FROM users"); // استعلام عن كامل قاعدة يوزرس بقاعدة البيانات
                        $selsql = mysqli_fetch_object($sel); // توزيع البيانات حسب دالة fetch_object
                        if(isset($_POST['add'])){ // اذا تم ضغط زر add
                          $u_name = $_POST['u_name']; // قيمة المتغيرات داخل الاسم
                          $u_pass = $_POST['u_pass']; // قيمة المتغير داخل الباسورد
                          $u_confpass = $_POST['u_confpass']; // قيمة المتغير داخل تاكيد الباسورد
                          $u_pass_hash = md5($_POST['u_pass']); // متغير الرمز مع التشفير
                          $sql_email = mysqli_query($conn , "SELECT * FROM users WHERE u_name = '$u_name'");
                          if(empty($u_name) OR empty($u_pass) OR empty($u_confpass) ) { // اذا كان احد الحقول فارغ
                            echo "<div class='alert alert-danger mb-2' role='alert'>الرجاء ملئ جميع الحقول </div>";
                          }elseif(mysqli_num_rows($sql_email) > 0){ // اذا كان الايميل موجود في قاعدة البيانات
                            echo "<div class='alert alert-danger mb-2' role='alert'> هذا اليوزر مستخدم </div>";
                          }elseif($u_pass != $u_confpass){ // اذا كان الباسورد ينافي التاكيد للباسورد
                            echo "<div class='alert alert-danger mb-2' role='alert'> كلمة المرور غير متطابقة</div>";
                          }else{ // اذا كان غير الموجود اعلاه
                            $sqlin = mysqli_query($conn , "INSERT INTO users (u_name,u_pass) VALUES
		                          ('$u_name','$u_pass_hash')"); // التسجيل في قاعدة البيانات
		                            if(isset($sqlin)){ // اذا تم التسجيل بقاعدة البيانات
                                  echo "<div class='alert alert-success mb-2' role='alert'> تم اضافة عضو بنجاح </div>";
                                  echo "<meta http-equiv='refresh' content='2.5; url=users.php' />";
		                              }
                                }
                              }

                        ?>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <div class="controls">
                                                                <label>اسم المستخدم</label>
                                                                <input type="text" name="u_name" class="form-control"
                                                                    placeholder="اليوزر" required
                                                                    data-validation-required-message="This name field is required">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <div class="controls">
                                                                <label>كلمة المرور</label>
                                                                <input type="password" name="u_pass"
                                                                    class="form-control" placeholder="اكتب كلمة المرور"
                                                                    required
                                                                    data-validation-required-message="The password field is required"
                                                                    minlength="6">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <div class="controls">
                                                                <label>اعادة كلمة المرور</label>
                                                                <input type="password" name="u_confpass"
                                                                    class="form-control" required
                                                                    data-validation-match-match="password"
                                                                    placeholder="اعد كتابة كلمة المرور"
                                                                    data-validation-required-message="The Confirm password field is required"
                                                                    minlength="6">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-12 d-flex flex-sm-row flex-column justify-content-end">
                                                        <button type="submit" name="add"
                                                            class="btn btn-primary glow mr-sm-1 mb-1"> <i
                                                                class="bx bx-plus"></i> اضافة </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /file repeater -->

                        </div>
                    </div>
                </div>
            </section>
            <!-- // Basic Vertical form layout section end -->

            <?php include_once("inc/footer.php"); ?>