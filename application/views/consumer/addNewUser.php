<?php include_once('leftmenu.php');?>



<!-- Begin Page Content -->
        <div class="container-fluid">
            <center><h1>Add New Order</h1></center>
            <hr>
       <!--Display the feedback message of operation -->
            <?php if($feedback = $this->session->flashdata('feedback')) {
                $feedback_class = $this->session->flashdata('feedback_class');
            ?>
            <div class="alert alert-dismissable <?= $feedback_class; ?>">
              <?= $feedback; ?>
            </div>
            <?php } ?>

            <form action="<?php echo site_url('Welcome/add_user');?>" method="post">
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
                       <input type="tel" id="phone" name="mobno" class="form-control" placeholder ="Mobile number"/>

                    </div>

                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Email</label>
                       <input type="text" class="form-control"  name="email" placeholder="Email" required=""/>
                    </div>

                   
                </div>    

                <div class="form-group row">

                 <div class="col-sm-3 mb-3 mb-sm-0">
                     <label>Password</label>
                     <input type="text" class="form-control"  name="password" placeholder="Password" required=""/>
                  </div>

                  <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>User Type</label>
                       <select class="form-control fstdropdown-select" name="user_role">
                        <option>Select User Type</option>
                         <option value="0">Normal User</option>
                         <option value="1">Dealer User</option>
                       </select>
                    </div>

                 
                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Pin Code</label>
                       <input type="text" class="form-control" name="pin_code" placeholder="Pin Code" required="">
                    </div>

                     <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Building No</label>
                       <input type="text" class="form-control" name="building_number" placeholder="Building Number" required="">
                    </div>
                  </div>

                  <div class="form-group row">
                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Road Name</label>
                       <input type="text" class="form-control" name="road_name" placeholder="Road Name" required=""/>
                    </div>

                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Land Mark</label>
                       <input type="text"class="form-control" name="land_mark" placeholder="Land Mark" required=""/>
                    </div>

                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>State</label>
                       <input type="text"class="form-control" name="state" placeholder="State" required=""/>
                    </div>
                </div>

                <div class="form-group row">
                   <div class="col-sm-3 mb-3 mb-sm-0" style="margin-top:2%">   
                    <button type="submit" class="btn btn-primary btn-user btn-block">Save</button>
                   </div>
                </div>
               </form>


              </div>
                 
             
          
         