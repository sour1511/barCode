<?php include_once('leftmenu.php');
	if(!count($allMaterials)){
		echo "<h1>Record Not found !</h1>";
	}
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
              <h6 class="m-0 font-weight-bold text-primary">List of Materials</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Product Name</th>
                      <th>Quantity</th>
                      <th>Price</th>
                      <th>Available Status</th>
                      <th>Purchase Date </th>
                      
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Product Name</th>
                      <th>Quantity</th>
                      <th>Price</th>
                      <th>Available Status</th>
                      <th>Purchase Date </th>
                    </tr>
                  </tfoot>
                  <tbody>
                  	<?php
                  		foreach ($allMaterials as $value) {
                  			$quantity = $value->product_quantity.$value->product_unit;
                        $status = ($value->product_status == 0) ? 'In Stock' : 'Out of Stock';
                        $dbdate = strtotime( $value->cdate );
                        $purchase_date = date( 'd-m-Y H:i:s', $dbdate );
                  	?>
                    <tr>
                      <td><?php echo $value->product_name; ?></td>
                      <td><?php echo $quantity; ?></td>
                      <td><?php echo $value->product_price; ?></td>
                      <td><?php echo $status; ?></td>
                      <td><?php echo $purchase_date; ?></td>
                    </tr>
                <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>	