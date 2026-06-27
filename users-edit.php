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
                                <h4 class="card-title"> تعديل على العضو </h4>
                            </div>
                            <!-- file repeater  -->
                            <div class="col-xl-12 col-lg-12">
                                <div class="card">
                                    <div class="card-content">
                                        <div class="card-body">
                                            <form method="post" enctype='multipart/form-data'>
                                                <?php
                        $u_name = $_POST['u_name'];
                        $id = intval($_GET['id']);
                        $sel = mysqli_query($conn , "SELECT * FROM users WHERE u_id = '$id'");
                        $selsql = mysqli_fetch_object($sel);
                        $sql_email = mysqli_query($conn , "SELECT * FROM users WHERE u_name = '$u_name'");
                        if($_REQUEST['id'] == $selsql->u_id){
                        $de = mysqli_query($conn , "SELECT * FROM users WHERE u_id = '$id'");
                        $ecde = mysqli_fetch_object($de);
                           if(isset($de)){
                             if(isset($_POST['add'])) {
                               if(empty($u_name)) {
                                 echo "<div class='alert alert-danger mb-2' role='alert'>الرجاء ملئ جميع الحقول </div>";
                               }else{
                               $updatesql = mysqli_query($conn , "UPDATE users SET
                               u_name = '$u_name'
                               WHERE u_id = '$id'
                             ");
                             if(isset($updatesql)) {
                               echo "<div class='alert alert-success mb-2' role='alert'>تم تحديث المعلومات بنجاح </div>";
                               echo "<meta http-equiv='refresh' content='2.5; url=users.php' />";
                             }else{
                               echo "<div class='alert alert-danger mb-2' role='alert'> لم يتم تحديث البيانات لوجود مشكلة في النظام</div>";
                             }
                            }
                          }
                        }
                      }
                      $de2 = mysqli_query($conn , "SELECT * FROM users WHERE u_id = '$id'");
                      while ($ecde2 = mysqli_fetch_object($de2)) {
                        ?>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <div class="controls">
                                                                <label>اسم المستخدم</label>
                                                                <input type="text" name="u_name" class="form-control"
                                                                    placeholder="اليوزر"
                                                                    value="<?php echo $ecde2->u_name ?>" required
                                                                    data-validation-required-message="This name field is required">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-12 d-flex flex-sm-row flex-column justify-content-end">
                                                        <button type="submit" name="add"
                                                            class="btn btn-primary glow mr-sm-1 mb-1"> حفظ </button>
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