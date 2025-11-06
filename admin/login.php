<?php
include'header.php';
session_start();
include('database.inc.php');
include('function.inc.php');
$msg="";
if(isset($_POST['submit'])){
	//$username=$_POST["username"];
	//$password=$_POST["password"];
	
	$username=get_safe_value($_POST['username']);
	$password=get_safe_value($_POST['password']);
	
   $sql="select * from admin where username='$username' and password='$password'";
	$res=mysqli_query($con,$sql);
	if(mysqli_num_rows($res)>0){
		$row=mysqli_fetch_assoc($res);
		$_SESSION['users']=$row["username"];
		redirect('index.php');
	}else{
		$msg="Please enter valid login details";
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - College Store</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 60%);
            animation: rotate 30s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .brand-title {
            font-size: 3rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: 2px;
            margin-bottom: 2rem;
            text-shadow: 0 4px 24px rgba(31, 38, 135, 0.15);
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
            padding: 2.5rem;
            max-width: 420px;
            width: 100%;
            margin: 0 auto;
            backdrop-filter: blur(8px);
            position: relative;
            z-index: 1;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .login-card h2 {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 1.75rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-group label {
            font-weight: 500;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            display: block;
        }

        .form-control {
            height: 50px;
            border-radius: 12px;
            border: 2px solid #e8eaf6;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-control:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 0 3px rgba(44, 62, 80, 0.1);
            background: #fff;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 2.3rem;
            color: #2c3e50;
            opacity: 0.7;
        }

        .btn-login {
            background: linear-gradient(90deg, #2c3e50 0%, #3498db 100%);
            color: #fff;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            padding: 0.75rem;
            font-size: 1rem;
            width: 100%;
            margin-top: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 16px rgba(44, 62, 80, 0.2);
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(44, 62, 80, 0.3);
        }

        .btn-login::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.2) 50%, rgba(255,255,255,0) 100%);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .btn-login:hover::after {
            transform: translateX(100%);
        }

        .alert {
            border-radius: 12px;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            text-align: center;
            padding: 0.75rem 1rem;
            background: #ffebee;
            border: none;
            color: #c62828;
        }

        .btn-home {
            background: #fff;
            color: #2c3e50;
            font-weight: 600;
            border: 2px solid #2c3e50;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            margin-top: 1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            box-shadow: 0 4px 16px rgba(44, 62, 80, 0.08);
            width: 70%;
        }

        .btn-home:hover {
            background: #2c3e50;
            color: #fff;
            text-decoration: none;
            transform: translateY(-2px);
        }

        .button-container {
            display: flex;
            justify-content: center;
            width: 100%;
            margin-top: 1rem;
        }

        @media (max-width: 576px) {
            .brand-title {
                font-size: 2.5rem;
            }
            .login-card {
                padding: 1.5rem;
                margin: 1rem;
            }
            .btn-home {
                width: 100%;
            }
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="search"],
        input[type="number"],
        input[type="tel"],
        textarea {
            text-transform: none !important;
            -webkit-text-transform: none !important;
            -moz-text-transform: none !important;
            -ms-text-transform: none !important;
        }
    </style>
</head>
<body>
    <div class="brand-title">Academix</div>
    <div class="login-card">
        <h2>Admin Sign In</h2>
        <?php if(isset($msg) && $msg): ?>
            <div class="alert">
                <i class="fas fa-exclamation-circle"></i> <?php echo $msg; ?>
            </div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group w-100">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" required autofocus>
            </div>
            <div class="form-group w-100">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
            </div>
            <button type="submit" name="submit" class="btn btn-login">
                <i class="fas fa-sign-in-alt mr-2"></i> Sign In
            </button>
        </form>
        <div class="button-container">
            <a href="../index.php" class="btn-home">
                <i class="fas fa-home mr-2"></i> Back to Home
            </a>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>