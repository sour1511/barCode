<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Webservice extends CI_Controller {

  public function __construct() { 
        parent::__construct();
        
        $this->load->model('WebModel');
        //$this->load->library('email');
    }

   //generate auth token
   public function generate_auth_Token(){
     $data = (array) json_decode(file_get_contents('php://input')); 
     $result = $this->WebModel->generateToken($data);
      
     print json_encode($result);

  }

  //update device id
  public function updateDevice_id(){
    $data = (array) json_decode(file_get_contents('php://input')); 
    $result = $this->WebModel->update_device($data);
    
    print json_encode($result);
  }


  //get the currency setting
  public function getCallDetails(){
    $data = (array) json_decode(file_get_contents('php://input')); 
    $result = $this->WebModel->fetch_currency_setting($data);
    print json_encode($result);
  } 


  //get the currency setting
  public function StoreCallResponse(){
    $data = (array) json_decode(file_get_contents('php://input')); 
    $result = $this->WebModel->updateCallResponse($data);
    print json_encode($result);
  } 
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   //API of barcode inventory
   
   
    //login 
    public function login(){
      $data = (array) json_decode(file_get_contents('php://input')); 
      
      $result = $this->WebModel->loginuser($data);
      
        
    print json_encode($result);

    }

    //register user
    public function register(){
        $data = (array) json_decode(file_get_contents('php://input'));  
        
      $result = $this->WebModel->userRegistration($data);
      if($result > 0){
      $result =  array('status'=>'success','message'=> "User Registration Successfully");
    } else {
      $result =  array('status'=>'failure','message'=> "User is already registered.");
    }

    print json_encode($result);
    }
    
    
    public function otp(){

      $data = (array) json_decode(file_get_contents('php://input'));  
        
      $result = $this->WebModel->otp_sent($data);
      if($result > 0){
      $result =  array('status'=>'success','message'=> "OTP Sent Successfully in your email id please check your inbox, and check the spam and junk folder too.");
    } else {
      $result =  array('status'=>'failure','message'=> "Account is already Verified.");
    }

    print json_encode($result);

           
    }

    public function otp_verified(){
      $data = (array) json_decode(file_get_contents('php://input'));  
        
      $result = $this->WebModel->otp_verify($data);
      if($result > 0){
      $result =  array('status'=>'success','message'=> "OTP Verified Successfully.");
    } else {
      $result =  array('status'=>'failure','message'=> "Account is already Verified.");
    }

    print json_encode($result);

    }

    public function remove_Order_Item(){
      $data = (array) json_decode(file_get_contents('php://input'));  
        
      $result = $this->WebModel->removeOrderItem($data);
      if($result > 0){
      $result =  array('status'=>'success','message'=> "Order item removed successfully.");
    } else {
      $result =  array('status'=>'failure','message'=> "Account is already Verified.");
    }

    print json_encode($result);
    }

    
  //List of categories
  public function listOfCategories(){
    $result = $this->WebModel->categorylist();
      if($result>0){
      $result =  array('status'=>'success','message'=> "Category List",'allCategories'=>$result);
    } else {
      $result =  array('status'=>'success','message'=> "No result", 'allCategories'=>$result);
    }
        
    print json_encode($result);
  }
    
    
    //Product list
  public function allProducts(){
      $data = (array) json_decode(file_get_contents('php://input')); 
        $result = $this->WebModel->listOfProducts($data);
      print json_encode($result);
  }


    //Product list by category
  public function productListByCategory(){
    $data = (array) json_decode(file_get_contents('php://input')); 
    $result = $this->WebModel->listOfProductsByCategory($data);
      print json_encode($result);
  }
  
  //Add to favourite 
  public function addFavourite(){
    $data = (array) json_decode(file_get_contents('php://input')); 
    $result = $this->WebModel->mark_favourite($data);
      print json_encode($result);
  }
  
  //Remove from favourite 
  public function removeFavourite(){
    $data = (array) json_decode(file_get_contents('php://input')); 
    $result = $this->WebModel->remove_favourite($data);
      print json_encode($result);
  }

    
    //Add to cart 
  public function addToCart(){
    $data = (array) json_decode(file_get_contents('php://input')); 
    $result = $this->WebModel->add_to_cart($data);
      print json_encode($result);
  }

  //Remove to cart
  public function removeToCart(){
    $data = (array) json_decode(file_get_contents('php://input')); 
    $result = $this->WebModel->remove_to_cart($data);
      print json_encode($result);
  }


    //Cart details
  public function cartDetails(){
    $data = (array) json_decode(file_get_contents('php://input')); 
    $result = $this->WebModel->cart_details($data);
      print json_encode($result);
  }
  
  //Portfolio details
  public function portfolioDetails(){
    $result = $this->WebModel->portfolioDetails();
      if($result>0){
      $result =  array('status'=>'success','message'=> "Portfolio Details",'Porfolios'=>$result);
    } else {
      $result =  array('status'=>'failure','message'=> "Error");
    }
        
    print json_encode($result);
  }
  
   //Forgot password
    public function forgotPassword(){
        $data = (array) json_decode(file_get_contents('php://input'));
        $user = $this->WebModel->check_mail($data);
        if($user){
          $this->load->helper('string');
              $rand_pwd= random_string('alnum', 6); 

              $subject="New AGITUFF Password";
              $to= $data['email'];
              $msg="Your new AGITUFF pasword is  ".$rand_pwd.". Please use this for authentication purpose. You can also reset the password later...";
              $send = $this->innerEmail($to,$subject,$msg);
              //if( $send ){ 
                $data1 = array('id'=>$user->id,'email' =>$user->email,'password' => $rand_pwd);
          $forgot = $this->WebModel->change_password_forgot($data1);
          if($forgot){
            $result =  array('status'=>'success','message'=> "New pasword is sent to the given email");
              }
          else{
          $result =  array('status'=>'failure','message'=> "Something went wrong.Please try again later..");
          }
        }
        else {
          $result =  array('status'=>'failure','message'=> "Email doesn't exist.!");
        }
            
        print json_encode($result);
    } 
    
    
    public function sendMail()
    {

    $data = (array) json_decode(file_get_contents('php://input')); 

    $email = $data['email'];
    $product_id = $data['product_id'];
    $to = "agi.ukhra@gmail.com";

    $pdata = $this->WebModel->fetchProductInfo($data);
    $subject = "User enquiry about ".$pdata->pname;
    
    

    $msg = "User enquiry about ".$pdata->pname. "</br>";
    $msg .= $pdata->pdescription;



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
               $result =  array('status'=>'success','message'=> "Email is sent successfully !");
          }
          else
         {
            $result =  array('status'=>'failure','message'=> "Email is not sent");
         }
            print json_encode($result);
  }
  
  
  public function innerEmail($to, $subject, $msg)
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
  
    //Profile upadate 
  public function profileUpdate(){
    $data = (array) json_decode(file_get_contents('php://input'));
    $user =$this->WebModel->update_user($data);
    if($user){
      $result =  array( 'status'=>'success','message'=> "Profile Updated", 'ProfileData' => $user);
    } else {
      $result =  array( 'status'=>'failure','message'=> "Profile Updation Failed.Please try again..", 'ProfileData' => $user);
    }
      
    print json_encode($result);

  }
  
  //List of Myorders
  public function my_orders(){
    $data = (array) json_decode(file_get_contents('php://input')); 
      $result = $this->WebModel->myorders_list($data);
      if(count($result)>0){
      $result =  array('status'=>'success','message'=> "Order Information",'details'=>$result);
    } else {
      $result =  array('status'=>'failure','message'=> "Orders not found.!!");
    }
        
    print json_encode($result);
  }
  
     //SURL
    public function SURL()
    {
        $salt = "oJhCxuee1J"; # salt value need to be picked from your database
        echo $hash = $_POST["hash"]; 
        echo("Transaction Success & Verified");
         echo '<script type="text/javascript">';
            echo 'PayU.onSuccess("Amount =" +'.$_POST["amount"].')';
            echo "</script>";
    }
       
        
        public function FURL() {  
            
                 
     $salt = "oJhCxuee1J"; # salt value need to be picked from your database
     
      $hash = $_POST["hash"]; 
        
        # transaction is tempered
        # handle it as required
        echo ("<br>");
        echo "\nInvalid transaction--";
    
    
  }
  
   public function placeOrder(){
      $data = (array) json_decode(file_get_contents('php://input')); 
        $result = $this->WebModel->order_placed($data);
      print json_encode($result); 
    } 
    
  
   public function modify_cart_item(){
      $data = (array) json_decode(file_get_contents('php://input')); 
      $result = $this->WebModel->cart_modify($data);
      if(count($result)>0){
      $result =  array('status'=>'success','message'=> "Cart updated successfully");
    } else {
      $result =  array('status'=>'failure','message'=> "Orders not found.!!");
    }
        
    print json_encode($result);
   }

   public function bannerImage(){
      $result = $this->WebModel->bimage();
      print json_encode($result);
   }

   public function listOfOrders(){
    $data = (array) json_decode(file_get_contents('php://input')); 
    $result = $this->WebModel->po_list($data);
      if(count($result)>0){
      $result =  array('status'=>'success','message'=> "Order Information",'details'=>$result);
    } else {
      $result =  array('status'=>'failure','message'=> "Orders not found.!!");
    }
        
    print json_encode($result);
   }

   public function changePassword(){
    $data = (array) json_decode(file_get_contents('php://input')); 
    $result = $this->WebModel->pwdChange($data);
      if($result){
      $result =  array('status'=>'success','message'=> "Password updated successfully");
    } else {
      $result =  array('status'=>'failure','message'=> "Something went wrong.!!");
    }
        
    print json_encode($result);
   }

   public function dealer_glass_order(){
     //Check whether user upload attachement
     if(!empty($_FILES['image']['name'])){
        $config['upload_path'] = 'uploads/TI/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
        $config['file_name'] = $_FILES['image']['name'];
        
        //Load upload library and initialize configuration
        $this->load->library('upload',$config);
        $this->upload->initialize($config);
        
        if($this->upload->do_upload('image')){
            $uploadData = $this->upload->data();
            $d = $uploadData['file_name'];
        }else{
            $d = '';
        }
    }else{
        $d = '';
    }

    $comment = $this->input->post('comment');
    $user_id = $this->input->post('user_id');

    $user_data = $this->WebModel->user_info($user_id);

    $name = $user_data->fname." ".$user_data->lname;

    $result = $this->WebModel->order_insert($d, $comment, $user_id);


    if($result){
    $result =  array('status'=>'success','message'=> "Drawing uploaded successfully");
  } else {
    $result =  array('status'=>'failure','message'=> "Something went wrong.!!");
  }
        
  print json_encode($result);

  
    $subject="New Drawing is uploaded via application";
    $to= 'office@agituff.in';
    $image_link = "https://agionline.in/uploads/TI/".$d;
    $msg ="Your new Drawing is uploaded check the below link for the Drawing image.";
    $msg .= "<br> Name: ".$name;
    $msg .= "<br> Comment: ".$comment;
    $msg .= "<br>".$image_link;
    $send = $this->innerEmail($to,$subject,$msg);

   }


public function sms_send(){

  $data = (array) json_decode(file_get_contents('php://input'));
  $mobno = $data['mobno'];

  $smobno = "+91".$mobno;

  $otp = rand(1000,9999);

      $curl = curl_init();

      curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.msg91.com/api/v5/otp?template_id=60a2a9e670e5ae3f1c2b7084&mobile=".$smobno."&authkey=337738Ahwn2xDRLkoU5f26bb52P1",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode(["OTP" => $otp]),
        CURLOPT_HTTPHEADER => array(
          "content-type: application/json"
        ),
      ));

      $response = curl_exec($curl);
      $err = curl_error($curl);

      curl_close($curl);

      if ($err) {
        //echo "cURL Error #:" . $err;
      } else {
        //echo $response;
      }

      //insert into database
      $result = $this->WebModel->otp_insert($otp, $mobno);
      if($result){
          $result =  array('status'=>'success','message'=> "OTP sent successfully");
      } else {
         $result =  array('status'=>'failure','message'=> "Something went wrong.!!");
      }

        print json_encode($result);

  }

  public function otp_sms_verify(){
    $data = (array) json_decode(file_get_contents('php://input'));
     $mobno = $data['mobno'];
     $otp = $data['otp'];

    $result = $this->WebModel->fetch_otp_mobno($otp, $mobno);
    
        print json_encode($result);
  }
  
  
  public function paymentInfo(){
   $data = (array) json_decode(file_get_contents('php://input'));
   $result = $this->WebModel->pinfo($data);

   if($result){
          $result =  array('status'=>'success','message'=> "Data successfully saved");
      } else {
         $result =  array('status'=>'failure','message'=> "Something went wrong.!!");
      }

    print json_encode($result);


  }
  
  public function paymentStatus(){
   $data = (array) json_decode(file_get_contents('php://input'));
   $result = $this->WebModel->pstatus_store($data);

   if($result){
          $result =  array('status'=>'success','message'=> "Data successfully saved");
      } else {
         $result =  array('status'=>'failure','message'=> "Something went wrong.!!");
      }

    print json_encode($result);


  }

  public function drawing_list(){
    $data = (array) json_decode(file_get_contents('php://input'));
    $result = $this->WebModel->dlist($data);

   if(count($result)>0){
      $result =  array('status'=>'success','message'=> "Drawing list", 'details'=>$result);
    } else {
      $result =  array('status'=>'failure','message'=> "Orders not found.!!");
    }

    print json_encode($result);
  }
  
   public function test_sms_api(){


$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => "https://api.msg91.com/api/v5/flow/",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => "{\n  \"flow_id\": \"60b4dcb1450b3059786bb488\",\n  \"sender\": \"AGITUF\",\n  \"mobiles\": \"918421197788\",\n  \"var\": \"12321231\",\n  \"var2\": \"Ready\"\n\n}",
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
