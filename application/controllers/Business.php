<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require FCPATH. 'vendor/autoload.php';

class Business extends CI_Controller {
	
	public function _construct(){
		$this->load->helper('url');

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

	
	// Add orgnization
	public function addOrg(){
		$this->load->model('business_model');
		$org_data = $this->business_model->fetchOrgData();
		$this->load->view('business/addOrgnization', ['data'=>$org_data]);
	}


	public function saveOrg()
	{
		$config['upload_path']="./uploads/Org_logo";
        $config['allowed_types']='gif|jpg|png';
        $config['encrypt_name'] = TRUE;
         
        $this->load->library('upload',$config);
        if($this->upload->do_upload("file")){
            $data = array('upload_data' => $this->upload->data());
 
            $image = $data['upload_data']['file_name']; 

            $data = array(
            	'org_name' => $this->input->post('org_name'),
            	'org_email' => $this->input->post('email'),
            	'org_password' => $this->input->post('password'),
            	'website' => $this->input->post('website'),
            	'description' => $this->input->post('aboutus'),
            	'logo' => $image

            );
             
            $this->load->model('business_model'); 
            $result= $this->business_model->insertOrg($data);
            

            $msg = array(
            	'result' => 'success',
            	'msg' => 'Orgnization is succcessfully added',
            	'data' => $result
            );
            echo json_encode($msg);
        }
	}


	public function equity(){
		$this->load->view('business/equity');
	}

	public function currency(){
		$this->load->model('business_model');
		$currencies = $this->business_model->fetchCurrency();
		$currency_setting_data = $this->business_model->fetchCurrencySettingsData();
		$this->load->view('business/currency', ['currencies' => $currencies, 'currencies_settings' => $currency_setting_data]);
	}	


	public function saveCurrency()
	{	
		if (!empty($this->input->post('mvalue'))) {
			$mvalue = $this->input->post('mvalue');
		}else{
			$mvalue = "0";
		}
		
		$data = array(
			'client_code' => 'MGSG0003',
			'exchange' => 'NSE',
			'trade_type' => $this->input->post('trade_type'),
			'currency_type_id' => $this->input->post('currency_type_id'),
			'trade_type' => $this->input->post('trade_type'),
			'cost_per_lot' => $this->input->post('cost_per_lot'),
			'material_order_type' => $this->input->post('material_order'),
			'maximum_per_lot' => $this->input->post('max_per_lot'),
			'dynamic_value' => $mvalue,
			'symbol_token' => $this->input->post('symbol_token'),
			'product_type' => $this->input->post('product_type'),
			'order_duration' => $this->input->post('order_duration'),
			'price' => $this->input->post('price'),
			'trigger_price' => $this->input->post('tprice'),
			'disclosed_quantity' => $this->input->post('disclosed_quantity'),
			'amount_order' => $this->input->post('amount_order'),
				
		);
			
		$this->load->model('business_model'); 
		$result= $this->business_model->insertCurrencySettings($data);
		

		$msg = array(
			'result' => 'success',
			'msg' => 'Currency setting is succcessfully added',
			'data' => $result
		);
		echo json_encode($msg);
    }


	public function saveCurrencySettings(){
		if(!empty($_FILES["file"]["name"]))
		{
			// Allowed mime types
			$fileMimes = array(
				'text/x-comma-separated-values',
				'text/comma-separated-values',
				'application/octet-stream',
				'application/vnd.ms-excel',
				'application/x-csv',
				'text/x-csv',
				'text/csv',
				'application/csv',
				'application/excel',
				'application/vnd.msexcel',
				'text/plain'
			);

			// Validate whether selected file is a CSV file
			if (!empty($_FILES['file']['name']) && in_array($_FILES['file']['type'], $fileMimes))
			{
					// Open uploaded CSV file with read-only mode
					$csvFile = fopen($_FILES['file']['tmp_name'], 'r');

					// Skip the first line
					fgetcsv($csvFile);

					// Parse data from CSV file line by line
					while (($getData = fgetcsv($csvFile, 10000, ",")) !== FALSE)
					{
					
						$row_data = array(
							'ExchangeCode'  => $getData[0],
							'BuyOrSell'  => $getData[1],
							'Product' => $getData[2],
							'ScriptName'  => $getData[3],
							'Qty'  => $getData[4],
							'Lot' => $getData[5],
							'OrderType'  => $getData[6],
							'Price'  => $getData[7],
							'ClientCode' => $getData[8],
							'DiscQty'  => $getData[9],
							'TriggerPrice' => $getData[10]
						);

						$this->load->model('business_model');
						$this->business_model->insertEquitySettings($row_data);
					
					}

					

					// Close opened CSV file
					fclose($csvFile);

					echo "Success";
				
			}
			else
			{
				echo "Error1";
			}
		}else{
		echo "Error2";  
		}
	}



	public function saveCurrencySettings1(){
		if(!empty($_FILES['file']['name']))
		{
			$file_data = fopen($_FILES['file']['tmp_name'], 'r');

			print_r($file_data);
			die();
			$column = fgetcsv($file_data);
			
			while($row = fgetcsv($file_data))
			{
				$row_data[] = array(
					'ExchangeCode'  => $row[0],
					'BuyOrSell'  => $row[1],
					'Product' => $row[2],
					'ScriptName'  => $row[3],
					'Qty'  => $row[4],
					'Lot' => $row[5],
					'OrderType'  => $row[6],
					'Price'  => $row[7],
					'ClientCode' => $row[8],
					'DiscQty'  => $row[9],
					'TriggerPrice' => $row[10]
				);
			}

			$output = array(
				'column'  => $column,
				'row_data'  => $row_data
			);
			
			$this->load->model('business_model');
			$this->business_model->insertEquitySettings($row_data);

			echo json_encode($output);
		}
	}

	public function createGroup(){
		$this->load->model('business_model');
		$groups = $this->business_model->fetch_groups();
		$this->load->view('business/createGroup', ['groups' => $groups]);
	}

	
	public function userManagement(){
		$this->load->model('business_model');
		$users = $this->business_model->fetch_users();
		$groups = $this->business_model->fetch_groups();
		$this->load->view('business/usersManagement', ['users' => $users, 'groups' => $groups]);
	}

	public function saveGroup(){
		$this->load->model('business_model'); 
		
		$gname = $this->input->post('gname');

		$a = $this->business_model->fetch_groupname($gname);

		if($a == 0){
			$msg = array(
				'result' => 'success',
				'msg' => 'Group is already created.'
			);
		}else{
			$gdata = array(
				'gname' => $this->input->post('gname')
			);
			$data = $this->business_model->group_create($gdata);
			$msg = array(
				'result' => 'success',
				'msg' => 'Group is succcessfully created.',
				'data' => $data
			);
		}
		echo json_encode($msg);
	}

	public function notification(){
		$this->load->model('business_model');
		$users = $this->business_model->fetch_users();
		$groups = $this->business_model->fetch_groups();
		$this->load->view('business/notification', ['users' => $users, 'groups' => $groups ]);
	}
	
	public function statusUpdateOrg(){
		$org_id = $this->input->post('org_id');
		$status = $this->input->post('status');
		$this->load->model('business_model'); 
		$data = $this->business_model->activateOrg($org_id,$status);

		if($status == 1){
			$msg = "Orgnizataion successfully activated";
		}else{
			$msg = "Orgnizataion successfully de-activated";
		}

		$msg = array(
			'result' => 'success',
			'msg' => $msg,
			'data' => $data
		);
		echo json_encode($msg);

	}


	public function addUser(){
		$data = array(
			'fname' => $this->input->post('fname'),
			'lname' => $this->input->post('lname'),
			'email' => $this->input->post('email'),
			'password' => $this->input->post('password'),
			'mobno' => $this->input->post('mobno'),
			'group_id' => $this->input->post('group_id'),
		);

		
			
		$this->load->model('business_model'); 
		$result= $this->business_model->insertuser($data);
		

		$msg = array(
			'result' => 'success',
			'msg' => 'User succcessfully added',
			'data' => $result
		);
		echo json_encode($msg);
	}

    //sending push notification to groups and their users
	public function sendPushNotification(){
		$ids = $this->input->post('user_ids');
		$setting_id = $this->input->post('setting_id');
		$arr = explode(",", $ids);
		$this->load->model('business_model'); 
	
		for($i = 0; $i< sizeof($arr); $i++){
			$group_id = $arr[$i];
			$alldevices_id = $this->business_model->fetch_users_by_group_id($group_id);

			foreach ($alldevices_id as $value){
				$this->pushNotification($value->device_id, $setting_id);
			}
		}
	
		$msg = array(
			'result' => 'success',
			'msg' => 'Push notification is succcessfully sent.'
		);
		echo json_encode($msg);
	}

	//sending push notification to users
	public function sendPushNotification_users(){
		$ids = $this->input->post('user_ids');
		$setting_id = $this->input->post('setting_id');
		$arr = explode(",", $ids);
		$this->load->model('business_model'); 
	
		for($i = 0; $i< sizeof($arr); $i++){
			$user_id = $arr[$i];
			$device_ids = $this->business_model->fetch_device_id($user_id);

			foreach($device_ids as $value){
				$this->pushNotification($value->device_id, $setting_id);
			}
			
		}
	
		$msg = array(
			'result' => 'success',
			'msg' => 'Push notification is succcessfully sent.'
		);
		echo json_encode($msg);
	}



	public function pushNotification($device_id, $setting_id){
		 // FCM API Url
		 $url = 'https://fcm.googleapis.com/fcm/send';

		 // Put your Server Key here
		 $apiKey = "AAAA0x6O-2Q:APA91bEIPbcLGuBKDzVbohc0DeCFgradSYmvMWAQsoBsYQ7xDA2T9ySCAaMwGsYDKMSVafkasdQdT12xki1c6wCrqZGeKSdvJa-qPsM0UQlhIwJ_rwJ2Jc4o8rIZg5H9KRcYinApUFU4";
	   
		 // Compile headers in one variable
		 $headers = array (
		   'Authorization:key=' . $apiKey,
		   'Content-Type:application/json'
		 );
	   
		 // Add notification content to a variable for easy reference
		 $notifData = [
		   'title' => "Trade Currency Setting",
		   'body' => $setting_id,
		 ];
	   
		 $dataPayload = ['to'=> 'Sourabh', 
		 'points'=>80, 
		 'other_data' => 'Here you get the ID of currency settings'
		 ];
	   
		 // Create the api body
		 $apiBody = [
		   'notification' => $notifData,
		   'data' => $dataPayload, //Optional
		   'time_to_live' => 600, // optional - In Seconds
		   'to' => $device_id
		 ];
	   
		 // Initialize curl with the prepared headers and body
		 $ch = curl_init();
		 curl_setopt ($ch, CURLOPT_URL, $url);
		 curl_setopt ($ch, CURLOPT_POST, true);
		 curl_setopt ($ch, CURLOPT_HTTPHEADER, $headers);
		 curl_setopt ($ch, CURLOPT_RETURNTRANSFER, true);
		 curl_setopt ($ch, CURLOPT_POSTFIELDS, json_encode($apiBody));
	   
		 // Execute call and save result
		 $result = curl_exec($ch);
		 // Close curl after call
		 curl_close($ch);
		 //print_r($result);
	   
		 return $result;
	}
	
    
	
	





























	public function addMaterial(){
		$this->load->model('business_model');
		$suppliers = $this->business_model->fetchAllSupplier();
		$this->load->view('business/addPurchase', ['suppliers'=>$suppliers]);
	}


	//insert into new purchase
	public function insertNewPurchase(){
        //Prepare array of user data
        $userData = array(
            'product_name' => $this->input->post('product_name'),
            'product_unit' => $this->input->post('product_unit'),
            'product_quantity' => $this->input->post('product_qty'),
            'product_price' => $this->input->post('product_price'),
            'supplier_id' => $this->input->post('supplier_id'),
			'product_description' => $this->input->post('product_description'),
			'other_details' => $this->input->post('other_description')
        );
        
        //Pass user data to model
        $this->load->model('business_model');
        $insertUserData = $this->business_model->insertProduct($userData);
        
        //Storing insertion status message.
        if($insertUserData){
            $this->session->set_flashdata('feedback', 'Product is added successfully.');
            $this->session->set_flashdata('feedback_class','alert-success');
        }else{
            $this->session->set_flashdata('feedback', 'Some problems occured, please try again.');
            $this->session->set_flashdata('feedback_class','alert-danger');
        }
        return redirect('Business/addMaterial');
    }

    public function listMaterial(){
    	$this->load->model('business_model');
		$allMaterials = $this->business_model->fetchMaterials();
		$this->load->view('business/listOfMaterials',['allMaterials'=>$allMaterials]);
    }
    
  //   public function listOfOrders(){
  //   	$this->load->model('business_model');
		// $allOrderslist = $this->business_model->fetchAllOrders();
		// $this->load->view('business/listOfOrders',['listOfOrders'=>$allOrderslist]);
  //   }

    public function listOfUsers(){
    	$this->load->model('business_model');
		$allUsers = $this->business_model->fetchUsers();
		$this->load->view('business/listOfUsers',['allUsers'=>$allUsers]);
    }

    public function addNewUser(){
		return $this->load->view('business/addNewUser');
	}

	public function addNewOrder(){
		$this->load->model('business_model');
		$menuItems = $this->business_model->fetchAllMenu();
		$this->load->view('business/addOrder', ['menuItems'=>$menuItems]);
	}


	public function listOfOrders(){
    	$this->load->model('business_model');
		$allOrders = $this->business_model->fetchAllOrders();
		$this->load->view('business/listOfOrders',['listOfOrders'=>$allOrders]);
    }

    public function Details($id){
       	$this->load->model('business_model');
		$details = $this->business_model->fetchOrderDetails($id);
		$this->load->view('business/perOrderDetails',['details'=>$details]);
    }

    public function Receipt($id){
       	$this->load->model('business_model');
		$details['details'] = $this->business_model->fetchOrderDetails($id);	
		$html = $this->load->view('business/receipt',$details, true);

		 $mpdf = new \Mpdf\Mpdf([
       		'format' => 'A4',
       		'margin_top' => 0,
       		'margin_left' =>0,
       		'margin_right' =>0,
       		'margin_bottom' => 0

       ]);
       $mpdf->WriteHTML($html);
       $mpdf->Output();
    }













	public function profile(){
		$this->load->model('ticket');
		$data = $this->ticket->getAllBusiness();
		return $this->load->view('business/profile',['bname'=>$data]);
	}
	
	public function dashboard(){
		// $user_id = $this->session->userdata('user_id');
		// $this->load->model('business_ticket');
		// $totalCount_ticket = $this->business_ticket->fetchCount($user_id);
		$this->load->view('business/dashboard');
	}

	//Business profile 
	public function addBusinessProfile(){
		//set the delimiters of the errors
		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");
		if ($this->form_validation->run('business_profile') == FALSE){  //when form_validation is falied
	        $this->load->view('Business/profile');
	        
		}else{
			//form vaildation success
			$post = $this->input->post();

			//removed the submit in post array
			unset($post['submit']);
			//load the login model

			$this->load->model('login');

			if($this->login->addBusinessProfile($post)){
				$this->session->set_flashdata('feedback','User Successfully Registered !');
				$this->session->set_flashdata('feedback_class','alert-success');
			}else{
				$this->session->set_flashdata('feedback','User Not Registered, Please try again !');
				$this->session->set_flashdata('feedback_class','alert-danger');
			}
			return $this->load->view('Business/profile');
		}
	}

	public function editBusinessProfile(){
		$user_id = $this->session->userdata('user_id');
		$this->load->model('login');
		$userInfo = $this->login->fetchBusinessProfileInfo($user_id);
		$this->load->view('Business/editBusinessProfile',['userInfo'=>$userInfo]);
	}

	

	public function updateBusinessProfile(){
		$user_id = $this->session->userdata('user_id');
		//set the delimiters of the errors
		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");
		if ($this->form_validation->run('business_profile') == FALSE){  //when form_validation is falied
	        $this->load->view('Business/profile');
	        
		}else{
			//form vaildation success
			$post = $this->input->post();

			//removed the submit in post array
			unset($post['submit']);
			//load the login model

			$this->load->model('login');

			if($this->login->updateBusinessProfile($post, $user_id)){
				$this->session->set_flashdata('feedback','User Information is Updated Successfully !');
				$this->session->set_flashdata('feedback_class','alert-success');
			}else{
				$this->session->set_flashdata('feedback','User Information not Updated, Please try again !');
				$this->session->set_flashdata('feedback_class','alert-danger');
			}
			return $this->load->view('Business/profile');
		}
	}

	//List of clients
	public function listOfClients(){
		$this->load->model('business_ticket');
		$clients = $this->business_ticket->fetchAllClients();
		$this->load->view('business/listOfClients', ['allClients'=>$clients]);
	}

	//List of client tickets
	public function viewClientTickets(){
		$user_id = $this->session->userdata('user_id');
		$this->load->model('login');
		$bid = $this->login->fetchBusiness_id($user_id);
		//based on business id fetch the clients ticket
		$this->load->model('business_ticket');
		$client_ticket = $this->business_ticket->fetchClientTickets($bid);
		$this->load->view('business/listOfClientTicket',['ticketInfo'=>$client_ticket]);
	}

	
	


	//search method
       public function search(){
       	//set the delimiters of the errors
		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");
		$this->form_validation->set_rules('search','Search','trim|required');
		if (! $this->form_validation->run()){  //when form_validation is falied
	        return redirect('Business/viewClientTickets');
	   }else{
	   		//based on user_id find business id
	   		$user_id = $this->session->userdata('user_id');
			$this->load->model('login');
			$bid = $this->login->fetchBusiness_id($user_id);
	   		$search_text = $this->input->post('search');
	   		$this->load->model('business_ticket');
	   		$search_result = $this->business_ticket->search($search_text, $bid);
	   		$this->load->view('business/search',['ticketInfo'=>$search_result]);
       }
	
	}

}
