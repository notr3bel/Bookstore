<?php include('top.php');?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Management</title>
</head>
<body>

<div class="card">
    <div class="card-body">
        <h1 class="grid_title">Employee Master</h1>
        <a href="addemployee.php" class="add_link">Add Employee</a>

        <?php
        // Handle delete operation
        if(isset($_GET['delete'])) {
            $id = mysqli_real_escape_string($con, $_GET['delete']);
            $delete_query = "DELETE FROM users WHERE User_id = ?";
            $stmt = mysqli_prepare($con, $delete_query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            
            if(mysqli_stmt_execute($stmt)) {
                echo "<div class='alert alert-success'>Employee deleted successfully!</div>";
            } else {
                echo "<div class='alert alert-danger'>Error deleting employee: " . mysqli_error($con) . "</div>";
            }
        }

        // Handle edit operation
        if(isset($_POST['update'])) {
            $id = mysqli_real_escape_string($con, $_POST['user_id']);
            $username = mysqli_real_escape_string($con, $_POST['username']);
            $password = mysqli_real_escape_string($con, $_POST['password']);
            
            $update_query = "UPDATE users SET username = ?, password = ? WHERE User_id = ?";
            $stmt = mysqli_prepare($con, $update_query);
            mysqli_stmt_bind_param($stmt, "ssi", $username, $password, $id);
            
            if(mysqli_stmt_execute($stmt)) {
                echo "<div class='alert alert-success'>Employee updated successfully!</div>";
            } else {
                echo "<div class='alert alert-danger'>Error updating employee: " . mysqli_error($con) . "</div>";
            }
        }
        ?>

        <div class="row grid_box">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="order-listing" class="table">
                        <thead>
                            <tr>
                                <th width="10%">ID</th>
                                <th width="30%">Username</th>
                                <th width="30%">Password</th>
                                <th width="15%">Edit</th>
                                <th width="15%">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include "database.inc.php";
                            $query = "SELECT * FROM users ORDER BY User_id DESC";
                            $data = mysqli_query($con, $query);
                            
                            while($res = mysqli_fetch_assoc($data)) {
                                $username = $res["username"];
                                $user_id = $res["User_id"];
                                $password = $res["password"];
                                
                                echo "
                                <tr>
                                    <td>$user_id</td>
                                    <td>$username</td>
                                    <td>********</td>
                                    <td>
                                        <button type='button' class='btn btn-primary' data-toggle='modal' data-target='#editModal$user_id'>
                                            Edit
                                        </button>
                                    </td>
                                    <td>
                                        <a href='employees.php?delete=$user_id' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this employee?\")'>Delete</a>
                                    </td>
                                </tr>
                                
                                <!-- Edit Modal -->
                                <div class='modal fade' id='editModal$user_id' tabindex='-1' role='dialog' aria-labelledby='editModalLabel$user_id' aria-hidden='true'>
                                    <div class='modal-dialog' role='document'>
                                        <div class='modal-content'>
                                            <div class='modal-header'>
                                                <h5 class='modal-title' id='editModalLabel$user_id'>Edit Employee</h5>
                                                <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                                                    <span aria-hidden='true'>&times;</span>
                                                </button>
                                            </div>
                                            <form method='post'>
                                                <div class='modal-body'>
                                                    <input type='hidden' name='user_id' value='$user_id'>
                                                    <div class='form-group'>
                                                        <label>Username</label>
                                                        <input type='text' class='form-control' name='username' value='$username' required>
                                                    </div>
                                                    <div class='form-group'>
                                                        <label>Password</label>
                                                        <input type='password' class='form-control' name='password' placeholder='Enter new password' required>
                                                    </div>
                                                </div>
                                                <div class='modal-footer'>
                                                    <button type='button' class='btn btn-secondary' data-dismiss='modal'>Close</button>
                                                    <button type='submit' name='update' class='btn btn-primary'>Save changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Bootstrap and jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php include('footer.php');?>