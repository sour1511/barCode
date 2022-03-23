<?php

class Login extends CI_Model{

	public function _contruct(){
		parent::_contruct();
		
	}

	public function validate_user($email, $password){
		$q = $this->db->where(['email'=>$email, 'password'=>$password])
					  ->get('tbl_system_users');

			if($q->num_rows()){
				return $q->row();
				
			}else{
				return FALSE;
			}	
	}


	public function PR_insert($post){
		return $this->db->insert('tbl_addPR', $post);
	}

	public function fetchDealers(){
		$q = $this->db->select('*')
					  ->from('tbl_users')
					  ->get();
			return $q->result();		  

	}

	public function fetchPR_count(){
		$query = $this->db->query('SELECT * FROM tbl_addPR');
		return $query->num_rows();
	}



	public function register($post){
		//insert operation due to password need to convert in md5 need to create a manually array
		$array['username'] = $post['username'];
		$array['email'] = $post['email'];
		$array['password'] = md5($post['password']);
		$array['user_type'] = $post['user_type'];	

		return $this->db->insert('tbl_users', $array);
	}

	public function fetchPRData($id){
		$q = $this->db->query("SELECT a.*,b.email, b.fname, b.lname,b.id as user_id  FROM tbl_addPR a, tbl_users b WHERE a.partyname = b.id and a.id=".$id);

			return $q->result();
		
	}

	public function fetchOrders(){
		$q = $this->db->query("SELECT a.*,b.email, b.fname, b.lname,b.id as user_id  FROM tbl_addPR a, tbl_users b WHERE a.partyname = b.id");

			return $q->result();
	}

	public function fetchPR_data($id){
		$q =  $this->db->where(['id' =>$id])
					  ->get('tbl_addPR');
			return $q->row();		  

	}

	public function PR_update($post, $id){
		return $this->db
					->where('id', $id)
					->update('tbl_addPR',$post);
	}


	public function order_tracking_update($pi_number, $order_status){
		$array['pi_number'] = $pi_number;
		$array['order_status'] = $order_status;
		$array['is_active'] = 1;

		$post = array(
				'is_active' => '0'
		);

		$this->db->where('pi_number', $pi_number)
				 ->update('tbl_order_tracking',$post);
		
		return $this->db->insert('tbl_order_tracking', $array);

	}

	//Add Profile of consumer
	public function addProfile($post){
		return $this->db->insert('tbl_consumer_profile', $post);
	}

	//Add Business profile
	public function addBusinessProfile($post){
		return $this->db->insert('tbl_business_profile', $post);
	}

	//Update Consumer profile
	public function updateProfile($post, $user_id){
		return $this->db
					->where('user_id', $user_id)
					->update('tbl_consumer_profile',$post);
	}

	//Update Business profile
	public function updateBusinessProfile($post, $user_id){
		return $this->db
					->where('user_id', $user_id)
					->update('tbl_business_profile',$post);
	}

	//fetch profile information based on user_id
	public function fetchProfileInfo($user_id){
		$q = $this->db->select('fname,lname,address,city,state,country,phone')
					  ->from('tbl_consumer_profile')
					  ->where('user_id', $user_id)	
					  ->get();

			return $q->result();
		
	}

	//fetch business profile information based on user_id
	public function fetchBusinessProfileInfo($user_id){
		$q = $this->db->select('fname,lname,address,city,state,country,phone,ein,bid')
					  ->from('tbl_business_profile')
					  ->where('user_id', $user_id)	
					  ->get();

			return $q->result();
		
	}

	//fetch the business id based on userid
	public function fetchBusiness_id($user_id){
		$q = $this->db->select('bid')
					  ->from('tbl_business_profile')
					  ->where('user_id', $user_id)	
					  ->get();

			return $q->row()->bid;
	}

	public function register_user($post){
	
		$array['name'] = $post['fname'].$post['lname'];
		$array['mob_no'] = $post['mob_no'];
		$array['email'] = $post['email'];
		$array['password'] = $post['password'];	
		$array['role_id'] = $post['user_role'];
		$array['pin_code'] = $post['pin_code'];
		$array['address'] = $post['address'];
		$array['is_active'] = 1;
		
		$q = $this->db->where(['mob_no'=>$post['mob_no']])
					  ->get('tbl_users');

		if($q->num_rows()){
			return false;
		}else{
			$this->db->insert('tbl_users', $array);
			return true;
		}
		
	}

	public function fetchRoles(){
		$q = $this->db->select('*')
					  ->from('tbl_role')
					  ->get();
			return $q->result();		  

	}

	public function role_update($user_id, $role_id){
		
		$post = array (
			'user_role' => $role_id
		);

		return $this->db
					->where('id', $user_id)
					->update('tbl_users',$post);
	}


	public function fetch_user_info($id){
		$q = $this->db->where(['id'=>$id])
					  ->get('tbl_users');

			return $q->row();
	}

	public function fetchUsers(){
		$q = $this->db->select('*')
					  ->from('tbl_users')
					  ->where('user_role', 0)	
					  ->get();
			return $q->result();	
	}

}
?>
