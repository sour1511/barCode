<?php include_once('leftmenu.php');
	
?>		

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>

      <script type="text/javascript">
   $(document).ready( function () {
    $('#dataTable').DataTable();
    $('#dataTable1').DataTable();
});
</script>
<!-- Begin Page Content -->
        <div class="container-fluid">
        	<!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">List of Groups</h6>
            </div>

            <div class="card-header py-3">
                <button type="button" onclick="createModal()" class="btn btn-primary">Send Push Notification</button>
            </div>
            
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Group Name</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>#</th>
                      <th>Group Name</th>
                    </tr>
                  </tfoot>
                  <tbody>
                  	<?php
                  		foreach ($groups as $value) {

                           $group_id =  $value->id;
                          
                  	?>
                    <tr>
                      <td><input type="checkbox" class="checkbox_id" name="checkbox_id[]" value="<?php echo $group_id; ?>"/></td>
                      <td><?php echo $value->gname; ?></td>
                      </tr>
                <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>	



    <!-- Begin Page Content -->
    <div class="container-fluid">
        	<!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">List of Users</h6>
            </div>

            <div class="card-header py-3">
                <button type="button" onclick="userNotification()" class="btn btn-primary">Send Push Notification</button>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable1" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>First Name</th>
                      <th>Last Name</th>
                      <th>Email</th>
                      <th>Mobile</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>#</th>
                      <th>First Name</th>
                      <th>Last Name</th>
                      <th>Email</th>
                      <th>Mobile</th>
                    </tr>
                  </tfoot>
                  <tbody>
                  	<?php
                  		foreach ($users as $value) {
                  	?>
                    <tr>
                      <td><input type="checkbox" class= "user_checkbox_id" name="user_checkbox_id[]" value="<?php echo $value->id; ?>"/></td>
                      <td><?php echo $value->fname; ?></td>
                      <td><?php echo $value->lname; ?></td>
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
            <div id="getCode" style="padding: 4%"></div>             
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>            




<script>
    function createModal(){

        url = "<?php echo $_SERVER['REQUEST_URI']; ?>";
        var id;
        if(url.substring(url.lastIndexOf('=') + 1)){
          id = url.substring(url.lastIndexOf('=') + 1);
        }

       

        var checkedNum = $('input[name="checkbox_id[]"]:checked').length;
        if (!checkedNum) {

            var html = "<label>Please select the users from below the tables by clicking the checkbox.</label>";
            $("#getCode").html(html);
            $("#successModal").modal('toggle');

        }else{

            var values = new Array();
            $.each($("input[name='checkbox_id[]']:checked").map(function(){
                    values.push($(this).val());
                }))
               
                var ids = (values.join (","));

                $.ajax({
                url:'<?php echo base_url();?>index.php/Business/sendPushNotification',
                type:"post",
                data: {'user_ids' : ids, 'setting_id' : id},
                
                success: function(data){
                    var result = JSON.parse(data);
                    $("#getCode").html(result['msg']);
                    $("#groupModal").modal('hide');
                    $("#successModal").modal('toggle');
                    
                    }
                });   
            }
        }    
       
         
      
        

          
    function userNotification(){
      url = "<?php echo $_SERVER['REQUEST_URI']; ?>";
        var id;
        if(url.substring(url.lastIndexOf('=') + 1)){
          id = url.substring(url.lastIndexOf('=') + 1);
        }
      var checkedNum = $('input[name="user_checkbox_id[]"]:checked').length;
        if (!checkedNum) {

            var html = "<label>Please select the users from below the tables by clicking the checkbox.</label>";
            $("#getCode").html(html);
            $("#successModal").modal('toggle');

        }else{
            var values = new Array();
            $.each($("input[name='user_checkbox_id[]']:checked").map(function(){
                    values.push($(this).val());
                }))
               
                var ids = (values.join (","));

                $.ajax({
                url:'<?php echo base_url();?>index.php/Business/sendPushNotification_users',
                type:"post",
                data: {'user_ids' : ids, 'setting_id' : id},
                
                success: function(data){
                    var result = JSON.parse(data);
                    $("#getCode").html(result['msg']);
                    $("#groupModal").modal('hide');
                    $("#successModal").modal('toggle');
                    
                    }
                });   
        }
        
    }

   
</script>        