<?php

class Ticket extends CI_Model{

	public function _contruct(){
		parent::_contruct();
		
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

    public function fetchTicketInfo($user_id){

    	$query = $this->db->query('SELECT tbb.bname, tbd.dname, tbt.attachement, tbt.subject, tbt.body,tbt.status FROM tbl_ticket tbt, tbl_department tbd, tbl_business tbb where tbt.bid = tbb.bid and tbt.did = tbd.did and tbt.user_id = '.$user_id. ' order by tbt.tid desc');
		
		return $query->result();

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
    public function search($search_text, $user_id){

    	$q = $this->db->query('SELECT tbb.bname, tbd.dname, tbt.attachement, tbt.subject, tbt.body,tbt.status FROM tbl_ticket tbt, tbl_department tbd, tbl_business tbb where tbt.bid = tbb.bid and tbt.did = tbd.did and tbt.user_id = '.$user_id.' and tbt.subject like("%'.$search_text.'%") OR tbt.body like("%'.$search_text.'%") OR tbt.status like("%'.$search_text.'%") order by tbt.tid desc');

    	return $q->result();
    		  	
    }
}