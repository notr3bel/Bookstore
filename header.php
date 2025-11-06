<!DOCTYPE html>
<html>
<head>
	<title>College Store Billing System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<style type="text/css">
.head{
height: 80px;
width: 100%;
background: #FFF;
display: flex;
z-index: 1;
justify-content: space-between;
align-items: center;
box-shadow: 0 5px 20px 0 rgba(11,7,110,.04);
}
  .banner img{
    height:400px;
    width:400px;
  }
  .logo{
padding-left:1.5rem;
font-size:2rem;
font-weight: 600;
flex:1;
}
.font{
  font-size:20px;
}
.btn-signin {
    padding: 6px 16px;
    font-size: 14px;
    font-weight: 500;
    border-radius: 6px;
    transition: all 0.3s ease;
}
.btn-signin:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
</style>
<nav class="navbar navbar-expand-lg navbar-light  head">
      <a class="navbar-brand logo" href="index.php">Academix</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
          <li class="nav-item active">
            <a class="nav-link font" href="index.php">Home <span class="sr-only">(current)</span></a>
          </li>
          <li class="nav-item">
            <a class="nav-link font" href="about.php">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link font" href="contact.php">Contact</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <button class="btn btn-primary btn-signin">Sign in</button>
            </a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
              <a class="dropdown-item" href="admin/index.php">Admin</a>
              <a class="dropdown-item" href="employee/index.php">Employee</a>
             
          </li>
         
      </div>
      </nav>