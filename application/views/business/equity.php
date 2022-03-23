<?php include_once('leftmenu.php');?>



<!-- Begin Page Content -->
        <div class="container-fluid">
            <center><h4>Equity</h4></center>
            <hr>
            <!--Display the feedback message of operation -->
            <?php if($feedback = $this->session->flashdata('feedback')) {
                $feedback_class = $this->session->flashdata('feedback_class');
            ?>
            <div class="alert alert-dismissable <?= $feedback_class; ?>">
              <?= $feedback; ?>
            </div>
            <?php } ?>

       
            <form id="equity_form">
               <div class="form-group row">
                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Equity file</label>
                       <input type="file" id="file" required=""> 
                    </div>
               </div>     

                <div class="form-group row">
                   <div class="col-sm-3 mb-3 mb-sm-0" style="margin-top:2%">   
                    <button type="submit" class="btn btn-primary btn-user btn-block">Save</button>
                   </div>
                </div>
            </form>
      </div>
                 
             
          
         