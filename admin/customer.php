<?php include('top.php') ?>

<!DOCTYPE html>
<html>
<head>
	<title>Customer Management</title>
	<style>
		/* Prevent text capitalization in all input fields */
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
              <h1 class="grid_title">Customer Details</h1>
              <div class="mb-3 d-flex justify-content-between align-items-center">
                <button onclick="printCustomerDetails()" class="btn btn-primary">
                  <i class="fa fa-print"></i> Print Customer Details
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
                  $id = mysqli_real_escape_string($con, $_GET['delete']);
                  $delete_query = "DELETE FROM customer WHERE cust_id = ?";
                  $stmt = mysqli_prepare($con, $delete_query);
                  mysqli_stmt_bind_param($stmt, "i", $id);
                  
                  if(mysqli_stmt_execute($stmt)) {
                      echo "<div class='alert alert-success'>Customer deleted successfully!</div>";
                  } else {
                      echo "<div class='alert alert-danger'>Error deleting customer: " . mysqli_error($con) . "</div>";
                  }
              }

              // Handle edit operation
              if(isset($_POST['update'])) {
                  $id = mysqli_real_escape_string($con, $_POST['cust_id']);
                  $name = mysqli_real_escape_string($con, $_POST['cust_name']);
                  $contact = mysqli_real_escape_string($con, $_POST['contact']);
                  $email = mysqli_real_escape_string($con, $_POST['email']);
                  
                  $update_query = "UPDATE customer SET cust_name = ?, contact = ?, cust_email = ? WHERE cust_id = ?";
                  $stmt = mysqli_prepare($con, $update_query);
                  mysqli_stmt_bind_param($stmt, "sssi", $name, $contact, $email, $id);
                  
                  if(mysqli_stmt_execute($stmt)) {
                      echo "<div class='alert alert-success'>Customer updated successfully!</div>";
                  } else {
                      echo "<div class='alert alert-danger'>Error updating customer: " . mysqli_error($con) . "</div>";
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
                           <th width="20%">Customer name</th>
                            <th width="20%">Email</th>
                            <th width="20%">number</th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php
                        include"database.inc.php";
                        $query="select * from customer";
                        $data=mysqli_query($con,$query);
                        
                        while($res=mysqli_fetch_assoc($data))
                        { $i=0;
                          $i++;
                        	$customer=$res["cust_name"];
                          $cid=$res["cust_id"];
                          $contact=$res["contact"];
                          $email=$res["cust_email"];
                          // Format the contact number to ensure it's displayed correctly
                          $formatted_contact = preg_replace('/[^0-9]/', '', $contact); // Remove any non-numeric characters
                          if(strlen($formatted_contact) > 10) {
                              $formatted_contact = substr($formatted_contact, -10); // Take last 10 digits if longer
                          } elseif(strlen($formatted_contact) < 10) {
                              $formatted_contact = str_pad($formatted_contact, 10, '0', STR_PAD_LEFT); // Pad with leading zeros if shorter
                          }
                        	echo"
                            <tr>
                            <td><input type='checkbox' class='customer-select' data-id='$cid'></td>
                            <td>$cid</td>
                            <td>$customer</td>
                            <td>$email</td>
                            <td>$formatted_contact</td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class='modal fade' id='editModal$cid' tabindex='-1' role='dialog' aria-labelledby='editModalLabel$cid' aria-hidden='true'>
                                <div class='modal-dialog' role='document'>
                                    <div class='modal-content'>
                                        <div class='modal-header'>
                                            <h5 class='modal-title' id='editModalLabel$cid'>Edit Customer</h5>
                                            <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                                                <span aria-hidden='true'>&times;</span>
                                            </button>
                                        </div>
                                        <form method='post'>
                                            <div class='modal-body'>
                                                <input type='hidden' name='cust_id' value='$cid'>
                                                <div class='form-group'>
                                                    <label>Customer Name</label>
                                                    <input type='text' class='form-control' name='cust_name' value='$customer' required style='text-transform: none;'>
                                                </div>
                                                <div class='form-group'>
                                                    <label>Email</label>
                                                    <input type='email' class='form-control' name='email' value='$email' style='text-transform: none;'>
                                                </div>
                                                <div class='form-group'>
                                                    <label>Contact Number</label>
                                                    <input type='tel' class='form-control' name='contact' value='$formatted_contact' required pattern='[0-9]{10}' title='Please enter a valid 10-digit mobile number' maxlength='10' oninput='this.value = this.value.replace(/[^0-9]/g, \"\")'>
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
    $('.customer-select').change(function() {
        var selectedCount = $('.customer-select:checked').length;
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
        var selectedId = $('.customer-select:checked').data('id');
        $('#editModal' + selectedId).modal('show');
    });

    // Handle delete button click
    $('#deleteSelected').click(function() {
        var selectedIds = [];
        $('.customer-select:checked').each(function() {
            selectedIds.push($(this).data('id'));
        });
        
        if(confirm('Are you sure you want to delete the selected customer(s)?')) {
            selectedIds.forEach(function(id) {
                window.location.href = 'customer.php?delete=' + id;
            });
        }
    });
});

function printCustomerDetails() {
    // Create a new div for the printable content
    const printDiv = document.createElement('div');
    printDiv.innerHTML = `
        <div style="padding: 20px;">
            <h2 style="text-align: center;">Customer Details Report</h2>
            <p style="text-align: right;">Date: ${new Date().toLocaleDateString()}</p>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f8f9fa;">
                        <th style="border: 1px solid #dee2e6; padding: 8px;">ID</th>
                        <th style="border: 1px solid #dee2e6; padding: 8px;">Customer Name</th>
                        <th style="border: 1px solid #dee2e6; padding: 8px;">Email</th>
                        <th style="border: 1px solid #dee2e6; padding: 8px;">Mobile Number</th>
                    </tr>
                </thead>
                <tbody>
                    ${Array.from(document.querySelectorAll('#order-listing tbody tr')).map(row => {
                        const cells = row.querySelectorAll('td');
                        if (cells.length >= 5) {
                            return `
                                <tr>
                                    <td style="border: 1px solid #dee2e6; padding: 8px;">${cells[1].textContent}</td>
                                    <td style="border: 1px solid #dee2e6; padding: 8px;">${cells[2].textContent}</td>
                                    <td style="border: 1px solid #dee2e6; padding: 8px;">${cells[3].textContent}</td>
                                    <td style="border: 1px solid #dee2e6; padding: 8px;">${cells[4].textContent}</td>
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
        filename: 'customer_details.pdf',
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
