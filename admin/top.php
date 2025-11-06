<?php
session_start();
include('database.inc.php');
if(!isset($_SESSION['users'])){
	header('location:login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>College Store Admin</title>

 <link rel="stylesheet" href="assets/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="assets/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="assets/css/dataTables.bootstrap4.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="assets/css/bootstrap-datepicker.min.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<style>
*{
  font-family: 'Poppins', sans-serif;
  text-transform: capitalize;
}

body {
  background: #f8f9fa;
}

.navbar {
  background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.navbar-brand h1 {
  color: #fff;
  font-weight: 600;
  font-size: 1.5rem;
  margin: 0;
}

.nav-profile-name {
  color: #fff;
  font-weight: 500;
}

.sidebar {
  background: #fff;
  box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
}

.sidebar .nav-item .nav-link {
  color: #4b5563;
  padding: 12px 20px;
  border-radius: 8px;
  margin: 4px 12px;
  transition: all 0.3s ease;
}

.sidebar .nav-item .nav-link:hover {
  background: #f3f4f6;
  color: #4f46e5;
}

.sidebar .nav-item .nav-link.active {
  background: #4f46e5;
  color: #fff;
}

.sidebar .nav-item .nav-link i {
  margin-right: 10px;
  font-size: 1.2rem;
}

.dropdown-menu {
  border: none;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  border-radius: 8px;
}

.dropdown-item {
  padding: 8px 20px;
  color: #4b5563;
  transition: all 0.2s ease;
}

.dropdown-item:hover {
  background: #f3f4f6;
  color: #4f46e5;
}

.content-wrapper {
  background: #f8f9fa;
  padding: 2rem;
}
</style>
<body class="sidebar-light">
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="navbar-menu-wrapper d-flex align-items-stretch justify-content-between">
        <ul class="navbar-nav mr-lg-2 d-none d-lg-flex">
          <li class="nav-item nav-toggler-item">
            <button class="navbar-toggler align-self-center" type="button" data-toggle="minimize">
              <span class="mdi mdi-menu"></span>
            </button>
          </li>
          
        </ul>
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
          <a class="navbar-brand brand-logo" href="index.php"><h1>Academix</h1></a>
          <a class="navbar-brand brand-logo-mini" href="index.php">Academix</a>
        </div>
        <ul class="navbar-nav navbar-nav-right">
          
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <span class="nav-profile-name"><i class="mdi mdi-account-circle mr-2"></i>Admin</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item" href="admin_change_password.php">
                <i class="mdi mdi-lock text-primary mr-2"></i>
                Change Password
              </a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="logout.php">
                <i class="mdi mdi-logout text-primary mr-2"></i>
                Logout
              </a>
            </div>
          </li>
          
          <li class="nav-item nav-toggler-item-right d-lg-none">
            <button class="navbar-toggler align-self-center" type="button" data-toggle="offcanvas">
              <span class="mdi mdi-menu"></span>
            </button>
          </li>
        </ul>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_settings-panel.html -->
      <!-- partial -->
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="index.php">
              <i class="mdi mdi-view-dashboard menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="category.php">
              <i class="mdi mdi-shape menu-icon"></i>
              <span class="menu-title">Category</span>
            </a>
          </li>
           <li class="nav-item">
            <a class="nav-link" href="product.php">
              <i class="mdi mdi-package menu-icon"></i>
              <span class="menu-title">Product</span>
            </a>
          </li>
           <li class="nav-item">
            <a class="nav-link" href="customer.php">
              <i class="mdi mdi-account-group menu-icon"></i>
              <span class="menu-title">Customer</span>
            </a>
          </li>
           <li class="nav-item">
            <a class="nav-link" href="employees.php">
              <i class="mdi mdi-account-multiple menu-icon"></i>
              <span class="menu-title">Employees</span>
            </a>
          </li>
                     <li class="nav-item">
            <a class="nav-link" href="sellreport.php">
              <i class="mdi mdi-chart-bar menu-icon"></i>
              <span class="menu-title">Sell Report</span>
            </a>
          </li>
          
		  
          
        </ul>
      </nav>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
        