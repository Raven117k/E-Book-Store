<?php
                       session_start();
                       if (isset($_SESSION['user_id'])) {
                        // display the user profile icon
                        $profile_icon = $_SESSION['userimage'];
                        $useremail = $_SESSION['useremail'];
                        $username = $_SESSION['username'];
                        $user_id = $_SESSION['user_id'];
                       }
                     

                       ?>
 
 
 <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header" style="background-color:#bff9fd">
            <div class="brand-logo">
                <a href="index.php">
                   <img src="images/logo.png" width="180px" alt="PICCC" >
                </a>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
            Header start
        ***********************************-->
        <div class="header">    
            <div class="header-content clearfix">
                
                <div class="nav-control">
                    <div class="hamburger">
                        <span class="toggle-icon"><i class="icon-menu"></i></span>
                    </div>
                </div>
              
                <div class="header-right">
                    <ul class="clearfix">
                       
                       
                       
                        <li class="icons dropdown">
                            <div class="user-img c-pointer position-relative"   data-toggle="dropdown">
                                <span class="activity active"></span>
                                <img src="images/user/1.png" height="40" width="40" alt="">
                            </div>
                            <div class="drop-down dropdown-profile animated fadeIn dropdown-menu">
                                <div class="dropdown-content-body">
                                    <ul>
                                    <a class="btn btn-primary w-100 btnhover btn-sm" href="../shop-login.php">Log Out</a>   
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="nk-sidebar">           
            <div class="nk-nav-scroll">
                <ul class="metismenu" id="menu">
                    <li class="nav-label">Dashboard</li>
                  
                    <li class="nav-label">Admin Operations</li>
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="icon-envelope menu-icon"></i> <span class="nav-text">User Operation</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="AddUser.php">Add User</a></li>
                            <li><a href="UserList.php">User List</a></li>
                        
                        </ul>
                    </li>
                    <!-- ADD CAT CRUD -->
                  
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="icon-envelope menu-icon"></i> <span class="nav-text">Category Operation</span>
                          </a>
                          <ul aria-expanded="false">
                              <li><a href="AddCategory.php">Add Category</a></li>
                              <li><a href="CategoryList.php">Category List</a></li>
                              
                          </ul>
                      </li>
                      
                    
                    <!-- ADD ROLE CRUD eND -->
                 
                 
                    <!-- ORDER CRUD -->
                  
                  <li>
                      <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                          <i class="icon-envelope menu-icon"></i> <span class="nav-text">Mail</span>
                        </a>
                        <ul aria-expanded="false">
                            <!-- <li><a href="OrderForm.php">Add Order</a></li> -->
                            <li><a href="mails.php">Mail List</a></li>
                            
                        </ul>
                    </li>

                    <!-- ...  -->
                    <li>
                      <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                          <i class="icon-envelope menu-icon"></i> <span class="nav-text">FAQ</span>
                        </a>
                        <ul aria-expanded="false">
                            <!-- <li><a href="OrderForm.php">Add Order</a></li> -->
                            <li><a href="addfaq.php">Add FAQ</a></li>
                            <li><a href="faqlist.php">FAQ List</a></li>
                            
                            
                        </ul>
                    </li>
                    
                    <!-- ORDER CRUD eND -->
                  
                    <!-- Testimonial CRUD -->
                  
                  <li>
                      <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                          <i class="icon-envelope menu-icon"></i> <span class="nav-text">Reviews Operation</span>
                        </a>
                        <ul aria-expanded="false">
                         
                            <li><a href="Reviewlist.php">Reviews List</a></li>
                            
                        </ul>
                    </li>
                    
                    <!-- Testimonial CRUD eND -->



 <!-- ADD ROLE CRUD -->
                  
 <li>
    <a class="has-arrow" href="javascript:void()" aria-expanded="false">
        <i class="icon-envelope menu-icon"></i> <span class="nav-text">Product Operation</span>
      </a>
      <ul aria-expanded="false">
          <li><a href="AddProduct.php">Add Product</a></li>
          <li><a href="ProductList.php">Product List</a></li>
          
      </ul>
  </li>
  
  <!-- ADD ROLE CRUD eND -->

                    
                </ul>
            </div>
        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->

        <!--**********************************
            Content body start
        ***********************************-->