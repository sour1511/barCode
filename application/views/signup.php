<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>LitteCafe System</title>

  <!-- Custom fonts for this template-->
  <link href="<?php echo base_url(); ?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="<?php echo base_url(); ?>assets/css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

  <div class="container">

    <!-- Outer Row -->
    <div class="row justify-content-center">

      <div class="col-xl-10 col-lg-12 col-md-9">

        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class="row">
              <div class="col-lg-12">
                <div class="p-5">
                  <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-4">Signup with us !</h1>
                  </div>
                  <!--Display the feedback message of operation -->
                  <?php if($feedback = $this->session->flashdata('feedback')) {
                      $feedback_class = $this->session->flashdata('feedback_class');
                  ?>
                  <div class="alert alert-dismissable <?= $feedback_class; ?>">
                    <?= $feedback; ?>
                  </div>
                  <?php } ?>  
                  <form class="user" name="registerForm" action="<?php echo site_url('Welcome/register_user');?>" method="post">
                    <div class="form-group row">
                      <div class="col-sm-6 mb-3 mb-sm-0">
                        <input type="text" class="form-control" name="username" placeholder="User Name" value="<?php echo set_value('username'); ?>">
                        <?php echo form_error('username'); ?>
                      </div>
                      <div class="col-sm-6">
                        <select name="user_type" class="form-control" required="">
                            <option>Select Type</option>
                            <option value="1">Consumer</option>
                            <option value="2">Business</option>
                      </select>
                      <?php echo form_error('user_type'); ?>
                      </div>
                    </div>
                    <div class="form-group">
                       <input type="text" class="form-control" name="email" placeholder="Email" value="<?php echo set_value('email'); ?>">
                       <?php echo form_error('email'); ?>
                    </div>
                    <div class="form-group row">
                      <div class="col-sm-6 mb-3 mb-sm-0">
                        <input type="password" class="form-control" name="password" placeholder="Password" value="<?php echo set_value('password'); ?>">
                        <?php echo form_error('password'); ?>
                      </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-user btn-block">
                      Register Account
                    </button>
              </form>
                  
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>

  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="<?php echo base_url(); ?>assets/vendor/jquery/jquery.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="<?php echo base_url(); ?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="<?php echo base_url(); ?>assets/js/sb-admin-2.min.js"></script>

</body>

</html>
