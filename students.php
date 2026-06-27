<?php include_once("inc/header.php"); 
if(!$_SESSION['u_id']) {
    header("location: 404.php"); // انقله لصفحة ٤٠٤
    die(); 
     exit(); // ولاتسمح له بذلك

  }
?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

<style>
table.dataTable thead th,
table.dataTable thead td,
table.dataTable tfoot th,
table.dataTable tfoot td {
    text-align: right;
}
</style>
<?php include_once("inc/menu.php"); ?>

<!-- BEGIN: Content-->
<div class="app-content content">
    <div class="content-overlay"></div>
    <div class="content-wrapper">
        <div class="content-header row">
        </div>
        <div class="content-body">
            <!-- invoice list -->
            <section class="invoice-list-wrapper">
                <!-- create invoice button-->
                <div class="invoice-create-btn mb-1">
                    <a href="students-new.php" class="btn btn-primary glow invoice-create" role="button"
                        aria-pressed="true"> <i class="bx bx-plus"></i> اضافة متدرب </a>
                </div>
                <?php
                                  $per_page = 100;
                                    if(!isset($_GET['page'])){
                                    $page = 1;
                                    }else {
                                    $page = (int)$_GET['page'];
                                    }
                                    $start_from = ($page-1) * $per_page;
                                  $getsqlphoto = mysqli_query($conn , "SELECT * FROM `students` ORDER BY s_id DESC LIMIT $start_from , $per_page");
                                  $id = intval($_GET['id']);
                                  if($_REQUEST['delete'] == 'delete'){
                                     $de = mysqli_query($conn , "DELETE FROM students WHERE s_id = '".$id."'");
                                     if(isset($de)){
                                        echo "<div class='alert alert-success mb-2' role='alert'>  تم حذف المتدرب بنجاح   </div>";
                                        echo "<meta http-equiv='refresh' content='2.5; url=students.php' />";
                                      }else {
                                        echo "<div class='alert alert-danger mb-2' role='alert'>  عذراً حدث خطأ   </div>";
                                      }
                                    }
                                  ?>
                <!-- Options and filter dropdown button-->
                <div class="table-responsive">
                    <table id="example" class="display" style="width:100%">
                        <thead>
                            <tr>
                                <th>رقم المتدرب</th>
                                <th>اسم المتدرب</th>
                                <th>رقم الجوال</th>
                                <th>التخصص</th>
                                <th>التوجية</th>
                                <th>المدينة</th>
                                <th>الشعبة</th>
                                <th>التحكم</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($echosql = mysqli_fetch_object($getsqlphoto)) {  
                               $s_dec = substr($echosql->s_dec,0,40);  

                               if($echosql->s_directing == "0" || $echosql->s_directing == "" ){
                                $s_directing = "لايوجد";
                               }else{
                                $s_directing = $echosql->s_directing;
                               }  

                               if($echosql->s_city == "0" || $echosql->s_city == "" ){
                                $s_city = "لايوجد";
                               }else{
                                $s_city = $echosql->s_city;
                               } 

                               if($echosql->s_div == "0" || $echosql->s_div == ""){
                                $s_div = "لايوجد";
                               }else{
                                $s_div = $echosql->s_div;
                               } 
                               echo"
                            <tr>
                                <td>$echosql->s_id</td>
                                <td>$echosql->s_name</td>
                                <td>$echosql->s_phone</td>
                                <td>$echosql->s_major</td>
                                <td>$s_directing</td>
                                <td>$s_city</td>
                                <td>$s_div</td>
                                <td>
                                        <div class='invoice-action'>
                                            <a href='students-edit.php?id=$echosql->s_id' class='invoice-action-edit cursor-pointer mr-1'>
                                                <i class='bx bx-edit'></i>
                                            </a>
                                            <a href='students.php?delete=delete&id=$echosql->s_id' class='invoice-action-delete cursor-pointer '>
                                                <i class='bx bx-trash'></i>
                                            </a>
                                        </div>
                                    </td>
                            </tr>
                            ";
                            
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>رقم المتدرب</th>
                                <th>اسم المتدرب</th>
                                <th>رقم الجوال</th>
                                <th>التخصص</th>
                                <th>التوجية</th>
                                <th>المدينة</th>
                                <th>الشعبة</th>
                                <!-- <th>التحكم</th> -->
                            </tr>
                        </tfoot>
                    </table>
                    <nav aria-label='Page navigation example'>
                        <?php $page_sql = mysqli_query($conn ,"SELECT * FROM students");
                                    // $count_page = mysqli_num_rows($page_sql);

                                    // $total_page = ceil($count_page / $per_page);
                                    ?>
                        <ul class='pagination justify-content-center mt-2'>
                            <!-- <li class='page-item previous disabled'><a class='page-link' href='#'>
                                    <i class='bx bx-chevron-right'></i>
                                </a></li> -->
                            <?php 
                            // for($i = 1; $i <= $total_page; $i++){
                            //                             if ($page == $i ) {
                            //                                 $ff = "class='page-item active'";
                            //                             }else{
                            //                                 $ff = "class='page-item'";
                            //                             }
                            //                         echo "<li $ff><a class='page-link' href='?page=$i'>$i</a></li>";
                            //                             }
                                                ?>
                            <!-- <li class='page-item next'><a class='page-link' href=''>
                                    <i class='bx bx-chevron-left'></i></a>
                            </li> -->
                        </ul>
                    </nav>
                </div>
            </section>
        </div>
    </div>
</div>
<!-- END: Content-->



</div>
<div class="sidenav-overlay"></div>
<div class="drag-target"></div>

<!-- BEGIN: Page Vendor JS-->
<script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
<script src="app-assets/vendors/js/tables/datatable/dataTables.bootstrap4.min.js"></script>
<script src="app-assets/vendors/js/tables/datatable/datatables.checkboxes.min.js"></script>
<script src="app-assets/vendors/js/tables/datatable/dataTables.responsive.min.js"></script>
<script src="app-assets/vendors/js/tables/datatable/responsive.bootstrap.min.js"></script>
<!-- END: Page Vendor JS-->

<!-- BEGIN: Page JS-->
<script src="app-assets/js/scripts/pages/app-invoice.js"></script>
<!-- END: Page JS-->


<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script>
new DataTable('#example', {
    dom: 'Bfrtip',
    buttons: ['copy', 'csv', 'pdf', 'excel'],
    initComplete: function() {
        this.api()
            .columns()
            .every(function() {

                let column = this;

                // Create select element
                let select = document.createElement('select');
                select.add(new Option(''));
                column.footer().replaceChildren(select);

                // Apply listener for user change in value
                select.addEventListener('change', function() {
                    var val = DataTable.util.escapeRegex(select.value);

                    column
                        .search(val ? '^' + val + '$' : '', true, false)
                        .draw();
                });

                // Add list of options

                column
                    .data()
                    .unique()
                    .sort()
                    .each(function(d, j) {
                        select.add(new Option(d));
                    });
            });
    }
});
</script>
<?php include_once("inc/footer.php"); ?>