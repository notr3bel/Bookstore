<?php
$cust_id = $_POST['cust_id'];
$total = $_POST['total'];
$payment_method = $_POST['payment_method'];
$date = date('Y-m-d H:i:s');

// Insert into transaction table
$insert_query = "INSERT INTO transaction (cust_id, total, trans_date, payment_method) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($con, $insert_query);
mysqli_stmt_bind_param($stmt, "idss", $cust_id, $total, $date, $payment_method);
mysqli_stmt_execute($stmt); 