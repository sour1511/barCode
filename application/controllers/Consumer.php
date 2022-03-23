<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Consumer extends CI_Controller {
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
	
	public function dashboard(){
		$user_id = $this->session->userdata('user_id');
		$this->load->model('ticket');
		$totalCount_ticket = $this->ticket->fetchCount($user_id);
		$this->load->view('consumer/dashboard', ['ticketCount' => $totalCount_ticket]);
	}

	public function profile(){
		$this->load->view('consumer/profile');
	}

	public function addProfile(){
		//set the delimiters of the errors
		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");
		if ($this->form_validation->run('consumer_profile') == FALSE){  //when form_validation is falied
	        $this->load->view('Consumer/profile');
	        
		}else{
			//form vaildation success
			$post = $this->input->post();

			//removed the submit in post array
			unset($post['submit']);
			//load the login model

			$this->load->model('login');

			if($this->login->addProfile($post)){
				$this->session->set_flashdata('feedback','User Successfully Registered !');
				$this->session->set_flashdata('feedback_class','alert-success');
			}else{
				$this->session->set_flashdata('feedback','User Not Registered, Please try again !');
				$this->session->set_flashdata('feedback_class','alert-danger');
			}
			return $this->load->view('Consumer/profile');
		}
	}

	public function editData( $id = NULL){
		$this->load->model('login');
		$prInfo = $this->login->fetchPRData($id);
		$dealerInfo = $this->login->fetchDealers();
		$this->load->view('consumer/editPR',['prInfo'=>$prInfo, 'userList' => $dealerInfo]);
	}

	public function updateProfile(){
		$user_id = $this->session->userdata('user_id');
		//set the delimiters of the errors
		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");
		if ($this->form_validation->run('consumer_profile') == FALSE){  //when form_validation is falied
	        $this->load->view('Consumer/profile');
	        
		}else{
			//form vaildation success
			$post = $this->input->post();

			//removed the submit in post array
			unset($post['submit']);
			//load the login model

			$this->load->model('login');

			if($this->login->updateProfile($post, $user_id)){
				$this->session->set_flashdata('feedback','User Information Updated Successfully !');
				$this->session->set_flashdata('feedback_class','alert-success');
			}else{
				$this->session->set_flashdata('feedback','User Not Updated, Please try again !');
				$this->session->set_flashdata('feedback_class','alert-danger');
			}
			return $this->load->view('Consumer/profile');
		}
	}

	public function addNewTicket(){
		//fetching dealer information
		$this->load->model('Login');
		$dealerInfo = $this->Login->fetchDealers();
		return $this->load->view('consumer/listAllTicket', ['usersList' => $dealerInfo]);
	}

	public function getAllDepartment(){
		$bid = $this->input->post('bid');
		$this->load->model('ticket');
		$data = $this->ticket->getAllDepartment($bid);

		//declare string for select box
		$depart_select_box = '';
		$depart_select_box .= '<option value="">Select Department</option>';
		if(count($data) > 0){
			foreach ($data as $value) {
				$depart_select_box .= '<option value="'.$value->did.'">'.$value->dname.'</option>';
			}
			echo json_encode($depart_select_box);
		}	
	}

	public function insertNewTicket(){
		//Check whether user upload attachement
            if(!empty($_FILES['attachement']['name'])){
                $config['upload_path'] = 'uploads/images/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['file_name'] = $_FILES['attachement']['name'];
                
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('attachement')){
                    $uploadData = $this->upload->data();
                    $picture = $uploadData['file_name'];
                }else{
                    $picture = '';
                }
            }else{
                $picture = '';
            }
            
            //Prepare array of user data
            $userData = array(
                'subject' => $this->input->post('subject'),
                'did' => $this->input->post('department'),
                'bid' => $this->input->post('bname'),
                'body' => $this->input->post('body'),
                'attachement' => $picture,
                'user_id' => $this->input->post('user_id'),
                'close_date' => ''

            );
            
            //Pass user data to model
            $this->load->model('ticket');
            $insertUserData = $this->ticket->insert($userData);
            
            //Storing insertion status message.
            if($insertUserData){
                $this->session->set_flashdata('feedback', 'Ticket is added successfully.');
                $this->session->set_flashdata('feedback_class','alert-success');
            }else{
                $this->session->set_flashdata('feedback', 'Some problems occured, please try again.');
                $this->session->set_flashdata('feedback_class','alert-danger');
            }
            return redirect('Consumer/listTicket');
        }
        
       public function listOrders(){
       		$this->load->model('Login');
			$allOrders = $this->Login->fetchOrders();
			$this->load->view('consumer/listAllPR',['allOrders'=>$allOrders]);
       } 

       //search method
       public function search(){
       	$user_id = $this->session->userdata('user_id');
       	//set the delimiters of the errors
		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");
		$this->form_validation->set_rules('search','Search','trim|required');
		if (! $this->form_validation->run()){  //when form_validation is falied
	        return redirect('Consumer/listTicket');
	   }else{
	   		$search_text = $this->input->post('search');
	   		$this->load->model('ticket');
	   		$search_result = $this->ticket->search($search_text, $user_id);
	   		$this->load->view('consumer/search',['ticketInfo'=>$search_result]);
       }
	
	}

	public function addNewUser(){
		return $this->load->view('consumer/addNewUser');
	}

	public function role(){
		$this->load->model('Login');
		$users = $this->Login->fetchDealers();
		$roles = $this->Login->fetchRoles();

		$this->load->view('consumer/role',['roles' => $roles, 'users' => $users]);

	}

	public function listUsers(){
		$this->load->model('Login');
		$users = $this->Login->fetchUsers();
		$this->load->view('consumer/listAllUsers',['users' => $users]);
	}
		
}
