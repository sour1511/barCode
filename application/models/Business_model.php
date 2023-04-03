<?php

class Business_model extends CI_Model{

	public function _contruct(){
		parent::_contruct();
		
	}

	public function insertOrg($data){
		$result= $this->db->insert('tbl_orgnization',$data);
		$id = $this->db->insert_id();
		$q = $this->db->get_where('tbl_orgnization', array('id' => $id));
		return $q->row();
	}

	public function fetchOrgData(){
		$query = $this->db->get('tbl_orgnization');
		return $query->result();
	}

	public function fetchCurrency(){
		$query = $this->db->get('tbl_currency');
		return $query->result();
	}
	
	public function insertCurrencySettings($data){
		$result= $this->db->insert('tbl_currency_settings',$data);
		$id = $this->db->insert_id();
		$q = $this->db->query('SELECT ts.*, tc.currency_type FROM  tbl_currency_settings ts, tbl_currency tc WHERE ts.currency_type_id = tc.id and ts.id = '.$id);
		return $q->row();
	}


	public function fetchCurrencySettingsData(){
		$query = $this->db->query('SELECT ts.*, tc.currency_type FROM  tbl_currency_settings ts, tbl_currency tc WHERE ts.currency_type_id = tc.id');
		return $query->result();
	}


	public function fetch_groups(){
		$query = $this->db->get('tbl_group');
		return $query->result();
	}

	public function fetch_users(){
		$query = $this->db->get('tbl_users');
		return $query->result();
	}

	public function fetch_groupname($gname){
		$query = $this->db->query("select * from tbl_group where gname = '$gname'");
		$a = $query->num_rows();
		if($a > 0){
			return 0;
		}else{
			return 1;
		}
	}

	public function fetch_gname($id){
		$q = $this->db->query("select gname from tbl_group where id = '$id'");
		$a = $q->result();
		return $a[0]->gname;
	}

	public function fetch_users_groups(){
		$query = $this->db->query("SELECT u.*, ug.group_id FROM tbl_users_groups as ug, tbl_users as u WHERE ug.user_id = u.id");
		return $query->result();
	}

	public function activateOrg($org_id, $status){
		$data = [
            'status' => $status,
        ];
        $this->db->where('id', $org_id);
        $this->db->update('tbl_orgnization', $data);
		$q = $this->db->get_where('tbl_orgnization', array('id' => $org_id));
		return $q->row();
	}

	public function insertuser($data){
		$result= $this->db->insert('tbl_users',$data);
		$id = $this->db->insert_id();
		$q = $this->db->query("SELECT u.*, (SELECT gname from tbl_group g WHERE g.id = u.group_id) as gname FROM tbl_users u, tbl_group g where u.id = '$id' LIMIT 0 ,1");
		$r = $q->result();
		return $r[0];	
	}

	
	public function fetch_users_by_group_id($group_id){
		$q =  $this->db->query("select u.device_id FROM tbl_users_groups ug, tbl_users u where ug.user_id = u.id and ug.group_id = '$group_id'");
		return $q->result();
	}

	public function fetch_device_id($user_id){
		$q =  $this->db->query("select device_id from tbl_users where id= '$user_id'");
		return $q->result();
	}

	public function insertEquitySettings($data){
		$this->db->insert('tbl_equity_settings',$data);
		$id = $this->db->insert_id();
		$q = $this->db->query("select * from tbl_equity_settings where id = '$id'");
		return $q->row();
	}



	public function group_create($data){
		$this->db->insert('tbl_group',$data);
    	$insert_id = $this->db->insert_id();
    	return $insert_id;
	}




	// public function fetch_users_with_gname(){
	// 	$result= $this->db->insert('tbl_users',$data);
	// 	$id = $this->db->insert_id();
	// 	$q = $this->db->query("SELECT u.*, (SELECT gname from tbl_group g WHERE g.id = u.group_id) as gname FROM tbl_users u, tbl_group g where u.id = '$id' LIMIT 0 ,1");
	// 	$r = $q->result();
	// 	return $r[0];	
	// }









	public function fetchAllMenuItems(){
		$query = $this->db->get('tbl_menu');
		return $query->result();
	}

	public function fetchAllSupplier(){
		$query = $this->db->get('tbl_supplier');
		return $query->result();
	}


	public function insertProduct($data = array()){
		$insert = $this->db->insert('tbl_product',$data);
        if($insert){
            return $this->db->insert_id();
        }else{
            return false;    
        }
    }


    public function fetchMaterials(){
    	$query = $this->db->get('tbl_product');
		return $query->result();
    }

    public function fetchUsers(){
    	$q =  $this->db->query('select * from tbl_users where role_id != 1');
			return $q->result();		  
    }











    public function fetchAllMenu(){
    	$q =  $this->db->query('select * from tbl_menu');
			return $q->result();
    }


    public function fetchMenuItemName($menuItems){
    	$menu = array();
    	foreach($menuItems as $m => $q){
    		$m_id = $m + 1;
    		$query =  $this->db->query('select * from tbl_menu where m_id ='.$m_id);
    		$res = $query->result();
    		foreach($res as $value){
    			$r['menu_id'] = $value->m_id;
    			$r['menu_item_name'] = $value->item_name;
    			$r['price'] = $value->item_price;
    			$r['img'] = $value->img;
    			$r['quantity'] = $q;

    			array_push($menu, $r);
     		}
    	}

    	return $menu;
    	
    }

    public function insertOrder($order, $bill){
    	$data = array(
    		'order' => json_encode($order),
    		'amount' => $bill
    	);
    	
    	$this->db->insert('tbl_temp_order',$data);
    	$insert_id = $this->db->insert_id();
    	return $insert_id;
    }

   

    public function order_insert($post){

    	$logged_in_user = $this->session->userdata('user_id');
    	$current_date = date("Y-m-d");

    	$user_data = array(
    		'fname' => $post['fname'],
    		'lname' => $post['lname'],
    		'mob_no' => $post['mob_no'],
    		'email_id' => $post['email'],
    		'pin_code' => $post['pin_code'],
    		'address' => $post['address'],
    		'payment_type' => $post['payment_type']
    	);
    	
    	if($this->db->insert('tbl_customer',$user_data)){
    		$customer_id = $this->db->insert_id();
    		
    		$order_data = array(
    			'date_of_order' => $current_date,
    			'customer_id' => $customer_id,
    			'payment_type_id' => $post['payment_type'],
    			'payment_status' => 'Paid',
    			'amount' => $post['bill_amount']
    		);

    		$this->db->insert('tbl_order',$order_data);
    		return true;

    	}else{
    		return false;
    	}
    }

    public function fetchAllOrders(){
    	$query = $this->db->query('SELECT * FROM tbl_order t, tbl_customer c WHERE t.customer_id = c.id');
    		$res = $query->result();
    		return $res;

    }

    public function fetchOrderDetails($id){
    	$query = $this->db->query("SELECT t.order, o.*,c.fname, c.lname, c.mob_no, c.email_id, c.bill_amount FROM tbl_temp_order t, tbl_order o, tbl_customer c where t.id = o.order_id and c.id = o.customer_id and o.order_id = '$id'");
    		return $query->result();
    }






    public function fetchOrders(){
    	$query = $this->db->query('SELECT count(tid) as openticket_count FROM tbl_ticket where user_id = '.$user_id.' and status = 1');
    		$res = $query->result();
    }

	public function getAllBusiness(){
		$query = $this->db->get('tbl_business');
		return $query->result();
	}

	public function getAllDepartment($bid){
		$query = $this->db->get_where('tbl_department', array('bid' => $bid));
		return $query->result();
	}

	public function insert($data = array()){
		$insert = $this->db->insert('tbl_ticket',$data);
        if($insert){
            return $this->db->insert_id();
        }else{
            return false;    
        }
    }

   

    //fetching dashboard card counts
    public function fetchCount($user_id){
    		//fetching the open ticket count
    		$query = $this->db->query('SELECT count(tid) as openticket_count FROM tbl_ticket where user_id = '.$user_id.' and status = 1');
    		$res = $query->result();
			foreach($res as $r){
				$openticket_count = $r->openticket_count;
			}
			//stored in array
			$total_count['openticket_count'] = $openticket_count;

			//fetching the closed ticket count
    		$query = $this->db->query('SELECT count(tid) as closedticket_count FROM tbl_ticket where user_id = '.$user_id.' and status = 2');
    		$res = $query->result();
			foreach($res as $r){
				$closedticket_count = $r->closedticket_count;
			}
			//stored in array
			$total_count['closedticket_count'] = $closedticket_count;

			//fetching the on hold ticket count
    		$query = $this->db->query('SELECT count(tid) as holdticket_count FROM tbl_ticket where user_id = '.$user_id.' and status = 3');
    		$res = $query->result();
			foreach($res as $r){
				$holdticket_count = $r->holdticket_count;
			}
			//stored in array
			$total_count['holdticket_count'] = $holdticket_count;

			return $total_count;

    }

    //search method
    public function search($search_text, $bid){

    	$q = $this->db->query('SELECT tbb.bname, tbd.dname, tbt.attachement, tbt.subject, tbt.body,tbt.status FROM tbl_ticket tbt, tbl_department tbd, tbl_business tbb where tbt.bid = tbb.bid and tbt.did = tbd.did and tbt.bid = '.$bid.' and tbt.subject like("%'.$search_text.'%") OR tbt.body like("%'.$search_text.'%") OR tbt.status like("%'.$search_text.'%") order by tbt.tid desc');

    	return $q->result();
    		  	
    }

    //fetching the all clients 
    public function fetchAllClients(){
    	$q = $this->db->query('SELECT tbcp.fname, tbcp.lname, tbcp.address, tbcp.city, tbcp.phone, tbu.email FROM tbl_consumer_profile tbcp, tbl_users tbu where tbu.user_id = tbcp.user_id');

    	return $q->result();
    }

    //fetching all clients ticket
    public function fetchClientTickets($bid){
    	$query = $this->db->query('SELECT tbb.bname, tbd.dname, tbt.attachement, tbt.subject, tbt.body,tbt.status FROM tbl_ticket tbt, tbl_department tbd, tbl_business tbb where tbt.bid = tbb.bid and tbt.did = tbd.did and tbt.bid = '.$bid.' order by tbt.tid desc');
		
		return $query->result();
    }

}