<?php include_once('leftmenu.php');
  //checking the array have the value or not
  if(count($prInfo)){

    foreach ($prInfo as $value) {
      $id = $value->id;
      $pinumber = $value->pinumber;
      $partyname = $value->fname." ".$value->lname;
      $partyaddress = $value->partyaddress;
      $email_id = $value->email;
      $amount = $value->amount;
      $tax_invoice = $value->tax_invoice;

      $payment_status = $value->payment_status;
      $pi_link = $value->pi;
      $ti_link = $value->ti;
      $order_status = $value->order_status;
      $order_status_remarks = $value->order_status_remarks;
      $pi_date = $value->pi_date;
      $user_id = $value->user_id;
    }
  }else{
         //checking if the profile is not exit then redirect to profile add view  
         return redirect('Consumer/profile'); 
       }
?>

<!-- Begin Page Content -->
        <div class="container-fluid">
            <center><h1>Edit Purchase Order</h1></center>
            <hr>
       <!--Display the feedback message of operation -->
            <?php if($feedback = $this->session->flashdata('feedback')) {
                $feedback_class = $this->session->flashdata('feedback_class');
            ?>
            <div class="alert alert-dismissable <?= $feedback_class; ?>">
              <?= $feedback; ?>
            </div>
            <?php } ?>

            <form action="<?php echo site_url('Welcome/update_PR');?>" method="post" enctype = "multipart/form-data">
              
                
                 <!--hidden fields -->
                  <input type="hidden" name="id" value="<?php echo $id; ?>">
                  <input type="hidden" name="partyname" value="<?php echo $user_id; ?>"/>
                  <input type="hidden" name="partyaddress" value="<?php echo $partyaddress; ?>"/>
                  <input type="hidden" name="payment_status" value="<?php echo $partyaddress; ?>"/>
                  <input type="hidden" name="amount" value="<?php echo $amount; ?>"/>
                  <input type="hidden" name="tax_invoice"  value="<?php echo $tax_invoice; ?>"/>
                  <input type="hidden" name="pi_date"  value="<?php echo $pi_date; ?>"/>

                <!--hidden fields -->
              
                   <div class="form-group row">
                   
                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>PI Number</label>
                      <input type="text" class="form-control" name="pinumber" placeholder="PI number" required="" value="<?php echo $pinumber; ?>" readonly>
                    </div>

                    
                  <?php if($user_role != 3 ) { ?>  
                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Party Name</label>
                       <select class="form-control fstdropdown-select" name="partyname">
                         <option>Select Party Name</option>
                       <?php  foreach ($userList as $u) { ?>

                        <option value="<?php echo $u->id; ?>"<?php if ($u->id == $user_id)  echo 'selected = "selected"'; ?>"><?php echo $u->fname. " ".$u->lname; ?></option>

                         
                       <?php } ?>
                     </select>
                    </div>
                   


                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Party Address</label>

                     <textarea class="form-control" name="partyaddress"><?php echo $partyaddress; ?></textarea>  

                    </div>

                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Payment Status</label>
                       <select class="form-control fstdropdown-select" name="payment_status">
                         <option>Select Payment Status</option>
                         <option value="1"<?php if ($payment_status == 1)  echo 'selected = "selected"'; ?>">Paid</option>
                         <option value="2"<?php if ($payment_status == 2)  echo 'selected = "selected"'; ?>">Pending</option>
                       </select>
                    </div>
                  </div> 


                  <div class="form-group row">
                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Amount</label>
                      <input type="text" class="form-control" value="<?php echo $amount; ?>" name="amount" required="" placeholder="Amount">
                    </div>
                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Tax Invoice</label>
                       <input type="text" class="form-control" value="<?php echo $tax_invoice; ?>" name="tax_invoice" placeholder="Tax Invoice" required="">
                    </div>

                     <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Date</label>
                       <input type="date" class="form-control" value="<?php echo $pi_date; ?>" name="pi_date" placeholder="PI Date" required="">
                    </div>
                  
                  <?php } ?>  

                  
                      <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Order Status</label>
                       <select class="form-control fstdropdown-select" name="order_status">
                        <option>Select Order Status</option>
                         <option value="1"<?php if ($order_status == 1)  echo 'selected = "selected"'; ?>">Confirmed</option>
                         <option value="2"<?php if ($order_status == 2)  echo 'selected = "selected"'; ?>">Canceled</option>
                         <option value="4"<?php if ($order_status == 4)  echo 'selected = "selected"'; ?>>Ready</option>
                         <option value="7"<?php if ($order_status == 7)  echo 'selected = "selected"'; ?>>Modified</option>
                         <option value="0"<?php if ($order_status == 0)  echo 'selected = "selected"'; ?>>Pending</option>
                         <option value="3"<?php if ($order_status == 3)  echo 'selected = "selected"'; ?>>Under Process</option>
                         <option value="5"<?php if ($order_status == 5)  echo 'selected = "selected"'; ?>>Part Delivered</option>
                         <option value="6"<?php if ($order_status == 6)  echo 'selected = "selected"'; ?>>Full Delivered</option>
                         
                       </select>
                    </div> 
                </div>


                
                <div class="form-group row">
                  <?php if($user_role != 3 ) { ?>
                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>PI PDF upload</label>
                      <input type="file" name="pi_pdf" class="form-control"/>
                    </div>
                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>TI PDF upload</label>
                      <input type="file" name="ti_pdf" class="form-control"/>
                    </div>

                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Drawing PDF upload</label>
                      <input type="file" name="di_pdf" class="form-control"/>
                    </div>

                <?php } ?>    
                     <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Order Status Remarks</label>
                       <textarea class="form-control" name="order_status_remarks" rows="4"><?php echo  $order_status_remarks; ?> </textarea>
                    </div>
                  
                   </div>
              


                   <div class="form-group row"> 
                   

                    <div class="col-sm-3 mb-3 mb-sm-0" style="margin-top:2%">   
                      <button type="submit" class="btn btn-primary btn-user btn-block">Update</button>
                     </div>
                   </div> 
                     
                </div>

              </form>
          