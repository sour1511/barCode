<?php include_once('leftmenu.php');?>

<!-- Begin Page Content -->
        <div class="container-fluid">
 <!-- Content Row -->
          <div class="row">

            <!-- Open ticket card -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Open Ticket Count</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $ticketCount['openticket_count']; ?></div>
                    </div>
                   </div>
                </div>
              </div>
            </div>

            <!-- Closed ticket card -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Closed Ticket Count</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $ticketCount['closedticket_count'];?></div>
                    </div>
                   </div>
                </div>
              </div>
            </div>

            <!-- Hold ticket card -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-info text-uppercase mb-1">On Hold Ticket Count</div>
                      <div class="row no-gutters align-items-center">
                        <div class="col-auto">
                          <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $ticketCount['holdticket_count']; ?></div>
                        </div>
                        <div class="col">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            

          <!-- Content Row -->

    </div> <!--/Container-fluid -->      
