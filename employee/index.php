<?php
error_reporting(0);
$con=mysqli_connect('localhost','root','','department');
session_start();
if(!isset($_SESSION['users'])){
	header('location:login_emp.php');
}
if(isset($_POST["add"]))
{
     $cust_name=htmlspecialchars($_POST["cust_name"]);
     $cust_mobile=htmlspecialchars($_POST["mobile"]);
     $cust_email=htmlspecialchars($_POST["email"]);
     $cust_payment_method = isset($_POST["payment_method"]) ? $_POST["payment_method"] : '';
     if(empty($cust_name))
     {
         $msg_name="please fill customer name";
     }
     else if(empty($_POST["mobile"]))
     {
        $msg_mobile="<span class='text-danger'>please fill mobile number</span>";
       
    }
    else if(!preg_match('/^[0-9]{10}$/', $cust_mobile))
    {
       
       $msg_mobile="<span class='text-danger'>number should be 10 digit</span>";
    }
    else if(!filter_var($cust_email, FILTER_VALIDATE_EMAIL) && !empty($cust_email))
    {
        $msg_email="<span class='text-danger'>please enter valid email</span>";
    }
    else if(!empty($cust_mobile) && !empty($cust_name) && preg_match('/^[0-9]{10}$/', $cust_mobile)) {
        
    
     $cust_date=$_POST["date"];

//session
$_SESSION["cust_name"]=$cust_name;
$_SESSION["cust_date"]=$cust_date;
$_SESSION["cust_mobile"]=$cust_mobile;
$_SESSION["cust_email"]=$cust_email;
$_SESSION["cust_payment_method"]=$cust_payment_method;
//



    $qty= $_POST["hidden_qty"];
  // echo  $_POST["hidden_id[]"];
     $_POST["product_name"];
    $rate=$_POST["rate"];
   /// echo $rate;
    //echo "sdeg".$_POST["data-rate"];
    $ratedata=explode(",",$_POST["product_name"]);
	$name=$ratedata[0];
	//echo $name;
	$rate=$ratedata[1];
	//echo $rate;
	$id=$ratedata[2];
    $_SESSION["id"]=$id;
 //$name=$_POST["product_name"];
    if(isset($_SESSION["order"]))
    {
        $myitems=array_column($_SESSION["order"],"product_name");
        //echo $myitems;
       
        if(in_array($name,$myitems))
        {
            echo "<script>alert('data already inserted')</script>";
        }
        else{
           
        
         $count=count($_SESSION["order"]);
         $_SESSION["order"][$count]=array("p_id"=>$id,"product_name"=>$name,"qty"=>$qty,"price"=>$rate);
        
         
        }
    }
    else{
        $_SESSION["order"][0]=array("p_id"=>$id,"product_name"=>$name,"qty"=>$qty,"price"=>$rate);
        
        
    }
}
}
if(isset($_POST["checkout"]))
{
    try {
        // Start transaction
        mysqli_begin_transaction($con);
        
        // First, clean the mobile number to ensure consistent format
        $mobile = preg_replace('/[^0-9]/', '', $_SESSION["cust_mobile"]);
        
        // Check if customer already exists with more thorough validation
        $check_query = "SELECT cust_id, cust_name FROM customer WHERE contact = ? OR cust_name = ?";
        $check_stmt = mysqli_prepare($con, $check_query);
        mysqli_stmt_bind_param($check_stmt, "ss", $mobile, $_SESSION["cust_name"]);
        mysqli_stmt_execute($check_stmt);
        $result = mysqli_stmt_get_result($check_stmt);
        
        if(mysqli_num_rows($result) > 0) {
            // Customer exists, get their ID
            $row = mysqli_fetch_assoc($result);
            $cust_id = $row['cust_id'];
            
            // Update customer details if needed
            $update_query = "UPDATE customer SET cust_name = ?, contact = ?, cust_email = ? WHERE cust_id = ?";
            $update_stmt = mysqli_prepare($con, $update_query);
            mysqli_stmt_bind_param($update_stmt, "sssi", $_SESSION["cust_name"], $mobile, $_SESSION["cust_email"], $cust_id);
            mysqli_stmt_execute($update_stmt);
        } else {
            // Customer doesn't exist, create new customer
            $query = "INSERT INTO customer(cust_name, contact, cust_email, add_date) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($con, $query);
            mysqli_stmt_bind_param($stmt, "ssss", $_SESSION["cust_name"], $mobile, $_SESSION["cust_email"], $_SESSION["cust_date"]);
            $data = mysqli_stmt_execute($stmt);
            
            if($data) {
                $cust_id = mysqli_insert_id($con);
            } else {
                throw new Exception("Failed to create customer record");
            }
        }
        
        // Process each item in the order
        foreach($_SESSION["order"] as $value) {
            // Insert transaction
            $query_i = "INSERT INTO transaction (cust_id, p_id, rate, qty, total, payment_method) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_i = mysqli_prepare($con, $query_i);
            $total = $value['price'] * $value['qty'];
            $payment_method = isset($_SESSION['cust_payment_method']) ? $_SESSION['cust_payment_method'] : 'Cash';
            mysqli_stmt_bind_param($stmt_i, "iiidis", $cust_id, $value['p_id'], $value['price'], $value['qty'], $total, $payment_method);
            $data_i = mysqli_stmt_execute($stmt_i);
            
            if($data_i) {
                // Update product quantity
                $query_u = "UPDATE product SET qty = qty - ? WHERE p_id = ?";
                $stmt_u = mysqli_prepare($con, $query_u);
                mysqli_stmt_bind_param($stmt_u, "ii", $value['qty'], $value['p_id']);
                mysqli_stmt_execute($stmt_u);
            }
        }
        
        // If everything is successful, commit the transaction
        mysqli_commit($con);
        
        // Clear the session data
        unset($_SESSION["order"]);
        unset($_SESSION["cust_name"]);
        unset($_SESSION["cust_mobile"]);
        unset($_SESSION["cust_date"]);
        unset($_SESSION["cust_email"]);
        
        // Set success message
        $_SESSION['success_message'] = "Checkout completed successfully!";
        
    } catch (Exception $e) {
        // If there's an error, rollback the transaction
        mysqli_rollback($con);
        $_SESSION['error_message'] = "Error during checkout: " . $e->getMessage();
    }
}

// Add this near the top of the file after session_start()
if(isset($_SESSION['success_message'])) {
    echo "<div class='alert alert-success'>" . $_SESSION['success_message'] . "</div>";
    unset($_SESSION['success_message']);
}
if(isset($_SESSION['error_message'])) {
    echo "<div class='alert alert-danger'>" . $_SESSION['error_message'] . "</div>";
    unset($_SESSION['error_message']);
}

?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
<style>
		*,
*::before,
*::after {
  box-sizing: border-box;
}
*{
    list-style: none;
    outline: none;
    padding: 0;
    margin: 0;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    box-sizing: border-box;
}
/* Add specific rules for input fields */
.input, 
input[type="text"],
input[type="email"],
input[type="tel"],
input[type="number"] {
    text-transform: none !important;
    -webkit-text-transform: none !important;
    -moz-text-transform: none !important;
    -ms-text-transform: none !important;
}
body {
    background: linear-gradient(135deg, #6B73FF 0%, #000DFF 100%);
    min-height: 100vh;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
}
h1,h2,h3,h4,h5,h6{
    margin: 0.5rem;
    color: #2d3436;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
}
p{
    letter-spacing: 1px;
    padding: 1rem;
    word-spacing: 2px;
    color: #636e72;
}
.btn {
    padding: 10px 20px;
    margin: 0.5rem;
    font-size: 15px;
    outline: none;
    border: none;
    cursor: pointer;
    font-weight: 500;
    border-radius: 8px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 120px;
    text-align: center;
}

.btn-primary {
    color: #fff;
    background: linear-gradient(45deg, #00B4FF, #0091ff);
    box-shadow: 0 2px 8px rgba(0, 180, 255, 0.2);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 180, 255, 0.3);
}

/*table  css */
.table{
    border-radius: 15px;
    border-collapse: collapse;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    width:90%;
    max-width: 100%;
    overflow: hidden;
    font-size: 16px;
    margin: 15px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(5px);
}
.table th{
   padding: 15px 20px;
   text-align: left;
   background: linear-gradient(45deg, #f8f9fa, #ffffff);
   color: #2d3436;
   font-weight: 600;
   border-bottom: 2px solid #e9ecef;
}

.table td{
  padding: 15px 20px;
  border-bottom: 1px solid #e9ecef;
}
.table tr
{
    transition: background-color 0.2s ease;
    color: #636e72;
}
.table tr:hover{
    background: rgba(0, 180, 255, 0.05);
    color: #00B4FF;
}
/*end table */
.input-box{
    width: 15rem;
    height: auto;
    margin: 10px 0;
}
.input{
    padding: 10px 15px;
    width: 100%;
    font-size: 16px;
    margin: 0.5rem 0;
    outline: none;
    border: 1px solid #e9ecef;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 10px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.input:hover
{
    border-color: #00B4FF;
}
.input:focus{
    border-color: #00B4FF;
    box-shadow: 0 0 0 2px rgba(0, 180, 255, 0.1);
}
/* head   */
.head{
height: 70px;
width: 100%;
background: rgba(255, 255, 255, 0.95);
display: flex;
justify-content: space-between;
align-items: center;
box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
position: sticky;
top: 0;
z-index: 1000;
backdrop-filter: blur(5px);
padding: 0 20px;
}
/*logo */
.logo{
padding-left:0;
font-size: 2rem;
font-weight: 700;
flex:1;
background: linear-gradient(45deg, #00B4FF, #0091ff);
-webkit-background-clip: text;
-webkit-text-fill-color: transparent;
}
/*nav */
.nav-bar{
display: flex;
justify-content: flex-end;
align-items: center;
}
.nav-bar ul {
display: flex;
align-items: center;
margin: 0;
padding: 0;
}
.nav-bar ul li {
display: inline-block;
padding: 0;
margin-left: 20px;
}
.nav-bar ul li a {
    color: #636e72;
    font-weight: 500;
    padding: 8px 16px;
    border-radius: 8px;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 1px solid rgba(99, 110, 114, 0.2);
}

.nav-bar ul li a:hover {
    color: #00B4FF;
    background: rgba(0, 180, 255, 0.1);
    transform: translateY(-2px);
    border-color: #00B4FF;
}

.nav-bar ul li a i {
    font-size: 16px;
    transition: transform 0.2s ease;
}

.nav-bar ul li a:hover i {
    transform: translateX(-3px);
}
		form{
			display: flex;
			justify-content: flex-start;
			flex-direction: column;
		    }
		    .form1{
		    	display: flex;
			 justify-content: flex-start;
			 align-items: center;
			width:100%;
			flex-wrap: wrap;
			gap: 20px;
		    }
		.input-box{
         margin-left: 40px;
		}
		.date{
			width:240px;
		}
      .add-item {
    display: flex;
    justify-content: center;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 10px;
    width: 100%;
    margin: 10px 0;
}

.add-item .input-box {
    margin: 0;
    flex: 1;
    min-width: 200px;
}

.add-item .btn {
    margin: 0;
    height: 45px;
    align-self: flex-end;
}

@media (max-width: 768px) {
    .add-item {
        flex-direction: column;
        align-items: stretch;
    }
    
    .add-item .input-box {
        width: 100%;
        min-width: unset;
    }
    
    .add-item .btn {
        width: 100%;
        margin-top: 10px;
    }
}
	  .msg{
		  color: #00b894;
		  position: relative;
		  top:10px;
		  left:20px;
		  font-weight: 500;
	  }
    .text-danger {
        color: #ff7675;
        padding: 10px 20px;
        background: rgba(255, 118, 117, 0.1);
        border-radius: 8px;
    }
.customer-section {
    border: 1px solid rgba(233, 236, 239, 0.3);
    border-radius: 10px;
    padding: 15px;
    margin: 15px auto;
    width: 95%;
    max-width: 1200px;
    background: rgba(255, 255, 255, 0.95);
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.03);
}

.customer-section:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

.bill-items {
    border: 1px solid rgba(233, 236, 239, 0.3);
    border-radius: 10px;
    padding: 15px;
    margin: 15px auto;
    width: 95%;
    max-width: 1200px;
    background: rgba(255, 255, 255, 0.95);
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.03);
}

.bill-items:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

h2 {
    font-size: 1.8rem;
    color: #2d3436;
    margin-bottom: 1.5rem;
    position: relative;
    padding-bottom: 0.5rem;
}

h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 3px;
    background: linear-gradient(45deg, #00B4FF, #0091ff);
    border-radius: 3px;
}

label {
    font-weight: 500;
    color: #2d3436;
    margin-bottom: 0.5rem;
    display: block;
}

@media (max-width: 768px) {
    .customer-section,
    .bill-items {
        width: 100%;
        margin: 10px 0;
        padding: 10px;
    }
    
    .form1 {
        gap: 5px;
    }
    
    .input-box {
        width: 100%;
    }
}

.add-item .input-box {
    margin: 0;
}

.add-item .btn {
    margin: 0;
    height: 45px;
}

.table td:last-child {
    text-align: right;
}

.table td:last-child .btn {
    margin: 0 5px;
}

.checkout-section {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    padding: 10px 0;
    width: 100%;
}

.checkout-section .btn {
    margin: 0 5px;
}

.checkout-section form {
    display: inline;
    margin: 0;
    padding: 0;
    background: none;
    box-shadow: none;
}

.checkout-section .input-box {
    display: inline-block;
    margin: 0;
    padding: 0;
}
</style>
<div class="head">
	<div class="logo">
		Academix
	</div>
	<div class="nav-bar">
		<ul>
			<li><a href="logout_emp.php"><i class="fa fa-sign-out"></i> Logout</a></li>
		</ul>
	</div>
</div>
<?php
        if(array_key_exists('button1', $_POST)) {
            button1();
        }
 
        function button1() {
    
           unset($_SESSION["order"]);
           unset($_SESSION["cust_name"]);
           unset($_SESSION["cust_mobile"]);
          
        }
       
    ?>

<div class="customer-section">
	<h2> Customer Details</h2>

	

	<form method="post" >
	<div class="form1">
		<div class="input-box">
		<label>Customer name:</label>
		<input type="text" name="cust_name" class="input" style="text-transform: none;" value="<?php if(isset($cust_name)){echo $cust_name;}elseif(isset($_SESSION["cust_name"])){echo $_SESSION["cust_name"];} ?>">

    </div>
	<div class="input-box">
		<label>Mobile no:</label>
		<input type="number" name="mobile" class="input" value="<?php if(isset($cust_mobile)){echo $cust_mobile;}elseif(isset($_SESSION["cust_mobile"])){echo $_SESSION["cust_mobile"];} ?>">
        <span class="alert "><?php if(isset($msg_mobile)){echo $msg_mobile;}?></span>
	</div>
    <div class="input-box">
		<label>Email:</label>
		<input type="email" name="email" class="input" style="text-transform: none;" value="<?php if(isset($cust_email)){echo $cust_email;}elseif(isset($_SESSION["cust_email"])){echo $_SESSION["cust_email"];} ?>">
        <span class="alert "><?php if(isset($msg_email)){echo $msg_email;}?></span>
	</div>
  <div class="input-box">
		<label>Bill date:</label>
		<input type="date" name="date"class="input date"value="<?php  
    echo $date = date('Y-m-d');?>">
   </div>
   <div class="input-box">
	<label>Payment Method:</label>
	<select name="payment_method" class="input" required>
		<option value="">Select Payment Method</option>
		<option value="Cash" <?php if((isset($cust_payment_method) && $cust_payment_method=="Cash") || (isset($_SESSION["cust_payment_method"]) && $_SESSION["cust_payment_method"]=="Cash")){echo "selected";} ?>>Cash</option>
		<option value="UPI" <?php if((isset($cust_payment_method) && $cust_payment_method=="UPI") || (isset($_SESSION["cust_payment_method"]) && $_SESSION["cust_payment_method"]=="UPI")){echo "selected";} ?>>UPI</option>
		<option value="Debit Card" <?php if((isset($cust_payment_method) && $cust_payment_method=="Debit Card") || (isset($_SESSION["cust_payment_method"]) && $_SESSION["cust_payment_method"]=="Debit Card")){echo "selected";} ?>>Debit Card</option>
		<option value="Credit Card" <?php if((isset($cust_payment_method) && $cust_payment_method=="Credit Card") || (isset($_SESSION["cust_payment_method"]) && $_SESSION["cust_payment_method"]=="Credit Card")){echo "selected";} ?>>Credit Card</option>
	</select>
</div>
</div>


   <div class="bill-items">
   	<h2>Billing items</h2>
	 
   	<div class="add-item">
   		
      <div class="input-box">
      	<label>Product</label>
      	<select name="product_name"class="input">
		<?php 
		
//echo" <input type='hidden'value='$rate'name='rate'>";
                        $query="select * from product";
                        $data=mysqli_query($con,$query);
                        while($res=mysqli_fetch_assoc($data))
                        { 
                        	$name=$res["product_name"];
                        	$id=$res["p_id"];
                        	$cat=$res["category"];
                        	$rate=$res["rate"];
                        	$desc=$res["description"];
                            $qty=$res["qty"];
                            if($qty<=0)
                            {
                              echo "product not available";
                            }
                            else{
                        	echo "<option value='$name , $rate , $id' data-rate='$rate'>$name</option>";
                            }
                        }
                  ?>

                  

		</select>
</div>
<div class="input-box">
		 <label>Quantity</label>
     <input type="number" name="hidden_qty" value="1" class="input">
         </div>
                    <input type="hidden" name="name" class="input"value="<?php echo $name;?>">
                  
                   <input type='hidden'value='<?php echo $rate; ?>'name='rate'>
                  <input type="hidden" name="hidden_id[]" value="<?php echo $id; ?>" />
	
	       <div class="input-box">
	     <input type="submit" name="add" value="Add item"class="btn btn-primary">
	       </div>
   
   </div>
	</form>

<form method="post">
  
    <table class="table" style="margin-left:50px">
  <thead class=" ">
    <tr>
      <th scope="col">Product Name</th>
      <th scope="col">Quantity</th>
      <th scope="col">Price</th>
      
      <th scope="col">Total</th>
    </tr>
  </thead>
  <tbody>
  <?php 
   $total=0;
  if(isset($_SESSION["order"]))
  {
     
  foreach($_SESSION["order"] as $key=> $value)
  {
      $total=$total+$value['price']*$value['qty'];
  echo "
  <tr>

  <td>$value[product_name]</td>
  <td>$value[qty]</td>
  <td>&#8377; $value[price]</td>
  
  ";
  if(isset($_POST["checkout"]))
  {
     $query_i="INSERT INTO  transaction (cust_id,p_id,rate,qty,total)values((select cust_id from customer where cust_name='{$_SESSION['cust_name']}'),{$value['p_id']},{$value['price']},{$value['qty']},{$value['price']}*{$value['qty']})";
    $data_i=mysqli_query($con,$query_i);
    if($data_i)
    {
        echo"
        <div class='alert alert-success alert-dismissible fade show' role='alert'>
          successfully inserted
          </div>"; 
    $query="update product set qty= qty-{$value['qty']} where p_id={$value['p_id']}";
	     $data=mysqli_query($con,$query);
    }
    else{
        echo mysqli_error();
    }
  }
?>
<td>&#8377; <?php echo $value['price']*$value['qty']?></td>

  
</tr>
<tr>

<?php
    
  }
}

  ?>
    
    <tr>
    <td style=" direction: rtl;"colspan="3">Total</thd>
<td >&#8377;<?php echo $total;?></td>
</tr>

<tr style="background:white">
    <td colspan="4" class="checkout-section">
        <?php if(isset($_SESSION["order"]) && !empty($_SESSION["order"])) { ?>
            <input type="submit" value="Checkout" name="checkout" class="btn btn-primary">
            <form method="post" style="display: inline;">
                <input type="submit" name="button1" class="btn btn-primary" value="Clear">
            </form>
        <?php } else { ?>
            <div class="alert alert-info">No items in cart</div>
        <?php } ?>
    </td>
</tr>
  </tbody>
</table>
</form>
<script>

</script>