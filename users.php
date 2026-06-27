<?php include_once("inc/header.php"); 
if(!$_SESSION['u_id']) {
    header("location: 404.php"); // انقله لصفحة ٤٠٤
    die(); 
     exit(); // ولاتسمح له بذلك

  }
?>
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
                    <a href="users-new.php" class="btn btn-primary glow invoice-create" role="button"
                        aria-pressed="true"><i class="bx bx-plus"></i> اضافة عضو </a>
                </div>
                <!-- Options and filter dropdown button-->
                <?php
                                  $per_page = 20;
                                    if(!isset($_GET['page'])){
                                    $page = 1;
                                    }else {
                                    $page = (int)$_GET['page'];
                                    }
                                    $start_from = ($page-1) * $per_page;
                                  $getsqlphoto = mysqli_query($conn , "SELECT * FROM users ORDER BY u_id DESC LIMIT $start_from , $per_page");
                                  $id = intval($_GET['id']);
                                  if($_REQUEST['delete'] == 'delete'){
                                     $de = mysqli_query($conn , "DELETE FROM users WHERE u_id = '".$id."'");
                                     if(isset($de)){
                                        echo "<div class='alert alert-success mb-2' role='alert'>  تم حذف العضو بنجاح   </div>";
                                        echo "<meta http-equiv='refresh' content='2.5; url=users.php' />";
                                      }else {
                                        echo "<div class='alert alert-danger mb-2' role='alert'>  عذراً حدث خطأ   </div>";
                                      }
                                    }
                                  ?>

                <div class="table-responsive">
                    <table class="table invoice-data-table dt-responsive nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>
                                    <span class="align-middle"> #</span>
                                </th>
                                <th>اسم المستخدم</th>
                                <th>التحكم</th>
                            </tr>
                        </thead>
                        <?php
                            while ($echosql = mysqli_fetch_object($getsqlphoto)) {        
                            echo "
                            <tbody>
                                <tr>
                                    <td>
                                    $echosql->u_id
                                    </td>
                                    <td><span class='invoice-amount'>$echosql->u_name</span></td>
                                    <td>
                                        <div class='invoice-action'>
                                            <a href='users-edit.php?id=$echosql->u_id' class='invoice-action-edit cursor-pointer mr-1'>
                                                <i class='bx bx-edit'></i>
                                            </a>
                                            <a href='users.php?delete=delete&id=$echosql->u_id' class='invoice-action-delete cursor-pointer'>
                                                <i class='bx bx-trash'></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>";
                            
                              }
                            ?>
                    </table>
                    <nav aria-label='Page navigation example'>
                        <?php $page_sql = mysqli_query($conn ,"SELECT * FROM users");
                                    $count_page = mysqli_num_rows($page_sql);

                                    $total_page = ceil($count_page / $per_page);
                                    ?>
                        <ul class='pagination justify-content-center mt-2'>
                            <li class='page-item previous disabled'><a class='page-link' href='#'>
                                    <i class='bx bx-chevron-right'></i>
                                </a></li>
                            <?php for($i = 1; $i <= $total_page; $i++){
                                                        if ($page == $i ) {
                                                            $ff = "class='page-item active'";
                                                        }else{
                                                            $ff = "class='page-item'";
                                                        }
                                                    echo "<li $ff><a class='page-link' href='?page=$i'>$i</a></li>";
                                                        }
                                                ?>
                            <li class='page-item next'><a class='page-link' href=''>
                                    <i class='bx bx-chevron-left'></i></a>
                            </li>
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

<?php include_once("inc/footer.php"); ?>