<?php

require "Connection.php";

$fetchRole_Query = "select * from bookdetails inner join book_category where bookdetails.book_category = book_category.book_cat_id ";

$dlvryBoy = mysqli_query($connectionString,$fetchRole_Query);

?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Quixlab - Bootstrap Admin Dashboard Template by Themefisher.com</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <!-- Custom Stylesheet -->
    <link href="./plugins/tables/css/datatable/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

</head>

<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="loader">
            <svg class="circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
            </svg>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->

    
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

    <?php  require "Navbar.php"  ?>


        <div class="content-body">

            <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Home</a></li>
                    </ol>
                </div>
            </div>
            <!-- row -->

            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Book List</h4>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered zero-configuration">
                                        <thead>
                                            <tr>
                                                <th>Book Id</th>
                                                <th>Book Name</th>
                                                <th>Book Category</th>
                                                <th>Book Description</th>
                                                <th>Book Price</th>
                                                <th>Book Author</th>
                                                <th>Book Publisher</th>
                                                <th>Book Image</th>
                                                <th>Action  </th>
                                               
                                             
                                         
                                            </tr>

                                                
                                        </thead>
                                        <tbody>
                                        <?php  while($data = mysqli_fetch_assoc($dlvryBoy)){        ?>
                                        
                                            <tr>
                                                <td><?php echo  $data['book_id'];?> </td>
                                                <td><?php echo  $data['book_name'];?> </td>
                                                <td><?php echo  $data['book_cat_name'];?></td>
                                                <td><?php echo  $data['bookdesc'];?> </td>
                                                <td><?php echo  $data['bookprice'];?> </td>
                                                <td><?php echo  $data['bookauthor'];?> </td>
                                                <td><?php echo  $data['bookpublisher'];?> </td>

                                                <td><img src="ActionFiles/<?php echo  $data['book_image'];?>"   height="50" width="60" alt="abhi nahi baad me"></td>
                                            
                                                <td>
                                                    <a class="btn btn-primary btn-sm" href="ProductUpdate.php?productid=<?php echo $data['book_id'];?>">Update</a>
                                                    <br>
                                                    <a class="btn btn-danger btn-sm" href="./ActionFiles/DeleteProduct.php?productid=<?php echo $data['book_id'];?>"  >Delete</a>
                                                </td>


                                            </tr>
                                            <?php }?> 
                   
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #/ container -->
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
        
        
        <!--**********************************
            Footer start
        ***********************************-->
        <div class="footer">
            <div class="copyright">
                <p>Copyright &copy; Designed & Developed by <a href="https://themeforest.net/user/quixlab">Quixlab</a> 2018</p>
            </div>
        </div>
        <!--**********************************
            Footer end
        ***********************************-->
    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
    <script src="plugins/common/common.min.js"></script>
    <script src="js/custom.min.js"></script>
    <script src="js/settings.js"></script>
    <script src="js/gleek.js"></script>
    <script src="js/styleSwitcher.js"></script>

    <script src="./plugins/tables/js/jquery.dataTables.min.js"></script>
    <script src="./plugins/tables/js/datatable/dataTables.bootstrap4.min.js"></script>
    <script src="./plugins/tables/js/datatable-init/datatable-basic.min.js"></script>

</body>

</html>