<?php include_once('leftmenu.php');?>

<!-- Begin Page Content -->
        <div class="container-fluid">
            <h1>List of Client Tickets</h1>

            <!--Search box-->
            <!-- Topbar Search -->
         <!--Display the feedback message of operation -->
            <?php if($feedback = $this->session->flashdata('feedback')) {
                $feedback_class = $this->session->flashdata('feedback_class');
            ?>
            <div class="alert alert-dismissable <?= $feedback_class; ?>">
              <?= $feedback; ?>
            </div>
            <?php } ?>   
         <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12">   
          <form action="<?php echo site_url('Business/search');?>" name="search_form" method="post" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search" >
            <div class="input-group">
              <input type="text" class="form-control bg-light border-0 small" name="search" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2" value="<?php echo set_value('search'); ?>">
              <?php echo form_error('search'); ?> 
              <div class="input-group-append">
                <button class="btn btn-primary" type="submit">
                  <i class="fas fa-search fa-sm"></i>
                </button>
              </div>
            </div>
          </form>
         </div>
         <br> 
          

            <!--End of serach box-->
            <!-- Default Card Example -->
              
              	<?php
                 	if(count($ticketInfo)){
    				  foreach ($ticketInfo as $value) {
    				  	if($value->status == 1){
    				  		$status = "Open";
    				  	}else if($value->status == 2){
    				  		$status = "Closed";
    				  	}else{
    				  		$status = "On Hold";
    				  	}
                 ?>
               <div class="card mb-12">  	
                <div class="card-header">
                   Subject -  <?php echo $value->subject; ?> <hr>
                   Status - <?php echo  $status; ?>
                </div>
                <div class="card-body">
                  <div class="form-group row">
                      <div class="col-lg-6">
                     	<img class="img-responsive" src="<?php echo base_url()."uploads/images/".$value->attachement;?>" width="150" height="150"/>
                  	 </div>
                  </div>	
                  
                  <div class="form-group row">
                      <div class="col-sm-12 mb-12 mb-sm-6">
                        Body: <?php echo $value->body; ?> <hr>
                  	  	Business Name: <?php echo $value->bname; ?><hr>
	                  	Department Name: <?php echo $value->dname; ?>
	                </div>
	              </div>  	
                  
                </div>
               </div>
            <?php } }?>  <!--Closing of foreach and if statement -->      
       

