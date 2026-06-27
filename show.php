<?php include_once("inc/config.php");error_reporting(E_ALL ^ E_NOTICE); /*كود مايطلع الاشعارات او الاخطاء*/ 
session_start();
if (!isset($_SESSION['u_name']) && !isset($_SESSION['u_pass'])) { // اذا كان لم يسجل دخول ويحاول المساس بصفحات اخرى
  header("location: login.php"); // انقله لصفحة ٤٠٤
  die(); 
   exit(); // ولاتسمح له بذلك
}

?>
<!DOCTYPE html>
<html class="loading" lang="ar" data-textdirection="rtl">
<!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>المتدربين</title>
    <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="../assets/images/logo.png">
    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500,600%7CIBM+Plex+Sans:300,400,500,600,700"
        rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors-rtl.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/charts/apexcharts.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/extensions/dragula.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
    <!-- END: Vendor CSS-->
    <script src="https://cdn.tiny.cloud/1/yiidobqsrfx6q0b7wtrdoj8ico0g213bwvmi9ajj7zmgkggz/tinymce/5/tinymce.min.js"
        referrerpolicy="origin"></script>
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
    <link rel="stylesheet" type="text/css" href="app-assets/css-rtl/pages/dashboard-analytics.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css-rtl/core/menu/menu-types/vertical-menu.css">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <!-- <link rel="stylesheet" type="text/css" href="assets/css/style-rtl.css"> -->
    <!-- END: Custom CSS-->

</head>
<!-- END: Head-->
<!-- BEGIN: Body-->

<body
    class="vertical-layout vertical-menu-modern boxicon-layout no-card-shadow 2-columns  navbar-sticky footer-static  "
    data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">

    <!-- BEGIN: Header-->
    <div class="header-navbar-shadow"></div>
    <nav class="header-navbar main-header-navbar navbar-expand-lg navbar navbar-with-menu fixed-top ">
        <div class="navbar-wrapper">
            <div class="navbar-container content">
                <div class="navbar-collapse" id="navbar-mobile">
                    <div class="mr-auto float-left bookmark-wrapper d-flex align-items-center">
                        <ul class="nav navbar-nav">
                            <li class="nav-item mobile-menu d-xl-none mr-auto"><a
                                    class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i
                                        class="ficon bx bx-menu"></i></a></li>
                        </ul>
                    </div>
                    <ul class="nav navbar-nav float-right">

                        <li class="dropdown dropdown-user nav-item"><a
                                class="dropdown-toggle nav-link dropdown-user-link" href="#" data-toggle="dropdown">
                                <div class="user-nav d-sm-flex d-none"><span class="user-name">
                                        <?php echo $_SESSION['u_name']; ?> </span></div><span><img class="round"
                                        src="app-assets/user.png" alt="avatar" height="40" width="40"></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right pb-0">
                                <div class="dropdown-divider mb-0"></div>
                                <a class="dropdown-item" href="logout.php"><i class="bx bx-power-off mr-50"></i> تسجيل
                                    خروج </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <!-- END: Header-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <style>
    table.dataTable thead th,
    table.dataTable thead td,
    table.dataTable tfoot th,
    table.dataTable tfoot td {
        text-align: right;
    }
    </style>
    <?php include_once "inc/menu.php" ; ?>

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
                    <!-- Options and filter dropdown button-->
                    <?php
                                  $per_page = 20;
                                    if(!isset($_GET['page'])){
                                    $page = 1;
                                    }else {
                                    $page = (int)$_GET['page'];
                                    }
                                    $start_from = ($page-1) * $per_page;
                                  $getsqlphoto = mysqli_query($conn , "SELECT * FROM students ORDER BY s_id DESC ");
                                  $id = intval($_GET['id']);
                                  if($_REQUEST['delete'] == 'delete'){
                                     $de = mysqli_query($conn , "DELETE FROM students WHERE s_id = '".$id."'");
                                     if(isset($de)){
                                        echo "<div class='alert alert-success mb-2' role='alert'>  تم حذف الشريك بنجاح   </div>";
                                        echo "<meta http-equiv='refresh' content='2.5; url=joinus.php' />";
                                      }else {
                                        echo "<div class='alert alert-danger mb-2' role='alert'>  عذراً حدث خطأ   </div>";
                                      }
                                    }
                                  ?>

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
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                            while ($echosql = mysqli_fetch_object($getsqlphoto)) {
                               echo"
                            <tr>
                                <td>$echosql->s_id</td>
                                <td>$echosql->s_name</td>
                                <td>$echosql->s_phone</td>
                                <td>$echosql->s_major</td>
                                <td>$echosql->s_directing</td>
                                <td>$echosql->s_city</td>
                                <td>$echosql->s_div</td>
                            </tr>
                            ";
                            }?>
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


    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
    <script>
    // $(document).ready(function() {
    //     $('#example').DataTable({
    //         // charset: 'UTF-8',
    //         searching: false,
    //         dom: 'Bfrtip',
    //         buttons: ['copy', 'csv', 'print', {
    //                 extend: 'excelHtml5',
    //                 autoFilter: true,
    //                 sheetName: 'Exported data'
    //             },
    //             {
    //                 extend: 'pdf',
    //                 charset: 'UTF-8',
    //                 fieldSeparator: ';',
    //                 bom: true,
    //                 filename: 'CsvTest',
    //                 title: 'CsvTest'
    //             }
    //         ]

    //     });
    // });
    // new DataTable('#example', {
    //     // searching: false,
    //     initComplete: function() {
    //         this.api()
    //             .columns()
    //             .every(function() {
    //                 let column = this;
    //                 let title = column.footer().textContent;

    //                 // Create input element
    //                 let input = document.createElement('input');
    //                 input.placeholder = title;
    //                 column.footer().replaceChildren(input);

    //                 // Event listener for user input
    //                 input.addEventListener('keyup', () => {
    //                     if (column.search() !== this.value) {
    //                         column.search(input.value).draw();
    //                     }
    //                 });
    //             });
    //     }
    // });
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
    <!-- END: Page JS-->

    <?php include_once "inc/footer.php" ; ?>