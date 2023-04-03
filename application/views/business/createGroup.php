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
        <div class="container-fluid">
        	<!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">List of Groups</h6>
            </div>

            <div class="card-header py-3">
                <button type="button" onclick="createModal()" class="btn btn-primary">Create Group</button>
            </div>
            
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Group ID</th>
                      <th>Group Name</th>
                      <th>Date</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Group ID</th> 
                      <th>Group Name</th>
                      <th>Created Date</th>
                    </tr>
                  </tfoot>
                  <tbody id="table_data">
                  	<?php
                  		foreach ($groups as $value) {
                       
                  	?>
                    <tr>
                      <td><?php echo $value->id; ?></td>
                      <td><?php echo $value->gname; ?></td>
                      <td><?php echo $value->cdate; ?></td>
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
      $('#groupModal').modal('show');
   }    

    function create(){
        var gname = $('#gname').val();
        $.ajax({
                url:'<?php echo base_url();?>index.php/Business/saveGroup',
                type:"post",
                data: {'gname': gname},
                
                success: function(data){
                var result = JSON.parse(data);

                var a = result['data'];
                console.log(a);

                if(a) {
                  var html = '<tr>';
                  html += '<td>'+a['id']+'</td>';
                  html += '<td>'+a['gname']+'</td>';
                  html += '<td>'+a['cdate']+'</td></tr>';

                }

                

                 $("#getCode").html(result['msg']);
                 $("#groupModal").modal('hide');
                 $("#successModal").modal('toggle');
                 $("#table_data").prepend(html);
                
                 
            }
        });
    }            
                     
    

   
</script>        