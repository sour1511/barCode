<?php include_once('leftmenu.php');?>



<!-- Begin Page Content -->
        <div class="container-fluid">
            <center><h1>Add Role Management</h1></center>
            <hr>
       <!--Display the feedback message of operation -->
            <?php if($feedback = $this->session->flashdata('feedback')) {
                $feedback_class = $this->session->flashdata('feedback_class');
            ?>
            <div class="alert alert-dismissable <?= $feedback_class; ?>">
              <?= $feedback; ?>
            </div>
            <?php } ?>

            <form action="<?php echo site_url('Welcome/role');?>" method="post" class="jumbotron">
               <div class="form-group row">
                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Users</label>
                      <select class="form-control fstdropdown-select" name="user_id">
                         <option>Select Users</option>
                       <?php  foreach ($users as $u) { ?>
                        <option value="<?php echo $u->id; ?>"><?php echo $u->fname. " ".$u->lname; ?></option>
                       <?php } ?>
                     </select>
                    </div>

                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Roles</label>
                       <select class="form-control fstdropdown-select" name="role_id">
                         <option>Select Roles</option>
                       <?php  foreach ($roles as $r) { ?>
                        <option value="<?php echo $r->role_id; ?>"><?php echo $r->role_name; ?></option>
                       <?php } ?>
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
                 
             
          
         