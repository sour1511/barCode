<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class WebModel extends CI_Model {

    public function __construct() { 
        parent::__construct();
        
        
    }

    //generate auth token
    public function generateToken($data){
        $device_id = $data['device_id'];
        $this->db->where(['device_id' =>$device_id]);
        $data = $this->db->get('tbl_authentication')->row();

        //generate token
        $token = bin2hex(openssl_random_pseudo_bytes(25));

        if($data){
            $update  = array(
                "auth_token" => $token
            );

            $this->db->where('device_id',$device_id);
            $this->db->update('tbl_authentication', $update);
            $result =  array('status'=>'success','message'=> "Auth token successfully updated", "auth_token" => $token);

          }else{
            
            $insert_data  = array(
                "device_id" => $device_id,
                "auth_token" => $token
            );

            $id = $this->db->insert('tbl_authentication', $insert_data);
            
            $result =  array('status'=>'success','message'=> "Auth token generated successfully", "auth_token => $token");
        }   

        return $result;
    }


    //Authentication check with token
    function auth_token_validation($auth_token){
        $this->db->where(['auth_token' =>$auth_token]);
        $token = $this->db->get('tbl_authentication')->row();
        if($token){
            return 0;
        }else{
            return 1;
        }
    }

    //update device id
    public function update_device($data){
        header("Content-type:application/json");
		$jsdata=json_decode(file_get_contents('php://input'),true);

		//auth check
		$headers = apache_request_headers();
		$auth_token = $headers['auth_token'];

        $this->auth_token_validation($auth_token);
		if($this->auth_token_validation($auth_token) == 1){
			$result =  array('status'=>'failed','message'=> "Authentication failed !");
		}else{
            $device_id = $data['device_id'];
            $client_code = $data['client_code'];
            $update  = array(
                "device_id" => $device_id
            );

            $this->db->where('client_code',$client_code);
            $this->db->update('tbl_users', $update);

            $this->db->where(['client_code' =>$client_code]);
            $data = $this->db->get('tbl_users')->row();

            $result =  array('status'=>'success','message'=> "Device ID successfully updated", 'result' => $data);
        }

        return $result;
    }


    public function fetch_currency_setting($data){
        header("Content-type:application/json");
		
		//auth check
		$headers = apache_request_headers();
		$auth_token = $headers['auth_token'];

        $this->auth_token_validation($auth_token);
		if($this->auth_token_validation($auth_token) == 1){
			$result =  array('status'=>'failed','message'=> "Authentication failed !");
		}else{
    
            $id = $data['call_id'];
            $q = $this->db->query("SELECT s.*, c.currency_type FROM tbl_currency_settings as s, tbl_currency c where s.currency_type_id = c.id and s.id = '$id'");    
            $res = $q->result();
            $result =  array('status'=>'success','message'=> "Call Details", "data" => $res);
        }

        return $result;
    }

    public function updateCallResponse($data){
        header("Content-type:application/json");
		
		//auth check
		$headers = apache_request_headers();
		$auth_token = $headers['auth_token'];

        $this->auth_token_validation($auth_token);
		if($this->auth_token_validation($auth_token) == 1){
			$result =  array('status'=>'failed','message'=> "Authentication failed !");
		}else{

            $data = array(
                "device_id" =>$data['device_id'],
                "call_id" => $data['call_id'],
                "json_response" => $data['json_response'],
                "type" => $data['type'],
                "status" => $data['status_type']
            );
            
            $this->db->insert('tbl_response', $data);

            $result =  array('status'=>'success','message'=> "Response successfully saved");

        }

        return $result;
    }

   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
    //login model
    public function loginuser($data){
      
      $email = $data['email'];
      $password = $data['password'];  

      if (strpos($email, '@') !== false) {
        
        $this->db->where(['email' =>$email, 'password' => $password]);
        $user = $this->db->get('tbl_users')->row();

      }else{

         $data = $this->db->query("SELECT a.id, a.fname, a.lname, a.mobno, a.email, a.password, a.image, a.cdate, b.is_verified as verified FROM tbl_users a, tbl_sms_otp b where a.mobno = b.mobno and a.mobno = ".$email);
        $user = $data->row();  
      }


      if($user){

        if($user->verified == 1){
              $user_id = $user->id;

            $a['id'] = $user->id;
            $a['fname'] = $user->fname;
            $a['lname'] = $user->lname;
            $a['email'] = $user->email;
            $a['password'] = $user->password;
            $a['image'] = $user->image;
            $a['mobno'] = $user->mobno;
            $a['verified'] = $user->verified;
            

            //fetching profile info
            $this->db->where('user_id',$user_id);
            $profile = $this->db->get('tbl_profile')->row();

            if($profile){
                $a['pincode'] = $profile->pincode;
                $a['building_no'] = $profile->building_no;
                $a['road_name'] = $profile->road_name;
                $a['landmark'] = $profile->landmark;
                $a['state'] = $profile->state;
                $a['city'] = $profile->city;
            }    
            
            
            $result =  array('status'=>'success','message'=> "SignIn Successfully",'user'=>$a);
        }else{
            $result =  array('status'=>'success','message'=> "User is not verified","verified" => 0);
        }
          
        
        }else{
            $result =  array('status'=>'failure','message'=> "Invalid credentails");
        }

        return $result;
        
    }


    //Registration 
    public function userRegistration($data){
        $query = null; //emptying in case 
        
        $query = $this->db->get_where('tbl_users', array(//making selection
            'user_id' => $data['user_id']
        ));

        $count = $query->num_rows(); //counting result from query

        if ($count === 0) {

            $userData = array(
                'user_id' => $data['user_id'],
                'fname' => $data['fname'],
                'lname' => $data['lname'],
                'email' => $data['email'],
                'password' => $data['password'],
                'mobno' => $data['mobno']
            );

            $this->db->insert('tbl_users', $userData);

            $data = array(
                'user_id' => $data['user_id'],
                'auth_token' => $data['token']
           );
            $this->db->insert('tbl_login_session', $data);
            return true;
        }else{
            return false;
        }
    }

    public function otp_sent($data){
        $email_id = $data['email'];
        $fourRandomDigit = mt_rand(1000,9999);  
        $subject="AGITUFF OTP";
        $to= $data['email'];
        $msg="AGITUFF OTP(One time password) is  ".$fourRandomDigit.". Please use this for authentication purpose.";
        $send = $this->appEmail($to,$subject,$msg);

        $otp_data = array(
            'otp' => $fourRandomDigit,
            'email_id' => $email_id
        );

        $this->db->insert('tbl_otp', $otp_data);
        return true;
    }
    

    public function otp_verify($data){
        $otp = $data['otp'];
        $email_id = $data['email_id'];
       
        //fetching OTP data
        $this->db->where('email_id',$email_id);
        $user = $this->db->get('tbl_otp')->row();

        if($user){

            $user_verified = array(
                'verified' => 1,
                'email' => $email_id
            );
            $this->db->where('email',$email_id);
            $this->db->update('tbl_users', $user_verified);
            return true;
        }else{
            return false;
        }
    }

    //mobile sms
    public function otp_insert($otp, $mobno){
        $data = array(
            "otp" => $otp,
            "mobno" => $mobno
        );

        $this->db->insert('tbl_sms_otp', $data);
        return true;
    }

    public function fetch_otp_mobno($otp, $mobno){
        $this->db->where(['mobno' =>$mobno, 'otp' => $otp]);
        $data = $this->db->get('tbl_sms_otp')->row();

        if($data->is_verified == 0){

            $update  = array(
                "is_verified" => 1
            );

            $this->db->where('mobno',$mobno);
            $this->db->update('tbl_sms_otp', $update);

            $result =  array('status'=>'success','message'=> "OTP Verified successfully");

          }else{
            $result =  array('status'=>'failure','message'=> "OTP is already Verified");
        }   

        return $result;
    }

  
     //Category list
    public function categorylist(){
        $query = $this->db->get('tbl_categories');       
        $r = $query->result();

        $res = array();
        foreach($r as $v){
            $c['cat_id'] = $v->cat_id;
            $c['cname'] = $v->cname;
            $c['images'] = base_url().$v->image;
            array_push($res,$c);
        }
        return $res;
    }
    
  
 //Product list 
    public function listOfProducts($data){
        $user_id = $data['user_id'];
        $outer = array();
        $query = $this->db->get('tbl_products');       
        $a = $query->result();

        //favourite product id
        $fav = array();
        $this->db->select('product_id');
        $q = $this->db->get_where('tbl_favourite', array(     
                'user_id' => $user_id
             ));
        $r = $q->result();

        for($i = 0; $i < sizeof($r); $i++){
            array_push($fav,$r[$i]->product_id);
        }

      
        for($i = 0; $i < sizeof($a); $i++){
            $pid = $a[$i]->pid;

            $inner['pid'] = $a[$i]->pid;
            $inner['pcat_id'] = $a[$i]->pcat_id;
            $inner['pname'] = $a[$i]->pname;
            $inner['pimg'] = "https://agionline.in/".$a[$i]->pimg;
            $inner['pdescription'] = $a[$i]->pdescription;
            $inner['price'] = $a[$i]->price;
            $inner['top'] = $a[$i]->top;
            $query = $this->db->get_where('tbl_product_properties', array(     
                'product_id' => $pid
             ));

            $inner['properties'] = $query->result();

            array_push($outer, $inner);
        }

         if($outer>0){
            $result =  array('status'=>'success','message'=> "Product List",'allProducts'=>$outer, 'favourite' =>$fav);
        } else {
            $result =  array('status'=>'failure','message'=> "Error");
        }   

          return $result;

    }
    
 public function listOfProductsByCategory($data){
        $b = $data['category'];
        $user_id = $data['user_id'];
        $this->db->from('tbl_products');
        $x = $this->db->where_in('pcat_id', $b)->get();    
        $a = $x->result();

        //favourite product id
        $fav = array();
        $this->db->select('product_id');
        $q = $this->db->get_where('tbl_favourite', array(     
                'user_id' => $user_id
             ));
        $r = $q->result();

        for($i = 0; $i < sizeof($r); $i++){
            array_push($fav,$r[$i]->product_id);
        }
       
            $outer = array();

            for($i = 0; $i < sizeof($a); $i++){
                $pid = $a[$i]->pid;

                $inner['pid'] = $a[$i]->pid;
                $inner['pname'] = $a[$i]->pname;
                $inner['pcat_id'] = $a[$i]->pcat_id;
                $inner['pimg'] = "https://agionline.in/".$a[$i]->pimg;
                $inner['pdescription'] = $a[$i]->pdescription;
                $inner['price'] = $a[$i]->price;
                $inner['top'] = $a[$i]->top;
                $query = $this->db->get_where('tbl_product_properties', array(     
                    'product_id' => $pid
                 ));

                $inner['properties'] = $query->result();

                array_push($outer, $inner);
              
            }

          if($outer>0){
            $outer =  array('status'=>'success','message'=> "Product List",'allProducts'=>$outer,'favourite'=>
            $fav);
        } else {
            $result =  array('status'=>'failure','message'=> "Error");
        }
                

        return $outer;
    }
    
    //mark as favourite
    public function mark_favourite($data){
        $query = null; //emptying in case 
        $user_id   = $data['user_id']; //getting from post value
        $product_id = $data['product_id'];
        
        $query = $this->db->get_where('tbl_favourite', array(//making selection
            'product_id' => $product_id,
            'user_id' => $user_id
        ));

        $count = $query->num_rows(); //counting result from query

        if ($count === 0) {
            $data = array(
                'product_id' => $product_id,
                'user_id' => $user_id
            );

            $this->db->insert('tbl_favourite', $data);
            return array('status'=>'success','message'=> "Product marked as a favourite successfully");
        }else{
            return array('status'=>'success','message'=> "Product already in your favourite list");
        }
    }

    //remove from favourite
     public function remove_favourite($data){
        $query = null; //emptying in case 
        $user_id   = $data['user_id']; //getting from post value
        $product_id = $data['product_id'];
        
        $this->db->where('user_id',$data['user_id']);
        $this->db->where('product_id',$data['product_id']);
        $result = $this->db->delete('tbl_favourite');

        if($result){
            return array('status'=>'success','message'=> "Product removed from favourite list successfully");
        }else{
            return array('status'=>'success','message'=> "Something went wrong");
        }
    }

    //Add to cart
    public function add_to_cart($data){
        $query = null; //emptying in case 
        $user_id   = $data['user_id']; //getting from post value
        $product_id = $data['product_id'];
        $product_count = $data['product_count'];
        $price = $data['price'];
        
        $db_data = array(
                'user_id' => $data['user_id'],
                'product_id' => $data['product_id'],
                'product_count' => $data['product_count'],
                'price' => $data['price'] 
            );
        
        
        $query = $this->db->get_where('tbl_add_to_cart', array(
            'user_id' => $user_id,
            'product_id' => $product_id,
            'product_count' => $product_count,
            'price' => $price
        ));

        $count = $query->num_rows(); //counting result from query

        if ($count === 0) {
            $data = array(
                'user_id' => $user_id,
                'product_id' => $product_id
            );

            $this->db->insert('tbl_add_to_cart', $db_data);
            return array('status'=>'success','message'=> "Product is added to cart successfully");
        }else{
            return array('status'=>'success','message'=> "Product already in your cart");
        } 
    }
   
    //Remove to cart
    public function remove_to_cart($data){
        $query = null; //emptying in case 
        $user_id   = $data['user_id']; //getting from post value
        $product_id = $data['product_id'];
        
        $this->db->where('user_id',$data['user_id']);
        $this->db->where('product_id',$data['product_id']);
        $result = $this->db->delete('tbl_add_to_cart');

        if($result){
            return array('status'=>'success','message'=> "Product removed from the cart successfully");
        }else{
            return array('status'=>'success','message'=> "Something went wrong");
        }
    }
    

    //Cart details
    public function cart_details($data){
        $user_id = $data['user_id'];
        $data = $this->db->query("SELECT * FROM  tbl_add_to_cart as c, tbl_products as p WHERE c.product_id = p.pid and c.user_id = '$user_id'");
        $result = $data->result();

         if($result){
            return array('status'=>'success','message'=> "All Products in cart", 'CartProduct'=>$result);
        }else{
            return array('status'=>'success','message'=> "Something went wrong",'CartProduct' => $result);
        }
    }    

    //Portfolio Details
    public function portfolioDetails(){
        $data = $this->db->query("SELECT * FROM  tbl_portfolio");
        $result = $data->result();
        $res = array();
        foreach($result as $v){
            $r['id'] = $v->id;
            $r['name'] = $v->name;
            $r['image_url'] = base_url().$v->image;
            array_push($res, $r);
        }

        return $res;
    }
    
    //MyOrders 
    public function myorders_list($data){
        $user_id = $data['user_id'];
        $data = $this->db->query("SELECT a.id,a.price, a.product_count, a.user_id,a.payment_status, a.product_id,a.payment_status, b.pcat_id,b.pname, b.pdescription,b.pimg  FROM tbl_order as a, tbl_products as b where b.pid = a.product_id and a.user_id = '$user_id'");

        $result = $data->result();
        $outer = array();
        foreach ($result as $value) {
            $r['order_id'] = $value->id;
            $r['order_amount'] = $value->price;
            $r['user_id'] = $value->user_id;
            $r['product_id'] = $value->product_id;
            $r['category_id'] = $value->pcat_id;
            $r['product_name'] = $value->pname;
            $r['product_count'] = $value->product_count;
            $r['product_description'] = $value->pdescription;
            $r['producat_image'] = base_url().$value->pimg;
            $r['payment_status'] = $value->payment_status;

           array_push($outer, $r); 
        }

        return $outer;

    }    
    
    
     public function update_user($data){

        $id = $data['id'];
        $fname = $data['fname'];
        $lname = $data['lname'];
        $email = $data['email'];
        $password = $data['password'];
        
        $mobno = $data['mobno'];
        $pincode = $data['pincode'];
        $building_no = $data['building_no'];

        $road_name = $data['road_name'];
        $landmark = $data['landmark'];
        $state = $data['state'];
        $city = $data['city'];
        

        $user = array(
            'fname' => $fname,
            'lname' => $lname,
            'email' => $email,
            'password' => $password,
            'mobno' => $mobno
        );

        $profile = array(
            'user_id' => $id,
            'pincode' => $pincode,
            'building_no' => $building_no,
            'road_name' => $road_name,
            'landmark' => $landmark,
            'state' => $state,
            'city' => $city
        );

         $this->db->where('id',$id);
         $this->db->update('tbl_users',$user);

         $q = $this->db->query('select * from tbl_profile where user_id = '.$id);
         $res = $q->row();

         if($res){
            $this->db->where('user_id',$id);
            $this->db->update('tbl_profile',$profile);
         }else{
             $this->db->insert('tbl_profile', $profile);
         }   

         //fetch profile information
        $this->db->where('id',$id);
        $user = $this->db->get('tbl_users')->row();

        $user_id = $user->id;

        $a['id'] = $user->id;
        $a['fname'] = $user->fname;
        $a['lname'] = $user->lname;
        $a['email'] = $user->email;
        $a['password'] = $user->password;
        $a['image'] = $user->image;
        $a['mobno'] = $user->mobno;

        //fetching profile info
        $this->db->where('user_id',$user_id);
        $profile = $this->db->get('tbl_profile')->row();

        if($profile){
            $a['pincode'] = $profile->pincode;
            $a['building_no'] = $profile->building_no;
            $a['road_name    '] = $profile->road_name;
            $a['landmark'] = $profile->landmark;
            $a['state'] = $profile->state;
            $a['city'] = $profile->city;
        }    
        
        return $a;
        

    }
    
    public function pinfo($db_data){
        return $this->db->insert('tbl_payment_info', $db_data);
    }
    

    public function pstatus_store($db_data){

        $user_id = $db_data['user_id'];
        $transaction_id = $db_data['transaction_id'];
        $json = json_encode($db_data['payment_details_json']);

        $d = array(
            'user_id' => $user_id,
            'transaction_id' => $transaction_id,
            'payment_details_json' => $json
        );


        $res = $this->db->insert('tbl_payment_status_info', $d);

        $profile = array(
              'payment_status' => 1  
        );

        if($res){
            $this->db->where('user_id',$user_id);
            $this->db->update('tbl_order',$profile);
        }
        
        return true;
    }
    
    public function order_placed($data){
        $user_id = $data['user_id'];
        $query_data = $this->db->query("SELECT * FROM  tbl_add_to_cart where user_id = '$user_id'");
        $result = $query_data->result();
        
      
        foreach($result as $v){
            $r['user_id'] = $v->user_id;
            $r['product_id'] = $v->product_id;
            $r['product_count'] = $v->product_count;
            $r['price'] = $v->price;

           
            $inserted_data = $this->db->insert('tbl_order', $r);
            
        }

        //delete from the add to cart table
        $this->db->where('user_id',$user_id);
        $this->db->delete('tbl_add_to_cart');

        if($inserted_data){
                return array('status'=>'success','message'=> "Order successfully placed");
            }else{
                return array('status'=>'success','message'=> "Something went wrong");
        }

    }


    //Forgot password model
    public function check_mail($data){  
        $this->db->where('email',$data['email']);
        return $query = $this->db->get('tbl_users')->row();    
    }


    public function change_password_forgot($data){
        $this->db->where('id',$data['id']);
        $this->db->update('tbl_users',$data);
        return true;
    }
    
    public function appEmail($to, $subject, $msg)
    {


          $config = Array(
          'protocol' => '',
          'smtp_host' => 'smtp.gmail.com',
          'smtp_port' => 465,
          'smtp_user' => 'webdogra@gmail.com', // change it to yours
          'smtp_pass' => 'webdogra@123', // change it to yours
          'mailtype' => 'html',
          'charset' => 'iso-8859-1',
          'wordwrap' => TRUE
        );

            $this->load->library('email', $config);
            $this->email->set_newline("\r\n");
            $this->email->from('AgiTuff'); // change it to 
            $this->email->to($to);// change it to yours
            $this->email->subject($subject);
            $this->email->message($msg);
          
          if($this->email->send())
          {
               return true;
          }
          else
         {
            return false;
         }
            
    }

    public function removeOrderItem($data){
        $order_item_id = $data['item_id'];

        $this->db->where('id',$order_item_id);
        $this->db->delete('tbl_order');
        return true;
    }

    public function cart_modify($data){
        $cart_id = $data['cart_id'];
        $product_count = $data['product_count'];
        $price = $data['price'];
        

        $update_cart = array(
            'product_count' => $product_count,
            'price' => $price  
        );

        if($res){
            $this->db->where('id',$cart_id);
            $this->db->update('tbl_order',$profile);
        }
        
        return true;
     }

    public function bimage(){
        $banner = $this->db->get('tbl_banner')->result();
        $result = array('status'=>'success','message'=> "Banner Image", 'data' => $banner);
        return $result;
    }

    public function fetchProductInfo($data){
        $this->db->where('pid',$data['product_id']);
        return $query = $this->db->get('tbl_products')->row();  
    }

    public function po_list($data){
        $user_id = $data['user_id'];

        if($data['sdate'] && $data['edate'] != ""){
              $sdate = "'".$data['sdate']."'";
              $edate = "'".$data['edate']."'";
     
            $query_data = $this->db->query("SELECT a.*, b.fname, b.lname, b.email from tbl_addPR a, tbl_users b where a.partyname = b.id and a.partyname = ".$user_id." and a.cdate BETWEEN ".$sdate." and ".$edate);
  
        }else{
  
            $query_data = $this->db->query("SELECT a.*, b.fname, b.lname, b.email from tbl_addPR a, tbl_users b where a.partyname = b.id and a.partyname = ".$user_id);
        }
        
    

        

        $result = $query_data->result();

        $outer = array();
        foreach ($result as $value) {


            $pinumber = $value->pinumber;

            $this->db->where('pi_number',$pinumber);
            $pidata = $this->db->get('tbl_order_tracking');
            $pi_tracking_data = $pidata->result();

            
            if($value->pi){
                $pi_link =  "https://agionline.in/uploads/PI/".$value->pi;
            }else{  
                $pi_link = "";
            }
            
            
            if($value->ti){
                $ti_link =  "https://agionline.in/uploads/TI/".$value->ti;
            }else{
                $ti_link = "";
            }
            
            
            if($value->drawing){
                $di_link =  "https://agionline.in/uploads/TI/".$value->drawing;
            }else{
                $di_link = "";
            }
            
            $date=date_create($value->pi_date);
            $c_date = date_format($date,"d-m-y H:i a");
            
            $r['id'] = $value->id;
            $r['partyname'] = $value->fname." ".$value->lname;
            $r['pinumber'] = $value->pinumber;
            $r['email'] = $value->email;
            $r['pidate'] = $c_date;
            $r['amount'] = $value->amount;
            $r['payment_status'] = $value->payment_status;
            $r['order_status'] = $value->order_status;
            $r['pi_link'] = $pi_link;
            $r['ti_link'] = $ti_link;
            $r['drawing_link'] = $di_link;
            $r['order_status_remarks'] = $value->order_status_remarks;
            
            $r['tracking_data'] = $pi_tracking_data;
             
           

           array_push($outer, $r); 
        }

        return $outer;
    }

    public function pwdChange($data){
        $user_id = $data['user_id'];
        $new_pwd = $data['new_password'];

        $pwd = array('password' => $new_pwd);

        $this->db->where('id',$user_id);
        $this->db->update('tbl_users', $pwd);
            return true;
    }

    public function order_insert($image, $comment, $user_id){
        $data = array(
                'image' => $image,
                'comment' => $comment,
                'user_id' => $user_id

            );
            $this->db->insert('tbl_glass_order_dealer', $data);
            return true;

    }

   public function dlist($data){
    
      $user_id = $data['user_id'];
     
         $this->db->where('user_id',$user_id);
            $d = $this->db->get('tbl_glass_order_dealer');
            $result = $d->result();

      
        
        $outer = array();
        foreach($result as $v){
            $r['user_id'] = $v->user_id;
            $r['image_url'] = "https://agionline.in/uploads/TI/".$v->image;
            $r['cdate'] = $v->cdate;
            $r['comment'] = $v->comment;

            array_push($outer, $r);
            
        }
        
        return $outer;


    }

    public function user_info($user_id){
        $this->db->where(['id' =>$user_id]);
        return $this->db->get('tbl_users')->row();
    }
}

