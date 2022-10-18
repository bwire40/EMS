<?php $this->view('includes/header') ?>


<title> <?= Auth::getBranch_name() ?> Page not found</title>

<!-- Loader starts-->
<div class="loader-wrapper">
   <div class="theme-loader"></div>
</div>
<!-- Loader ends-->
<!-- page-wrapper Start-->
<div class="page-wrapper compact-sidebar" id="pageWrapper">
   <!-- Page Header Start-->
   <?php $this->view('includes/nav') ?>
   <!-- Page Header Ends -->

   <!-- Page Body Start-->
   <div class="page-body-wrapper sidebar-icon">
      <!-- Page Sidebar Start-->
      <?php $this->view('includes/sidenav') ?>
      <!-- Page Sidebar Ends-->
      <div class="page-body">
         <div class="container-fluid">
            <center class="alert-danger">
               <h1>Access Denied!!</h1>
               <h5>You dont have the right privilege to access this content</h5>
               <br>
            </center>
         </div>
         <!-- footer start-->
         <?php $this->view('includes/footer') ?>
      </div>
   </div>
</div>