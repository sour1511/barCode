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
        <center><h4>Currency</h4></center>
        <hr>
        
        <form class="user mt-4" id="currency_form">
          
          <div class="form-group row">
            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Currency Unit</label>
              <select class="form-control" name="currency_type_id" required>
                <option>Currency</option>
               <?php 
                   //checking the array have the value or not
                      if(count($currencies)){
                        foreach ($currencies as $sn) { ?>
                          <option value="<?php echo $sn->id; ?>"><?php echo  $sn->currency_type;?></option>
                          
                       <?php }
                      }
                ?>  
              </select>
              <?php echo form_error('currency_type_id'); ?>
            </div>


            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Treade Type</label>
              <select class="form-control" name="trade_type" required>
                 <option>Trade Type</option>
                 <option value="1">Sell</option>
                 <option value="2">Buy</option>
               </select>
               <?php echo form_error('trade_type'); ?>
            </div>

            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Material Order</label>
              <select class="form-control" name="material_order" id= "material_order" required>
                 <option>Material Order</option>
                 <option value="1">Limit</option>
                 <option value="2">Market</option>
                 <option value="3">Stop Loss</option>     
               </select>
               <?php echo form_error('material_order'); ?>
            </div>
          
            <div class="col-sm-2 mb-2 mb-sm-0" id="inputvalue" style="display: none;">
              <label>Value</label>
              <input type="text" name="mvalue" class="form-control" placeholder="Value"/>
            </div>
            
            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Cost Per Lot</label>
              <input type="text" name="cost_per_lot" class="form-control" placeholder="Cost Per Lot" required/>
               <?php echo form_error('cost_per_lot'); ?>
            </div>

            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Maximum Per Lot</label>
              <input type="text" name="max_per_lot" class="form-control" placeholder="Max Per Lot" required/>
               <?php echo form_error('max_per_lot'); ?>
            </div>

            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Symbol Token</label>
              <input type="text" name="symbol_token" class="form-control" placeholder="Symbol Token" required/>
               <?php echo form_error('symboltoken'); ?>
            </div>

            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Product Type</label>
              <select class="form-control" name="product_type" id= "product_type" required>
                 <option>Product Type</option>
                 <option value="1">NORMAL</option>
                 <option value="2">DELIVERY</option>
                 <option value="3">SELLFROMDP</option>
                 <option value="4">VALUEPLUS</option>
                 <option value="5">BTST</option>
                 <option value="6">MTF</option>     
               </select>
               <?php echo form_error('material_order'); ?>
            </div>

             <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Order duration</label>
              <select class="form-control" name="order_duration" id= "order_duration" required>
                 <option>Order Duration</option>
                 <option value="1">DAY</option>
                 <option value="2">GTC</option>
                 <option value="3">GTD</option>
                 <option value="4">IOC</option>
              </select>
               <?php echo form_error('order_duration'); ?>
            </div>

            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Price</label>
              <input type="text" name="price" class="form-control" placeholder="price" required/>
               <?php echo form_error('price'); ?>
            </div>

            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Trigger Price</label>
              <input type="text" name="tprice" class="form-control" placeholder="Trigger price" required/>
               <?php echo form_error('tprice'); ?>
            </div>


            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Dis-closed Quantity</label>
              <input type="text" name="disclosed_quantity" class="form-control" placeholder="Dis-closed Quantity" required/>
               <?php echo form_error('disclosed_quantity'); ?>
            </div>

            <div class="col-sm-2 mb-2 mb-sm-0">
              <label>Amount Order</label>
              <input type="text" name="amount_order" class="form-control" placeholder="Amount Order" required/>
               <?php echo form_error('amount_order'); ?>
            </div>

            
          </div>  
     
          <div class="d-flex justify-content-center">
            <div class="text-center mt-auto" >   
              <button type="submit" class="btn btn-primary btn-md">Submit</button>
            </div>
          </div>
        
        </form>



       <!--table view of data -->
          <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th>Currency Name</th>
                  <th>Symbol Token</th>
                  <th>Product Type</th>
                  <th>Order Duration</th>
                  <th>Price</th>
                  <th>Trigger Price</th>
                  <th>Qty In Lot</th>
                  <th>Trade Type</th>
                  <th>Material Order</th>
                  <th>Dynamic Value</th>
                  <th>Cost Per Lot</th>
                  <th>Max Per Lot</th>
                </tr>
              </thead>
              <tfoot>
                <tr>
                  <th>Currency Name</th>
                  <th>Symbol Token</th>
                  <th>Product Type</th>
                  <th>Order Duration</th>
                  <th>Price</th>
                  <th>Trigger Price</th>
                  <th>Qty In Lot</th>
                  <th>Trade Type</th>
                  <th>Material Order</th>
                  <th>Dynamic Value</th>
                  <th>Cost Per Lot</th>
                  <th>Max Per Lot</th>
                </tr>
              </tfoot>
              <tbody id="table_data">
                <?php
                    foreach ($currencies_settings as $value) {
                      if($value->trade_type == 1){
                        $trade_type = "Buy";
                      }else{
                        $trade_type = "Sell";
                      }

                      if($value->material_order_type == 1){
                        $md_type = "Limit";
                      }else if($value->material_order_type == 2){
                        $md_type = "Market";
                      }else{
                        $md_type = "Stop Loss";
                      }

                      if($value->product_type == 1){
                        $product_type = "Normal";
                      }else if($value->product_type == 2){
                        $product_type = "Delivery";
                      }else if($value->product_type == 3){
                        $product_type = "Sell From DP";
                      }else if($value->product_type == 4){
                        $product_type = "Value Plus";
                      }else if($value->product_type == 5){
                        $product_type = "BTST";
                      }else{
                        $product_type = "MTF";
                      }

                     


                ?>
                <tr>
                  <td><?php echo $value->currency_type; ?></td>
                  <td><?php echo $value->symbol_token; ?></td>
                  <td><?php echo $product_type; ?></td>
                  <td><?php echo $value->order_duration; ?></td>
                  <td><?php echo $value->price; ?></td>
                  <td><?php echo $trade_type; ?></td>
                  <td><?php echo $md_type; ?></td>
                  <td><?php echo $value->dynamic_value; ?></td>
                  <td><?php echo $value->cost_per_lot; ?></td>
                  <td><?php echo $value->maximum_per_lot; ?></td>
                </tr>
            <?php } ?>
              </tbody>
            </table>
          </div>


            <!--end table view -->          
          
      </div>
      <!-- End of Main Content -->
    </div>
    <!-- End of Content Wrapper -->
  </div>
  <!-- End of Page Wrapper -->

  


  <!-- Message Modal-->
  <div class="modal fade" id="getCodeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Message Info</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
            <div style="padding: 4%">
            <p id="getCode"></p>
              <p>Now you select the users and groups where you want to send this created setting by clicking the below button</p>
              <div id="btnhtml"></div>
            </div>             
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>



<script>
    $(document).ready(function(){
      $('#material_order').change(function(){
        var a = $('#material_order').val();
        
        if(a == 1 || a == 3){
          $('#inputvalue').show();
        }else{
          $('#inputvalue').hide();
        }


      });
    });
 </script>    


<script type="text/javascript">
    $(document).ready(function(){
 
        $('#currency_form').submit(function(e){
            e.preventDefault(); 
                 $.ajax({
                     url:'<?php echo base_url();?>index.php/Business/saveCurrency',
                     type:"post",
                     data:new FormData(this),
                     processData:false,
                     contentType:false,
                     cache:false,
                     async:false,
                      success: function(data){
                        
                        var trade_type;
                        var md_type;
                        var dynamic_value;
                        var result = JSON.parse(data);
                        var a = result['data'];

                        if(a['trade_type'] == 1){
                          trade_type = "Buy";
                        }else{
                          trade_type = "Sell";
                        }

                       if(a['material_order_type'] == 1){
                         md_type = "Limit";
                       }else if(a['material_order_type'] == 2){
                         md_type = "Market";
                       }else{
                         md_type = "Stop Loss";
                       }

                      if(a['dynamic_value'] == 0){
                         dynamic_value = "0.0";
                      }else{
                         dynamic_value = a['dynamic_value'];
                      }
                      
                         var html = '<tr>';
                         html += '<td>'+a['currency_type']+'</td>';
                         html += '<td>'+trade_type+'</td>';
                         html += '<td>'+md_type+'</td>';
                         html += '<td>'+dynamic_value+'</td>';
                         html += '<td>'+a['cost_per_lot']+'</td>';
                         html += '<td>'+a['maximum_per_lot']+'</td></tr>';
                         
                         id =  a['id'];
                        
                          $("#table_data").prepend(html);

                           $("#getCode").html(result['msg']);
                           $("#getCodeModal").modal('toggle');
                           btnhtml = "<button class='btn btn-primary' onclick='redirectfunction("+id+")'>Redirect</button>";
                           $("#btnhtml").html(btnhtml);
                           $("#currency_form")[0].reset();
                   }
                 });
            });
         
 
    });

    function redirectfunction(id){
      location.replace('http://3.111.113.235/MarketJini/index.php/Business/notification?id='+id);
    }
     
</script>