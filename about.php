<?php
include"header.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - College Store Billing System</title>
    <style>
        .about-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            border-radius: 15px;
        }
        .about-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 20px;
            background: linear-gradient(45deg, #2193b0, #6dd5ed);
            border-radius: 10px;
            color: white;
        }
        .about-header h2 {
            color: white;
            font-size: 2.5rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        .about-header p {
            color: rgba(255,255,255,0.9);
            font-size: 1.1rem;
        }
        .about-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        .feature-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border-top: 4px solid #2193b0;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border-top: 4px solid #6dd5ed;
        }
        .feature-card h3 {
            color: #2193b0;
            margin-bottom: 15px;
            font-size: 1.4rem;
        }
        .feature-card p {
            color: #555;
            line-height: 1.6;
        }
        .mission-section {
            background: linear-gradient(45deg, #2c3e50, #3498db);
            padding: 40px;
            border-radius: 10px;
            margin-top: 30px;
            color: white;
        }
        .mission-section h3 {
            color: white;
            margin-bottom: 20px;
            font-size: 1.8rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }
        .mission-section p {
            color: rgba(255,255,255,0.9);
            line-height: 1.8;
            font-size: 1.1rem;
        }
        .feature-card:nth-child(1) { border-top-color: #e74c3c; }
        .feature-card:nth-child(2) { border-top-color: #2ecc71; }
        .feature-card:nth-child(3) { border-top-color: #f1c40f; }
        .feature-card:nth-child(4) { border-top-color: #9b59b6; }
        .feature-card:nth-child(5) { border-top-color: #e67e22; }
        .feature-card:nth-child(6) { border-top-color: #1abc9c; }

        .feature-card:nth-child(1):hover { border-top-color: #c0392b; }
        .feature-card:nth-child(2):hover { border-top-color: #27ae60; }
        .feature-card:nth-child(3):hover { border-top-color: #f39c12; }
        .feature-card:nth-child(4):hover { border-top-color: #8e44ad; }
        .feature-card:nth-child(5):hover { border-top-color: #d35400; }
        .feature-card:nth-child(6):hover { border-top-color: #16a085; }

        .feature-card:nth-child(1) h3 { color: #e74c3c; }
        .feature-card:nth-child(2) h3 { color: #2ecc71; }
        .feature-card:nth-child(3) h3 { color: #f1c40f; }
        .feature-card:nth-child(4) h3 { color: #9b59b6; }
        .feature-card:nth-child(5) h3 { color: #e67e22; }
        .feature-card:nth-child(6) h3 { color: #1abc9c; }
        .footer {
			background: #2575fc;
			color: #fff;
			padding: 24px 0;
			text-align: center;
			border-radius: 40px 40px 0 0;
			margin-top: 60px;
		}
    .copyright {
        color: white;
        font-size: 14px;
        font-weight: 500;
        margin: 0;
    }
</style>
    </style>
</head>
<body>
    <div class="about-container">
        <div class="about-header">
            <h2>About College Store Billing System</h2>
            <p>Streamlining Campus Store Operations with Modern Technology</p>
        </div>

        <div class="about-content">
            <div class="feature-card">
                <h3>Efficient Billing</h3>
                <p>Our system provides quick and accurate billing solutions, making the checkout process smooth and hassle-free for both staff and students. Generate customized invoices and receipts instantly.</p>
            </div>

            <div class="feature-card">
                <h3>Inventory Management</h3>
                <p>Keep track of all store items with our comprehensive inventory management system. Monitor stock levels, set reorder points, and maintain accurate records of all products.</p>
            </div>

            <div class="feature-card">
                <h3>Customer Management</h3>
                <p>Build strong relationships with students and staff through our customer management features. Track purchase history, manage loyalty programs, and provide personalized service.</p>
            </div>

            <div class="feature-card">
                <h3>Financial Reports</h3>
                <p>Access detailed financial reports and analytics to make informed business decisions. Monitor sales trends, track revenue, and analyze performance metrics.</p>
            </div>

            <div class="feature-card">
                <h3>Security Features</h3>
                <p>Advanced security measures ensure the protection of sensitive data. Role-based access control and secure payment processing keep your operations safe and compliant.</p>
            </div>

            <div class="feature-card">
                <h3>User-Friendly Interface</h3>
                <p>Intuitive design makes it easy for staff to learn and use the system. Minimal training required with our straightforward and efficient interface.</p>
            </div>
        </div>

        <div class="mission-section">
            <h3>Our Mission</h3>
            <p>At College Store Billing System, we are committed to providing educational institutions with a comprehensive solution that streamlines store operations, enhances customer experience, and drives business growth. Our system is designed to meet the unique needs of campus stores, helping them serve their community more effectively while maintaining operational excellence.</p>
            <p>We understand the importance of efficient store management in educational institutions, and our solution is built to handle a series of business operations including billing, budget management, inventory control, performance tracking, and customer loyalty programs with utmost efficiency.</p>
        </div>
    </div>
    <div class="footer">
    <p class="copyright">&copy; <?php echo date('Y'); ?> College Store. All rights reserved.</p>
</div>
</body>
</html>