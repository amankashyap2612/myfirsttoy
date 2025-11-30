<?php

namespace App\Controllers;

use App\Models\UserShippingAddressModel;
use App\Models\UserModel;
use App\Models\PagesModel;
use App\Models\BannerModel;
use App\Models\MenuModel;
use App\Models\HomepageModel;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\ChildDetailModel;
use App\Models\RateReviewModel;
use App\Models\OrderModel;
use App\Models\WishListModel;
use App\Models\ReturnedModel;
use CodeIgniter\Controller;

class UserProfileController extends Controller
{
    public function shipping_address()
    {
        helper(['form', 'url']);

        $model = new UserShippingAddressModel();

        // Validation rules for form data
        $validationRules = [
            'user_id' => 'required|string',
            'u_name' => 'required|string',
            'house_no' => 'required|string',
            'street_name' => 'required|string',
            'landmark' => 'string',
            'pincode' => 'required|string',
            'city_name' => 'required|string',
            'state_name' => 'required|string',
            'country' => 'required|string',
            'country_code' => 'required|string',
            'mobile_number' => 'required|string',
        ];

        // var_dump($this->request->getPost());exit;
        // Perform validation
        if ($this->validate($validationRules)) {
            // Valid data, proceed with saving
            $existingRecord = $model->where('user_id', $this->request->getPost('user_id'))->first();

            if ($existingRecord) {
                // Record exists, update the data
                $data = [
                    'u_name' => $this->request->getPost('u_name'),
                    'house_no' => $this->request->getPost('house_no'),
                    'street_name' => $this->request->getPost('street_name'),
                    'landmark' => $this->request->getPost('landmark'),
                    'pincode' => $this->request->getPost('pincode'),
                    'city_name' => $this->request->getPost('city_name'),
                    'state_name' => $this->request->getPost('state_name'),
                    'country' => $this->request->getPost('country'),
                    'country_code' => $this->request->getPost('country_code'),
                    'mobile_number' => $this->request->getPost('mobile_number'),
                ];
    
                $save = $model->update($existingRecord['user_id'], $data);
            } else {
                // Record doesn't exist, insert a new record
                $data = [
                    'user_id' => $this->request->getPost('user_id'),
                    'u_name' => $this->request->getPost('u_name'),
                    'house_no' => $this->request->getPost('house_no'),
                    'street_name' => $this->request->getPost('street_name'),
                    'landmark' => $this->request->getPost('landmark'),
                    'pincode' => $this->request->getPost('pincode'),
                    'city_name' => $this->request->getPost('city_name'),
                    'state_name' => $this->request->getPost('state_name'),
                    'country' => $this->request->getPost('country'),
                    'country_code' => $this->request->getPost('country_code'),
                    'mobile_number' => $this->request->getPost('mobile_number'),
                ];
    
                $save = $model->insert($data);
            }
            
             if ($save) {
                 
            // Data successfully saved, redirect back to the same URL
            return redirect()->to(base_url().'/useraccount/profile')->with('success', 'Data successfully saved');
            } else {
                // Failed to save data, redirect back to the same URL with an error message
                return redirect()->to(base_url().'/useraccount/profile')->with('error', 'Failed to save data');
            }
        } else {
            // Invalid data, return validation errors
            return redirect()->to(base_url().'/useraccount/profile')->with('error', 'Failed to save data');
        }

        return redirect()->to(base_url().'/useraccount/profile')->with('error', 'Failed to save data');
    }
    
    public function password_change()
        {
            helper(['form', 'url']);
            $model = new UserModel();
        
            // Validation rules for form data
            $validationRules = [
                'user_id' => 'required|string',
                'currpass' => 'required|string', // Add validation for the current password
                'newpass' => 'required|string',
                'confirmpass' => 'matches[newpass]', // Validation to ensure new and confirm passwords match
            ];
        //   var_dump(password_hash($this->request->getPost('newpass'), PASSWORD_DEFAULT));exit;
            if ($this->validate($validationRules)) {
                // Valid data, proceed with saving
                $existingRecord = $model->where('user_id', $this->request->getPost('user_id'))->first();
                if ($existingRecord) {
                    // Check if the entered current password matches the stored password
                    if (password_verify($this->request->getPost('currpass'), $existingRecord['user_pass'])) {
                        // Current password matches, proceed with updating the password
                        $data = [
                            'user_id' => $this->request->getPost('user_id'),
                            'user_pass' => password_hash($this->request->getPost('newpass'), PASSWORD_DEFAULT),
                        ];
                      
                
        
                        $save = $model->update($existingRecord['user_id'], $data);
                        if ($save) {
                            return redirect()->to(base_url() . '/useraccount/profile')->with('success1', 'Password updated successfully');
                        } else {
                            return redirect()->to(base_url() . '/useraccount/profile')->with('error1', 'Failed to update password');
                        }
                    } else {
                        return redirect()->to(base_url() . '/useraccount/profile')->with('error1', 'Current password does not match');
                    }
                } else {
                    return redirect()->to(base_url() . '/useraccount/profile')->with('error1', 'User not found');
                }
            } else {
                // Invalid data, return validation errors
                return redirect()->to(base_url() . '/useraccount/profile')->with('error1', implode('<br>', $this->validator->getErrors()));
            }
        }
        
   public function edit_email() 
   {
   	$session = session();
    $ses_prodata = $session->get('user_profile_pic');
	 	$user_id =  $session->get('user_id');
    if($user_id == ''){
        
        
    $userModel = new UserModel();
    	 	$where = "user_id = '".$session->get('user_id')."'";
    		$udata = $userModel->where($where)->first();
    	$user_id =  $udata['user_id'];
    	$userid = $user_id;
    	$session->set('user_id',$userid);
    }
    
    
    
    		$userModel = new UserModel();
    		$userShippingAddressModel = new UserShippingAddressModel();
    		
    		$where = "user_id = '".$user_id."'";
    		$udata = $userModel->where($where)->first();
    		$userShippingAddressData = $userShippingAddressModel->where($where)->first();
    		 
    		helper('devices_helper'); 
    	 	helper('cookie', 'url');
    		$menuModel = new MenuModel();
    		
    		$pages = [ 'page_title' => ucfirst($page), 'page_meta_title' => 'Myfirstoys: '.ucfirst($page),'page_meta_description' => 'desc','page_meta_keyword' => 'user account'];
    		
    		$data = [
    		  'menus_left' => $menuModel->mainMenusLeft(),
    		  'menus_right' => $menuModel->mainMenusRight(), 
    		  'pages' => $pages,
    		  'udata' => $udata,
    		  'userShippingAddressData' => $userShippingAddressData,
          'ses_prodata' => $ses_prodata
    		  
    		  
    		];
    		
    		if( device() == 1){ 
    				
    		echo view('web/includes/header',$data);
    		//echo view('user/user_header');		
    		echo view('user/edit_email',$data);			
            echo view('web/includes/footer');	
    		}
    		else{
    		echo view('web/includes/responsive_header',$data);
    		echo view('user/edit_email',$data);			
            echo view('web/includes//responsive_footer');
    		}
        }
   public function send_email_otp() 
   {
   	$session = session();
    $ses_prodata = $session->get('user_profile_pic');
	 	$user_id =  $session->get('user_id');
    if($user_id == ''){
        
        
    $userModel = new UserModel();
    	 	$where = "user_id = '".$session->get('user_id')."'";
    		$udata = $userModel->where($where)->first();
    	$user_id =  $udata['user_id'];
    	$userid = $user_id;
    	$session->set('user_id',$userid);
    }
    
    
    
    		$userModel = new UserModel();
    		$userShippingAddressModel = new UserShippingAddressModel();
    		
    		$where = "user_id = '".$user_id."'";
    		$udata = $userModel->where($where)->first();
    		$userShippingAddressData = $userShippingAddressModel->where($where)->first();
    		 
    		helper('devices_helper'); 
    	 	helper('cookie', 'url');
    		$menuModel = new MenuModel();
    		
    		$pages = [ 'page_title' => ucfirst($page), 'page_meta_title' => 'Myfirstoys: '.ucfirst($page),'page_meta_description' => 'desc','page_meta_keyword' => 'user account'];
    		
    		
    		$new_email = $this->request->getPost('new_email');
    		if($new_email)
    		{
    		    $otp =  rand(100000, 999999);
    		    $this->otptemplate($otp, $new_email);
    		}
    		
    		$data = [
    		  'menus_left' => $menuModel->mainMenusLeft(),
    		  'menus_right' => $menuModel->mainMenusRight(), 
    		  'pages' => $pages,
    		  'udata' => $udata,
    		  'new_email_data'=>$new_email,
    		  'userShippingAddressData' => $userShippingAddressData,
          'ses_prodata' => $ses_prodata
    		  
    		  
    		];
    		
    		if( device() == 1){ 
    				
    		echo view('web/includes/header',$data);
    		//echo view('user/user_header');		
    		echo view('user/send_email_otp',$data);			
            echo view('web/includes/footer');	
    		}
    		else{
    		echo view('web/includes/responsive_header',$data);
    		echo view('user/send_email_otp',$data);			
            echo view('web/includes//responsive_footer');
    		}
        }
        
        public function verify_email_otp(){
		
		$session = session();
		$userModel = new UserModel();
		helper(['form','text']);
					
		$regiotp = $session->get('regiotp');
		$user_int_id = $session->get('user_int_id');
		$user_id = $session->get('user_id');
		
		if(!empty($this->request->getVar('otp[]'))){
		
			$recieved_otp = $this->request->getVar('otp[]');		
			$newotp = '';
			foreach ($recieved_otp as $value) {
			   $newotp .= $value;
			}
			
			if($newotp == $regiotp){
				
				// redirect user to dashboard
				$where = "user_id = '$user_int_id' AND user_id = '$user_id'";
				$data = $userModel->where($where)->first();      
				  if($data){
					$ses_data = [
						'social_login_type'  => 'system',
						'login_type'         => 'customer',
						'userid'         => $data['userid'],
						'user_id'       => $data['user_id'],
						'user_firstname' => $data['user_firstname'],
						'user_contact'   => $data['user_contact'],
						'user_email'     => $data['user_email'],
						'isLoggedIn'     => TRUE
					];
					$session->set($ses_data);				
				return redirect()->to(base_url().'/useraccount/profile');
				}
				
			}else{
				
				// incorrect otp
			    $data = [ 'otperror' => 'Incorrect OTP!'];
			    echo view('web/signup', $data);				
				
			}
		
		}else{
		
			$data = [];
			echo view('web/signup', $data);
		
		}
		
	}
        
        public function otptemplate($otp, $user_email){
		 
		 
		    function ip_info($ip = NULL, $purpose = "location", $deep_detect = TRUE) {
				$output = NULL;
				if (filter_var($ip, FILTER_VALIDATE_IP) === FALSE) {
					$ip = $_SERVER["REMOTE_ADDR"];
					if ($deep_detect) {
						if (filter_var(@$_SERVER['HTTP_X_FORWARDED_FOR'], FILTER_VALIDATE_IP))
							$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
						if (filter_var(@$_SERVER['HTTP_CLIENT_IP'], FILTER_VALIDATE_IP))
							$ip = $_SERVER['HTTP_CLIENT_IP'];
					}
				}
				$purpose    = str_replace(array("name", "\n", "\t", " ", "-", "_"), NULL, strtolower(trim($purpose)));
				$support    = array("country", "countrycode", "state", "region", "city", "location", "address");
				$continents = array(
					"AF" => "Africa",
					"AN" => "Antarctica",
					"AS" => "Asia",
					"EU" => "Europe",
					"OC" => "Australia (Oceania)",
					"NA" => "North America",
					"SA" => "South America"
				);
				if (filter_var($ip, FILTER_VALIDATE_IP) && in_array($purpose, $support)) {
					$ipdat = @json_decode(file_get_contents("http://www.geoplugin.net/json.gp?ip=" . $ip));
					if (@strlen(trim($ipdat->geoplugin_countryCode)) == 2) {
						switch ($purpose) {
							case "location":
								$output = array(
									"city"           => @$ipdat->geoplugin_city,
									"state"          => @$ipdat->geoplugin_regionName,
									"country"        => @$ipdat->geoplugin_countryName,
									"country_code"   => @$ipdat->geoplugin_countryCode,
									"continent"      => @$continents[strtoupper($ipdat->geoplugin_continentCode)],
									"continent_code" => @$ipdat->geoplugin_continentCode
								);
								break;
							case "address":
								$address = array($ipdat->geoplugin_countryName);
								if (@strlen($ipdat->geoplugin_regionName) >= 1)
									$address[] = $ipdat->geoplugin_regionName;
								if (@strlen($ipdat->geoplugin_city) >= 1)
									$address[] = $ipdat->geoplugin_city;
								$output = implode(", ", array_reverse($address));
								break;
							case "city":
								$output = @$ipdat->geoplugin_city;
								break;
							case "state":
								$output = @$ipdat->geoplugin_regionName;
								break;
							case "region":
								$output = @$ipdat->geoplugin_regionName;
								break;
							case "country":
								$output = @$ipdat->geoplugin_countryName;
								break;
							case "countrycode":
								$output = @$ipdat->geoplugin_countryCode;
								break;
						}
					}
				}
				return $output;
			}
			
			
			// send email			
			$subject = 'Update email OTP';
			$message = '<div style="border:solid 1px #ccc;padding:25px;margin:15px">
			<p align="center" style="padding:15px 0 30px 0"><img src="https://www.myfirstoys.com/assets/imgs/mft-logo-eng.png"></p>
			<p><strong>Dear customer!</strong></p>
			<p>Your OTP is <strong>'.$otp.'</strong> to access Myfirstoys account.</p>
			<p>This OTP is valid for 5 minutes.</p>
			<p>Please do not disclose/share your OTP with anyone for the security reasons.</p>
			<p><strong>Best Regards!</strong><br><small>Team Myfirstoys</small></p>
			</div>';
						
			$email = \Config\Services::email();			
			$email->setTo($user_email);
			$email->setFrom('contact@myfirstoys.com', 'One Time Password (OTP) for Login');			
			$email->setSubject($subject);
			$email->setMessage($message);
			if($email->send()){				
				$mailstat = 1;				
			 }else {				 
				//$data = $email->printDebugger(['headers']);
				//print_r($data);
				$mailstat = 2;				
			}
			
			return $mailstat;
		 
	 }
	 
// 	 edit basic details

public function edit_basic_detail()
{
    $session = session();
    $ses_prodata = $session->get('user_profile_pic');
	 	$user_id =  $session->get('user_id');
    if($user_id == ''){
        
        
    $userModel = new UserModel();
    	 	$where = "user_id = '".$session->get('user_id')."'";
    		$udata = $userModel->where($where)->first();
    	$user_id =  $udata['user_id'];
    	$userid = $user_id;
    	$session->set('user_id',$user_id);
    }
    
    
    
    		$userModel = new UserModel();
    		$userShippingAddressModel = new UserShippingAddressModel();
    		
    		$where = "user_id = '".$user_id."'";
    		$udata = $userModel->where($where)->first();
    	
    		$userShippingAddressData = $userShippingAddressModel->where($where)->first();
    		 
    		helper('devices_helper'); 
    	 	helper('cookie', 'url');
    		$menuModel = new MenuModel();
    		
    		$pages = [ 'page_title' => ucfirst($page), 'page_meta_title' => 'Myfirstoys: '.ucfirst($page),'page_meta_description' => 'desc','page_meta_keyword' => 'user account'];
    		
    		$data = [
    		  'menus_left' => $menuModel->mainMenusLeft(),
    		  'menus_right' => $menuModel->mainMenusRight(), 
    		  'pages' => $pages,
    		  'udata' => $udata,
    		  'userShippingAddressData' => $userShippingAddressData,
          'ses_prodata' => $ses_prodata
    		  
    		  
    		];
    		
    		if( device() == 1){ 
    				
    		echo view('web/includes/header',$data);
    		//echo view('user/user_header');		
    		echo view('user/user_basic_detail',$data);			
            echo view('web/includes/footer');	
    		}
    		else{
    		echo view('web/includes/responsive_header',$data);
    		echo view('user/user_basic_detail',$data);			
            echo view('web/includes//responsive_footer');
    		}
}
public function rate_review_product()
{
 
     	helper(['form', 'url']);
    //  	var_dump($this->request->getPost());exit;
     	 
            $session = session();
        	$user_id =  $session->get('user_id');
        	$product_id = $this->request->getPost('product_id');
            $rate = $this->request->getPost('rate');
            $description = $this->request->getPost('description');
            $files = $this->request->getPost('files');
           
           if(isset($_FILES['files']) && !empty($_FILES['files']['name'])) {
                $files = $_FILES['files'];
                $uploaded_file_paths = [];
               for($i = 0; $i < count($files['name']); $i++) {
                    $rand = rand(10000,99999);
                     move_uploaded_file($_FILES['files']['tmp_name'][$i], 'uploads/users/review-rate/'.$rand.'.jpg');
                    
                    $uploaded_file_paths[] = $rand.'.jpg';
                }
                
                $file_paths_string = implode(',', $uploaded_file_paths);
                
            }
    		$rateReviewModel = new RateReviewModel();
    		
    		$data =[
    		    'user_id'=>$user_id,
    		    'product_id'=>$product_id,
    		    'rate'=>$rate,
    		    'description'=>$description,
    		    'files'=>$file_paths_string ?$file_paths_string:'',
    		   ];
    		   $rateReviewModel->insert($data);
    		   $session = session();
$session->setFlashdata('success_message', 'Your review is saved. Thankyou!');
    		   
    		   return redirect()->back();
    		   
}
public function return_order()
{
 
     	helper(['form', 'url']);
    //  	var_dump($this->request->getPost());exit;
     	 
            $session = session();
        	$user_id =  $session->get('user_id');
            $order_id = $this->request->getPost('order_id');
            $description = $this->request->getPost('description');
            $files = $this->request->getPost('files');
           
           if(isset($_FILES['files']) && !empty($_FILES['files']['name'])) {
                $files = $_FILES['files'];
                $uploaded_file_paths = [];
               for($i = 0; $i < count($files['name']); $i++) {
                    $rand = rand(10000,99999);
                     move_uploaded_file($_FILES['files']['tmp_name'][$i], 'uploads/users/review-rate/'.$rand.'.jpg');
                    
                    $uploaded_file_paths[] = $rand.'.jpg';
                }
                
                $file_paths_string = implode(',', $uploaded_file_paths);
                
            }
    		$returnedModel = new ReturnedModel();
    		
    		$data =[
    		    'order_id'=>$order_id,
    		    'description'=>$description,
    		    'files'=>$file_paths_string ?$file_paths_string:'',
    		    'created_at'=>date('Y-m-d h:i:s'),
    		   ];
    		   $returnedModel->insert($data);
    		   
    		$orderModel = new OrderModel();
    		$data =[
    		    'status'=>'returned',
    		    'updated_at'=>date('Y-m-d h:i:s'),
    		   ];
    		$order = $orderModel->where('order_id',$order_id)->first();
    		$orderModel->update($order['id'], $data);
    		   
    		 $session = session();
$session->setFlashdata('success_message', 'Your request is saved. Thankyou!');
    		   
    		   return redirect()->back();
    		   
}

public function update_basic_detail()
    {
        helper(['form', 'url']);


        $model = new UserModel();

        // Validation rules for form data
        $validationRules = [
            'user_id' => 'required|string',
            'user_firstname' => 'required|string',
            'user_lastname' => 'string',
            'user_nickname' => 'string',
            'user_alt_contact' => 'string',
        ];

        // Perform validation
        if ($this->validate($validationRules)) {
            // Valid data, proceed with saving
            $existingRecord = $model->where('user_id', $this->request->getPost('user_id'))->first();

            if ($existingRecord) {
                // Record exists, update the data
                $data = [
                    'user_firstname' => $this->request->getPost('user_firstname'),
                    'user_lastname' => $this->request->getPost('user_lastname'),
                    'user_nickname' => $this->request->getPost('user_nickname'),
                    'user_alt_contact' => $this->request->getPost('user_alt_contact'),
                ];
    
                $save = $model->update($existingRecord['user_id'], $data);
            }
            
             if ($save) {
                 
            // Data successfully saved, redirect back to the same URL
            return redirect()->to(base_url().'/useraccount/profile')->with('basic_detail_success', 'Data successfully saved');
            } else {
                // Failed to save data, redirect back to the same URL with an error message
                return redirect()->to(base_url().'/useraccount/profile')->with('error', 'Failed to save data');
            }
        } else {
            // Invalid data, return validation errors
            return redirect()->to(base_url().'/useraccount/profile')->with('error', 'Failed to save data');
        }

        return redirect()->to(base_url().'/useraccount/profile')->with('error', 'Failed to save data');
    }
    
    // child details
    
     public function child_details()
    {
        helper(['form', 'url']);
        $model = new ChildDetailModel();
        // Validation rules for form data
        $validationRules = [
            'user_id' => 'required|string',
            'child_name' => 'required|string',
            'dob' => 'required',
            'gender' => 'required',
        ];

        
        // Perform validation
        if ($this->validate($validationRules)) 
        {
            $rand = rand(10000,99999);
            if($this->request->getFile('child_image'))
                        {
                
                            	 move_uploaded_file($_FILES['child_image']['tmp_name'], 'uploads/users/child/'.$rand.'.jpg');
                            		
                            					
                        }
            if($this->request->getPost('id')){
                $existingRecord = $model->where('id', $this->request->getPost('id'))->first();
                            $data = [
                                'user_id' => $this->request->getPost('user_id'),
                                'child_name' => $this->request->getPost('child_name'),
                                'dob' => $this->request->getPost('dob'),
                                'gender' => $this->request->getPost('gender'),
                                'child_image' =>$rand.".jpg",
                            ];
                
                            $save = $model->update($existingRecord['id'], $data);
                 
                       
            }else{
                        $data = [
                                'user_id' => $this->request->getPost('user_id'),
                                'child_name' => $this->request->getPost('child_name'),
                                'dob' => $this->request->getPost('dob'),
                                'gender' => $this->request->getPost('gender'),
                                'child_image' => $rand.".jpg",
                            ];
                
                            $save = $model->insert($data);
            }
            
            
             if ($save) {
                 
            // Data successfully saved, redirect back to the same URL
            return redirect()->to(base_url().'/useraccount/profile')->with('success_child', 'Data successfully saved');
            } else {
                // Failed to save data, redirect back to the same URL with an error message
                return redirect()->to(base_url().'/useraccount/profile')->with('error_child_child', 'Failed to save data');
            }
        } else {
            // Invalid data, return validation errors
            return redirect()->to(base_url().'/useraccount/profile')->with('error_child', 'Failed to save data');
        }

        return redirect()->to(base_url().'/useraccount/profile')->with('error_child', 'Failed to save data');
    }
    
    public function child_detail_edit($id) 
   {
      
   	$session = session();
    $ses_prodata = $session->get('user_profile_pic');
	 	$user_id =  $session->get('user_id');
    if($user_id == ''){
        
        
    $userModel = new UserModel();
    	 	$where = "user_id = '".$session->get('user_id')."'";
    		$udata = $userModel->where($where)->first();
    	$user_id =  $udata['user_id'];
    	$userid = $user_id;
    	$session->set('user_id',$userid);
    }
    
    
            
    		$userModel = new UserModel();
    		$childDetailModel = new ChildDetailModel();
    		
    		$where = "user_id = '".$user_id."'";
    		$where1 = "id = '".$id."'";
    		$udata = $userModel->where($where)->first();
    		$childDetail = $childDetailModel->where($where1)->first();
    		 
    		helper('devices_helper'); 
    	 	helper('cookie', 'url');
    		$menuModel = new MenuModel();
    		
    		$pages = [ 'page_title' => ucfirst($page), 'page_meta_title' => 'Myfirstoys: '.ucfirst($page),'page_meta_description' => 'desc','page_meta_keyword' => 'user account'];
    		
    		$data = [
    		  'menus_left' => $menuModel->mainMenusLeft(),
    		  'menus_right' => $menuModel->mainMenusRight(), 
    		  'pages' => $pages,
    		  'udata' => $udata,
    		  'cdata' => $childDetail,
    		  'userShippingAddressData' => $userShippingAddressData,
          'ses_prodata' => $ses_prodata
    		  
    		  
    		];
    		
    		if( device() == 1){ 
    				
    		echo view('web/includes/header',$data);
    		//echo view('user/user_header');		
    		echo view('user/child_detail_edit',$data);			
            echo view('web/includes/footer');	
    		}
    		else{
    		echo view('web/includes/responsive_header',$data);
    		echo view('user/child_detail_edit',$data);			
            echo view('web/includes//responsive_footer');
    		}
        }
   public function child_detail_delete($id)
    {
        $childDetailModel = new ChildDetailModel();
    
        // Use the built-in delete method to delete the record by ID
        $deleted = $childDetailModel->delete($id);
    
        if ($deleted) {
            return redirect()->to(base_url().'/useraccount/profile')->with('success_delete_child', 'Data deleted successfully');
        } else {
            return redirect()->to(base_url().'/useraccount/profile')->with('error', 'Failed to delete data');
        }
    }
    
     public function order_history() 
        {
          
           $session = session();
        $ses_prodata = $session->get('user_profile_pic');
         	$user_id =  $session->get('user_id');
        if($user_id == ''){
            
            
        $userModel = new UserModel();
        	 	$where = "user_id = '".$session->get('user_id')."'";
        		$udata = $userModel->where($where)->first();
        	$user_id =  $udata['user_id'];
        	$userid = $user_id;
        	$session->set('user_id',$userid);
        }
        
        
                
        		$userModel = new UserModel();
        		$childDetailModel = new ChildDetailModel();
        		
        		$where = "user_id = '".$user_id."'";
        		$where1 = "id = '".$id."'";
        		$udata = $userModel->where($where)->first();
        		$childDetail = $childDetailModel->where($where1)->first();
        		 
        		helper('devices_helper'); 
        	 	helper('cookie', 'url');
        		$menuModel = new MenuModel();
        		
        		$pages = [ 'page_title' => ucfirst($page), 'page_meta_title' => 'Myfirstoys: '.ucfirst($page),'page_meta_description' => 'desc','page_meta_keyword' => 'user account'];
        		
        		$data = [
        		  'menus_left' => $menuModel->mainMenusLeft(),
        		  'menus_right' => $menuModel->mainMenusRight(), 
        		  'pages' => $pages,
        		  'udata' => $udata,
        		  'cdata' => $childDetail,
        		  'userShippingAddressData' => $userShippingAddressData,
              'ses_prodata' => $ses_prodata
        		  
        		  
        		];
        		
        		if( device() == 1){ 
        				
        		echo view('web/includes/header',$data);
        		//echo view('user/user_header');		
        		echo view('web/order_history',$data);			
                echo view('web/includes/footer');	
        		}
        		else{
        		echo view('web/includes/responsive_header',$data);
        		echo view('web/order_history',$data);			
                echo view('web/includes//responsive_footer');
        		}
    }
    public function wishlist($pid) 
    {
        $session = session();
        $ses_prodata = $session->get('user_profile_pic');
        $user_id = $session->get('user_id');
        
        if (!$user_id) {
            return redirect()->to(base_url().'/useraccount/login')->with('error', 'Please log in to add items to your wishlist.');
        }
        
        $wishListModel = new WishListModel();
        
        $data = [
            'product_id' => $pid,
            'user_id' => $user_id,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        
        $success = $wishListModel->insert($data);
        
        if ($success) {
            return redirect()->to(base_url().'/useraccount/my-wishlist')->with('success', 'Item has been successfully added to your wishlist.');
        } else {
            return redirect()->back()->with('error', 'Failed to add item to wishlist. Please try again.');
        }
    }
  
	public function order_invoice_email($data){
	// send email			
			$subject = 'Order Invoice';
			$message = '<div>
    <div style="width:100%;background-color:#ffffff">
        <div class="">
            <div class="aHl"></div>
            <div id=":qw" tabindex="-1"></div>
            <div id=":t8" class="ii gt"
                jslog="20277; u014N:xr6bB; 1:WyIjdGhyZWFkLWE6ci0xNDYyODU2MDg1MDA1NjA5MzEzIl0.; 4:WyIjbXNnLWE6ci0xNTQ3MTMyNzY3NzExMjA1NTA3Il0.">
                <div id=":mo" class="a3s aiL ">
                    <div dir="ltr">
                        <div
                            style="box-sizing:border-box;display:flex;color:rgb(33,37,41);font-family:RobotoLR,Arial,sans-serif">
                            <div
                                style="box-sizing:border-box;width:748.8px;min-height:1px;padding-right:15px;padding-left:15px;max-width:100%">
                                <h4
                                    style="box-sizing:border-box;font-weight:500;font-family:inherit;color:inherit;margin-top:0px;margin-bottom:0.5rem;line-height:1.2">
                                    Hello '.$order->user_firstname.' '.$order->user_lastname.'<br><br></h4>
                            </div>
                        </div>
                        <div
                            style="box-sizing:border-box;display:flex;color:rgb(33,37,41);font-family:RobotoLR,Arial,sans-serif">
                            <div
                                style="box-sizing:border-box;width:748.8px;min-height:1px;padding-right:15px;padding-left:15px;max-width:100%">
                                <div>Please find your invoice attached.</div>
                            </div>
                        </div>
                        <div
                            style="box-sizing:border-box;display:flex;color:rgb(33,37,41);font-family:RobotoLR,Arial,sans-serif">
                            <div
                                style="box-sizing:border-box;width:748.8px;min-height:1px;padding-right:15px;padding-left:15px;max-width:100%">
                                <h4
                                    style="font-size:1.5rem;box-sizing:border-box;font-weight:500;font-family:inherit;color:inherit;margin-top:0px;margin-bottom:0.5rem;line-height:1.2">
                                    <br>
                                </h4>
                                <h4
                                    style="font-size:1.5rem;box-sizing:border-box;font-weight:500;font-family:inherit;color:inherit;margin-top:0px;margin-bottom:0.5rem;line-height:1.2">
                                    Order Invoice</h4>
                            </div>
                            <div
                                style="font-size:16px;box-sizing:border-box;width:249.587px;min-height:1px;padding-right:15px;padding-left:15px;max-width:33.3333%">
                                <p style="box-sizing:border-box;margin-top:0px;margin-bottom:0px;font-size:12px">Order
                                    id:
                                    #'.$order->order_id.'</p>
                                <p style="box-sizing:border-box;margin-top:0px;margin-bottom:0px;font-size:12px">Order
                                    Date:'.$specificDate = strtotime($order->processed_date);
                                   echo date("d M Y", $specificDate).'</p>
                            </div>
                            <div
                                style="font-size:16px;box-sizing:border-box;width:249.587px;min-height:1px;padding-right:15px;padding-left:15px;max-width:33.3333%">
                                <p style="box-sizing:border-box;margin-top:0px;margin-bottom:0px;font-size:12px">Invoice
                                    No.: #'.$order->order_id.'</p>
                                <p style="box-sizing:border-box;margin-top:0px;margin-bottom:0px;font-size:12px">Invoice
                                    Date: '.$specificDate = strtotime($order->processed_date);
                                   echo date("d M Y", $specificDate).'</p>
                            </div>
                            <div
                                style="font-size:16px;box-sizing:border-box;width:249.587px;min-height:1px;padding-right:15px;padding-left:15px;max-width:33.3333%">
                                <p style="box-sizing:border-box;margin-top:0px;margin-bottom:0px;font-size:12px">GSTIN
                                    No.:
                                    07AANCP3341F1ZG</p>
                                <p style="box-sizing:border-box;margin-top:0px;margin-bottom:0px;font-size:12px">PAN: AANCP3341F</p>
                            </div>
                        </div>
                        <div
                            style="box-sizing:border-box;display:flex;color:rgb(33,37,41);font-family:RobotoLR,Arial,sans-serif;font-size:16px;border-top:1px solid gray;margin-top:0.5rem;padding-top:0.5rem">
                            <div
                                style="box-sizing:border-box;width:249.587px;min-height:1px;padding-right:15px;padding-left:15px;max-width:33.3333%">
                                <p
                                    style="box-sizing:border-box;margin-top:0px;margin-bottom:0px;font-size:14px;font-weight:600">
                                    Sold by</p>
                                <p
                                    style="box-sizing:border-box;margin-top:0px;margin-bottom:0px;font-size:12px;font-weight:600">
                                    Myfirstoys</p>
                                <p style="box-sizing:border-box;margin-top:0px;margin-bottom:1rem;font-size:12px">Myfirstoys.com, A-20, Rama Park Road, Rama Park, Block A, Rama Park, Uttam Nagar, Delhi, 110059</p>
                            </div>
                            <div
                                style="box-sizing:border-box;width:249.587px;min-height:1px;padding-right:15px;padding-left:15px;max-width:33.3333%">
                                <p
                                    style="box-sizing:border-box;margin-top:0px;margin-bottom:0px;font-size:14px;font-weight:600">
                                    Shipping Address</p>
                                <p
                                    style="box-sizing:border-box;margin-top:0px;margin-bottom:0px;font-size:12px;font-weight:600">'.$order->user_firstname.' '.$order->user_lastname.'</p>
                                <p style="box-sizing:border-box;margin-top:0px;margin-bottom:1rem;font-size:12px">'.$order->street_name.', '.$order->landmark.', '.$order->city_name.'-'.$order->pincode.', '.$order->country.'</p>
                            </div>
                            <div
                                style="box-sizing:border-box;width:249.587px;min-height:1px;padding-right:15px;padding-left:15px;max-width:33.3333%">
                                <p
                                    style="box-sizing:border-box;margin-top:0px;margin-bottom:0px;font-size:14px;font-weight:600">
                                    Billing Address</p>
                                <p
                                    style="box-sizing:border-box;margin-top:0px;margin-bottom:0px;font-size:12px;font-weight:600">'.$order->user_firstname.' '.$order->user_lastname.'</p>
                                <p style="box-sizing:border-box;margin-top:0px;margin-bottom:1rem;font-size:12px">'.$order->street_name.', '.$order->landmark.', '.$order->city_name.'-'.$order->pincode.', '.$order->country.'</p>
                            </div>
                        </div>
                        <div
                            style="box-sizing:border-box;display:flex;color:rgb(33,37,41);font-family:RobotoLR,Arial,sans-serif;font-size:16px">
                            <div
                                style="box-sizing:border-box;width:748.8px;min-height:1px;padding-right:15px;padding-left:15px;max-width:100%">
                                <table
                                    style="border-collapse:collapse;width:718.8px;max-width:100%;margin-bottom:1rem;background-color:transparent;border:1px solid rgb(222,226,230)">
                                    <thead style="box-sizing:border-box">
                                        <tr style="box-sizing:border-box">
                                            <th
                                                style="box-sizing:border-box;text-align:inherit;padding:0.75rem;vertical-align:bottom;border-width:1px 1px 2px;border-style:solid;border-color:rgb(222,226,230);font-size:12px">
                                                Product</th>
                                            <th
                                                style="box-sizing:border-box;text-align:inherit;padding:0.75rem;vertical-align:bottom;border-width:1px 1px 2px;border-style:solid;border-color:rgb(222,226,230);font-size:12px">
                                                Description</th>
                                            <th
                                                style="box-sizing:border-box;text-align:inherit;padding:0.75rem;vertical-align:bottom;border-width:1px 1px 2px;border-style:solid;border-color:rgb(222,226,230);font-size:12px">
                                                Qty</th>
                                            <th
                                                style="box-sizing:border-box;text-align:inherit;padding:0.75rem;vertical-align:bottom;border-width:1px 1px 2px;border-style:solid;border-color:rgb(222,226,230);font-size:12px">
                                                Gross Amount</th>
                                            <th
                                                style="box-sizing:border-box;text-align:inherit;padding:0.75rem;vertical-align:bottom;border-width:1px 1px 2px;border-style:solid;border-color:rgb(222,226,230);font-size:12px">
                                                Discount</th>
                                            <th
                                                style="box-sizing:border-box;text-align:inherit;padding:0.75rem;vertical-align:bottom;border-width:1px 1px 2px;border-style:solid;border-color:rgb(222,226,230);font-size:12px">
                                                Taxable Value</th>
                                            <th
                                                style="box-sizing:border-box;text-align:inherit;padding:0.75rem;vertical-align:bottom;border-width:1px 1px 2px;border-style:solid;border-color:rgb(222,226,230);font-size:12px">
                                                Total</th>
                                        </tr>
                                    </thead>
                                    <tbody style="box-sizing:border-box">
                                        <tr style="box-sizing:border-box">
                                            <td
                                                style="box-sizing:border-box;padding:0.75rem;vertical-align:top;border:1px solid rgb(222,226,230);font-size:12px">'.$order->product_name.'</td>
                                            <td
                                                style="box-sizing:border-box;padding:0.75rem;vertical-align:top;border:1px solid rgb(222,226,230);font-size:12px">
                                                GST: 18%</td>
                                            <td
                                                style="box-sizing:border-box;padding:0.75rem;vertical-align:top;border:1px solid rgb(222,226,230);font-size:12px">'.$order->product_count.'</td>
                                            <td
                                                style="box-sizing:border-box;padding:0.75rem;vertical-align:top;border:1px solid rgb(222,226,230);font-size:12px">'.$order->product_value.'</td>
                                            <td
                                                style="box-sizing:border-box;padding:0.75rem;vertical-align:top;border:1px solid rgb(222,226,230);font-size:12px">
                                                ₹'.$order->discount.'</td>
                                            <td
                                                style="box-sizing:border-box;padding:0.75rem;vertical-align:top;border:1px solid rgb(222,226,230);font-size:12px">
                                                ₹'.$order->estimated_gst.'</td>
                                            <td
                                                style="box-sizing:border-box;padding:0.75rem;vertical-align:top;border:1px solid rgb(222,226,230);font-size:12px">
                                                ₹'.$order->amount.'</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="yj6qo"></div>
                    <div class="adL">
                    </div>
                </div>
            </div>
            <div class="hi"></div>
            <div class="WhmR8e" data-hash="0"></div>
        </div>
        <div style="width:100%;background-color:#e4e3e5;padding-bottom:10px">

            <p
                style="Margin-bottom:0px;Margin-top:0px;text-align:center;background-color:#e4e3e5;color:#707070;line-height:34px">
                If you have any questions feel free message us at <br> <a href="mailto:contact@myfirstoys.com"
                    target="_blank">contact@<span class="il">Myfirstoys</span>.com</a></p>
            <p
                style="Margin-bottom:30px;Margin-top:30px;background-color:#e4e3e5;color:#707070;padding-bottom:0px;text-align:center">
                Copyright © <span class="il">Myfirstoys</span>.com | All Rights Reserved.
            </p>
            <div class="yj6qo"></div>
            <div class="adL">
            </div>
        </div>
        <div class="adL">
        </div>
    </div>
    <div class="adL">
    </div>
</div>';
						
			$email = \Config\Services::email();			
			$email->setTo($order->email);
			$email->setFrom('contact@myfirstoys.com', 'Order Invoice');			
			$email->setSubject($subject);
			$email->setMessage($message);
			if($email->send()){				
				$mailstat = 1;				
			 }else {				 
				//$data = $email->printDebugger(['headers']);
				//print_r($data);
				$mailstat = 2;				
			}
			
			return $mailstat;
		 
	 }	
	 
	

}
