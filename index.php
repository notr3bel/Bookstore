<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>College Store - Home</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	<link rel="stylesheet" href="css/style.css">
	<style>
		body {
			background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
			min-height: 100vh;
		}
		.hero-section {
			background: linear-gradient(120deg, #6a11cb 0%, #2575fc 100%);
			color: #fff;
			padding: 80px 0 60px 0;
			text-align: center;
			border-radius: 0 0 60px 60px;
			box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
		}
		.hero-section h1 {
			font-size: 3.5rem;
			font-weight: 700;
			margin-bottom: 20px;
			letter-spacing: 2px;
		}
		.hero-section p {
			font-size: 1.5rem;
			margin-bottom: 30px;
		}
		.cta-btn {
			font-size: 1.2rem;
			padding: 12px 36px;
			border-radius: 30px;
			background: #fff;
			color: #2575fc;
			font-weight: 600;
			transition: 0.3s;
			box-shadow: 0 4px 16px rgba(31, 38, 135, 0.08);
		}
		.cta-btn:hover {
			background: #2575fc;
			color: #fff;
			box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
		}
		.features-section {
			margin-top: 60px;
			margin-bottom: 40px;
		}
		.feature-card {
			background: #fff;
			border-radius: 20px;
			box-shadow: 0 4px 24px rgba(31, 38, 135, 0.07);
			padding: 32px 24px;
			text-align: center;
			transition: 0.3s;
			margin-bottom: 30px;
			min-height: 260px;
			display: flex;
			flex-direction: column;
			justify-content: center;
		}
		.feature-card:hover {
			background: #e0e7ff;
			transform: translateY(-8px) scale(1.03);
		}
		.feature-icon {
			font-size: 3rem;
			color: #6a11cb;
			margin-bottom: 18px;
		}
		.footer {
			background: #2575fc;
			color: #fff;
			padding: 24px 0;
			text-align: center;
			border-radius: 40px 40px 0 0;
			margin-top: 60px;
		}
	</style>
</head>
<body>
	<?php include 'header.php'; ?>
	<div class="hero-section">
		<h1>Welcome to Academix</h1>
		<p>Your one-stop solution for seamless billing and inventory management.<br>Fast, secure, and easy to use for all your college store needs.</p>
		<a href="about.php" class="cta-btn">Learn More</a>
	</div>
	<div class="container features-section">
		<div class="row">
			<div class="col-md-4">
				<div class="feature-card">
					<div class="feature-icon"><i class="fa fa-shopping-cart"></i></div>
					<h4>Easy Billing</h4>
					<p>Quick and accurate billing for all your products and customers with just a few clicks.</p>
				</div>
			</div>
			<div class="col-md-4">
				<div class="feature-card">
					<div class="feature-icon"><i class="fa fa-users"></i></div>
					<h4>Employee & Customer Management</h4>
					<p>Manage employees and customers efficiently with a user-friendly interface.</p>
				</div>
			</div>
			<div class="col-md-4">
				<div class="feature-card">
					<div class="feature-icon"><i class="fa fa-line-chart"></i></div>
					<h4>Sales Reports</h4>
					<p>Get detailed sales reports and analytics to help grow your business.</p>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4">
				<div class="feature-card">
					<div class="feature-icon"><i class="fa fa-cubes"></i></div>
					<h4>Inventory Tracking</h4>
					<p>Monitor your stock levels and get alerts for low inventory.</p>
				</div>
			</div>
			<div class="col-md-4">
				<div class="feature-card">
					<div class="feature-icon"><i class="fa fa-lock"></i></div>
					<h4>Secure Access</h4>
					<p>Role-based access for admins and employees to keep your data safe.</p>
				</div>
			</div>
			<div class="col-md-4">
				<div class="feature-card">
					<div class="feature-icon"><i class="fa fa-support"></i></div>
					<h4>24/7 Support</h4>
					<p>Get help whenever you need it with our dedicated support team.</p>
				</div>
			</div>
		</div>
	</div>
	<div class="footer">
		&copy; <?php echo date('Y'); ?> College Store. All rights reserved.
	</div>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/js/all.min.js"></script>
	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>