<?php 
include('top.php');
include('function.inc.php');

?>
<style>
* {
  text-transform: capitalize;
}

.grid_title {
  font-size: 1.5rem;
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 1.5rem;
}

.add_link {
  display: inline-block;
  padding: 0.75rem 1.5rem;
  background: #4f46e5;
  color: #fff;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
  margin-bottom: 1.5rem;
}

.add_link:hover {
  background: #4338ca;
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2);
}

.table {
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
}

.table thead th {
  background: #f3f4f6;
  color: #4b5563;
  font-weight: 600;
  padding: 1rem;
  border: none;
  font-size: 0.95rem;
}

.table tbody td {
  padding: 1rem;
  vertical-align: middle;
  border-bottom: 1px solid #f3f4f6;
  color: #4b5563;
}

.table tbody tr:last-child td {
  border-bottom: none;
}

.table tbody tr:hover {
  background: #f9fafb;
}

.btn {
  padding: 0.5rem 1rem;
  border-radius: 6px;
  font-weight: 500;
  transition: all 0.2s ease;
}

.btn-primary {
  background: #4f46e5;
  border: none;
}

.btn-primary:hover {
  background: #4338ca;
  transform: translateY(-1px);
  box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2);
}

.btn-danger {
  background: #ef4444;
  border: none;
}

.btn-danger:hover {
  background: #dc2626;
  transform: translateY(-1px);
  box-shadow: 0 4px 6px rgba(239, 68, 68, 0.2);
}

.grid_box {
  background: #fff;
  border-radius: 12px;
  padding: 1.5rem;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
}
</style>
  <div class="card">
            <div class="card-body">
              <h1 class="grid_title">Category Master</h1>
			  <a href="addcategory.php" class="add_link">
				<i class="mdi mdi-plus mr-2"></i>Add Category
			  </a>
              <div class="row grid_box">
				
                <div class="col-12">
                  <div class="table-responsive">
                    <table id="order-listing" class="table">
                      <thead>
                        <tr>
                            <th width="10%">S.No #</th>
                            <th width="30%">Category</th>
                            <th width="50%">description</th>
                             <th width="30%">edit</th>
                             <th width="30%">delete</th>

                        </tr>
                      </thead>
                      <tbody>
                      <?php
                        include"database.inc.php";
                        $query="select * from category";
                        $data=mysqli_query($con,$query);
                        $i=0;
                        while($res=mysqli_fetch_assoc($data))
                        {
                          $name=$res["cat_name"];
                          $id=$res["id"];
                          $desc=$res["description"];
                          $i++;
                          echo"
                            <tr>
                            <td>$i</td>
                            <td>$name</td>
              
                            <td>$desc</td>
                          
                            <td><a href='editcategory.php?id=$id'class='btn btn-primary'>edit</a></td>
                            
                          <td><a href='deletecategory.php?id=$id'class='btn btn-danger'>delete</a></td>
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
        
<?php include('footer.php');?>