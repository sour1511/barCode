<?php include_once('leftmenu.php');?>

<!-- Begin Page Content -->
        <div class="container-fluid">
            <center><h4>Add new order with customer details</h4></center>
            <hr>
       <!--Display the feedback message of operation -->
            <?php if($feedback = $this->session->flashdata('feedback')) {
                $feedback_class = $this->session->flashdata('feedback_class');
            ?>
            <div class="alert alert-dismissable <?= $feedback_class; ?>">
              <?= $feedback; ?>
            </div>
            <?php } ?>

            <form action="<?php echo site_url('Welcome/checkout');?>" method="post">
               <?php
                   
                    foreach ($orderDetails as $value) {
               ?>

               
               <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                     <p><?php echo $value['menu_item_name']; ?> </p>
                  </div>

                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <p><?php echo $value['price']." X ".$value['quantity']; ?></p>
                  </div>

                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <p><?php echo $value['price'] * $value['quantity']; ?></p>
                  </div>
               </div>
           <?php } ?>

           <hr>

                <div class="row justify-content-center">
                    <strong>Grand Total: <?php echo $final_bill; ?></strong>
                <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
            <input type="hidden" name="bill_amount" value="<?php echo $final_bill; ?>">
                </div>

           <hr>
               <div class="form-group row">
                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>First Name</label>
                       <input type="text" class="form-control" name="fname" placeholder="First Name" required=""> 
                    </div>

                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Last Name</label>
                       <input type="text" class="form-control" name="lname" placeholder="Last Name" required=""> 
                    </div>
                   
                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Mobile Number</label>
                       <input type="tel" id="phone" name="mob_no" class="form-control" placeholder ="Mobile number"/>

                    </div>

                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Email</label>
                       <input type="text" class="form-control"  name="email" placeholder="Email" required=""/>
                    </div>

                   
                </div>    

                <div class="form-group row">

                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Pin Code</label>
                       <input type="text" class="form-control" name="pin_code" placeholder="Pin Code" required="">
                    </div>
                    
                     <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Address</label>
                       <textarea class="form-control" name="address" placeholder="Address" required></textarea>
                    </div>
                 
                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Payment Type</label>
                       <select class="form-control fstdropdown-select" name="payment_type">
                        <option>Select Payment Type</option>
                         <option value="cash">Cash</option>
                         <option value="upi">UPI</option>
                         <option value="card">Card</option>
                       </select>
                    </div>

                  </div>

                 

                <div class="form-group row">
                   <div class="col-sm-3 mb-3 mb-sm-0" style="margin-top:2%">   
                    <button type="submit" class="btn btn-primary btn-user btn-block">Save</button>
                   </div>
                </div>
               </form>


              </div>
                 
             
          
         