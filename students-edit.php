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
                                <h4 class="card-title"> تعديل بيانات </h4>
                            </div>
                            <!-- file repeater  -->
                            <div class="col-xl-12 col-lg-12">
                                <div class="card">
                                    <div class="card-content">
                                        <div class="card-body">
                                            <form action="#" method="post" class="form form-vertical">
                                                <?php
                                                $id = intval($_GET['id']);
                                                $sel = mysqli_query($conn , "SELECT * FROM students WHERE s_id = '$id'");
                                                $selsql = mysqli_fetch_object($sel);
                                                if($_REQUEST['id'] == $selsql->s_id){
                                                    $de = mysqli_query($conn , "SELECT * FROM students WHERE s_id = '$id'");
                                                    $ecde = mysqli_fetch_object($de);
                                                    if(isset($de)){
                                                        if(isset($_POST['add'])) { // اذا تم ضغط الزر add
                                                            $s_name = $_POST['s_name']; // قيمة المتغيرات داخل الاسم
                                                            $s_phone = $_POST['s_phone'];
                                                            $s_major = $_POST['s_major'];
                                                            $s_directing = $_POST['s_directing']; // قيمة المتغيرات داخل الاسم
                                                            $s_city = $_POST['s_city'];
                                                            $s_div = $_POST['s_div'];
                        
                                                            if(empty($s_name) OR empty($s_phone) OR empty($s_major) ) { // اذا كان احد الانبوتات فارغ يظهر رسالة
                                                                echo "<div class='alert alert-danger mb-2' role='alert'>  الرجاء ملئ جميع الحقول </div>";
                                                            }else{
                                                                $sqlin = mysqli_query($conn , "UPDATE students SET
                                                                    s_name = '$s_name',
                                                                    s_phone = '$s_phone',
                                                                    s_major = '$s_major',
                                                                    s_directing = '$s_directing',
                                                                    s_city = '$s_city',
                                                                    s_div = '$s_div'
                                                                    WHERE s_id = '$id'
                                                                    ");  // التحديث في قاعدة البيانات
                                                        
                                                                if(isset($sqlin)){ // اذا التسجيل في قاعدة البيانات
                                                                    echo "<div class='alert alert-success mb-2' role='alert'>  تم تعديل البيانات بنجاح   </div>";
                                                                    echo "<meta http-equiv='refresh' content='2.5; url=students.php' />";
                                                                }
                                                            }
                                                        } // نهاية شرط الضغط على الزر add

                                                    } // نهاية الشرط الثاني
                                                } // نهاية الشرط الاول التحقق من الايدي
                                                $de2 = mysqli_query($conn , "SELECT * FROM students WHERE s_id = '$id'");
                                                while ($ecde2 = mysqli_fetch_object($de2)) {
                                                    if($ecde2->s_directing == "0"){
                                                        $s_directing = "";
                                                       }else{
                                                        $s_directing = $ecde2->s_directing;
                                                       }  
                        
                                                       if($ecde2->s_city == "0"){
                                                        $s_city = "";
                                                       }else{
                                                        $s_city = $ecde2->s_city;
                                                       } 
                        
                                                       if($ecde2->s_div == "0"){
                                                        $s_div = "";
                                                       }else{
                                                        $s_div = $ecde2->s_div;
                                                       } 
                                                    ?>
                                                <div class="row">
                                                    <div class="col-12 col-md-12 col-sm-12 form-group">
                                                        <label for="first-name-vertical"> اسم المتدرب </label>
                                                        <input type="text" class="form-control"
                                                            placeholder=" اسم المتدرب  " name="s_name"
                                                            value="<?php echo $ecde2->s_name ?>">
                                                    </div>

                                                    <div class="col-12 col-md-12 col-sm-12 form-group">
                                                        <label for="first-name-vertical"> رقم الجوال </label>
                                                        <input class="form-control" rows="2" placeholder="رقم الجوال"
                                                            name="s_phone" value="<?php echo $ecde2->s_phone ?>" />
                                                    </div>

                                                    <div class="col-12 col-md-12 col-sm-12 form-group">
                                                        <label for="first-name-vertical"> التخصص </label>
                                                        <input type="text" class="form-control" placeholder="التخصص"
                                                            name="s_major" value="<?php echo $ecde2->s_major ?>">
                                                    </div>

                                                    <div class="col-12 col-md-12 col-sm-12 form-group">
                                                        <label for="first-name-vertical"> التوجية </label>
                                                        <input type="text" class="form-control" placeholder="التوجية"
                                                            name="s_directing" value="<?php echo $s_directing ?>">
                                                    </div>

                                                    <!-- <div class="col-12 col-md-12 col-sm-12 form-group">
                                                        <label for="first-name-vertical"> المدينة </label>
                                                        <input type="text" class="form-control" placeholder="المدينة"
                                                            name="s_city" value="<?php echo $s_city ?>">
                                                    </div> -->
                                                    <div class="col-12 col-md-12 col-sm-12 form-group">
                                                        <label for="first-name-vertical"> المدينة </label>
                                                        <select name="s_city" class="form-control">
                                                            <option selceted>اختر المدينة</option>
                                                            <option value="بريدة"> بريدة </option>
                                                            <option value="عنيزة"> عنيزة </option>
                                                            <option value="الرس"> الرس </option>
                                                            <option value="المذنب"> المذنب </option>
                                                            <option value="البكيرية"> البكيرية </option>
                                                            <option value="البدائع"> البدائع </option>
                                                            <option value="الأسياح"> الأسياح </option>
                                                            <option value="النبهانية"> النبهانية </option>
                                                            <option value="عيون الجواء"> عيون الجواء </option>
                                                            <option value="رياض الخبراء"> رياض الخبراء </option>
                                                            <option value="الشماسية"> الشماسية </option>
                                                            <option value="عقلة الصقور"> عقلة الصقور </option>
                                                            <option value="ضرية"> ضرية </option>
                                                        </select>

                                                    </div>

                                                    <div class="col-12 col-md-12 col-sm-12 form-group">
                                                        <label for="first-name-vertical"> الشعبة </label>
                                                        <input type="text" class="form-control" placeholder="الشعبة"
                                                            name="s_div" value="<?php echo $s_div ?>">
                                                    </div>


                                                    <div class="col form-group p-0">
                                                        <button class="btn btn-primary" type="submit" name="add">
                                                            حفظ
                                                        </button>
                                                    </div>
                                                </div>
                                        </div>
                                        <?php } ?>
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