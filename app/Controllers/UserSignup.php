<?php 
namespace App\Controllers;  
use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\UsermetaModel;
  
class UserSignup extends Controller
{
    public function index()
    {
        helper(['form']);
        $data = [];
		$socialdata = [];
        echo view('web/signup', $data);
    }
  
    public function generateRandomString($length = 25) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
    }

	
	
	public function continues(){  		
		
        helper(['form']);		
        $rules = [
            'user_firstname'          => 'required|min_length[2]|max_length[20]',
			'user_country_code'          => 'required|min_length[1]|max_length[5]',
			'contact'          => 'required|min_length[10]|max_length[10]|is_unique[mft_users.user_contact]',
            'email'          => 'required|min_length[5]|max_length[60]|valid_email|is_unique[mft_users.user_email]',
            'password'          => 'trim|required|min_length[8]|max_length[25]'            
        ];
          
        if($this->validate($rules)){			 
			 
			$session = session();
			$userModel = new UserModel();
			$usermetaModel = new UsermetaModel();
			helper('text');			
			$userid = random_string('alnum',6);
			
            $data = [
                'user_type'        => '1',
				'userid'           => $userid,
				'user_pass'        => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
				'user_firstname'   => $this->request->getVar('user_firstname'),
				'user_country_code'  => $this->request->getVar('user_country_code'),
				'user_contact'     => $this->request->getVar('contact'),
                'user_email'       => $this->request->getVar('email'),
				'date_created'     => date('Y-m-d H:i:s'),
				'active_status'    => '1'
                
            ];			
	
            $userModel->save($data);
			$insert_id = $userModel->getInsertID();
			
			if(!empty( $this->request->getVar('social_id') )){
				
				if($this->request->getVar('social_type') == 'google'){
					
					$socialid_type = 'google_id';
					$socialid = $this->request->getVar('social_id');
					
				}else{
					
					$socialid_type = 'fb_id';
					$socialid = $this->request->getVar('social_id');
				}
				
			}else{
				
					// no social values available 
					$socialid_type = 'fb_id';
					$socialid = '';
				
			}
			
			$user_meta = [			       
				   'user_id' => $userid,
				   'user_int_id'  => $insert_id,
				   $socialid_type => $socialid			   
		    ];			
			
			$usermetaModel->save($user_meta);
			
			// create otp for new user registration
			$newotp = mt_rand(100000, 999999);
			$verifyvalues = [
			   'regiotp' => $newotp,
			   'user_int_id' => $insert_id,
			   'user_id' => $userid
			];			
			$session->set($verifyvalues);
 		   // verify otp		   
		   $this->otptemplate($newotp, $this->request->getVar('contact'), $this->request->getVar('email'));
		   
		   return redirect()->to(base_url().'/useraccount/register/verify-account?acn=confirm');				  

			
        }else{
			
            if(!empty( $this->request->getVar('social_id') )){
			    $socialdata = [
				   'social_type' => $this->request->getVar('social_type'),
				   'social_id' => $this->request->getVar('social_id')
				];
			}else{
			    $socialdata = [
				   'social_type' => '',
				   'social_id' => ''
				];
			}
			
			$session = session();
			$session->set($socialdata);
			
			$data['validation'] = $this->validator;
            echo view('web/signup', $data);
        }
          
    }
	
	
	
	public function verifyaccount(){
		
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
				$where = "user_id = '$user_int_id' AND userid = '$user_id'";
				$data = $userModel->where($where)->first();      
				  if($data){
					$ses_data = [
						'social_login_type'  => 'system',
						'login_type'         => 'customer',
						'userid'         => $data['userid'],
						'user_iid'       => $data['user_id'],
						'user_firstname' => $data['user_firstname'],
						'user_contact'   => $data['user_contact'],
						'user_email'     => $data['user_email'],
						'isLoggedIn'     => TRUE
					];
					$session->set($ses_data);				
				return redirect()->to(base_url());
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
		 
			// send sms
			if( ip_info("Visitor", "Country Code") == 'IN' ){
				//			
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
				
			}
			
			
			// send email			
			$subject = 'One Time Password (OTP) for Login';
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
                                            height="69" border="0" style="display:block" class="CToWUd"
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
				//$data = $email->printDebugger(['headers']);
				//print_r($data);
				$mailstat = 2;				
			}
			
			return $mailstat;
		 
	 }	
  
}