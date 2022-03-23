<?php include_once('leftmenu.php');
	if(!count($menuItems)){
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
              <h6 class="m-0 font-weight-bold text-primary">Menu Items</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Menu Item Name</th>
                      <th>Price</th>
                      <th>Category</th>
                     </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Menu Item Name</th>
                      <th>Price</th>
                      <th>Category</th>
                    </tr>
                  </tfoot>
                  <tbody>
                  	<?php
                  		foreach ($menuItems as $value) {

                        if($value->item_category == 1){
                          $cat = "Veg";
                        }else{
                          $cat = "Non-Veg";
                        }
                  	?>
                    <tr>
                      <td><?php echo $value->item_name; ?></td>
                      <td><?php echo $value->item_price; ?></td>
                      <td><?php echo $cat; ?></td>
                    </tr>
                <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>	


