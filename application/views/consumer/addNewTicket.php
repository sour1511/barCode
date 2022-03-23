<?php include_once('leftmenu.php');?>

<!-- Begin Page Content -->
        <div class="container-fluid">
            <h1>Add New Ticket</h1>
            <form class="user" name="registerForm" action="<?php echo site_url('Consumer/insertNewTicket');?>" method="post" enctype = "multipart/form-data">
              <input type="hidden" name="user_id" value="<?php echo $this->session->userdata('user_id');?>"/>
                     <div class="form-group row">
                      <div class="col-sm-6">
                        <select name="bname" class="form-control" id="bname" required="">
                            <option>Select Business</option>
                          <?php 
                             //checking the array have the value or not
                                if(count($bname)){
                                  foreach ($bname as $bn) { ?>
                                    <option value="<?php echo $bn->bid; ?>"><?php echo  $bn->bname;?></option>
                                    
                                 <?php }
                                }
                          ?>  
                      </select>
                      <?php echo form_error('bname'); ?>
                      </div>

                      <div class="col-sm-6 mb-3 mb-sm-0">
                        <select name="department" class="form-control" id="did" required="" disabled="">
                            <option>Select Department</option>
                        </select>
                        <?php echo form_error('department'); ?>
                      </div>
                    </div>


                    <div class="form-group row">
                      <div class="col-sm-6 mb-3 mb-sm-0">
                        <input type="text" class="form-control" name="subject" placeholder="Subject" value="<?php echo set_value('subject'); ?>">
                        <?php echo form_error('subject'); ?>
                      </div>
                      <div class="col-sm-6 mb-3 mb-sm-0">
                        <input type="file" name="attachement"  value="<?php echo set_value('attachement'); ?>">
                        <?php echo form_error('attachement'); ?>
                      </div>
                    </div>

                    <div class="form-group row">
                      <div class="col-sm-12 mb-12 mb-sm-0">
                       <textarea style="resize: none" class="form-control" name="body" placeholder="Body" value="<?php echo set_value('email'); ?>"></textarea>
                       <?php echo form_error('body'); ?>
                      </div>
                    </div>

                    <div class="form-group row">
                    <div class="col-sm-4 mb-4 mb-sm-0">   
                     <button type="submit" class="btn btn-primary btn-user btn-block">
                      Add New Ticket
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

  <script type="text/javascript">
    $(document).ready(function(){
        $('#bname').on('change', function(){
          var bid = $(this).val();
          if(bid == ''){
             $('#did').prop('disabled', true);
          }else{
            $('#did').prop('disabled', false);
            $.ajax({
                url:"<?php echo  site_url('Consumer/getAllDepartment');?>",
                type: "POST",
                data: {'bid': bid},
                dataType: 'json',
                success: function(data){
                  $('#did').html(data);
                },
                error: function(){
                  alert('Error Occured !!'); 
                }
            });
          }
        });
    });
  </script>