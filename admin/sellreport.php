<?php include('top.php');?>
<!DOCTYPE html>
<html>
<head>
	<title>Sales Report</title>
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
              <h1 class="grid_title">Sales Report</h1>
              <div class="mb-3 d-flex justify-content-between align-items-center">
                <button onclick="printSalesReport()" class="btn btn-primary">
                  <i class="fa fa-print"></i> Print Sales Report
                </button>
                <div class="action-buttons" style="display: none;">
                  <button id="editSelected" class="btn btn-warning" disabled>
                    <i class="fa fa-edit"></i> Edit Selected
                  </button>
                  <button id="deleteSelected" class="btn btn-danger" disabled>
                    <i class="fa fa-trash"></i> Delete Selected
                  </button>
                </div>
              </div>

              <?php
              // Handle delete operation
              if(isset($_GET['delete'])) {
                  $trans_id = mysqli_real_escape_string($con, $_GET['delete']);
                  
                  // Start transaction
                  mysqli_begin_transaction($con);
                  
                  try {
                      // Get the customer id for this transaction
                      $get_cust_query = "SELECT cust_id FROM transaction WHERE trans_id = ?";
                      $stmt = mysqli_prepare($con, $get_cust_query);
                      mysqli_stmt_bind_param($stmt, "i", $trans_id);
                      mysqli_stmt_execute($stmt);
                      mysqli_stmt_bind_result($stmt, $cust_id);
                      mysqli_stmt_fetch($stmt);
                      mysqli_stmt_close($stmt);

                      // Delete the transaction
                      $delete_transaction_query = "DELETE FROM transaction WHERE trans_id = ?";
                      $stmt = mysqli_prepare($con, $delete_transaction_query);
                      mysqli_stmt_bind_param($stmt, "i", $trans_id);
                      mysqli_stmt_execute($stmt);
                      mysqli_stmt_close($stmt);

                      // Check if the customer has any more transactions
                      $check_query = "SELECT COUNT(*) FROM transaction WHERE cust_id = ?";
                      $stmt = mysqli_prepare($con, $check_query);
                      mysqli_stmt_bind_param($stmt, "i", $cust_id);
                      mysqli_stmt_execute($stmt);
                      mysqli_stmt_bind_result($stmt, $count);
                      mysqli_stmt_fetch($stmt);
                      mysqli_stmt_close($stmt);

                      // If no more transactions, delete the customer
                      if($count == 0) {
                          $delete_customer_query = "DELETE FROM customer WHERE cust_id = ?";
                          $stmt = mysqli_prepare($con, $delete_customer_query);
                          mysqli_stmt_bind_param($stmt, "i", $cust_id);
                          mysqli_stmt_execute($stmt);
                          mysqli_stmt_close($stmt);
                      }

                      mysqli_commit($con);
                      echo "<div class='alert alert-success'>Sale record deleted successfully!" . ($count == 0 ? " Customer also deleted." : "") . "</div>";
                  } catch (Exception $e) {
                      mysqli_rollback($con);
                      echo "<div class='alert alert-danger'>Error deleting sale record: " . $e->getMessage() . "</div>";
                  }
              }

              // Handle edit operation
              if(isset($_POST['update'])) {
                  $id = mysqli_real_escape_string($con, $_POST['trans_id']);
                  $customer_name = mysqli_real_escape_string($con, $_POST['cust_name']);
                  $mobile = mysqli_real_escape_string($con, $_POST['contact']);
                  $email = mysqli_real_escape_string($con, $_POST['email']);
                  $total = mysqli_real_escape_string($con, $_POST['total']);
                  $payment_method = mysqli_real_escape_string($con, $_POST['payment_method']);
                  
                  // Start transaction
                  mysqli_begin_transaction($con);
                  
                  try {
                      // Update customer details
                      $update_customer_query = "UPDATE customer SET cust_name = ?, contact = ?, cust_email = ? WHERE cust_id = (SELECT cust_id FROM transaction WHERE trans_id = ?)";
                      $stmt = mysqli_prepare($con, $update_customer_query);
                      mysqli_stmt_bind_param($stmt, "sssi", $customer_name, $mobile, $email, $id);
                      mysqli_stmt_execute($stmt);
                      
                      // Update transaction total and payment method
                      $update_transaction_query = "UPDATE transaction SET total = ?, payment_method = ? WHERE trans_id = ?";
                      $stmt = mysqli_prepare($con, $update_transaction_query);
                      mysqli_stmt_bind_param($stmt, "dsi", $total, $payment_method, $id);
                      mysqli_stmt_execute($stmt);
                      
                      mysqli_commit($con);
                      echo "<div class='alert alert-success'>Sale record updated successfully!</div>";
                  } catch (Exception $e) {
                      mysqli_rollback($con);
                      echo "<div class='alert alert-danger'>Error updating sale record: " . $e->getMessage() . "</div>";
                  }
              }
              ?>

              <div class="row grid_box">
				
                <div class="col-12">
                  <div class="table-responsive">
                    <table id="order-listing" class="table">
                      <thead>
                        <tr>
                            <th width="5%">Select</th>
                           <th width="10%">ID</th>
                            <th width="15%">Customer Name</th>
                            <th width="15%">Mobile</th>
                            <th width="15%">Email</th>
                            <th width="10%">Total</th>
                            <th width="10%">Payment Method</th>
                            <th width="15%">Date and Time</th>
                        </tr>
                       
                      </thead>
                      <tbody>
                      <?php
                        $query = "SELECT t.trans_id, t.total, t.trans_date, t.payment_method, c.cust_name, c.contact, c.cust_email, c.cust_id
                                  FROM transaction t
                                  LEFT JOIN customer c ON t.cust_id = c.cust_id
                                  ORDER BY t.trans_id DESC";
                        $data = mysqli_query($con, $query);
                        while($res = mysqli_fetch_assoc($data)) {
                            $trans_id = $res["trans_id"];
                            $customer_name = $res["cust_name"];
                            $mobile = $res["contact"];
                            $email = $res["cust_email"];
                            $payment_method = $res["payment_method"];
                            // Format mobile number for display
                            $mobile = preg_replace('/[^0-9]/', '', $mobile);
                            if(strlen($mobile) > 10) {
                                $mobile = substr($mobile, -10);
                            } elseif(strlen($mobile) < 10) {
                                $mobile = str_pad($mobile, 10, '0', STR_PAD_LEFT);
                            }
                            $total = $res["total"];
                            $date = $res["trans_date"];
                            $cust_id = $res["cust_id"];
                            
                            echo "
                            <tr>
                            <td><input type='checkbox' class='sale-select' data-id='$trans_id'></td>
                            <td>$trans_id</td>
                            <td>$customer_name</td>
                            <td>$mobile</td>
                            <td>$email</td>
                            <td>₹$total</td>
                            <td>$payment_method</td>
                            <td>$date</td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class='modal fade' id='editModal$trans_id' tabindex='-1' role='dialog' aria-labelledby='editModalLabel$trans_id' aria-hidden='true'>
                                <div class='modal-dialog' role='document'>
                                    <div class='modal-content'>
                                        <div class='modal-header'>
                                            <h5 class='modal-title' id='editModalLabel$trans_id'>Edit Sale Record</h5>
                                            <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                                                <span aria-hidden='true'>&times;</span>
                                            </button>
                                        </div>
                                        <form method='post'>
                                            <div class='modal-body'>
                                                <input type='hidden' name='trans_id' value='$trans_id'>
                                                <div class='form-group'>
                                                    <label>Customer Name</label>
                                                    <input type='text' class='form-control' name='cust_name' value='$customer_name' required>
                                                </div>
                                                <div class='form-group'>
                                                    <label>Mobile</label>
                                                    <input type='text' class='form-control' name='contact' value='$mobile' required pattern='[0-9]{10}' title='Please enter a valid 10-digit mobile number' maxlength='10'>
                                                </div>
                                                <div class='form-group'>
                                                    <label>Email</label>
                                                    <input type='email' class='form-control' name='email' value='$email'>
                                                </div>
                                                <div class='form-group'>
                                                    <label>Payment Method</label>
                                                    <select class='form-control' name='payment_method' required>
                                                        <option value='Cash' " . ($payment_method == 'Cash' ? 'selected' : '') . ">Cash</option>
                                                        <option value='UPI' " . ($payment_method == 'UPI' ? 'selected' : '') . ">UPI</option>
                                                        <option value='Debit Card' " . ($payment_method == 'Debit Card' ? 'selected' : '') . ">Debit Card</option>
                                                        <option value='Credit Card' " . ($payment_method == 'Credit Card' ? 'selected' : '') . ">Credit Card</option>
                                                    </select>
                                                </div>
                                                <div class='form-group'>
                                                    <label>Total Amount</label>
                                                    <input type='number' step='0.01' class='form-control' name='total' value='$total' required min='0'>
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

<!-- Add this before the closing body tag -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
$(document).ready(function() {
    // Show/hide action buttons based on selection
    $('.sale-select').change(function() {
        var selectedCount = $('.sale-select:checked').length;
        if(selectedCount > 0) {
            $('.action-buttons').show();
            $('#editSelected').prop('disabled', selectedCount !== 1);
            $('#deleteSelected').prop('disabled', false);
        } else {
            $('.action-buttons').hide();
        }
    });

    // Handle edit button click
    $('#editSelected').click(function() {
        var selectedId = $('.sale-select:checked').data('id');
        $('#editModal' + selectedId).modal('show');
    });

    // Handle delete button click
    $('#deleteSelected').click(function() {
        var selectedIds = [];
        $('.sale-select:checked').each(function() {
            selectedIds.push($(this).data('id'));
        });
        
        if(confirm('Are you sure you want to delete the selected sale record(s)? This action cannot be undone.')) {
            selectedIds.forEach(function(id) {
                window.location.href = 'sellreport.php?delete=' + id;
            });
        }
    });
});

function printSalesReport() {
    // Create a new div for the printable content
    const printDiv = document.createElement('div');
    printDiv.innerHTML = `
        <div style="padding: 20px;">
            <h2 style="text-align: center;">Sales Report</h2>
            <p style="text-align: right;">Date: ${new Date().toLocaleDateString()}</p>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f8f9fa;">
                        <th style="border: 1px solid #dee2e6; padding: 8px;">ID</th>
                        <th style="border: 1px solid #dee2e6; padding: 8px;">Customer Name</th>
                        <th style="border: 1px solid #dee2e6; padding: 8px;">Mobile</th>
                        <th style="border: 1px solid #dee2e6; padding: 8px;">Email</th>
                        <th style="border: 1px solid #dee2e6; padding: 8px;">Total</th>
                        <th style="border: 1px solid #dee2e6; padding: 8px;">Payment Method</th>
                        <th style="border: 1px solid #dee2e6; padding: 8px;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    ${Array.from(document.querySelectorAll('#order-listing tbody tr')).map(row => {
                        const cells = row.querySelectorAll('td');
                        if (cells.length >= 8) {
                            return `
                                <tr>
                                    <td style="border: 1px solid #dee2e6; padding: 8px;">${cells[1].textContent}</td>
                                    <td style="border: 1px solid #dee2e6; padding: 8px;">${cells[2].textContent}</td>
                                    <td style="border: 1px solid #dee2e6; padding: 8px;">${cells[3].textContent}</td>
                                    <td style="border: 1px solid #dee2e6; padding: 8px;">${cells[4].textContent}</td>
                                    <td style="border: 1px solid #dee2e6; padding: 8px;">${cells[5].textContent}</td>
                                    <td style="border: 1px solid #dee2e6; padding: 8px;">${cells[6].textContent}</td>
                                    <td style="border: 1px solid #dee2e6; padding: 8px;">${cells[7].textContent}</td>
                                </tr>
                            `;
                        }
                        return '';
                    }).join('')}
                </tbody>
            </table>
        </div>
    `;

    // Configure PDF options
    const opt = {
        margin: 1,
        filename: 'sales_report.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'letter', orientation: 'landscape' }
    };

    // Generate PDF
    html2pdf().set(opt).from(printDiv).save();
}
</script>

</body>
</html>
<?php include('footer.php');?>
