<?php include('top.php');?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	<style>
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
<div class="card">
            <div class="card-body">
              <h1 class="grid_title">Product master</h1>
			  <a href="addproduct.php" class="add_link">Add Product</a>
              <div class="row grid_box">
				
                <div class="col-12">
                  <div class="table-responsive">
                    <table id="order-listing" class="table">
                      <thead>
                        <tr>
                            <th width="10%">ID</th>
                           <th width="20%"> Name</th>
                            <th width="10%">Category</th>
                            <th width="20%">description</th>
                            <th width="20%">Price</th>
                            <th width="20%">Quantity</th>
                            <th width="20%">edit</th>
                            <th width="20%">delete</th>
                            
                        </tr>
                       
                      </thead>
                      <tbody>
                      <?php
                        include"database.inc.php";
                        $query="select * from product";
                        $data=mysqli_query($con,$query);
                        $i=0;
                        while($res=mysqli_fetch_assoc($data))
                        {
                          $i++;
                        	$name=$res["product_name"];
                        	$id=$res["p_id"];
                        	$cat=$res["category"];
                        	$rate=$res["rate"];
                        	$desc=$res["description"];
                        	$qty=$res["qty"];
                        	echo"
                            <tr>
                            <td>$i</td>
                            <td>$name</td>
                            <td>$cat</td>
                            <td>$desc</td>
                            <td> &#8377; $rate </td>
                            <td>$qty</td>
                            <td><a href='editproduct.php?id=$id'class='btn btn-primary'>edit</a></td>
                            
                          <td><a href='deleteproduct.php?id=$id'class='btn btn-danger'>delete</a></td>
                            </tr>
                        	";
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
				</div>
              </div>
            </div>
          </div>
</body>
</html>
<?php include('footer.php');?>
