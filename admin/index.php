<?php include('top.php');?>
<!DOCTYPE html>
<html>
<head>
	<title>Dashboard</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
<style type="text/css">
	body {
		font-family: 'Inter', sans-serif;
		background-color: #f8f9fa;
		margin: 0;
		padding: 20px;
	}
	
	.container {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
		gap: 24px;
		max-width: 1400px;
		margin: 0 auto;
		padding: 20px;
	}
	
	.box {
		position: relative;
		min-height: 180px;
		border-radius: 20px;
		display: flex;
		justify-content: center;
		flex-direction: column;
		align-items: center;
		padding: 32px;
		box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
		transition: all 0.3s ease;
		overflow: hidden;
	}
	
	.box::before {
		content: '';
		position: absolute;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
		z-index: 1;
	}
	
	.box:hover {
		transform: translateY(-5px);
		box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
	}
	
	.box h3 {
		margin: 16px 0 0 0;
		font-size: 1.1rem;
		font-weight: 500;
		text-align: center;
		color: rgba(255, 255, 255, 0.9);
		position: relative;
		z-index: 2;
	}
	
	.box .number {
		font-size: 2.5rem;
		font-weight: 600;
		margin: 0;
		color: #fff;
		position: relative;
		z-index: 2;
	}
	
	.box .icon {
		position: absolute;
		top: 20px;
		right: 20px;
		font-size: 2rem;
		opacity: 0.2;
		color: #fff;
		z-index: 1;
	}
	
	.box1 {
		background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
	}
	
	.box2 {
		background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
	}
	
	.box3 {
		background: linear-gradient(135deg, #10b981 0%, #059669 100%);
	}
	
	.box4 {
		background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
	}
	
	.box5 {
		background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
	}
	
	@media(max-width: 768px) {
		.container {
			grid-template-columns: 1fr;
			padding: 10px;
		}
		
		.box {
			width: 100%;
			margin: 10px 0;
		}
	}
</style>

<div class="container">
	<div class="box box1">
		<i class="mdi mdi-account-group icon"></i>
		<h3>Total Customers</h3>
		<p class="number">
			<?php
			include('database.inc.php');
			$query="select * from customer";
			$data=mysqli_query($con,$query);
			echo mysqli_num_rows($data);
			?>
		</p>
	</div>
	
	<div class="box box2">
		<i class="mdi mdi-package icon"></i>
		<h3>Total Products</h3>
		<p class="number">
			<?php
			$query="select * from product";
			$data=mysqli_query($con,$query);
			echo mysqli_num_rows($data);
			?>
		</p>
	</div>
	
	<div class="box box3">
		<i class="mdi mdi-shape icon"></i>
		<h3>Total Categories</h3>
		<p class="number">
			<?php
			$query="select * from category";
			$data=mysqli_query($con,$query);
			echo mysqli_num_rows($data);
			?>
		</p>
	</div>
	
	<div class="box box4">
		<i class="mdi mdi-account-multiple icon"></i>
		<h3>Total Employees</h3>
		<p class="number">
			<?php
			$query="select * from users";
			$data=mysqli_query($con,$query);
			echo mysqli_num_rows($data);
			?>
		</p>
	</div>
	
	<div class="box box5">
		<i class="mdi mdi-cart icon"></i>
		<h3>Total Sales</h3>
		<p class="number">
			<?php
			$query="select * from transaction";
			$data=mysqli_query($con,$query);
			if($data) {
				echo mysqli_num_rows($data);
			} else {
				echo "0";
			}
			?>
		</p>
	</div>
</div>

<?php include('footer.php');?>
</body>
</html>
