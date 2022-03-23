<?php include_once('leftmenu.php');
	
?>		



    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css">
      
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>

      <script type="text/javascript">
   $(document).ready( function () {
    $('#dataTable').DataTable();
});
</script>
<!-- Begin Page Content -->
        <div class="container-fluid">
        	<!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">List of Orders</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Order ID</th>
                      <th>Order date</th>
                      <th>Bill</th>
                      <th>Payment Status</th>
                      <th>Customer name</th>
                      <th>Mobile number</th>
                      <th>Email</th>
                      <th>Details</th>
                      <th>Print</th>
                      
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Order ID</th>
                      <th>Order date</th>
                      <th>Bill</th>
                      <th>Payment Status</th>
                      <th>Customer name</th>
                      <th>Mobile number</th>
                      <th>Email</th>
                      <th>Details</th>
                      <th>Print</th>
                    </tr>
                  </tfoot>
                  <tbody>
                  	<?php
                  		foreach ($listOfOrders as $value) {
                  			$name = $value->fname." ".$value->lname;
                  	?>
                    <tr>
                      <td><?php echo $value->order_id; ?></td>
                      <td><?php echo $value->date_of_order; ?></td>
                      <td><?php echo $value->amount; ?></td>
                      <td><?php echo $value->payment_status; ?></td>
                      <td><?php echo $name; ?></td>
                      <td><?php echo $value->mob_no; ?></td>
                      <td><?php echo $value->email_id; ?></td>
                      <td>
                        <a href="Details/<?php echo $value->order_id; ?>">
                          <button type="button" class="btn btn-primary">View</button>
                        </a>
                      </td>
                      <td>   
                        <a href="Receipt/<?php echo $value->order_id; ?>">
                          <button type="button" class="btn btn-primary">Print</button>
                        </a>     
                      </td>
                    </tr>
                <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>	