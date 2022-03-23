<?php include_once('leftmenu.php');
   
    $user_role = $this->session->userdata('user_role');
    
?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css">
  
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>

<!-- Begin Page Content -->
        <div class="container-fluid">
            <center><h1>Add Purchase Order</h1></center>
            <hr>
            
            <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Added Purchase Order List</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Action</th>
                      <th>PI Number</th>
                      <th>PI Date</th>
                      <th>Party Name</th>
                      <th>Email</th>
                      <th>Party Address</th>
                      <?php 
                        if($user_role != 3) {
                      ?>
                        <th>Amount</th>
                      <?php } ?>  
                      <th>Tax Invoice</th>
                      <?php 
                        if($user_role != 3) {
                      ?>
                        <th>Payment Status</th>
                      <?php } ?>  
                      <th>Order Status</th>
                      <th>Order Status Remarks</th>
                       <?php 
                        if($user_role != 3) {
                      ?>
                      <th>PI link</th>
                    <?php } ?>
                     <?php 
                        if($user_role != 3) {
                      ?>
                      <th>TI link</th>
                     <?php } ?> 
                      <th>Drawing link</th>
                      
                                            
                    </tr>
                  </thead>
                 
                  <tbody>
                    <?php
                      foreach ($allOrders as $value) {
                        
                    ?>
                    <tr>
                      <td><a href="<?php echo "editData/".$value->id; ?>">Edit</a></td>
                      <td><?php echo $value->pinumber; ?></td>
                      <td><?php echo $value->pi_date; ?></td>
                      <td><?php echo $value->fname. " ". $value->lname ; ?></td>
                      <td><?php echo $value->email; ?></td>
                      <td><?php echo $value->partyaddress; ?></td>
                      
                    <?php if($user_role != 3){  ?> <td> <?php echo $value->amount; ?> </td><?php } ?>
                            
                     
                      <td><?php echo $value->tax_invoice; ?></td>

                       <?php if($user_role != 3){  ?> 
                       <td>

                        <?php 
                          if($value->payment_status == 1){
                            echo "Paid";
                          }else{
                            echo "Pending";
                          } 
                        ?>
                       </td>
                     <?php } ?>
                      <td>

   


                    <?php if($value->order_status == 1){
                          echo "Confirmed";
                        }else if($value->order_status == 2){
                          echo "Canceled";
                        }else if($value->order_status == 3){
                          echo "UnderProcess";
                        }else if($value->order_status == 5){
                          echo "Part Delivered";
                        }else if($value->order_status == 6){
                          echo "Full Delivered";
                        }else if($value->order_status == 4){
                          echo "Ready";
                        }else if($value->order_status == 7){
                          echo "Modified";
                        }
                        else{
                          echo "Pending";
                        } 
                        ?>
                    </td>

                      <td><?php echo $value->order_status_remarks; ?></td>

                   <?php if($user_role != 3){  ?>   
                      <td><a href="<?php echo "https://agionline.in/uploads/PI/".$value->pi; ?>">PI Link</a></td>
                   <?php } ?>
                    <?php if($user_role != 3){  ?>      
                      <td>
                      <a href="<?php echo "https://agionline.in/uploads/TI/".$value->ti; ?>">TI Link</a>
                        </td>
                    <?php } ?>    
                      <td><a href="<?php echo "https://agionline.in/uploads/TI/".$value->drawing; ?>">Drawing Link</a></td>
                  
                    </tr>
                <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>   

      </div>
      <!-- End of Main Content -->
    </div>
    <!-- End of Content Wrapper -->
  </div>
  <!-- End of Page Wrapper -->


 
<script type="text/javascript">
   $(document).ready( function () {
    $('#dataTable').DataTable();
} );
  </script>