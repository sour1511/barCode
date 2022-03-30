<?php include_once('leftmenu.php');
	
?>		

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>

<script type="text/javascript">
   $(document).ready( function () {
      $('#dataTable').DataTable();
   });
</script>
<!-- Begin Page Content -->

<!-- Begin Page Content -->
<div class="container-fluid">
        <center><h4>Add User & View</h4></center>
        <hr>
        
        <form class="user mt-4" id="user_form" method="POST">
          
          <div class="form-group row">
            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>First Name</label>
              <input type="text" name="fname" class="form-control" placeholder="First Name" required/>
               <?php echo form_error('fname'); ?>
            </div>

            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Last Name</label>
              <input type="text" name="lname" class="form-control" placeholder="Last Name" required/>
               <?php echo form_error('lname'); ?>
            </div>

            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Email</label>
              <input type="text" name="email" class="form-control" placeholder="Email" required/>
               <?php echo form_error('email'); ?>
            </div>

            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Password</label>
              <input type="text" name="password" class="form-control" placeholder="Password" required/>
               <?php echo form_error('password'); ?>
            </div>

            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Mobile Number</label>
              <input type="text" name="mobno" class="form-control" placeholder="Mobile Number" required/>
               <?php echo form_error('mobno'); ?>
            </div>


            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Group</label>
              <select class="form-control" name="group_id" required>
                 <option>Select Group</option>
                 <?php 
                      if(count($groups)){
                        foreach ($groups as $g) { ?>
                          <option value="<?php echo $g->id; ?>"><?php echo  $g->gname;?></option>
                          
                       <?php }
                      }
                ?>  
               </select>
               <?php echo form_error('group_id'); ?>
            </div>
          </div>
          <br>
                
          <div class="d-flex justify-content-center">
            <div class="text-center mt-auto" >   
              <button type="submit" class="btn btn-primary btn-md" id="submitButton">Submit</button>
            </div>
          </div>
        
        </form>
                

    <!-- Begin Page Content -->
   
        	<!-- DataTales Example -->
          <div class="card shadow mb-4 mt-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">List of Users</h6>
            </div>

            
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>First Name</th>
                      <th>Last Name</th>
                      <th>Group Name</th>
                      <th>Email</th>
                      <th>Mobile</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>#</th>
                      <th>First Name</th>
                      <th>Last Name</th>
                      <th>Group Name</th>
                      <th>Email</th>
                      <th>Mobile</th>
                    </tr>
                  </tfoot>
                  <tbody id="table_data">
                  	<?php
                  		foreach ($users as $value) {
                        $group_id = $value->group_id;
                        $this->load->model('business_model');
		                    $gname = $this->business_model->fetch_groupname($group_id);
                  	?>
                    <tr>
                      <td><input type="checkbox" class= "user_checkbox_id" name="user_checkbox_id[]" value="<?php echo $value->id; ?>"/></td>
                      <td><?php echo $value->fname; ?></td>
                      <td><?php echo $value->lname; ?></td>
                      <td><?php echo $gname; ?></td>
                      <td><?php echo $value->email; ?></td>
                      <td><?php echo $value->mobno; ?></td>
                    </tr>
                <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

  </div>	
                        



 <!-- Logout Modal-->
 <div class="modal fade" id="groupModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Create Group</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">
            <input type="text" id = "gname" name="gname" class="form-control" placeholder="Enter the group name"/>                
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
          <button class="btn btn-primary" onclick="create()">Create</button>
        </div>
      </div>
    </div>
  </div>


  <!-- Message Modal-->
 <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Message Info</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
            <div id="successMsg" style="padding: 4%"></div>             
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>            





 <script type="text/javascript">
    $(document).ready(function(){
 
        $('#user_form').submit(function(e){
            e.preventDefault(); 
                 $.ajax({
                     url:'<?php echo base_url();?>index.php/Business/addUser',
                     type:"post",
                     data:new FormData(this),
                     processData:false,
                     contentType:false,
                     cache:false,
                     async:false,
                      success: function(data){
                        var result = JSON.parse(data);
                        var a = result['data'];
                        var checkbox = '<input type="checkbox" class= "user_checkbox_id" name="user_checkbox_id[]" value="'+a["id"]+'"/>';
                        var html = '<tr>';
                        html += '<td>'+checkbox+'</td>';
                        html += '<td>'+a['fname']+'</td>';
                        html += '<td>'+a['lname']+'</td>';
                        html += '<td>'+a['gname']+'</td>';
                        html += '<td>'+a['email']+'</td>';
                        html += '<td>'+a['mobno']+'</td></tr>';

                          $("#table_data").prepend(html);
                          $("#successModal").modal('toggle');
                          $("#successMsg").html(result['msg']);
                          $("#user_form")[0].reset();
                   }
                 });
            });
    });



   
</script>        