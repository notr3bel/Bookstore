<?php
include('top.php');
include('database.inc.php');

if(isset($_POST['reset'])) {
    // Start transaction
    mysqli_begin_transaction($con);
    
    try {
        // Reset product IDs
        mysqli_query($con, "TRUNCATE TABLE product");
        mysqli_query($con, "ALTER TABLE product AUTO_INCREMENT = 1");
        
        // Reset employee IDs
        mysqli_query($con, "TRUNCATE TABLE users");
        mysqli_query($con, "ALTER TABLE users AUTO_INCREMENT = 1");
        
        // Reset transaction IDs
        mysqli_query($con, "TRUNCATE TABLE transaction");
        mysqli_query($con, "ALTER TABLE transaction AUTO_INCREMENT = 1");
        
        // Reset customer IDs
        mysqli_query($con, "TRUNCATE TABLE customer");
        mysqli_query($con, "ALTER TABLE customer AUTO_INCREMENT = 1");
        
        // Commit transaction
        mysqli_commit($con);
        $success = "All IDs have been reset successfully!";
    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($con);
        $error = "Error resetting IDs: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset IDs</title>
</head>
<body>
    <div class="card">
        <div class="card-body">
            <h1 class="grid_title">Reset System IDs</h1>
            
            <?php if(isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="alert alert-warning">
                <strong>Warning!</strong> This action will:
                <ul>
                    <li>Delete all products</li>
                    <li>Delete all employees</li>
                    <li>Delete all transactions</li>
                    <li>Delete all customer records</li>
                    <li>Reset all ID counters to 1</li>
                </ul>
                This action cannot be undone!
            </div>
            
            <form method="post" onsubmit="return confirm('Are you absolutely sure you want to reset all IDs? This will delete all data!');">
                <button type="submit" name="reset" class="btn btn-danger">Reset All IDs</button>
            </form>
        </div>
    </div>
</body>
</html>
<?php include('footer.php');?> 