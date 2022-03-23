<?php include_once('leftmenu.php');

  
?>



<!-- Begin Page Content -->
        <div class="container-fluid">
           <div class="row">
            <div class="col-sm-4"></div>
            <div class="col-sm-4 text-center">
                <h4 class="">Order Details</h4>    
            </div> 
            <!-- <div class="col-sm-4">
                <?php   foreach($details as $p){ ?>
                    <a href="Receipt/<?php echo $p->order_id; ?>" class="btn btn-primary float-right">Print</a>
                <?php } ?>    
            </div>  -->    
           </div> 
            <hr>
       <!--Display the feedback message of operation -->
            <?php if($feedback = $this->session->flashdata('feedback')) {
                $feedback_class = $this->session->flashdata('feedback_class');
            ?>
            <div class="alert alert-dismissable <?= $feedback_class; ?>">
              <?= $feedback; ?>
            </div>
            <?php } ?>

          
               <?php
                   
                    foreach($details as $v){
                        $order = $v->order;
                        $final_bill = $v->amount;
                        $order_id = $v->order_id;
                        $date_of_order = $v->date_of_order;
                        $payment_status = $v->payment_status;
                        $payment_type_id = $v->payment_type_id;
                        $name = $v->fname. " ".$v->lname;
                        $mobno = $v->mob_no;
                        $email_id = $v->email_id;


                        $d = json_decode($order);
                ?>
                
            <!--Order information -->
               <div class="col-lg-12">
                   <div class="row">
                      <div class="col-sm-4">
                        <div class="row">
                            <div class="col-sm-6">
                               <label><b>Order ID : </b></label> 
                            </div>
                            <div class="col-sm-6">
                                <p><?php echo $order_id; ?></p>
                            </div>
                        </div>    
                      </div>

                      <div class="col-sm-4">
                        <div class="row">
                            <div class="col-sm-6">
                               <label><b>Order Date : </b></label> 
                            </div>
                            <div class="col-sm-6">
                                <p><?php echo $date_of_order; ?></p>
                            </div>
                        </div>    
                      </div>

                      <div class="col-sm-4">
                        <div class="row">
                            <div class="col-sm-6">
                               <label><b>Customer Name : </b></label> 
                            </div>
                            <div class="col-sm-6">
                                <p><?php echo $name; ?></p>
                            </div>
                        </div>    
                      </div>

                      <div class="col-sm-4">
                        <div class="row">
                            <div class="col-sm-6">
                               <label><b>Payment Status : </b></label> 
                            </div>
                            <div class="col-sm-6">
                                <p><?php echo $payment_status; ?></p>
                            </div>
                        </div>    
                      </div> 
                 
                      <div class="col-sm-4">
                        <div class="row">
                            <div class="col-sm-6">
                               <label><b>Payment Type : </b></label> 
                            </div>
                            <div class="col-sm-6">
                                <p><?php echo $payment_type_id; ?></p>
                            </div>
                        </div>    
                      </div>

                      <div class="col-sm-4">
                        <div class="row">
                            <div class="col-sm-6">
                               <label><b>Mobile Number : </b></label> 
                            </div>
                            <div class="col-sm-6">
                                <p><?php echo $mobno; ?></p>
                            </div>
                        </div>    
                      </div>

                      <div class="col-sm-4">
                        <div class="row">
                            <div class="col-sm-6">
                               <label><b>Email ID : </b></label> 
                            </div>
                            <div class="col-sm-6">
                                <p><?php echo $email_id; ?></p>
                            </div>
                        </div>    
                      </div>

                       <div class="col-sm-4">
                        <div class="row">
                            <div class="col-sm-6">
                               <label><b>Grand Total : </b></label> 
                            </div>
                            <div class="col-sm-6">
                                <p><b><?php echo $final_bill; ?></b></p>
                            </div>
                        </div>    
                      </div>

                    
                   </div>
               </div>



               <hr>
               <div class="form-group row">
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <p><b>Item Name</b></p>
                  </div>
                  
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <p><b>Quantity</b></p>
                  </div>

                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <p><b>Price</b></p>
                  </div>

                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <p><b>Total</b></p>
                  </div>
                </div>    
               <hr>
                <?php        

                        foreach($d as $value){

                ?>           


               
               <div class="form-group row">
                  <div class="col-sm-3 mb-3 mb-sm-0">
                     <p><?php echo $value->menu_item_name; ?> </p>
                  </div>

                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <p><?php echo $value->quantity; ?></p>
                  </div>

                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <p><?php echo $value->price; ?></p>
                  </div>

                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <p><?php echo $value->price * $value->quantity; ?></p>
                  </div>
               </div>
               <?php 
                  }
                }
               ?>

           <hr>

                <div class="row justify-content-center">
                    <strong>Grand Total: <?php echo $final_bill; ?></strong>
                </div>

           <hr>
       </div>
                 
             
          
         