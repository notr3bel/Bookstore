<?php
include "config/config.php";

if(isset($_POST["submit"])) {
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    
    // Check if username already exists
    $check_query = "SELECT * FROM users WHERE username = '$username'";
    $check_result = mysqli_query($conn, $check_query);
    
    if(mysqli_num_rows($check_result) > 0) {
        $error = "Username already exists!";
    } else {
        // Insert new user
        $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        $result = mysqli_query($conn, $query);
        
        if($result) {
            $success = "User added successfully!";
        } else {
            $error = "Error adding user: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add New User</title>
    <link rel="stylesheet" href="css/caroline.css">
</head>
<body>
    <div class="container">
        <form method="post">
            <div class="input-box">
                <h1>Add New User</h1>
                <?php if(isset($error)) { ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php } ?>
                <?php if(isset($success)) { ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php } ?>
            </div>
            <div class="input-box">
                <label>Username</label>
                <input type="text" name="username" class="input" required>
            </div>
            <div class="input-box">
                <label>Password</label>
                <input type="password" name="password" class="input" required>
            </div>
            <div class="input-box">
                <input type="submit" name="submit" value="Add User" class="btn btn-primary">
            </div>
        </form>
    </div>
</body>
</html> 