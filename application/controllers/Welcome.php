<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {
    public function _construct(){
        parent::_construct();
         $this->load->library('session');
    
         if(!$this->session->has_userdata('username') || !$this->session->username){
             header('Location: '.base_url('Welcome/login'));
             exit;
         }
    }
    public function index()
    {
        $this->load->view('login');
    }
    
    public function dashboard()
    {
        $this->load->view('business/dashboard');
    }
    

    public function checkout(){
        $post = $this->input->post();

        
       $this->load->model('business_model');
        

     if($this->business_model->order_insert($post)){
        $this->session->set_flashdata('feedback','Order Successfully Saved');
        $this->session->set_flashdata('feedback_class','alert-success');
     }else{
        $this->session->set_flashdata('feedback','Something went wrong');
        $this->session->set_flashdata('feedback_class','alert-danger');
     }

     return redirect('Business/addNewOrder');


    }



    public function login_user(){
        //set the delimiters of the errors
        $this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");
        if ($this->form_validation->run('login') == FALSE){  //when form_validation is falied
            $this->load->view('login');

        }else{
            //form vaildation success
            $email = $this->input->post('email');
            $password = $this->input->post('password');

            
            //load the login model
            $this->load->model('Login');
            $userData = $this->Login->validate_user($email, $password);

            if($userData){
                //username stored in session
                $this->load->library('session');
                $this->session->set_userdata('username', $userData->name);
                $this->session->set_userdata('user_id', $userData->id);
                $this->session->set_userdata('user_role', $userData->role_id);
                
                //redirect the user based on their type

                //fetching dealer information
                $dealerInfo = $this->Login->fetchDealers();
                
                    return $this->load->view('business/dashboard');
                
            }else{
                $this->session->set_flashdata('feedback','Email and Password is not correct, Please try again !');
                $this->session->set_flashdata('feedback_class','alert-danger');
            }
            return redirect('Welcome');
        }
    }

    public function signup(){
        $this->load->view('signup');
    }

    public function register_user(){
        //set the delimiters of the errors
        $this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");
        if ($this->form_validation->run('signup') == FALSE){  //when form_validation is falied
            $this->load->view('signup');

        }else{
            //form vaildation success
            $post = $this->input->post();

            //removed the submit in post array
            unset($post['submit']);
            //load the login model
            $this->load->model('login');

            if($this->login->register($post)){
                $this->session->set_flashdata('feedback','User Successfully Registered ! Please Login with Email and Password');
                $this->session->set_flashdata('feedback_class','alert-success');
            }else{
                $this->session->set_flashdata('feedback','User Not Registered, Please try again !');
                $this->session->set_flashdata('feedback_class','alert-danger');
            }
            return redirect('Welcome');
        }
    }

    public function logout(){
        $this->session->unset_userdata('username');
        return redirect('Welcome');
    }   


    //add purchase order

    public function add_PR(){

        $this->load->model('Login');
        //Check whether user upload attachement
            if(!empty($_FILES['pi_pdf']['name'])){
                $config['upload_path'] = 'uploads/PI/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
                $config['file_name'] = $_FILES['pi_pdf']['name'];
                
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('pi_pdf')){
                    $uploadData = $this->upload->data();
                    $pi = $uploadData['file_name'];
                }else{
                    $pi = '';
                }
            }else{
                $pi = '';
            }

             //Check whether user upload attachement
            if(!empty($_FILES['ti_pdf']['name'])){
                $config['upload_path'] = 'uploads/TI/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
                $config['file_name'] = $_FILES['ti_pdf']['name'];
                
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('ti_pdf')){
                    $uploadData = $this->upload->data();
                    $ti = $uploadData['file_name'];
                }else{
                    $ti = '';
                }
            }else{
                $ti = '';
            }

              //Check whether user upload attachement
            if(!empty($_FILES['di_pdf']['name'])){
                $config['upload_path'] = 'uploads/TI/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
                $config['file_name'] = $_FILES['di_pdf']['name'];
                
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('di_pdf')){
                    $uploadData = $this->upload->data();
                    $di = $uploadData['file_name'];
                }else{
                    $di = '';
                }
            }else{
                $di = '';
            }

            //pi_number generation

            $pidata = $this->Login->fetchPR_count();

            $pi_next = $pidata + 1; 

            $month = date('m');
            $year = date('y');

             $pinumber = "00".$pi_next;
            //end pi
         
            //Prepare array of user data
            $userData = array(
                'pinumber' => $pinumber,
                'partyname' => $this->input->post('partyname'),
                'partyaddress' => $this->input->post('partyaddress'),
                'pi' => $pi,
                'ti' => $ti,
                'drawing' => $di,
                'amount' => $this->input->post('amount'),
                'tax_invoice' => $this->input->post('tax_invoice'),
                'payment_status' => $this->input->post('payment_status'),
                'pi_date' => $this->input->post('pi_date'),
                'order_status' => $this->input->post('order_status'),
                'order_status_remarks' => $this->input->post('order_status_remarks')

            );
            
            //Pass user data to model
            
            $insertUserData = $this->Login->PR_insert($userData);
            //End

            //Storing insertion status message.
            if($insertUserData){


                $this->session->set_flashdata('feedback', 'Record added successfully.');
                $this->session->set_flashdata('feedback_class','alert-success');
            }else{
                $this->session->set_flashdata('feedback', 'Some problems occured, please try again.');
                $this->session->set_flashdata('feedback_class','alert-danger');
            }

            return redirect('Consumer/listOrders');
            
        }

        public function update_PR(){
            $id = $this->input->post('id');
            $order_status = $this->input->post('order_status');
            $pi_number = $this->input->post('pinumber');
            $this->load->model('Login');
            $oldPR_data = $this->Login->fetchPR_data($id);

            $pi_link = $oldPR_data->pi;
            $ti_link = $oldPR_data->ti;
            $d_link = $oldPR_data->drawing;

            //Check whether user upload attachement
            if(!empty($_FILES['pi_pdf']['name'])){
                $config['upload_path'] = 'uploads/PI/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
                $config['file_name'] = $_FILES['pi_pdf']['name'];
                
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('pi_pdf')){
                    $uploadData = $this->upload->data();
                    $pi = $uploadData['file_name'];
                }else{
                    $pi = '';
                }
            }else{
                $pi = $pi_link;
            }

             //Check whether user upload attachement
            if(!empty($_FILES['ti_pdf']['name'])){
                $config['upload_path'] = 'uploads/TI/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
                $config['file_name'] = $_FILES['ti_pdf']['name'];
                
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('ti_pdf')){
                    $uploadData = $this->upload->data();
                    $ti = $uploadData['file_name'];
                }else{
                    $ti = '';
                }
            }else{
                $ti = $ti_link;
            }

              //Check whether user upload attachement
            if(!empty($_FILES['di_pdf']['name'])){
                $config['upload_path'] = 'uploads/TI/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
                $config['file_name'] = $_FILES['di_pdf']['name'];
                
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('di_pdf')){
                    $uploadData = $this->upload->data();
                    $di = $uploadData['file_name'];
                }else{
                    $di = '';
                }
            }else{
                $di = $d_link;
            }
         
            
            //Prepare array of user data
            $userData = array(
                'pinumber' => $this->input->post('pinumber'),
                'partyname' => $this->input->post('partyname'),
                'partyaddress' => $this->input->post('partyaddress'),
                'pi' => $pi,
                'ti' => $ti,
                'drawing' => $di,
                'amount' => $this->input->post('amount'),
                'tax_invoice' => $this->input->post('tax_invoice'),
                'payment_status' => $this->input->post('payment_status'),
                'pi_date' => $this->input->post('pi_date'),
                'order_status' => $this->input->post('order_status'),
                'order_status_remarks' => $this->input->post('order_status_remarks')

            );
            
            if($order_status)

            $orderUpdate = $this->Login->order_tracking_update($pi_number, $order_status);
            $updateUserData = $this->Login->PR_update($userData, $id);
            
            
            
            //send sms on order update
            $user_id = $this->input->post('partyname');
            $this->load->model('Login');
            $dealerInfo = $this->Login->fetch_user_info($user_id);
            print_r($dealerInfo);
            $mobile = "+91".$dealerInfo->mobno;

            $order_status = $this->input->post('order_status');

                    if($order_status == 1){
                         $od = "Confirmed";
                    }elseif($order_status == 2){
                       $od = "Canceled";
                    }elseif($order_status == 3){
                       $od = "Under Process";
                    }elseif($order_status == 3){
                       $od = "Canceled";
                    }elseif($order_status == 4){
                       $od = "Part Delivered";
                    }elseif($order_status == 5){
                       $od = "Full Delivered";
                    }elseif($order_status == 6){
                       $od = "Ready";
                    }else{
                       $od = "Modified";
                    }

            $order_id = $this->input->post('pinumber');        
            $this->order_sms($mobile, $od, $order_id);


            
            //Storing insertion status message.
            if($updateUserData){


                $this->session->set_flashdata('feedback', 'Record Updated successfully.');
                $this->session->set_flashdata('feedback_class','alert-success');
            }else{
                $this->session->set_flashdata('feedback', 'Some problems occured, please try again.');
                $this->session->set_flashdata('feedback_class','alert-danger');
            }

            return redirect('Consumer/listOrders');
            

        }

    //sms otp
    public function sms_otp(){
    
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => "https://api.msg91.com/api/v5/otp?template_id=60a0bb4a97dd64206b29c934&mobile=8421197788&authkey=337738Ahwn2xDRLkoU5f26bb52P1",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "GET",
          CURLOPT_POSTFIELDS => "{\"OTP\":\"5588\"}",
          CURLOPT_HTTPHEADER => array(
            "content-type: application/json"
          ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
          echo "cURL Error #:" . $err;
        } else {
          echo $response;
        }
    }

    public function add_order(){
        $post = $this->input->post();
        unset($post['submit']);

        //From post request separate the quantity and menuitems
        $quantity = array();
        $menuItems = array();
        foreach ($post as $key => $value){
            if($key == "quantity"){
                foreach ($value as $q => $q1){
                    if($q1 != ""){
                        array_push($menuItems, $q);
                        array_push($quantity, $q1);
                    }
                }
            }
        }
        //combine menuitems and quantity
        $final = array_combine($menuItems, $quantity);

        $final_bill = 0;
        //Iterate array final array and check the price index with menuitems and calculate final bill
        foreach ($final as $m => $q){
               
             foreach ($post as $key => $value){
                if($key == "price"){
                    foreach ($value as $p => $p1){
                        if($m == $p){
                           $bill = $p1 * $q;
                           $final_bill = $final_bill + $bill;
                        }
                    }   
                }
            }
        }

       $this->load->model('business_model');
       $order_details = $this->business_model->fetchMenuItemName($final);

       //insert the order
       $insert_id = $this->business_model->insertOrder($order_details, $final_bill); 
       $this->load->view('business/orderDetails', ['orderDetails' => $order_details, 'final_bill' => $final_bill, 'order_id' => $insert_id ]);
    }

    public function role(){
        $role_id = $this->input->post('role_id');
        $user_id = $this->input->post('user_id');

        $this->load->model('Login');
        $updateUserData = $this->Login->role_update($user_id, $role_id);
            
            //Storing insertion status message.
            if($updateUserData){


                $this->session->set_flashdata('feedback', 'Record Updated successfully.');
                $this->session->set_flashdata('feedback_class','alert-success');
            }else{
                $this->session->set_flashdata('feedback', 'Some problems occured, please try again.');
                $this->session->set_flashdata('feedback_class','alert-danger');
            }

        return redirect('Consumer/role');

    }
    
    public function order_sms($mobile, $status, $order_id){
        
        $curl = curl_init();

        $post = array (
                "flow_id" => "60b4dcb1450b3059786bb488",
                "sender" => "AGITUF",
                "mobiles" => $mobile,
                "var1" => $order_id,
                "var2" => $status

        );



      curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.msg91.com/api/v5/flow/",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($post),
        CURLOPT_HTTPHEADER => array(
          "authkey: 337738Ahwn2xDRLkoU5f26bb52P1",
          "content-type: application/JSON"
        ),
      ));

      $response = curl_exec($curl);
      $err = curl_error($curl);

      curl_close($curl);

      if ($err) {
        echo "cURL Error #:" . $err;
      } else {
        echo $response;
      }
  }
  
  
    
}
