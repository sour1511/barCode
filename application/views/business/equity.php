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

       
            <form id="upload_csv_form" enctype="multipart/form-data" method="POST">
               <div class="form-group row">
                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Equity file</label>
                       <input type="file" id="file" name="file" required=""> 
                    </div>
               </div>     

                <div class="form-group row">
                   <div class="col-sm-3 mb-3 mb-sm-0" style="margin-top:2%">   
                    <button type="submit" class="btn btn-primary btn-user btn-block">Save</button>
                   </div>
                </div>
            </form>
      </div>
                 
             
<script>
      $(document).ready(function(){  
           $('#upload_csv_form').on("submit", function(e){  
                e.preventDefault(); //form will not submitted  
                $.ajax({  
                     url:'<?php echo base_url();?>index.php/Business/saveCurrencySettings',
                     method:"POST",  
                     data:new FormData(this),  
                     contentType:false,          // The content type used when sending data to the server.  
                     cache:false,                // To unable request pages to be cached  
                     processData:false,          // To send DOMDocument or non processed data file it is set to false  
                     success: function(data){  
                          if(data=='Error1')  
                          {  
                               alert("Invalid File");  
                          }  
                          else if(data == "Error2")  
                          {  
                               alert("Please Select File");  
                          }                           
                          else if(data == "Success")  
                          {  
                               alert("CSV file data has been imported");  
                               $('#upload_csv_form')[0].reset();
                          }  
                          else  
                          {  
                              // $('#employee_table').html(data);  
                          }  
                     }  
                })  
           });  
      });  
</script>
         