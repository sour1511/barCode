<?php include_once('leftmenu.php');?>



<!-- Begin Page Content -->
        <div class="container-fluid">
            <center><h1>Add Purchase Order</h1></center>
            <hr>
       <!--Display the feedback message of operation -->
            <?php if($feedback = $this->session->flashdata('feedback')) {
                $feedback_class = $this->session->flashdata('feedback_class');
            ?>
            <div class="alert alert-dismissable <?= $feedback_class; ?>">
              <?= $feedback; ?>
            </div>
            <?php } ?>

            <form action="<?php echo site_url('Welcome/add_PR');?>" method="post" enctype = "multipart/form-data">
                   <div class="form-group row">
                   
                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Party Name</label>
                       <select class="form-control fstdropdown-select" name="partyname">
                         <option>Select Party Name</option>
                       <?php  foreach ($usersList as $u) { ?>
                          <option value='<?php echo $u->id; ?>'><?php echo $u->fname. " ".$u->lname; ?></option>
                       <?php } ?>
                     </select>
                    </div>
                   
                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Party Address</label>
                       <textarea rows="3" class="form-control" name="partyaddress" placeholder="Party Address" required=""></textarea>
                    </div>

                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Payment Status</label>
                       <select class="form-control fstdropdown-select" name="payment_status">
                         <option>Select Payment Status</option>
                         <option value="1">Paid</option>
                         <option value="2">Pending</option>
                       </select>
                    </div>
                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Amount</label>
                      <input type="text" class="form-control" name="amount" required="" placeholder="Amount">
                    </div>
                  </div> 

                  <div class="form-group row">
                    
                    
                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Tax Invoice</label>
                       <input type="text" class="form-control" name="tax_invoice" placeholder="Tax Invoice" required="">
                    </div>

                     <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Date</label>
                       <input type="date" class="form-control" name="pi_date" placeholder="PI Date" required="">
                    </div>

                      <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Order Status</label>
                       <select class="form-control fstdropdown-select" name="order_status">
                        <option>Select Order Status</option>
                         <option value="1">Confirmed</option>
                         <option value="2">Cancelled</option>
                         <option value="3">Under Process</option>
                         <option value="6">Ready</option>
                         <option value="7">Modified</option>
                         <option value="8">Pending</option>
                         <option value="4">Part Delivered</option>
                         <option value="5">Full Delivered</option>
                        
                       </select>
                    </div>
                     <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Order Status Remarks</label>
                       <textarea rows="3" class="form-control" name="order_status_remarks" placeholder="Order Status Remarks" required=""></textarea>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>PI PDF upload</label>
                      <input type="file" name="pi_pdf" class="form-control" />
                    </div>

                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>TI PDF upload</label>
                      <input type="file" name="ti_pdf" class="form-control"/>
                    </div>

                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Drawing PDF upload</label>
                      <input type="file" name="di_pdf" class="form-control"/>
                    </div>

                   <div class="col-sm-3 mb-3 mb-sm-0" style="margin-top:2%">   
                      <button type="submit" class="btn btn-primary btn-user btn-block">Save</button>
                     </div>
                   </div>
                
                </div>
                 
              </form>
          
         