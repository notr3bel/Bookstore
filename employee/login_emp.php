<?php
session_start();
include"../config/config.php";
if(isset($_POST["login"]))
{
	$username=mysqli_real_escape_string($conn,$_POST["username"]);
	$password=mysqli_real_escape_string($conn,$_POST["password"]);
    $query="select * from users where username='$username' and password='$password' " ;
    $data=mysqli_query($conn,$query);
 
    if(mysqli_num_rows($data)>0)
    {
    	 print_r($data);
     $_SESSION['users']="user";
     header('location:index.php');
    }
    else
    {
    	$msg="Invalid username or password";
    }
  

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Login - College Store</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }
        
        .brand-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: 2px;
            margin-bottom: 2rem;
            text-shadow: 0 4px 24px rgba(31, 38, 135, 0.15);
            text-align: center;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
            padding: 2.5rem;
            max-width: 400px;
            width: 100%;
            margin: 0 auto;
            backdrop-filter: blur(4px);
        }
        
        .login-card h2 {
            font-weight: 700;
            color: #4a5568;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 1.75rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            font-weight: 500;
            color: #4a5568;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }
        
        .form-control {
            height: 48px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.2s ease;
            background: #f8fafc;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: #fff;
        }
        
        .btn-login {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            padding: 0.75rem;
            font-size: 1rem;
            width: 100%;
            margin-top: 1rem;
            transition: all 0.2s ease;
            box-shadow: 0 4px 16px rgba(31, 38, 135, 0.1);
        }
        
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(31, 38, 135, 0.15);
        }
        
        .alert {
            border-radius: 12px;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            text-align: center;
            padding: 0.75rem 1rem;
        }
        
        .btn-home {
            background: #fff;
            color: #667eea;
            font-weight: 600;
            border: 2px solid #667eea;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            margin-top: 1rem;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            box-shadow: 0 4px 16px rgba(31, 38, 135, 0.08);
            width: 70%;
        }
        
        .btn-home:hover {
            background: #667eea;
            color: #fff;
            text-decoration: none;
            transform: translateY(-1px);
        }
        
        .button-container {
            display: flex;
            justify-content: center;
            width: 100%;
            margin-top: 1rem;
        }
        
        @media (max-width: 576px) {
            .brand-title {
                font-size: 2rem;
            }
            .login-card {
                padding: 1.5rem;
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="brand-title">Academix</div>
    <div class="login-card">
        <h2>Employee Login</h2>
        <?php if(isset($msg)): ?>
            <div class="alert alert-danger"><?php echo $msg; ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
            </div>
            <button type="submit" name="login" class="btn btn-login">Sign In</button>
        </form>
        <div class="button-container">
            <a href="../index.php" class="btn-home">Back to Home</a>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>