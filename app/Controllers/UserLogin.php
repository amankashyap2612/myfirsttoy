<?php 
namespace App\Controllers;  
use CodeIgniter\Controller;
use App\Models\UserModel;
  
class UserLogin extends Controller
{
    public function index()
	   {
        
		$session = session();
		if(!empty($session->get('login_type')) && $session->get('login_type')=='customer'){
			return redirect()->to(base_url());
		}
		
		helper(['form']);
        echo view('web/login');
		
    }	 
	 
	 
	 // resend otp
	 public function resendotp(){
		 
		$session = session();
		$regiotp = $session->get('regiotp');
		$user_int_id = $session->get('user_int_id');
		$user_id = $session->get('user_id');		
		$this->otptemplate($regiotp, $user_int_id, $user_id);
				 
		$output = array('status' => 1, 'message' => $regiotp.$user_id, 'token' => csrf_hash());		 
		echo json_encode($output);
		 
	 }
	 
	 
	
	// social login
	public function sociallogin(){
		 
		$request = service('request');
		$social_logintype = $this->request->getPost('social_logintype');
		$socialid = $this->request->getPost('socialid');
		$fname = $this->request->getPost('fname');
		$lname = $this->request->getPost('lname');
		$email = $this->request->getPost('email');
		
		// check details
        $session = session();
        $userModel = new UserModel();
		$where = "user_email = '$email'";
		$data = $userModel->where($where)->first();      
          if($data){
            // last login  
            $updateData = ['last_login' => date('Y-m-d H:i:s'),];
            $updated = $userModel->update($data['user_id'], $updateData);
                $ses_data = [
					'social_login_type'  => $social_logintype,
					'login_type'         => 'customer',
					'userid'         => $data['userid'],
					'user_id'       => $data['user_id'],
					'user_firstname' => $data['user_firstname'],
					'user_profile_pic'   => $data['user_profile_pic'],
					'user_contact'   => $data['user_contact'],
					'user_email'     => $data['user_email'],
                    'isLoggedIn'     => TRUE
                ];
                $session->set($ses_data);				
                return base_url(); 
				           
            }else{
				
                // redirect with details to registration
				return base_url().'/useraccount/register?ufname='.$fname.'&uemail='.$email.'&slogtype='.$social_logintype.'&solid='.$socialid.'&acn=continue';	       

            }	
			
	}
	
	
		
  
    public function validatelogin()
    {
        
		$session = session();
        $userModel = new UserModel();
        $userid = $this->request->getVar('userid');
		$reurl = $this->request->getVar('reurl');        		
		$where = "user_email = '$userid' OR user_contact = '$userid'";
		$data = $userModel->where($where)->first();    
        if($data){
			
			// create otp for new user registration
			$newotp = mt_rand(100000, 999999);
			$verifyvalues = [
			   'regiotp' => $newotp,
			   'user_int_id' => $data['user_id'],
			   'user_id' => $data['userid']
			];			
			$session->set($verifyvalues);			
			$this->otptemplate($newotp, $data['user_contact'], $data['user_email']);
			
			$output = array('status' => 1, 'message' => '<div class="border border-success px-2 py-1 mb-2">
			      <i class="fas fa-info-circle text-success"></i> <strong class="text-danger">Success!</strong>
                  <small>wait!</small></div>', 'token' => csrf_hash(), 'otp' => $newotp );
				  
			echo json_encode($output); 

        }else{
				  
			$output = array('status' => 2, 'message' => '<div class="border border-danger px-2 py-1 mb-2">
			      <i class="fas fa-info-circle text-danger"></i> <strong class="text-danger">Error!</strong>
                  <small>Invalid Email Id/Mobile number!</small></div>', 'token' => csrf_hash());
				  
			echo json_encode($output);

        }
    }
	
	
	public function loginwithotp(){
		
		// otp login
		$session = session();
		$userModel = new UserModel();
		helper(['form','text']);
					
		$regiotp = $session->get('regiotp');
		$user_int_id = $session->get('user_int_id');
		$user_id = $session->get('user_id');
		$reurl = $this->request->getVar('reurl');
		
		if(!empty($this->request->getVar('otp[]'))){
		
			$recieved_otp = $this->request->getVar('otp[]');		
			$newotp = '';
			foreach ($recieved_otp as $value) {
			   $newotp .= $value;
			}
			
			if($newotp == $regiotp){
								
				// redirect user to dashboard
				$where = "user_id = '$user_int_id' AND userid = '$user_id'";
				$data = $userModel->where($where)->first();      
				  if($data){
				      $updateData = ['last_login' => date('Y-m-d H:i:s'),];
                    $updated = $userModel->update($data['user_id'], $updateData);
					$ses_data = [
						'social_login_type'  => 'system',
						'login_type'         => 'customer',
						'userid'         => $data['userid'],
						'user_id'       => $data['user_id'],
						'user_firstname' => $data['user_firstname'],
						'user_profile_pic'   => $data['user_profile_pic'],
						'user_contact'   => $data['user_contact'],
						'user_email'     => $data['user_email'],
						'isLoggedIn'     => TRUE
					];
					$session->set($ses_data);
									
                if(!empty($reurl)){return redirect()->to($reurl);}
				
				$output = array('status' => 1, 'message' => '<div class="border border-success px-2 py-1 mb-2">
					  <i class="fas fa-info-circle text-success"></i> <strong class="text-success">Success!</strong>
					  </div>', 'token' => csrf_hash());
					  
				echo json_encode($output);					
				}
				
			}else{
				
				// incorrect otp
				$output = array('status' => 2, 'message' => '<div class="border border-danger px-2 py-1 mb-2">
					  <i class="fas fa-info-circle text-danger"></i> <strong class="text-danger">Error!</strong>
					  <small>Incorrect OTP</small></div>', 'token' => csrf_hash());
					  
				echo json_encode($output);				
				
			}
		
		}	
		
	}
	
	
	
	public function loginwithpassword(){
		
		// otp password
        $session = session();
        $userModel = new UserModel();
		$user_int_id = $session->get('user_int_id');
		$user_id = $session->get('user_id');		
        $password = $this->request->getVar('password');        		
		$where = "user_email = '$user_id' OR user_contact = '$user_id' OR userid = '$user_id'";
		$data = $userModel->where($where)->first();
      
        if($data){
			
            $pass = $data['user_pass'];
            $authenticatePassword = password_verify($password, $pass);
            if($authenticatePassword){
                $updateData = ['last_login' => date('Y-m-d H:i:s'),];
                $updated = $userModel->update($data['user_id'], $updateData);
                $ses_data = [
					'social_login_type'  => 'system',
					'login_type'         => 'customer',
					'userid'         => $data['userid'],
					'user_id'       => $data['user_id'],
					'user_firstname' => $data['user_firstname'],
					'user_profile_pic'   => $data['user_profile_pic'],
					'user_contact'   => $data['user_contact'],
					'user_email'     => $data['user_email'],
                    'isLoggedIn'     => TRUE
                ];
                $session->set($ses_data);
				
                if(!empty($reurl)){return redirect()->to($reurl);}
				echo 1;
            
            }else{
				
				$output = array('status' => 2, 'message' => '<div class="border border-danger px-2 py-1 mb-2">
					  <i class="fas fa-info-circle text-danger"></i> <strong class="text-danger">Error!</strong>
					  <small>Incorrect password</small></div>', 'token' => csrf_hash());
					  
				echo json_encode($output);
				
            }
			
        }else{
			
				$output = array('status' => 2, 'message' => '<div class="border border-danger px-2 py-1 mb-2">
					  <i class="fas fa-info-circle text-danger"></i> <strong class="text-danger">Error!</strong>
					  <small>Unable to login</small></div>', 'token' => csrf_hash());
					  
				echo json_encode($output);
			
		}
		
	}
	
	// password recovery
	public function retrievepassword(){
		
        $userModel = new UserModel();
		helper('text');
        $userid = $this->request->getVar('userid');        		
		$where = "user_email = '$userid'";
		$data = $userModel->where($where)->first();    
        if($data){
			
			// reset password and send mail            		
			$new_password = random_string('alnum',8);
			$uid = $data['user_id'];
			$userid = $data['userid'];
			$user_firstname = $data['user_firstname'];
			$user_email = $data['user_email'];
						
			$data = ['user_pass' => password_hash($new_password, PASSWORD_DEFAULT)];
			$userModel->update($uid, $data);
			
			$this->sendnewpassword($user_firstname,$user_email,$new_password);
			
			$output = array('status' => 1, 'message' => '<div class="border border-success px-2 py-1 mb-2">
			      <i class="fas fa-info-circle text-success"></i> <strong class="text-success">Success!</strong>
                  <small>new password sent successfully</small></div>', 'token' => csrf_hash() );
				  
			echo json_encode($output); 

        }else{
				  
			$output = array('status' => 2, 'message' => '<div class="border border-danger px-2 py-1 mb-2">
			      <i class="fas fa-info-circle text-danger"></i> <strong class="text-danger">Error!</strong>
                  <small>Given email id not registered!</small></div>', 'token' => csrf_hash());
				  
			echo json_encode($output);

        }
		
	}
	
	
	// email new password
	public function sendnewpassword($user_firstname,$user_email,$new_password){
		
		  $subject = 'Myfirstoys.com: Password Recovery';
		  $message = '<div style="border:solid 1px #ccc;padding:25px;margin:15px">
		  <p align="center" style="padding:15px 0 30px 0"><img src="https://www.myfirstoys.com/assets/imgs/mft-logo-eng.png"></p>
		  <p><strong>Dear '.$user_firstname.'!</strong></p>
		  <p>We have received new password request for account associated with your email id on myfirstoys.com</p>
		  <p>Your new password is <strong>'.$new_password.'</strong> to access Myfirstoys account.</p>
		  <p>Please do not disclose/share your password with anyone, and change your password after login in your account asap, for the security reasons.</p>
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
			  $mailstat = 2;
			  
		  }			
		  return $mailstat;
		
	}
	
	
	// otp template
	public function otptemplate($otp, $user_contact, $user_email){		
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
			 
		 
			// send sms messages
			if( ip_info("Visitor", "Country Code") == 'IN' ){
										
				$apiKey = urlencode('NzQ3NzczNWE3NjUyNmY2YTZhMzI3NTZhNTg2YTU0NjU=');
				$numbers = array( '91'.$user_contact);
				$sender = urlencode('FTYOTP');
				$message = rawurlencode('Dear user your OTP is '.$otp.' for myfirstoys, do not share with anyone - Myfirstoys.com');
							
				$numbers = implode(',', $numbers);
				$data = array('apikey' => $apiKey, 'numbers' => $numbers, "sender" => $sender, "message" => $message, "test" => false);
				$ch = curl_init('https://api.textlocal.in/send/');
				curl_setopt($ch, CURLOPT_POST, true);
				curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				$response = curl_exec($ch);
				curl_close($ch);
				
			}else{
				
                $msg = 'Dear user your OTP is '.$otp.' for myfirstoys, do not share with anyone - Myfirstoys.com';
                $data = array('recipient' => $user_contact, 'msg' => $msg);
				$ch = curl_init(base_url().'/msg.php?acn=sendit/');
				curl_setopt($ch, CURLOPT_POST, true);
				curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				$response = curl_exec($ch);
				curl_close($ch);		
				
			};
			
			// send email			
			$subject = 'One time password for Myfirstoys login';
				$message = ' <table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
        <tbody>
            <tr>
                <td align="center" valign="top" bgcolor="#FFFFFF" style="padding:20px 10px 20px 10px">
                    <table width="400" border="0" cellspacing="0" cellpadding="0" style="border:solid #eaeaea 1px">
                        <tbody>
                            <tr>
                                <td height="140" align="center" valign="middle"><a
                                        href="https://www.myfirstoys.com"
                                        target="_blank"
                                        data-saferedirecturl="https://www.google.com/url?q=https://www.myfirstoys.com/assets/imgs/mft_logo_new.png"><img
                                            src="https://www.myfirstoys.com/assets/imgs/mft_logo_new.png"
                                            alt="Myfirstoys.com | A Myfirstoys big store for little ones"
                                            title="Myfirstoys.com | A Myfirstoys big store for little ones" width="129"
                                            height="49" border="0" style="display:block" class="CToWUd"
                                            data-bit="iit"></a></td>
                            </tr>
                            <tr>
                                <td align="center" valign="top" style="padding:10px">
                                    <p style="margin:0px;text-align:left"><span style="font-size:13.3333px">Dear
                                            Customer,</span></p>
                                    <p style="margin:0px;text-align:left"><span style="font-size:13.3333px"><br>
                                        </span></p>
                                    <p style="margin:0px;text-align:left"><span
                                            style="font-size:13.3333px">'.$otp.'-&nbsp;</span><span
                                            style="font-family:segoe ui,helvetica neue,apple color emoji,segoe ui emoji,helvetica,arial,sans-serif;font-size:14px">Use&nbsp;this&nbsp;OTP&nbsp;to
                                            access Myfirstoys account.</span></p>
                                    <p style="margin:0px;text-align:left"><span
                                            style="font-family:segoe ui,helvetica neue,apple color emoji,segoe ui emoji,helvetica,arial,sans-serif;font-size:14px"><br>
                                        </span></p>
                                    <p style="margin:0px;text-align:left"><span style="font-size:13.3333px">This OTP is
                                            valid for 5 minutes or 1 successful attempt whichever is earlier. Please
                                            note, this OTP is valid only for this transaction and cannot be used for any
                                            other transaction.</span></p>
                                    <p style="margin:0px;text-align:left"><span style="font-size:13.3333px"><br>
                                        </span></p>
                                    <p style="margin:0px;text-align:left"><span style="font-size:13.3333px">Please do
                                            not disclose/share your OTP with anyone for the security reasons.</span></p>
                                    <p style="margin:0px;text-align:left"><span style="font-size:13.3333px"><br>
                                        </span></p>
                                    <p style="margin:0px;text-align:left"><span style="font-size:13.3333px">Thank you
                                            for shopping with Myfirstoys.com</span></p>
                                    <p style="margin:0px;text-align:left"><span style="font-size:13.3333px"><br>
                                        </span></p>
                                    <p style="margin:0px;text-align:left"><br>
                                    </p>
                                    <p style="margin:0px;text-align:left"><span style="font-size:13.3333px">Best
                                            Regards,</span></p>
                                    <p style="margin:0px;text-align:left"><span style="font-size:13.3333px">Team
                                            Myfirstoys</span></p><br>
                                </td>
                            </tr>
                            <tr>
                                <td height="20"></td>
                            </tr>
                            <tr>
                                <td align="center" valign="top">
                                    <table width="400" border="0" cellspacing="0" cellpadding="0">
                                        <tbody>
                                            <tr>
                                                <td align="center" valign="top" bgcolor="#f3f3f3">
                                                    <table width="370" border="0" cellspacing="0" cellpadding="0">
                                                        <tbody>
                                                            <tr>
                                                                <td height="25"></td>
                                                            </tr>
                                                            <tr>
                                                                <td height="45" align="center" valign="middle"><a
                                                                        href="http://www.Myfirstoys.com/shippingpolicy"
                                                                        target="_blank"
                                                                        data-saferedirecturl="https://www.google.com/url?q=http://www.Myfirstoys.com/shippingpolicy&amp;source=gmail&amp;ust=1706411467493000&amp;usg=AOvVaw04ER7ywVzes4inyyRsRWNt"><img
                                                                            src="https://ci3.googleusercontent.com/meips/ADKq_NYEPptXfI1hovNJelxakXsft0-bI_QelvCMUkMvNagm3IyghvMZjTGnG335cJyNs2Sh1JRRkGV__PNeu0xzmWPEYpJZ8P_M-uVVvMVMj-WkwxMk9-msLU32Ztxw_8FzsU_Zm7SGihcC8pAg=s0-d-e1-ft#http://cdn.fcglcdn.com/BrainBees/emails/pdt/2019/04/6f413341/images/email-sameday.jpg"
                                                                            alt="Same &amp; Next Day Delivery"
                                                                            title="Same &amp; Next Day Delivery"
                                                                            width="202" height="22" border="0"
                                                                            style="display:block" class="CToWUd"
                                                                            data-bit="iit"></a></td>
                                                            </tr>
                                                            <tr>
                                                                <td align="center" valign="top"
                                                                    style="font-family:arial,helvetica,sans-serif;font-size:14px;font-weight:normal;text-decoration:none;color:#484848;line-height:1.5em">
                                                                    For any further assistance or queries please <a
                                                                        href="https://www.Myfirstoys.com"
                                                                        target="_blank"
                                                                        data-saferedirecturl="https://www.google.com/url?q=https://www.Myfirstoys.com/contactus&amp;source=gmail&amp;ust=1706411467493000&amp;usg=AOvVaw1tehOa9MKPPSDGxM9AEevM">Contact
                                                                        us</a>.</td>
                                                            </tr>
                                                            <tr>
                                                                <td height="25"></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>';
						
			$email = \Config\Services::email();			
			$email->setTo($user_email);
			$email->setFrom('contact@myfirstoys.com', 'One Time Password (OTP) for Login');			
			$email->setSubject($subject);
			$email->setMessage($message);
			if($email->send()){				
				$mailstat = 1;
			 }else {				 
				// $data = $email->printDebugger(['headers']);
				// print_r($data);
				$mailstat = 2;				
			}			
			return $mailstat;		 
	 }	
	
}