<?php include_once('leftmenu.php');
  if(!count($users)){
    echo "<h1>Record Not found !</h1>";
  }
?>    


<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css">
  
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>

<!-- Begin Page Content -->
        <div class="container-fluid">
          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">List of Users</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Name</th>
                      <th>Phone</th>
                      <th>Email</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                     <th>Name</th>
                      <th>Phone</th>
                      <th>Email</th>
                    </tr>
                  </tfoot>
                  <tbody>
                    <?php
                      foreach ($users as $value) {
                        $name = $value->fname." ".$value->lname;
                    ?>
                    <tr>
                      <td><?php echo $name; ?></td>
                      <td><?php echo $value->mobno; ?></td>
                      <td><?php echo $value->email; ?></td>
                      
                     
                    </tr>
                <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>  

        
 
<script type="text/javascript">
   $(document).ready( function () {
    $('#dataTable').DataTable();
} );
  </script>