<?php include_once('leftmenu.php');?>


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
            <center><h4>Add New Orgnizataion & View </h4></center>
            <hr>
       <!--Display the feedback message of operation -->
        <span id="success_message"></span>
            <form id="org_form" enctype="multipart/form-data">
               <div class="form-group row"> 
                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Orgnization Name</label>
                       <input type="text" class="form-control" name="org_name" id="org_name"placeholder="Organization Name" required=""> 
                    </div>

                    <div class="col-sm-3 mb-3 mb-sm-0">
                      <label>Email</label>
                       <input type="text" class="form-control" id="email" name="email" placeholder="Email" required="">
                    </div>
                   
                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Password</label>
                       <input type="password" id="password" name="password" id="password" class="form-control" placeholder ="Password"/>
                    </div>

                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Logo</label>
                       <input type="file" name="file" id="logo" required />
                    </div>
                 </div>


                 <div class="form-group row">
                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>Website</label>
                       <input type="text" class="form-control"  name="website" id="website" placeholder="website" required=""/>
                    </div>
                 
                    <div class="col-sm-3 mb-3 mb-sm-0">
                       <label>About your orgnization</label>
                       <textarea name="aboutus" id="aboutus" class="form-control" placeholder="About your orgnization" rows="2"></textarea>
                  </div>
                 

                   <div class="col-sm-4 mb-4 mb-sm-0" style="margin-top:4%">   
                    <button type="submit" class="btn btn-primary" id="savebutton" >Save</button>
                   </div>
                </div>

            </form>

            <!--table view of data -->
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Orgnization Name</th>
                      <th>Logo</th>
                      <th>Website</th>
                      <th>Email</th>
                      <th>About Us</th>
                      <th>Status</th>
                      <th>Action</th>
                      
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Orgnization Name</th>
                      <th>Logo</th>
                      <th>Website</th>
                      <th>Email</th>
                      <th>About Us</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </tfoot>
                  <tbody id="table_data">
                    <?php
                        foreach ($data as $value) {
                            $logo = base_url()."/uploads/Org_logo/".$value->logo;
                            if($value->status == 0){
                              $status = "De-activate";
                            }else{
                              $status = "Activate";
                            }
                    ?>
                    <tr>
                      <td><?php echo $value->org_name; ?></td>
                      <td class="img"><img src="<?php echo $logo; ?>" height = "50px" width = "50px"/></td>
                      <td><?php echo $value->website; ?></td>
                      <td><?php echo $value->org_email; ?></td>
                      <td><?php echo $value->description; ?></td>
                      <td><?php echo $status; ?></td>
                      <td>
                          <?php if($value->status == 0) { ?>
                            <a class="btn btn-primary" onclick="activate(<?php echo $value->id; ?>, 1)" style="color:white">Activate</a>
                          <?php }else { ?>
                            <a class="btn btn-primary" onclick="activate(<?php echo $value->id; ?>, 0)" style="color:white">De-activate</a> 
                          <?php } ?>   
                      </td>
                    </tr>
                <?php } ?>
                  </tbody>
                </table>
              </div>


            <!--end table view -->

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




<!-- Modal -->
<div class="modal fade" id="getCodeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Message Box</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" >
          <h5 id="getCode" style="color:black"></h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
 
        $('#org_form').submit(function(e){
            e.preventDefault(); 
                 $.ajax({
                     url:'<?php echo base_url();?>index.php/Business/saveOrg',
                     type:"post",
                     data:new FormData(this),
                     processData:false,
                     contentType:false,
                     cache:false,
                     async:false,
                      success: function(data){
                        var result = JSON.parse(data);
                        
                        var a = result['data'];
                        console.log(a);

                    var image = "<?php echo base_url(); ?>/uploads/Org_logo/"+a['logo'] ;

                    var logo = '<img src="' +image+ '" style="height:50px; width:50px" />';
                    var org_id, status, btn;   
                    if(a['status'] == 0){
                      org_id = a['id'];
                      status = 'De-activate';
                      btn = '<a class="btn btn-primary" onclick="activate('+org_id+', 1)" style="color:white">Activate</a>'
                    }else{
                      status = 'Activate';
                      btn = '<a class="btn btn-primary" onclick="activate('+org_id+', 0)" style="color:white">De-Activate</a>'
                    }


                        
                        var html = '<tr>';
                        html += '<td>'+a['org_name']+'</td>';
                        html += '<td>'+logo+'</td>';
                        html += '<td>'+a['website']+'</td>';
                        html += '<td>'+a['org_email']+'</td>';
                        html += '<td>'+a['description']+'</td>';
                        html += '<td>'+status+'</td>';
                        html += '<td>'+btn+'</td></tr>';

                          $("#table_data").prepend(html);
                          $("#successModal").modal('toggle');
                          $("#successMsg").html(result['msg']);
                          $("#org_form")[0].reset();
                   }
                 });
            });
    });


  function activate(id, status){
    $.ajax({
          url:'<?php echo base_url();?>index.php/Business/statusUpdateOrg',
          type:"post",
          data: {'org_id': id, 'status': status},
          success: function(data){
            var result = JSON.parse(data);
                        var a = result['data'];
                        console.log(a['id']);

                        var image = "<?php echo base_url(); ?>/uploads/Org_logo/"+a['logo'] ;

            var logo = '<img src="' +image+ '" style="height:50px; width:50px" />';
            var org_id, status, btn;   
            if(a['status'] == 0){
              org_id = a['id'];
              status = 'De-activate';
              btn = '<a class="btn btn-primary" onclick="activate('+org_id+', 1)" style="color:white">Activate</a>'
            }else{
              status = 'Activate';
              btn = '<a class="btn btn-primary" onclick="activate('+org_id+', 0)" style="color:white">De-Activate</a>'
            }


                
                var html = '<tr>';
                html += '<td>'+a['org_name']+'</td>';
                html += '<td>'+logo+'</td>';
                html += '<td>'+a['website']+'</td>';
                html += '<td>'+a['org_email']+'</td>';
                html += '<td>'+a['description']+'</td>';
                html += '<td>'+status+'</td>';
                html += '<td>'+btn+'</td></tr>';

                  $("#table_data").prepend(html);
                  $("#successModal").modal('toggle');
                  $("#successMsg").html(result['msg']);
                 
                      }
                    });
              }  

</script>