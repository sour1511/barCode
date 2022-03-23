<?php include_once('leftmenu.php');
  //checking the array have the value or not
  if(count($userInfo)){


    foreach ($userInfo as $value) {
      $fname = $value->fname;
      $lname = $value->lname;
      $address = $value->address;
      $city = $value->city;
      $state = $value->state;
      $country = $value->country;
      $phone = $value->phone;
      $ein = $value->ein;
      $bid = $value->bid;
    }
  }else{
         //checking if the profile is not exit then redirect to profile add view  
         return redirect('Business/profile'); 
       }
?>

<!-- Begin Page Content -->
        <div class="container-fluid">
            <h1>Business Profile</h1>
       <!--Display the feedback message of operation -->
            <?php if($feedback = $this->session->flashdata('feedback')) {
                $feedback_class = $this->session->flashdata('feedback_class');
            ?>
            <div class="alert alert-dismissable <?= $feedback_class; ?>">
              <?= $feedback; ?>
            </div>
            <?php } ?>
            <form class="user" name="business_profile" action="<?php echo site_url('Business/updateBusinessProfile');?>" method="post">
                <input type="hidden" name="user_id" value="<?php echo  $this->session->userdata('user_id'); ?>">
                    <div class="form-group row">
                      <div class="col-sm-6 mb-6 mb-sm-0">
                        <input type="text" class="form-control" name="fname" placeholder="First Name" value="<?php echo set_value('fname', $fname); ?>">
                        <?php echo form_error('fname'); ?>
                      </div>

                      <div class="col-sm-6 mb-6 mb-sm-0">
                        <input type="text" class="form-control" name="lname" placeholder="Last Name" value="<?php echo set_value('lname', $lname); ?>">
                        <?php echo form_error('lname'); ?>
                      </div>
                    </div>
                    <div class="form-group row">
                    <div class="col-sm-6 mb-6 mb-sm-0">
                      <input type="text" class="form-control" name="address" placeholder="Address" value="<?php echo set_value('address', $address); ?>">
                        <?php echo form_error('address'); ?>
                    </div>
                    <div class="col-sm-6 mb-6 mb-sm-0">
                        <input type="text" class="form-control" name="phone" placeholder="Phone" value="<?php echo set_value('phone', $phone); ?>">
                        <?php echo form_error('phone'); ?>
                    </div>
                  </div>

                    <div class="form-group row">
                       <div class="col-sm-4 mb-4 mb-sm-0">
                        <input type="text" class="form-control" name="city" placeholder="City" value="<?php echo set_value('city', $city); ?>">
                        <?php echo form_error('city'); ?>
                      </div>
                    

                      <div class="col-sm-4 mb-4 mb-sm-0">
                        <input type="text" class="form-control" name="state" placeholder="State" value="<?php echo set_value('state', $state); ?>">
                        <?php echo form_error('state'); ?>
                      </div>

                      <div class="col-sm-4 mb-4 mb-sm-0">
                        <input type="text" class="form-control" name="country" placeholder="Country" value="<?php echo set_value('country', $country); ?>">
                        <?php echo form_error('country'); ?>
                      </div>  
                    </div>

                    <div class="form-group row">
                     <div class="col-sm-4 mb-4 mb-sm-0">
                        <input type="text" class="form-control" name="ein" placeholder="Ein Number" value="<?php echo set_value('ein', $ein); ?>">
                        <?php echo form_error('ein'); ?>
                      </div>  
                    </div>


                   <div class="form-group row">
                    <div class="col-sm-4 mb-4 mb-sm-0">   
                     <button type="submit" class="btn btn-primary btn-user btn-block">
                      Update Profile
                     </button>
                    </div>
                   </div> 
              </form>
          
      </div>
      <!-- End of Main Content -->
    </div>
    <!-- End of Content Wrapper -->
  </div>
  <!-- End of Page Wrapper -->