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
                                <h4 class="card-title"> اضافة متدرب </h4>
                            </div>
                            <!-- file repeater  -->
                            <div class="col-xl-12 col-lg-12">
                                <div class="card">
                                    <div class="card-content">
                                        <div class="card-body">
                                            <form action="#" method="post" class="form form-vertical"
                                                enctype='multipart/form-data'>
                                                <?php 

                                                    if(isset($_POST['add'])) { // اذا تم ضغط الزر add
                                                        $s_id = $_POST['s_id']; // قيمة المتغيرات داخل الاسم
                                                        $s_name = $_POST['s_name']; // قيمة المتغيرات داخل الاسم
                                                        $s_phone = $_POST['s_phone']; // قيمة المتغيرات داخل الاسم
                                                        $s_major = $_POST['s_major']; // قيمة المتغيرات داخل الاسم

                                                        if(empty($s_id) OR empty($s_name) OR empty($s_phone) OR empty($s_major) ) { // اذا كان احد الانبوتات فارغ يظهر رسالة
                                                            echo "<div class='alert alert-danger mb-2' role='alert'>  الرجاء ملئ جميع الحقول </div>";
                                                        }else{
                                                            $sqlin = mysqli_query($conn , "INSERT INTO students (s_id,s_name,s_phone,s_major,s_directing,s_city,s_div) VALUES
                                                            ('$s_id','$s_name','$s_phone','$s_major','0','0','0')"); // التسجيل فقاعدة البيانات
                                                            
                                                            if(isset($sqlin)){ // اذا التسجيل في قاعدة البيانات
                                                                echo "<div class='alert alert-success mb-2' role='alert'>  تم اضافة المتدرب بنجاح   </div>";
                                                                echo "<meta http-equiv='refresh' content='2.5; url=students.php' />";
                                                            }else{ // اذا لم يتم رفع الصورة
                                                                echo "<div class='alert alert-danger mb-2' role='alert'>  عذراً حدث خطأ باضافة الطالب  </div>";
                                                            }
                                                        } // نهاية مابعد الشرط الفارغ
                                                    } // نهاية شرط الضغط على الزر add

                               ?>
                                                <div class="row">
                                                    <div class="col-12 col-md-12 col-sm-12 form-group">
                                                        <label for="first-name-vertical"> رقم المتدرب </label>
                                                        <input type="text" class="form-control"
                                                            placeholder=" رقم المتدرب " name="s_id">
                                                    </div>
                                                    <div class="col-12 col-md-12 col-sm-12 form-group">
                                                        <label for="first-name-vertical"> اسم المتدرب </label>
                                                        <input type="text" class="form-control"
                                                            placeholder=" اسم المتدرب  " name="s_name">
                                                    </div>
                                                    <div class="col-12 col-md-12 col-sm-12 form-group">
                                                        <label for="first-name-vertical"> رقم الجوال</label>
                                                        <input type="text" class="form-control" placeholder="رقم الجوال"
                                                            name="s_phone">
                                                    </div>

                                                    <div class="col-12 col-md-12 col-sm-12 form-group">
                                                        <label for="first-name-vertical"> التخصص </label>
                                                        <input type="text" class="form-control" placeholder="التخصص"
                                                            name="s_major">
                                                    </div>
                                                    <!-- <div class="col-12 col-md-12 col-sm-12 form-group">
                                                        <label for="first-name-vertical"> رقم الترتيب </label>
                                                        <p>رقم الترتيب بالصفحة الرئيسية ابتداءاً من 0-5 ، في حال لا تريد
                                                            اضافتها بالرئيسية ضع رقم 6</p>
                                                        <select name="s_mov" class="form-control">
                                                            <option value="6">اختر الترتيب</option>
                                                            <option value="1"> 1 </option>
                                                            <option value="2"> 2 </option>
                                                            <option value="3"> 3 </option>
                                                            <option value="4"> 4 </option>
                                                            <option value="5"> 5 </option>
                                                            <option value="6"> 6 </option>
                                                            <option value="7"> 7 </option>
                                                        </select>

                                                    </div> -->
                                                    <div class="col form-group p-0">
                                                        <button class="btn btn-primary" type="submit" name="add">
                                                            <i class="bx bx-plus"></i> اضافة
                                                        </button>
                                                    </div>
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