<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Form_validation extends CI_Controller {

 function index()
 {
  $this->load->view('form_validation');
 }

 public function validation()
 {
  $this->load->library('form_validation');
  $this->form_validation->set_rules('org_name', 'Orgnization Name', 'required');
  $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
  $this->form_validation->set_rules('password', 'Password', 'required');
  $this->form_validation->set_rules('website', 'Website', 'required');
  
  if($this->form_validation->run())
  {

        $post = $this->input->post();
        $this->load->model('business_model');
        $org_insert_data = $this->business_model->insertOrg($post);
                

       // $array = array(
       //  'success' => '<div class="alert alert-success">Oragnization is created successfully.</div>'
       // );
  }
  else
  {
   $array = array(
    'error'   => true,
    'org_name_error' => form_error('org_name'),
    'email_error' => form_error('email'),
    'password_error' => form_error('password'),
    'website_error' => form_error('website')
   );
  }

  echo json_encode($array);
 }

}

?>