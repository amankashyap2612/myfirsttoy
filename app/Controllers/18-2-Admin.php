<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\AdminModel;
use App\Models\VendorModel;
use App\Models\UserModel;
use App\Models\PagesModel;
use App\Models\EmailModel;
use App\Models\AppsettingModel;
use App\Models\CategoryModel;
use App\Models\BrandModel;
use App\Models\BannerModel;
use App\Models\ProductModel;
use App\Models\ProductmetaModel;
use App\Models\MenuModel;
use App\Models\HomepageModel;


class Admin extends BaseController
{
	  
    public function index()
    {
		
		$session = session();
		if(!empty($session->get('login_type')) && $session->get('login_type')=='admin'){
			return redirect()->to(base_url().'/admin/dashboard');
		}
		        
		// login form
		helper(['form']);
        $data = [];
        echo view('admin/admin', $data);		

    }
	
	// admin login	
	public function validatelogin()
	
    {			 
	$session = session();
	$adminModel = new AdminModel();
	$userid = $this->request->getVar('userid');
	$password = $this->request->getVar('password');		
	$where = "user_email = '$userid' OR user_id = '$userid'";
	$data = $adminModel->where($where)->first();			

	if($data){				
		$pass = $data['user_pass'];
		$authenticatePassword = password_verify($password, $pass);
		if($authenticatePassword){
			
			
			// update last login
			$admin_id = 1;
			$dt_lup = ['last_login' => date('Y-m-d H:i:s'),];
			$adminModel->update($admin_id, $dt_lup);			
			
			$session_data = [
				'login_type'     => 'admin',
				'user_iid'       => $data['admin_id'],
				'userid'         => $data['user_id'],						
				'user_firstname' => $data['user_name'],
				'user_contact'   => $data['user_contact'],
				'user_email'     => $data['user_email'],
				'user_profile_pic'     => $data['user_profile_pic'],
				'user_role'     => $data['user_role'],
				'isLoggedIn'     => TRUE
			];			
			$session->set($session_data);											
			
			if( $session->get('login_type') == 'admin'){
				return redirect()->to(base_url().'/admin/dashboard');						
			}
		
		}else{
			
			 $data['validation'] = 'Incorrect password!';
			 echo view('/admin/admin', $data);
		}
		
	}else{
					
		$data['validation'] = 'Userid/Email does not exist.';
		echo view('/admin/admin', $data);				
	};		
         
    }		
	
	
	// list pages 
	public function view($page){	
		
		
		// check user access
		$session = session();
		if(empty($session->get('login_type')) || $session->get('login_type') !== 'admin'){
			return redirect()->to(base_url().'/admin');
		}		
		
		
		if($page=='logout'){

		    $session = session();
		    $session->destroy();
		    return redirect()->to(base_url().'/admin');

		
		}elseif($page=='dashboard'){

		     $head = ['pagetitle'=>'Dashboard'];
			 echo view('admin/include/header',$head);
			 echo view('admin/dashboard');
			 echo view('admin/include/footerdashboard');
		
		
		// profile image upload by ajax
		}elseif($page=='profile-upload'){
			
				$adminModel = new AdminModel();
				$request = service('request');
				helper(['form', 'url']);
				
				$upload_dir = $this->request->getVar('upload_dir');
													 
				$validateImage = $this->validate([
					'file' => [
						'uploaded[file]',
						'mime_in[file, image/png, image/jpg,image/jpeg, image/gif]',
						'max_size[file, 4096]',
					],
				]);
			
				$response = [
					'success' => false,
					'data' => '',
					'msg' => "Image could not upload",
					'csrf_name' => csrf_token(),
					'csrf_token' => csrf_hash()
				];
				
				if ($validateImage) {
					
					$imageFile = $this->request->getFile('file');
					
					if(ENVIRONMENT=='development'){
						$imageFile->move('C:/xampp/htdocs/myfirstoys/uploads/users/'.$upload_dir);
					}else{
					    $imageFile->move('/home/customer/www/myfirstoys.com/public_html/uploads/users/'.$upload_dir);
					}
									
					$response = [
						'success' => true,
						'data' => $imageFile->getClientName(),
						'msg' => "Image successfully uploaded",
						'csrf_name' => csrf_token(),
					    'csrf_token' => csrf_hash()
					];
				}
				return $this->response->setJSON($response);
			
			// end file upload func
			
		// Image/attachment upload by ajax
		}elseif($page=='upload'){
			
				$request = service('request');
				helper(['form', 'url']);
				
				$upload_dir = $this->request->getVar('upload_dir');													 
				$validateImage = $this->validate([
					'file' => [
						'uploaded[file]',
						'mime_in[file, image/png, image/jpg,image/jpeg, image/gif]',
						'max_size[file, 4096]',
					],
				]);
			
				$response = [
					'success' => false,
					'data' => '',
					'msg' => "Upload failed!",
					'csrf_name' => csrf_token(),
					'csrf_token' => csrf_hash()
				];
				
				if ($validateImage) {
					
					$imageFile = $this->request->getFile('file');
					
					if(ENVIRONMENT=='development'){
						$imageFile->move('C:/xampp/htdocs/myfirstoys/uploads/'.$upload_dir);
					}else{
					    $imageFile->move('/home/customer/www/myfirstoys.com/public_html/uploads/'.$upload_dir);
					}
									
					$response = [
						'success' => true,
						'data' => $imageFile->getClientName(),
						'msg' => "Upload successfull",
						'csrf_name' => csrf_token(),
					    'csrf_token' => csrf_hash()
					];
				}
				return $this->response->setJSON($response);
			
			// end file upload func			
				
			
		}elseif($page=='profile-settings'){

			 $adminModel = new AdminModel();
			 $session = session();
			 $user_iid = $session->get('user_iid');
			 $where = "admin_id = '$user_iid'";
			 $data['admindata'] = $adminModel->where($where)->first();
					     
			 $head = ['pagetitle'=>'Profile settings'];
			 echo view('admin/include/header',$head);
			 echo view('admin/profile-settings',$data);
			 echo view('admin/include/footer');
			 
		
		// admin section start
		}elseif($page == 'admins'){
			
			// get action
			$adminModel = new AdminModel();
			$action = $this->request->getVar('action');
			if($action == 'add-new'){				

				// add new admins
				$request = service('request');
								
				if(!empty($this->request->getVar('submit')) && $this->request->getVar('submit')=='Create user'){					
					
					if($this->request->getVar('active_status')==1){					
					   $active_status = 1;
					}else{
						$active_status = 2;
					}					
					helper('text');				
					$data = [
					'user_profile_pic' => $this->request->getVar('user_profile_pic'),
					'user_id'  => random_string('alnum',6),
					'user_name'  => $this->request->getVar('user_name'),
					'user_email'  => $this->request->getVar('user_email'),
					'user_contact'  => $this->request->getVar('user_contact'),
					'user_role'  => $this->request->getVar('user_role'),
					'user_pass'  => password_hash($this->request->getVar('user_pass'), PASSWORD_DEFAULT),
					'date_created' => date('Y-m-d H:i:s'),
					'active_status' => $active_status,
					];
					$adminModel->insert($data);
					
					helper(['form']);
					$head = ['pagetitle'=>'Add new admin'];
					$viewtype = ['viewtype' => 'add-new','title' => 'Add admin','message' => 'User created successfully!'];
					echo view('admin/include/header',$head);
					echo view('admin/admins',$viewtype);
					echo view('admin/include/footer');
										
					
				}else{
										
					
					helper(['form']);
					$head = ['pagetitle'=>'Add new admin'];
					$viewtype = ['viewtype' => 'add-new'];
					echo view('admin/include/header',$head);
					echo view('admin/admins',$viewtype);
					echo view('admin/include/footer');					
				
				}
				
				
			}elseif($action == 'edit-user'){
				
				// edit/update admins
				if(!empty($this->request->getVar('submit')) && $this->request->getVar('submit')=='Update user'){
				
					$adminModel = new AdminModel();
					$request = service('request');
					helper(['form']);					
					helper('text');
					if($this->request->getVar('active_status')==1){					
					   $active_status = 1;
					}else{
						$active_status = 2;
					}
					
					$admin_id = $this->request->getVar('uid');					
									
					$user_data = [					
					'user_name'  => $this->request->getVar('user_name'),
					'user_email'  => $this->request->getVar('user_email'),
					'user_contact'  => $this->request->getVar('user_contact'),
					'user_profile_pic' => $this->request->getVar('user_profile_pic'),
					'user_role'  => $this->request->getVar('user_role'),
					'last_updated' => date('Y-m-d H:i:s'),
					'active_status' => $active_status,
					];
					
					if(!empty($this->request->getVar('user_pass'))){
						
						$newpass = password_hash($this->request->getVar('user_pass'), PASSWORD_DEFAULT);
						$user_data = ['user_pass' => $newpass,];
						
					}
	
					$result = $adminModel->update($admin_id, $user_data);
					if($result){ 
					  $message = '<div class="callout callout-success rounded-0 py-2">Details updated successfully!</div>';
					 }else{ 
					  $message = '<div class="callout callout-danger rounded-0 py-2">Record did not updated!</div>';
					}
					
					$where = "admin_id = '$admin_id'";
					$data['user'] = $adminModel->where($where)->first();
					$viewtype = ['viewtype' => 'edit-user','pagetitle' => 'Edit user','message' => $message];
					$datas = array_merge($viewtype, $data);
					echo view('admin/include/header',$viewtype);
					echo view('admin/admins',$datas);
					echo view('admin/include/footer');					
					
					
				}else{
				
				    $adminModel = new AdminModel();
					$request = service('request');
					helper(['form']);
					$uid = $this->request->getVar('uid');
					$where = "admin_id = '$uid'";
					$data['user'] = $adminModel->where($where)->first();
					$viewtype = ['viewtype' => 'edit-user','pagetitle' => 'Edit user','message' => ''];
					$datas = array_merge($viewtype, $data);
					echo view('admin/include/header',$viewtype);
					echo view('admin/admins',$datas);
					echo view('admin/include/footer');
								
				
				}
				
				
			}else{
				
				// get admin list				
				$adminModel = new AdminModel();				
				helper(['text','url']);
				// trash user
				if($this->request->getVar('do')=='trash-user'){
					
					$admin_id = $this->request->getVar('uid');
					$update_data = [
					  'active_status' => 3,
					];
					
					$result = $adminModel->update($admin_id, $update_data); 
					if($result){
					    $message = '<div class="callout callout-warning rounded-0 py-2">User archived successfully!</div>';
					}else{
						$message = '<div class="callout callout-danger rounded-0 py-2">Something went wrong!</div>';
					}
					
				}else{
					$message = '';
				};				
				
				$where = "active_status = 1 OR active_status = 2";
				$data['users'] = $adminModel->where($where)->orderBy('admin_id', 'ASC')->findAll();
			    $viewtype = ['viewtype' => 'admin-list','pagetitle' => 'Admin list', 'message' => $message ];
				$datas = array_merge($viewtype, $data);
				echo view('admin/include/header',$viewtype);
			    echo view('admin/admins', $datas);
			    echo view('admin/include/footer');
				
			}
				
		
		/* ------------------------- vendor func start ---------------------------------- */
				
		}elseif($page == 'vendor'){			
			
			
			$vendorModel = new VendorModel();
			$action = $this->request->getVar('action');
			
			if($action == 'add-new'){				

				// add new vendor
				$request = service('request');								
				if(!empty($this->request->getVar('submit')) && $this->request->getVar('submit')=='Create user'){					
					
					if($this->request->getVar('active_status')==1){					
					   $active_status = 1;
					}else{
						$active_status = 2;
					}					
					helper('text');				
					$data = [
					'user_profile_pic' => $this->request->getVar('user_profile_pic'),
					'vendor_uid'  => random_string('alnum',6),
					'vendor_name'  => $this->request->getVar('vendor_name'),
					'vendor_email'  => $this->request->getVar('vendor_email'),
					'vendor_contact'  => $this->request->getVar('vendor_contact'),
					'vendor_alt_contact'  => $this->request->getVar('vendor_alt_contact'),
					'vendor_pass'  => password_hash($this->request->getVar('vendor_pass'), PASSWORD_DEFAULT),
					'date_created' => date('Y-m-d H:i:s'),
					'active_status' => $active_status,
					];
					$result = $vendorModel->insert($data);
					if($result){ 
					  $message = '<div class="callout callout-success rounded-0 py-2">Vendor created successfully!</div>';
					 }else{ 
					  $message = '<div class="callout callout-danger rounded-0 py-2">Unable to create vendor!</div>';
					}					
					
					helper(['form']);
					$viewtype = ['viewtype' => 'add-new','pagetitle' => 'Add vendor','message' => $message];
					echo view('admin/include/header',$viewtype);
					echo view('admin/vendor',$viewtype);
					echo view('admin/include/footer');
										
					
				}else{
										
					
					helper(['form']);
					$viewtype = ['viewtype' => 'add-new','pagetitle' => 'Add vendor'];
					echo view('admin/include/header',$head);
					echo view('admin/vendor',$viewtype);
					echo view('admin/include/footer');					
				
				}
				
				
			}elseif($action == 'edit-user'){
				
				// edit/update vendor
				if(!empty($this->request->getVar('submit')) && $this->request->getVar('submit')=='Update user'){
				
					$vendorModel = new VendorModel();
					$request = service('request');
					helper(['form']);					
					helper('text');
					if($this->request->getVar('active_status')==1){					
					   $active_status = 1;
					}else{
						$active_status = 2;
					}
					
					$vendor_id = $this->request->getVar('uid');					
									
					$user_data = [					
					'vendor_name'  => $this->request->getVar('vendor_name'),
					'vendor_email'  => $this->request->getVar('vendor_email'),
					'vendor_contact'  => $this->request->getVar('vendor_contact'),
					'vendor_alt_contact'  => $this->request->getVar('vendor_alt_contact'),
					'user_profile_pic' => $this->request->getVar('user_profile_pic'),
					'last_updated' => date('Y-m-d H:i:s'),
					'active_status' => $active_status,
					];
					
					if(!empty($this->request->getVar('vendor_pass'))){
						
						$newpass = password_hash($this->request->getVar('vendor_pass'), PASSWORD_DEFAULT);
						$user_data = ['vendor_pass' => $newpass,];
						
					}
	
					$result = $vendorModel->update($vendor_id, $user_data);
					if($result){ 
					  $message = '<div class="callout callout-success rounded-0 py-2">Details updated successfully!</div>';
					 }else{ 
					  $message = '<div class="callout callout-danger rounded-0 py-2">Record did not updated!</div>';
					}
					
					$where = "vendor_id = '$vendor_id'";
					$data['user'] = $vendorModel->where($where)->first();
					$viewtype = ['viewtype' => 'edit-user','pagetitle' => 'Edit vendor','message' => $message];
					$datas = array_merge($viewtype, $data);
					echo view('admin/include/header',$viewtype);
					echo view('admin/vendor',$datas);
					echo view('admin/include/footer');					
					
					
				}else{
				
				    $vendorModel = new VendorModel();
					$request = service('request');
					helper(['form']);
					$uid = $this->request->getVar('uid');
					$where = "vendor_id = '$uid'";
					$data['user'] = $vendorModel->where($where)->first();
					$viewtype = ['viewtype' => 'edit-user','pagetitle' => 'Edit vendor','message' => ''];
					$datas = array_merge($viewtype, $data);
					echo view('admin/include/header',$viewtype);
					echo view('admin/vendor',$datas);
					echo view('admin/include/footer');
								
				
				}
				
				
			}else{
				
				// get vendor list				
				$vendorModel = new VendorModel();
				helper(['text','url']);
				// trash vendor
				if($this->request->getVar('do')=='trash-user'){
					
					$vendor_id = $this->request->getVar('uid');
					$update_data = [
					  'active_status' => 3,
					];
					
					$result = $vendorModel->update($vendor_id, $update_data); 
					if($result){
					    $message = '<div class="callout callout-warning rounded-0 py-2">User archived successfully!</div>';
					}else{
						$message = '<div class="callout callout-danger rounded-0 py-2">Something went wrong!</div>';
					}
					
				}else{
					$message = '';
				}
				
				$where = "active_status = 1 OR active_status = 2";
				$data['users'] = $vendorModel->where($where)->orderBy('vendor_id', 'ASC')->findAll();
			    $viewtype = ['viewtype' => 'vendor-list','pagetitle' => 'Vendor list', 'message' => $message ];
				$datas = array_merge($viewtype, $data);
				echo view('admin/include/header',$viewtype);
			    echo view('admin/vendor', $datas);
			    echo view('admin/include/footer');
				
			}		
		
		
		/* ------------------------- vendor func end ---------------------------------- */
		
		
		// upload cropped logo
		}elseif($page == 'upload-logo'){			
			
			  helper(['form', 'url']);
			  
			  if(ENVIRONMENT=='development'){
				  $dir = 'C:/xampp/htdocs/myfirstoys/uploads/images/';
			  }else{
				  $dir = '/home/customer/www/myfirstoys.com/public_html/uploads/images/';
			  }			  
			  	   
			  $data = $_POST["image"];	   
			  $img_arr_a = explode(";", $data);
			  $img_arr_b = explode(",", $img_arr_a[1]);
	   
			  $data = base64_decode($img_arr_b[1]);
			  $img_name = 'logo-myfirstoys-'.time().'.png';	   
			  file_put_contents($dir.$img_name, $data);
	   
			  $response = [
				'success' => true,
				'data' => $img_name,
				'msg' => "Done",
				'csrf_name' => csrf_token(),
				'csrf_token' => csrf_hash()
			   ];
		   
			  return $this->response->setJSON($response);		
			
		
		
		// settings funcs start
		}elseif($page == 'settings'){
			
			
			 $appsettingModel = new AppsettingModel();
			 $session = session();
			 $request = service('request');
			 helper(['form','text']);
			 
			 if(!empty($this->request->getVar('submit')) && $this->request->getVar('submit')=='Update Settings'){			 
			 
				 // update records
				if($this->request->getVar('app_active_status')==1){	$app_active_status = 1;}else{$app_active_status = 2;}
				$id = $this->request->getVar('id');					
								
				$data = [					
				'app_url'  => $this->request->getVar('app_url'),
				'app_address'  => $this->request->getVar('app_address'),
				'app_city'  => $this->request->getVar('app_city'),
				'app_state'  => $this->request->getVar('app_state'),
				'app_pincode'  => $this->request->getVar('app_pincode'),
				'app_email' => $this->request->getVar('app_email'),
				'app_contact'  => $this->request->getVar('app_contact'),					
				'app_logo'  => $this->request->getVar('app_logo'),
				'app_icon'  => $this->request->getVar('app_icon'),
				'app_secondary_contact'  => $this->request->getVar('app_secondary_contact'),				
				'app_facebook'  => $this->request->getVar('app_facebook'),
				'app_youtube'  => $this->request->getVar('app_youtube'),
				'app_linkedIn'  => $this->request->getVar('app_linkedIn'),
				'app_twitter'  => $this->request->getVar('app_twitter'),
				'app_instagram'  => $this->request->getVar('app_instagram'),
				'app_whatsapp'  => $this->request->getVar('app_whatsapp'),									
				'last_updated' => date('Y-m-d H:i:s'),
				'app_active_status' => $app_active_status
				];
				
				$result = $appsettingModel->update($id, $data);
				
				if($result){ 
				  $message = '<div class="callout callout-success rounded-0 py-2">Settings updated successfully!</div>';				  
				 }else{ 
				  $message = '<div class="callout callout-danger rounded-0 py-2">Update failed!</div>';
				}
				
				 $data['app'] = $appsettingModel->first();							 
				 $viewtype = ['pagetitle' => 'Settings','message' => $message];
				 $datas = array_merge($viewtype, $data);
				 echo view('admin/include/header',$datas);
				 echo view('admin/settings',$datas);
				 echo view('admin/include/footer');
				 
			 
			 }else{
				 
				 
				 $data['app'] = $appsettingModel->first();							 
				 $viewtype = ['pagetitle' => 'Settings','message' => ''];
				 $datas = array_merge($viewtype, $data);
				 echo view('admin/include/header',$datas);
				 echo view('admin/settings',$datas);
				 echo view('admin/include/footer');
				 
			 }
			 
		
		/* ------------------------- customer func start ---------------------------------- */
				
		}elseif($page == 'customers'){			
			
			
			$userModel = new UserModel();
			$action = $this->request->getVar('action');
			
			if($action == 'add-new'){				

				// add new customer
				$request = service('request');								
				if(!empty($this->request->getVar('submit')) && $this->request->getVar('submit')=='Create user'){					
					
					if($this->request->getVar('active_status')==1){					
					   $active_status = 1;
					}else{
						$active_status = 2;
					}					
					helper('text');				
					$data = [					
					'userid'  => random_string('alnum',6),
					'user_pass'  => password_hash($this->request->getVar('user_pass'), PASSWORD_DEFAULT),
					'user_firstname'  => $this->request->getVar('user_firstname'),
					'user_lastname'  => $this->request->getVar('user_lastname'),
					'user_nickname'  => $this->request->getVar('user_nickname'),
					'user_profile_pic' => $this->request->getVar('user_profile_pic'),
					'user_country_code'  => $this->request->getVar('user_country_code'),					
					'user_contact'  => $this->request->getVar('user_contact'),
					'user_alt_contact'  => $this->request->getVar('user_alt_contact'),
					'user_email'  => $this->request->getVar('user_email'),					
					'date_created' => date('Y-m-d H:i:s'),
					'active_status' => $active_status,
					];
					$result = $userModel->insert($data);
					if($result){ 
					  $message = '<div class="callout callout-success rounded-0 py-2">Customer account created successfully!</div>';
					  
					  // send welcome mail to customer
					  // account login details mail
					  
					 }else{ 
					  $message = '<div class="callout callout-danger rounded-0 py-2">Unable to create customer account!</div>';
					}					
					
					helper(['form']);
					$viewtype = ['viewtype' => 'add-new','pagetitle' => 'Add customer','message' => $message];
					echo view('admin/include/header',$viewtype);
					echo view('admin/customers',$viewtype);
					echo view('admin/include/footer');
										
					
				}else{
										
					
					helper(['form']);
					$viewtype = ['viewtype' => 'add-new','pagetitle' => 'Add customer'];
					echo view('admin/include/header',$viewtype);
					echo view('admin/customers',$viewtype);
					echo view('admin/include/footer');					
				
				}
				
				
			}elseif($action == 'edit-user'){
				
				// edit/update customer
				if(!empty($this->request->getVar('submit')) && $this->request->getVar('submit')=='Update user'){
				
					$userModel = new UserModel();
					$request = service('request');
					helper(['form']);					
					helper('text');
					if($this->request->getVar('active_status')==1){					
					   $active_status = 1;
					}else{
						$active_status = 2;
					}
					
					$user_id = $this->request->getVar('uid');					
									
					$user_data = [					
						'user_firstname'  => $this->request->getVar('user_firstname'),
						'user_lastname'  => $this->request->getVar('user_lastname'),
						'user_nickname'  => $this->request->getVar('user_nickname'),
						'user_profile_pic' => $this->request->getVar('user_profile_pic'),
						'user_country_code'  => $this->request->getVar('user_country_code'),					
						'user_contact'  => $this->request->getVar('user_contact'),
						'user_alt_contact'  => $this->request->getVar('user_alt_contact'),
						'user_email'  => $this->request->getVar('user_email'),
						'date_updated'  => date('Y-m-d H:i:s'),					
						'active_status' => $active_status,					
					];
					
					if(!empty($this->request->getVar('user_pass'))){
						
						$newpass = password_hash($this->request->getVar('user_pass'), PASSWORD_DEFAULT);
						$user_data = ['user_pass' => $newpass,];
						
					}

					$result = $userModel->update($user_id, $user_data);		
					
					if($result){ 
					  $message = '<div class="callout callout-success rounded-0 py-2">Details updated successfully!</div>';
					 }else{ 
					  $message = '<div class="callout callout-danger rounded-0 py-2">Record did not updated..!</div>';
					}
					
					$where = "user_id = '$user_id'";
					$data['user'] = $userModel->where($where)->first();
					$viewtype = ['viewtype' => 'edit-user','pagetitle' => 'Edit customer','message' => $message];
					$datas = array_merge($viewtype, $data);
					echo view('admin/include/header',$viewtype);
					echo view('admin/customers',$datas);
					echo view('admin/include/footer');					
					
					
				}else{
				
				    $userModel = new UserModel();
					$request = service('request');
					helper(['form']);
					$uid = $this->request->getVar('uid');
					$where = "user_id = '$uid'";
					$data['user'] = $userModel->where($where)->first();
					$viewtype = ['viewtype' => 'edit-user','pagetitle' => 'Edit customer','message' => ''];
					$datas = array_merge($viewtype, $data);
					echo view('admin/include/header',$viewtype);
					echo view('admin/customers',$datas);
					echo view('admin/include/footer');
								
				
				}
				
				
			}else{
				
				// get customer list				
				$userModel = new UserModel();
				helper(['text','url']);
				// trash customer
				if($this->request->getVar('do')=='trash-user'){
					
					$user_id = $this->request->getVar('uid');
					$update_data = [
					  'active_status' => 3,
					];
					
					$result = $userModel->update($user_id, $update_data); 
					if($result){
					    $message = '<div class="callout callout-warning rounded-0 py-2">User archived successfully!</div>';
					}else{
						$message = '<div class="callout callout-danger rounded-0 py-2">Something went wrong!</div>';
					}
					
				}else{
					$message = '';
				}
				
				$where = "active_status = 1 OR active_status = 2";
				$data['users'] = $userModel->where($where)->orderBy('user_id', 'ASC')->findAll();
			    $viewtype = ['viewtype' => 'customer-list','pagetitle' => 'Customer list', 'message' => $message ];
				$datas = array_merge($viewtype, $data);
				echo view('admin/include/header',$viewtype);
			    echo view('admin/customers', $datas);
			    echo view('admin/include/footer');
				
			}		

			
			
		/* ------------------------- pages func start ---------------------------------- */
		
				
		}elseif($page == 'pages'){			
			
			$pagesModel = new PagesModel();
			$bannerModel = new BannerModel();
			$session = session();
			$action = $this->request->getVar('action');
			$listtype = $_GET['listtype'];
			helper('slug_helper');
			
			if($action == 'add-new'){				

				// add new page
				$request = service('request');								
				if(!empty($this->request->getVar('submit')) && $this->request->getVar('submit')=='Create'){		
					
					if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}
					if($this->request->getVar('comment_status')==1){$comment_status = 1;}else{$comment_status = 2;}
					if($this->request->getVar('is_home')==1){$is_home = 1;}else{$is_home = 2;}
										
					helper('text');				
					$data = [					
					'page_type'  => $this->request->getVar('page_type'),
					'page_title'  => $this->request->getVar('page_title'),
					'page_slug'  => slug($this->request->getVar('page_title')),
					'page_content' => $this->request->getVar('page_content'),
					'page_meta_title'  => $this->request->getVar('page_meta_title'),
					'page_meta_slug'  => slug($this->request->getVar('page_meta_slug')),					
					'page_meta_keyword'  => $this->request->getVar('page_meta_keyword'),
					'page_meta_description'  => $this->request->getVar('page_meta_description'),
					'page_funcs'  => $this->request->getVar('page_funcs'),
					'page_css'  => $this->request->getVar('page_css'),
					'page_author' => $session->get('userid'),
					'page_feature_image' =>	$this->request->getVar('page_feature_image'),
					'page_slider' => $this->request->getVar('page_slider'),									
					'date_created' => date('Y-m-d H:i:s'),
					'comment_status' => $comment_status,
					'is_home' => $is_home,
					'active_status' => $active_status,
					];
					
					$result = $pagesModel->insert($data);
					if($result){ 
					  $message = '<div class="callout callout-success rounded-0 py-2">'.ucfirst($listtype).' created successfully!</div>';				  
					 }else{ 
					  $message = '<div class="callout callout-danger rounded-0 py-2">Unable to create page!</div>';
					}					
					
					helper(['form']);
					
					$where_bnr = " active_status = 1 AND slide_parent_id = 0 ";
					$data['sliders'] = $bannerModel->where($where_bnr)->orderBy('slide_title', 'ASC')->findAll();					
					$viewtype = ['viewtype' => 'add-new','pagetitle' => 'Create '.$listtype, 'message' => $message];					
					$datas = array_merge($viewtype, $data);
					
					echo view('admin/include/header',$viewtype);
					echo view('admin/pages',$datas);
					echo view('admin/include/footer');
										
					
				}else{										
					
					helper(['form']);
					
					$where_bnr = " active_status = 1 AND slide_parent_id = 0 ";
					$data['sliders'] = $bannerModel->where($where_bnr)->orderBy('slide_title', 'ASC')->findAll();					
					$viewtype = ['viewtype' => 'add-new','pagetitle' => 'Create '.$listtype, 'message' => ''];					
					$datas = array_merge($viewtype, $data);					
					
					echo view('admin/include/header',$viewtype);
					echo view('admin/pages',$datas);
					echo view('admin/include/footer');					
				
				}
				
				
			}elseif($action == 'edit-page' || $action == 'edit-post'){
				
				// edit/update pages
				if(!empty($this->request->getVar('submit')) && $this->request->getVar('submit')=='Update'){
				
					$request = service('request');
					helper(['form']);					
					helper('text');
					
					if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}
					if($this->request->getVar('comment_status')==1){$comment_status = 1;}else{$comment_status = 2;}
					if($this->request->getVar('is_home')==1){$is_home = 1;}else{$is_home = 2;}
					
					$id = $this->request->getVar('id');					
									
					$page_data = [					
					  'page_type'  => $this->request->getVar('page_type'),
					  'page_title'  => $this->request->getVar('page_title'),
					  'page_slug'  => slug($this->request->getVar('page_title')),
					  'page_content' => $this->request->getVar('page_content'),
					  'page_meta_title'  => $this->request->getVar('page_meta_title'),
					  'page_meta_slug'  => slug($this->request->getVar('page_meta_slug')),					
					  'page_meta_keyword'  => $this->request->getVar('page_meta_keyword'),
					  'page_meta_description'  => $this->request->getVar('page_meta_description'),
					  'page_css'  => $this->request->getVar('page_css'),
					  'page_funcs'  => $this->request->getVar('page_funcs'),
					  'page_feature_image' =>	$this->request->getVar('page_feature_image'),
					  'page_slider' => $this->request->getVar('page_slider'),									
					  'comment_status' => $comment_status,
					  'is_home' => $is_home,
					  'active_status' => $active_status				
					];

					$result = $pagesModel->update($id, $page_data);		
					
					if($result){ 
					  $message = '<div class="callout callout-success rounded-0 py-2">'.ucfirst($listtype).' updated successfully!</div>';
					 }else{ 
					  $message = '<div class="callout callout-danger rounded-0 py-2">Record did not updated..!</div>';
					}
					
					
					$where_bnr = " active_status = 1 AND slide_parent_id = 0 ";
					$data['sliders'] = $bannerModel->where($where_bnr)->orderBy('slide_title', 'ASC')->findAll();					
					$where = "id = '$id'";
					$data['page'] = $pagesModel->where($where)->first();
					$viewtype = ['viewtype' => 'edit-'.$listtype, 'pagetitle' => 'Edit '.$listtype, 'message' => $message];
					$datas = array_merge($viewtype, $data);
					echo view('admin/include/header',$viewtype);
					echo view('admin/pages',$datas);
					echo view('admin/include/footer');					
					
					
				}else{
				
					$request = service('request');
					helper(['form']);
					$id = $this->request->getVar('id');
					
					$where_bnr = " active_status = 1 AND slide_parent_id = 0 ";
					$data['sliders'] = $bannerModel->where($where_bnr)->orderBy('slide_title', 'ASC')->findAll();					
					$where = "id = '$id'";
					$data['page'] = $pagesModel->where($where)->first();
					$viewtype = ['viewtype' => 'edit-'.$listtype, 'pagetitle' => 'Edit '.$listtype, 'message' => ''];
					$datas = array_merge($viewtype, $data);
					echo view('admin/include/header',$viewtype);
					echo view('admin/pages',$datas);
					echo view('admin/include/footer');
								
				
				}
				
				
			}else{
				
				// get page list				
				helper(['text','url']);
				// trash page
				if($this->request->getVar('do')=='trash-page'){
					
					$id = $this->request->getVar('id');
					$update_data = [
					  'active_status' => 3,
					];
					
					$result = $pagesModel->update($id, $update_data); 
					if($result){
					    $message = '<div class="callout callout-warning rounded-0 py-2">Page archived successfully!</div>';
					}else{
						$message = '<div class="callout callout-danger rounded-0 py-2">Something went wrong!</div>';
					}
					
				}else{
					$message = '';
				}				
								
				$where = "page_type='$listtype' AND active_status = 1 OR active_status = 2";
				$data['pages'] = $pagesModel->where($where)->orderBy('id', 'ASC')->findAll();
				
			    $viewtype = ['viewtype' => $listtype.'-list','pagetitle' => ucfirst($listtype).' list', 'message' => $message ];
				$datas = array_merge($viewtype, $data);
				echo view('admin/include/header',$viewtype);
			    echo view('admin/pages', $datas);
			    echo view('admin/include/footer');
				
			}		
		
		
		    /* ------------------------- pages func end ---------------------------------- */
			
			
			
			
			
		}elseif($page == 'product-category'){
						
			
			$categoryModel = new CategoryModel();
			helper(['text','url','form']);
			helper('slug_helper');
			$request = service('request'); 
			$action = $this->request->getVar('action');
			
			function getCategories(){
			$categoryModel = new CategoryModel();
			helper('slug_helper');
			$categoryList = '';
							
			$parent_categories = $categoryModel->where('cat_parent', '0')->orderBy('catid', 'ASC')->findAll();
			foreach($parent_categories as $parents):
				 
			$categoryList .= '<tr><td>';
			if(!empty($parents['cat_thumb'])){
			$categoryList .= '<img src="'.base_url().'/uploads/categories/'.$parents['cat_thumb'].'" id="ajaxImgUpload" alt="'.$parents['cat_thumb'].'" width="40" height="40">';
			}else{
			$categoryList .= '<img src="'.base_url().'/uploads/categories/category-thumbs/mini-thumb.jpg" id="ajaxImgUpload" alt="category thumbnail" width="40" height="40">';
			}
			$categoryList .= '</td>
			<td>'.$parents['cat_name'].'</td>
			<td align="center">';
			if($parents['active_status']==1){
			   $categoryList .= '<i class="fas fa-check text-success mt-2"></i>';
			}else{
			   $categoryList .= '<i class="fas fa-times text-danger mt-2"></i>';
			}
			$categoryList .= '</td>
			<td align="center">'.$parents['cat_product_count'].'</td>
			<td align="center">
			<a href="'.base_url().'/admin/product-category?pm=products&action=edit&catid='.$parents['catid'].'" class="text-info mr-2 mt-3"><i class="fas fa-edit mt-2"></i></a>
			<a href="'.base_url().'/admin/product-category?pm=products&action=delete&catid='.$parents['catid'].'" class="text-danger mt-3" onClick="return confirm("Delete confirm?")"><i class="fas fa-trash text-danger mt-2"></i></a>
			</td>
			</tr>';	
			
			  /* child list */
			  $categories = $categoryModel->where('cat_parent',$parents['catid'])->orderBy('catid', 'ASC')->findAll();
			  if($categories){
				foreach($categories as $category):
				
				$categoryList .= '<tr class="bg-white"><td>';
				if(!empty($category['cat_thumb'])){
				$categoryList .= '<img src="'.base_url().'/uploads/categories/'.$category['cat_thumb'].'" id="ajaxImgUpload" alt="'.$category['cat_thumb'].'" width="40" height="40">';
				}else{
				$categoryList .= '<img src="'.base_url().'/uploads/categories/category-thumbs/mini-thumb.jpg" id="ajaxImgUpload" alt="category thumbnail" width="40" height="40">';
				}
				$categoryList .= '</td>
				<td>'.$category['cat_name'].'</td>
				<td align="center">';
				if($category['active_status']==1){
				   $categoryList .= '<i class="fas fa-check text-success mt-2"></i>';
				}else{
				   $categoryList .= '<i class="fas fa-times text-danger mt-2"></i>';
				}
				$categoryList .= '</td>
				<td align="center">'.$category['cat_product_count'].'</td>
				<td align="center">
				<a href="'.base_url().'/admin/product-category?pm=products&action=edit&catid='.$category['catid'].'" class="text-info mr-2 mt-3"><i class="fas fa-edit mt-2"></i></a>
				<a href="'.base_url().'/admin/product-category?pm=products&action=delete&catid='.$category['catid'].'" class="text-danger mt-3" onClick="return confirm("Delete confirm?")"><i class="fas fa-trash text-danger mt-2"></i></a>
				</td>
				</tr>';
				endforeach;
			  }

			  endforeach;
			  
			  return $categoryList;
			}
			
			
			if($action == 'add'){				
			
				if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}					
				$data = [					
				'cat_name'  => $this->request->getVar('cat_name'),
				'cat_slug'  => slug($this->request->getVar('cat_name')),
				'cat_parent'  => $this->request->getVar('cat_parent'),
				'cat_short_desc' => $this->request->getVar('cat_short_desc'),
				'cat_thumb'  => $this->request->getVar('cat_thumb'),
				'cat_meta_title'  => $this->request->getVar('cat_meta_title'),
				'cat_meta_keyword'  => $this->request->getVar('cat_meta_keyword'),
				'cat_meta_desc'  => $this->request->getVar('cat_meta_desc'),
				'active_status'  => $this->request->getVar('active_status'),								
				'date_created' => date('Y-m-d h:i:s')
				];
				
				$result = $categoryModel->insert($data);
				if($result){ 
				$message = '<div class="callout callout-success rounded-0 py-2">Category created successfully!</div>';					  
				}else{ 
				$message = '<div class="callout callout-danger rounded-0 py-2">Unable to create category!</div>';
				}					
				
				$data['parent_categories'] = $categoryModel->where('cat_parent', '0')->orderBy('catid', 'ASC')->findAll();
				
				$categoryList = getCategories();
				$viewtype = ['pagetitle' => 'Product Category', 'message' => $message, 'categoryList' => $categoryList];
				$datas = array_merge($viewtype, $data);
				echo view('admin/include/header',$viewtype);
				echo view('admin/product-category', $datas);
				echo view('admin/include/footer');
					
			
			}elseif($action == 'update'){
				
				
				//update
				if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}					
				$data = [					
				'cat_name'  => $this->request->getVar('cat_name'),
				'cat_slug'  => slug($this->request->getVar('cat_name')),
				'cat_parent'  => $this->request->getVar('cat_parent'),
				'cat_short_desc' => $this->request->getVar('cat_short_desc'),
				'cat_thumb'  => $this->request->getVar('cat_thumb'),
				'cat_meta_title'  => $this->request->getVar('cat_meta_title'),
				'cat_meta_keyword'  => $this->request->getVar('cat_meta_keyword'),
				'cat_meta_desc'  => $this->request->getVar('cat_meta_desc'),
				'active_status'  => $this->request->getVar('active_status')								
				];
				
				$catid = $this->request->getVar('catid');				
				$result = $categoryModel->update($catid, $data);
				
				if($result){ 
				$message = '<div class="callout callout-info rounded-0 py-2">Category updated successfully!</div>';					  
				}else{ 
				$message = '<div class="callout callout-danger rounded-0 py-2">Unable to update category!</div>';
				}					
				
				$data['parent_categories'] = $categoryModel->where('cat_parent', '0')->orderBy('catid', 'ASC')->findAll();
				
				$categoryList = getCategories();
				$viewtype = ['pagetitle' => 'Product Category', 'message' => $message, 'categoryList' => $categoryList];
				$datas = array_merge($viewtype, $data);
				echo view('admin/include/header',$viewtype);
				echo view('admin/product-category', $datas);
				echo view('admin/include/footer');
				
			
			}elseif($action == 'edit'){
				
				$catid = $this->request->getVar('catid');
				$wheres = "catid = '$catid'";
				$editdata['edit'] = $categoryModel->where($wheres)->first();
								
				$message = '';
				$data['parent_categories'] = $categoryModel->where('cat_parent', '0')->orderBy('catid', 'ASC')->findAll();
				
				$categoryList = getCategories();
				$viewtype = ['pagetitle' => 'Product Category', 'message' => $message, 'categoryList' => $categoryList];
				$datas = array_merge($viewtype, $data, $editdata);
				echo view('admin/include/header',$viewtype);
				echo view('admin/product-category', $datas);
				echo view('admin/include/footer');				
				
			
			}elseif($action == 'delete'){
				
				// delete
				echo $catid = $this->request->getVar('catid');				
				$categoryModel->where('catid', $catid)->delete($catid);	
				return $this->response->redirect(base_url('admin/product-category?pm=products'));	
			
			
			}else{
				
				$where = "active_status = 1 OR active_status = 2";
				$data['parent_categories'] = $categoryModel->where('cat_parent', '0')->orderBy('catid', 'ASC')->findAll();				
				$message = '';		
				
				$categoryList = getCategories();
				$viewtype = ['pagetitle' => 'Product Category', 'message' => $message, 'categoryList' => $categoryList ];
				$datas = array_merge($viewtype, $data);
				echo view('admin/include/header',$viewtype);
				echo view('admin/product-category', $datas);
				echo view('admin/include/footer');
			
			};
			
			
			

		/* *********** product brand ************* */
		
		}elseif($page == 'product-brand'){
			
						
			
			$brandModel = new BrandModel();
			helper(['text','url','form']);
			helper('slug_helper');
			$request = service('request'); 
			$action = $this->request->getVar('action');
			
			if($action == 'add'){				
			
				if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}					
				$data = [					
				'brand_name'  => $this->request->getVar('brand_name'),
				'brand_slug'  => slug($this->request->getVar('brand_name')),
				'brand_short_desc' => $this->request->getVar('brand_short_desc'),
				'brand_thumb'  => $this->request->getVar('brand_thumb'),
				'brand_meta_title'  => $this->request->getVar('brand_meta_title'),
				'brand_meta_keyword'  => $this->request->getVar('brand_meta_keyword'),
				'brand_meta_desc'  => $this->request->getVar('brand_meta_desc'),
				'active_status'  => $this->request->getVar('active_status'),								
				'date_created' => date('Y-m-d h:i:s')
				];
				
				$result = $brandModel->insert($data);
				if($result){ 
				$message = '<div class="callout callout-success rounded-0 py-2">Brand created successfully!</div>';					  
				}else{ 
				$message = '<div class="callout callout-danger rounded-0 py-2">Unable to create brand!</div>';
				}					
				
				$where = "active_status = 1 OR active_status = 2";
				$data['brands'] = $brandModel->where($where)->orderBy('brandid', 'ASC')->findAll();
				
				$viewtype = ['pagetitle' => 'Product Brand', 'message' => $message ];
				$datas = array_merge($viewtype, $data);
				echo view('admin/include/header',$viewtype);
				echo view('admin/product-brand', $datas);
				echo view('admin/include/footer');
					
			
			}elseif($action == 'update'){
				
				
				//update
				if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}					
				$data = [					
				'brand_name'  => $this->request->getVar('brand_name'),
				'brand_slug'  => slug($this->request->getVar('brand_name')),
				'brand_short_desc' => $this->request->getVar('brand_short_desc'),
				'brand_thumb'  => $this->request->getVar('brand_thumb'),
				'brand_meta_title'  => $this->request->getVar('brand_meta_title'),
				'brand_meta_keyword'  => $this->request->getVar('brand_meta_keyword'),
				'brand_meta_desc'  => $this->request->getVar('brand_meta_desc'),
				'active_status'  => $this->request->getVar('active_status')								
				];
				
				$brandid = $this->request->getVar('brandid');				
				$result = $brandModel->update($brandid, $data);
				
				if($result){ 
				$message = '<div class="callout callout-info rounded-0 py-2">Brand updated successfully!</div>';					  
				}else{ 
				$message = '<div class="callout callout-danger rounded-0 py-2">Unable to update brand!</div>';
				}					
				
				$where = "active_status = 1 OR active_status = 2";
				$data['brands'] = $brandModel->where($where)->orderBy('brandid', 'ASC')->findAll();
				
				$viewtype = ['pagetitle' => 'Product Brand', 'message' => $message ];
				$datas = array_merge($viewtype, $data);
				echo view('admin/include/header',$viewtype);
				echo view('admin/product-brand', $datas);
				echo view('admin/include/footer');
				
			
			}elseif($action == 'edit'){
				
				//
				$brandid = $this->request->getVar('brandid');
				$wheres = "brandid = '$brandid'";
				$editdata['edit'] = $brandModel->where($wheres)->first();
								
				$message = '';
				$where = "active_status = 1 OR active_status = 2";
				$data['brands'] = $brandModel->where($where)->orderBy('brandid', 'ASC')->findAll();
				
				$viewtype = ['pagetitle' => 'Product Brand', 'message' => $message ];
				$datas = array_merge($viewtype, $data, $editdata);
				echo view('admin/include/header',$viewtype);
				echo view('admin/product-brand', $datas);
				echo view('admin/include/footer');				
				
			
			}elseif($action == 'delete'){
				
				// delete
				$brandid = $this->request->getVar('brandid');				
				$brandModel->where('brandid', $brandid)->delete($brandid);			
				return $this->response->redirect(base_url('admin/product-brand?pm=products'));			
			
			
			}else{
				
				//
				$where = "active_status = 1 OR active_status = 2";
				$data['brands'] = $brandModel->where($where)->orderBy('brandid', 'ASC')->findAll();
				
				$message = '';
				
				$viewtype = ['pagetitle' => 'Product Brand', 'message' => $message ];
				$datas = array_merge($viewtype, $data);
				echo view('admin/include/header',$viewtype);
				echo view('admin/product-brand', $datas);
				echo view('admin/include/footer');
			
			
			}
			


		// banner sliders 
		}elseif($page == 'banner-sliders'){
						
						
			$bannerModel = new BannerModel();
			helper(['text','url','form','date']);
			$request = service('request'); 
			$action = $this->request->getVar('action');
			$submit = $this->request->getVar('submit');
			$file = $this->request->getVar('file');
			
			// upload attached image	

			if(ENVIRONMENT=='development'){
				$dir = 'C:/xampp/htdocs/myfirstoys/uploads/banners/';
			}else{
				$dir = '/home/customer/www/myfirstoys.com/public_html/uploads/banners/';
			};
							
			
			if($submit == 'Create'){				
			
					if(!empty($_FILES['file']['name'])) {
						
					  $input = $this->validate([
						'file' => [
							'uploaded[file]',
							'mime_in[file,image/jpg,image/jpeg,image/png,image/gif]',
							'max_size[file,4096]',
						]
					  ]);				  
					  if(!$input) {
						$message = 'Choose a valid file';
					  } elseif ($input) {
						$img = $this->request->getFile('file');
						$img->move($dir);					
						$slide_img_url = $img->getName();					  
					  }
					
					}else{
						$slide_img_url = '';
					};
									    
					if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}
				
				 	if($action == 'add-banner')	{
									
						$data = [
						'slide_parent_title'  => $this->request->getVar('slide_parent_title'),
						'slide_short_desc'  => $this->request->getVar('slide_short_desc'),
						'date_created' => date('Y-m-d h:i:s'),
						'slide_parent_id' => 0,
						];
						
						$rules = ['slide_parent_title' => 'required|is_unique[mft_sliders.slide_parent_title]'];
							
					
					}elseif($action == 'add-slide'){
						
						$data = [					
						'slide_title'  => $this->request->getVar('slide_title'),
						'slide_short_desc'  => $this->request->getVar('slide_short_desc'),
						'slide_url' => $this->request->getVar('slide_url'),
						'slide_parent_id'  => $this->request->getVar('slide_parent_id'),
						'date_created' => date('Y-m-d h:i:s'),
						'slide_parent_title'  => $this->request->getVar('slide_parent_title'),					
						];
						
						$rules = ['slide_title' => 'required|is_unique[mft_sliders.slide_title]'];					
						
					}
					
					if(!empty($slide_img_url)){
						$data1 = ['slide_img_url'  => $slide_img_url,];							
						$data = array_merge($data1, $data);
					}
					
					if($this->validate($rules)){					
				
						$result = $bannerModel->insert($data);
						if($result){ 
						$message = '<div class="callout callout-success rounded-0 py-2">Banner/Slide created successfully!</div>';					  
						}else{ 
						$message = '<div class="callout callout-danger rounded-0 py-2">Unable to create banner/slide!</div>';
						}
						$validate['validation'] = $this->validator;
					  
					}else{
						
						$message = '';
						//$this->form_validation->set_message('is_unique', 'The %s is already taken');
						$validate['validation'] = $this->validator;
						
						
					}				
				
					$wherep = " slide_parent_id = 0 ";
					$data['banners'] = $bannerModel->where($wherep)->orderBy('id', 'ASC')->findAll();
					
					$banner_list = '';
					if($data['banners']){
						
						foreach($data['banners'] as $banner):
						
						if($banner['active_status']==1){
							$active = '<i class="fas fa-check text-success mt-2"></i>';
						}else{
							$active = '<i class="fas fa-times text-danger mt-2"></i>';
						};
						
						$banner_list .= '					
						<tr class="bg-info">
						<td>'. $banner['slide_parent_title'].'</td>
						<td align="center">'.$active.'</td>
						<td align="center">
						<a href="'.base_url().'/admin/banner-sliders?pm=banners&action=edit-banner&editid='.$banner['id'].'" class="text-white mr-2 mt-3"><i class="fas fa-edit mt-2"></i></a>
						<a href="'.base_url().'/admin/banner-sliders?pm=banners&action=delete&delid='.$banner['id'].'" class="text-danger mt-3" onClick="return confirm("Delete confirm?")"><i class="fas fa-trash text-danger mt-2"></i></a>
						</td>
						</tr>					  
						 ';
						 
						 // get childs
						 $wherec = " slide_parent_id = ".$banner['id']." ";
						 $data['C_banners'] = $bannerModel->where($wherec)->orderBy('id', 'ASC')->findAll();
						 
						 if($data['C_banners']){
							 
							 foreach($data['C_banners'] as $bnr):						 
							   
								  if($bnr['active_status']==1){
									  $activec = '<i class="fas fa-check text-success mt-2"></i>';
								  }else{
									  $activec = '<i class="fas fa-times text-danger mt-2"></i>';
								  };
								  
								  $banner_list .= '							  
								  <tr>
								  <td>&nbsp; &nbsp; <i class="fas fa-image"></i> '. $bnr['slide_title'].'</td>
								  <td align="center">'.$activec.'</td>
								  <td align="center">
								  <a href="'.base_url().'/admin/banner-sliders?pm=banners&action=edit-slide&editid='.$bnr['id'].'" class="text-info mr-2 mt-3"><i class="fas fa-edit mt-2"></i></a>
								  <a href="'.base_url().'/admin/banner-sliders?pm=banners&action=delete&delid='.$bnr['id'].'" class="text-danger mt-3" onClick="return confirm("Delete confirm?")"><i class="fas fa-trash text-danger mt-2"></i></a>
								  </td>
								  </tr>								
								   ';						   
							   
							 endforeach;
							 
						 }
						 
						
						endforeach;
					};	
					
					$viewtype = ['pagetitle' => 'Banner Sliders', 'message' => $message, 'bnrList' => $banner_list ];
					$datas = array_merge($viewtype, $data, $validate);
					echo view('admin/include/header',$viewtype);
					echo view('admin/banner-sliders', $datas);
					echo view('admin/include/footer');
					
			
			}elseif($action == 'update-banner' || $action == 'update-slide'){
				
				
					if($submit == 'Update'){
					
						//update slides									
						if(!empty($_FILES['file']['name'])) {
											  
							$validateImage = $this->validate([
							  'file' => [
								  'uploaded[file]',
								  'mime_in[file,image/jpg,image/jpeg,image/png,image/gif]',
								  'max_size[file,4096]',
							  ]
							]);
											  
							if($validateImage) {
								
							  $img = $this->request->getFile('file');
							  $img->move($dir);					
							  $slide_img_url = $img->getName();
							  							  
							  $slideimg = ['slide_img_url' => $slide_img_url];
						      $id = $this->request->getVar('id');				
						      $bannerModel->update($id, $slideimg);							  
							  
							} else {
								
							  $message = 'Choose a valid file';
							  
							}				
						};			
						
						if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}									
						$updatedata = [					
							'slide_title'  => $this->request->getVar('slide_title'),
							'slide_short_desc'  => $this->request->getVar('slide_short_desc'),
							'slide_url' => $this->request->getVar('slide_url'),				
							'slide_parent_title'  => $this->request->getVar('slide_parent_title'),				
							'active_status'  => $active_status								
						];
					
						$id = $this->request->getVar('id');				
						$result = $bannerModel->update($id, $updatedata);
						
						if($result){ 
						$message = '<div class="callout callout-info rounded-0 py-2">Banner/Slide updated successfully!</div>';					  
						}else{ 
						$message = '<div class="callout callout-danger rounded-0 py-2">Unable to update banner/slide!</div>';
						}
						
					}else{
						
						$message = '';
						
					}
					
										
					$wherep = " slide_parent_id = 0 ";
					$data['banners'] = $bannerModel->where($wherep)->orderBy('id', 'ASC')->findAll();
					
					$banner_list = '';
					if($data['banners']){
						
						foreach($data['banners'] as $banner):
						
						if($banner['active_status']==1){
							$active = '<i class="fas fa-check text-success mt-2"></i>';
						}else{
							$active = '<i class="fas fa-times text-danger mt-2"></i>';
						};
						
						$banner_list .= '					
						<tr class="bg-info">
						<td>'. $banner['slide_parent_title'].'</td>
						<td align="center">'.$active.'</td>
						<td align="center">
						<a href="'.base_url().'/admin/banner-sliders?pm=banners&action=edit-banner&editid='.$banner['id'].'" class="text-white mr-2 mt-3"><i class="fas fa-edit mt-2"></i></a>
						<a href="'.base_url().'/admin/banner-sliders?pm=banners&action=delete&delid='.$banner['id'].'" class="text-danger mt-3" onClick="return confirm("Delete confirm?")"><i class="fas fa-trash text-danger mt-2"></i></a>
						</td>
						</tr>					  
						 ';
						 
						 // get childs
						 $wherec = " slide_parent_id = ".$banner['id']." ";
						 $data['C_banners'] = $bannerModel->where($wherec)->orderBy('id', 'ASC')->findAll();
						 
						 if($data['C_banners']){
							 
							 foreach($data['C_banners'] as $bnr):						 
							   
								  if($bnr['active_status']==1){
									  $activec = '<i class="fas fa-check text-success mt-2"></i>';
								  }else{
									  $activec = '<i class="fas fa-times text-danger mt-2"></i>';
								  };
								  
								  $banner_list .= '							  
								  <tr>
								  <td>&nbsp; &nbsp; <i class="fas fa-image"></i> '. $bnr['slide_title'].'</td>
								  <td align="center">'.$activec.'</td>
								  <td align="center">
								  <a href="'.base_url().'/admin/banner-sliders?pm=banners&action=edit-slide&editid='.$bnr['id'].'" class="text-info mr-2 mt-3"><i class="fas fa-edit mt-2"></i></a>
								  <a href="'.base_url().'/admin/banner-sliders?pm=banners&action=delete&delid='.$bnr['id'].'" class="text-danger mt-3" onClick="return confirm("Delete confirm?")"><i class="fas fa-trash text-danger mt-2"></i></a>
								  </td>
								  </tr>								
								   ';						   
							   
							 endforeach;
							 
						 }
						 
						
						endforeach;
					};				
					
					
					$viewtype = ['pagetitle' => 'Banner Sliders', 'message' => $message, 'bnrList' => $banner_list ];
					$datas = array_merge($viewtype, $data);
					echo view('admin/include/header',$viewtype);
					echo view('admin/banner-sliders', $datas);
					echo view('admin/include/footer');
				
			
			}elseif($action == 'edit-banner' || $action == 'edit-slide'){
				
				
				$id = $this->request->getVar('editid');
				$wheres = "id = '$id'";
				$editdata['edit'] = $bannerModel->where($wheres)->first();
				
				
								
				$wherep = " slide_parent_id = 0 ";
				$data['banners'] = $bannerModel->where($wherep)->orderBy('id', 'ASC')->findAll();
				
				$banner_list = '';
				if($data['banners']){
					
					foreach($data['banners'] as $banner):
					
					if($banner['active_status']==1){
						$active = '<i class="fas fa-check text-success mt-2"></i>';
					}else{
						$active = '<i class="fas fa-times text-danger mt-2"></i>';
					};
					
					$banner_list .= '					
					<tr class="bg-info">
					<td>'. $banner['slide_parent_title'].'</td>
					<td align="center">'.$active.'</td>
					<td align="center">
					<a href="'.base_url().'/admin/banner-sliders?pm=banners&action=edit-banner&editid='.$banner['id'].'" class="text-white mr-2 mt-3"><i class="fas fa-edit mt-2"></i></a>
					<a href="'.base_url().'/admin/banner-sliders?pm=banners&action=delete&delid='.$banner['id'].'" class="text-danger mt-3" onClick="return confirm("Delete confirm?")"><i class="fas fa-trash text-danger mt-2"></i></a>
					</td>
					</tr>					  
					 ';
					 
					 // get childs
					 $wherec = " slide_parent_id = ".$banner['id']." ";
					 $data['C_banners'] = $bannerModel->where($wherec)->orderBy('id', 'ASC')->findAll();
					 
					 if($data['C_banners']){
						 
						 foreach($data['C_banners'] as $bnr):						 
						   
							  if($bnr['active_status']==1){
						          $activec = '<i class="fas fa-check text-success mt-2"></i>';
					          }else{
						          $activec = '<i class="fas fa-times text-danger mt-2"></i>';
					          };
							  
							  $banner_list .= '							  
							  <tr>
							  <td>&nbsp; &nbsp; <i class="fas fa-image"></i> '. $bnr['slide_title'].'</td>
							  <td align="center">'.$activec.'</td>
							  <td align="center">
							  <a href="'.base_url().'/admin/banner-sliders?pm=banners&action=edit-slide&editid='.$bnr['id'].'" class="text-info mr-2 mt-3"><i class="fas fa-edit mt-2"></i></a>
							  <a href="'.base_url().'/admin/banner-sliders?pm=banners&action=delete&delid='.$bnr['id'].'" class="text-danger mt-3" onClick="return confirm("Delete confirm?")"><i class="fas fa-trash text-danger mt-2"></i></a>
							  </td>
							  </tr>								
							   ';						   
						   
						 endforeach;
						 
					 }
					 
					
					endforeach;
				};	
				
				$message = '';
				
				$viewtype = ['pagetitle' => 'Banner Sliders', 'message' => $message, 'bnrList' => $banner_list ];
				$datas = array_merge($viewtype, $data, $editdata);
				echo view('admin/include/header',$viewtype);
				echo view('admin/banner-sliders', $datas);
				echo view('admin/include/footer');				
				
			
			}elseif($action == 'delete'){
				
				// delete
				$id = $this->request->getVar('delid');				
				$bannerModel->where('id', $id)->delete($id);			
				return $this->response->redirect(base_url('admin/banner-sliders?pm=banners'));			
			
			
			}else{
				
				
				$wherep = " slide_parent_id = 0 ";
				$data['banners'] = $bannerModel->where($wherep)->orderBy('id', 'ASC')->findAll();
				
				$banner_list = '';
				if($data['banners']){
					
					foreach($data['banners'] as $banner):
					
					if($banner['active_status']==1){
						$active = '<i class="fas fa-check text-success mt-2"></i>';
					}else{
						$active = '<i class="fas fa-times text-danger mt-2"></i>';
					};
					
					$banner_list .= '					
					<tr class="bg-info text-white">
					<td>'. $banner['slide_parent_title'].'</td>
					<td align="center">'.$active.'</td>
					<td align="center">
					<a href="'.base_url().'/admin/banner-sliders?pm=banners&action=edit-banner&editid='.$banner['id'].'" class="text-white mr-2 mt-3"><i class="fas fa-edit mt-2"></i></a>
					<a href="'.base_url().'/admin/banner-sliders?pm=banners&action=delete&delid='.$banner['id'].'" class="text-danger mt-3" onClick="return confirm("Delete confirm?")"><i class="fas fa-trash text-danger mt-2"></i></a>
					</td>
					</tr>					  
					 ';
					 
					 // get childs
					 $wherec = " slide_parent_id = ".$banner['id']." ";
					 $data['C_banners'] = $bannerModel->where($wherec)->orderBy('id', 'ASC')->findAll();
					 
					 if($data['C_banners']){
						 
						 foreach($data['C_banners'] as $bnr):						 
						   
							  if($bnr['active_status']==1){
						          $activec = '<i class="fas fa-check text-success mt-2"></i>';
					          }else{
						          $activec = '<i class="fas fa-times text-danger mt-2"></i>';
					          };
							  
							  $banner_list .= '							  
							  <tr>
							  <td>&nbsp; &nbsp; <i class="fas fa-image"></i> '. $bnr['slide_title'].'</td>
							  <td align="center">'.$activec.'</td>
							  <td align="center">
							  <a href="'.base_url().'/admin/banner-sliders?pm=banners&action=edit-slide&editid='.$bnr['id'].'" class="text-info mr-2 mt-3"><i class="fas fa-edit mt-2"></i></a>
							  <a href="'.base_url().'/admin/banner-sliders?pm=banners&action=delete&delid='.$bnr['id'].'" class="text-danger mt-3" onClick="return confirm("Delete confirm?")"><i class="fas fa-trash text-danger mt-2"></i></a>
							  </td>
							  </tr>								
							   ';						   
						   
						 endforeach;
						 
					 }
					 
					
					endforeach;
				};				
				
				$message = '';
				
				$viewtype = ['pagetitle' => 'Banner Sliders', 'message' => $message, 'bnrList' => $banner_list ];
				$datas = array_merge($viewtype, $data);
				echo view('admin/include/header',$viewtype);
				echo view('admin/banner-sliders', $datas);
				echo view('admin/include/footer');
			
			
			}
			
		
		
		
						
		/* **************************** product funcs start ******************************* */
			
		}elseif($page == 'product'){	
			
		
			$db = \Config\Database::connect();
			$productModel = new ProductModel();
			$brandModel = new BrandModel();
			$categoryModel = new categoryModel();
			$productmetaModel = new ProductmetaModel();
			helper(['text','url','form']);
			helper('slug_helper');
			$request = service('request'); 
			$action = $this->request->getVar('action');
			
			$session = session();
			$logged_admin = $session->get('userid');
				
			if(ENVIRONMENT=='development'){
				$dir = 'C:/xampp/htdocs/myfirstoys/uploads/products/';
			}else{
				$dir = '/home/customer/www/myfirstoys.com/public_html/uploads/products/';
			};
			
			// country List
			$countryList = '
			<option value="Afghanistan">Afghanistan</option>
			<option value="Aland Islands">Aland Islands</option>
			<option value="Albania">Albania</option>
			<option value="Algeria">Algeria</option>
			<option value="American Samoa">American Samoa</option>
			<option value="Andorra">Andorra</option>
			<option value="Angola">Angola</option>
			<option value="Anguilla">Anguilla</option>
			<option value="Antarctica">Antarctica</option>
			<option value="Antigua and Barbuda">Antigua & Barbuda</option>
			<option value="Argentina">Argentina</option>
			<option value="Armenia">Armenia</option>
			<option value="Aruba">Aruba</option>
			<option value="Australia">Australia</option>
			<option value="Austria">Austria</option>
			<option value="Azerbaijan">Azerbaijan</option>
			<option value="Bahamas">Bahamas</option>
			<option value="Bahrain">Bahrain</option>
			<option value="Bangladesh">Bangladesh</option>
			<option value="Barbados">Barbados</option>
			<option value="Belarus">Belarus</option>
			<option value="Belgium">Belgium</option>
			<option value="Belize">Belize</option>
			<option value="Benin">Benin</option>
			<option value="Bermuda">Bermuda</option>
			<option value="Bhutan">Bhutan</option>
			<option value="Bolivia">Bolivia</option>
			<option value="Bonaire, Sint Eustatius and Saba">Caribbean Netherlands</option>
			<option value="Bosnia and Herzegovina">Bosnia & Herzegovina</option>
			<option value="Botswana">Botswana</option>
			<option value="Bouvet Island">Bouvet Island</option>
			<option value="Brazil">Brazil</option>
			<option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
			<option value="Brunei Darussalam">Brunei</option>
			<option value="Bulgaria">Bulgaria</option>
			<option value="Burkina Faso">Burkina Faso</option>
			<option value="Burundi">Burundi</option>
			<option value="Cambodia">Cambodia</option>
			<option value="Cameroon">Cameroon</option>
			<option value="Canada">Canada</option>
			<option value="Cape Verde">Cape Verde</option>
			<option value="Cayman Islands">Cayman Islands</option>
			<option value="Central African Republic">Central African Republic</option>
			<option value="Chad">Chad</option>
			<option value="Chile">Chile</option>
			<option value="China">China</option>
			<option value="Christmas Island">Christmas Island</option>
			<option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
			<option value="Colombia">Colombia</option>
			<option value="Comoros">Comoros</option>
			<option value="Congo">Congo - Brazzaville</option>
			<option value="Congo, Democratic Republic of the Congo">Congo - Kinshasa</option>
			<option value="Cook Islands">Cook Islands</option>
			<option value="Costa Rica">Costa Rica</option>		  
			<option value="Croatia">Croatia</option>
			<option value="Cuba">Cuba</option>
			<option value="Curacao">Curaçao</option>
			<option value="Cyprus">Cyprus</option>
			<option value="Czech Republic">Czechia</option>
			<option value="Denmark">Denmark</option>
			<option value="Djibouti">Djibouti</option>
			<option value="Dominica">Dominica</option>
			<option value="Dominican Republic">Dominican Republic</option>
			<option value="Ecuador">Ecuador</option>
			<option value="Egypt">Egypt</option>
			<option value="El Salvador">El Salvador</option>
			<option value="Equatorial Guinea">Equatorial Guinea</option>
			<option value="Eritrea">Eritrea</option>
			<option value="Estonia">Estonia</option>
			<option value="Ethiopia">Ethiopia</option>
			<option value="Falkland Islands (Malvinas)">Falkland Islands (Islas Malvinas)</option>
			<option value="Faroe Islands">Faroe Islands</option>
			<option value="Fiji">Fiji</option>
			<option value="Finland">Finland</option>
			<option value="France">France</option>
			<option value="French Guiana">French Guiana</option>
			<option value="French Polynesia">French Polynesia</option>
			<option value="French Southern Territories">French Southern Territories</option>
			<option value="Gabon">Gabon</option>
			<option value="Gambia">Gambia</option>
			<option value="Georgia">Georgia</option>
			<option value="Germany">Germany</option>
			<option value="Ghana">Ghana</option>
			<option value="Gibraltar">Gibraltar</option>
			<option value="Greece">Greece</option>
			<option value="Greenland">Greenland</option>
			<option value="Grenada">Grenada</option>
			<option value="Guadeloupe">Guadeloupe</option>
			<option value="Guam">Guam</option>
			<option value="Guatemala">Guatemala</option>
			<option value="Guernsey">Guernsey</option>
			<option value="Guinea">Guinea</option>
			<option value="Guinea-Bissau">Guinea-Bissau</option>
			<option value="Guyana">Guyana</option>
			<option value="Haiti">Haiti</option>
			<option value="Heard Island and Mcdonald Islands">Heard & McDonald Islands</option>
			<option value="Holy See (Vatican City State)">Vatican City</option>
			<option value="Honduras">Honduras</option>
			<option value="Hong Kong">Hong Kong</option>
			<option value="Hungary">Hungary</option>
			<option value="Iceland">Iceland</option>
			<option value="India">India</option>
			<option value="Indonesia">Indonesia</option>
			<option value="Iran, Islamic Republic of">Iran</option>
			<option value="Iraq">Iraq</option>
			<option value="Ireland">Ireland</option>
			<option value="Isle of Man">Isle of Man</option>
			<option value="Israel">Israel</option>
			<option value="Italy">Italy</option>
			<option value="Jamaica">Jamaica</option>
			<option value="Japan">Japan</option>
			<option value="Jersey">Jersey</option>
			<option value="Jordan">Jordan</option>
			<option value="Kazakhstan">Kazakhstan</option>
			<option value="Kenya">Kenya</option>
			<option value="Kiribati">Kiribati</option>
			<option value="North Korea">North Korea</option>
			<option value="South Korea">South Korea</option>
			<option value="Kosovo">Kosovo</option>
			<option value="Kuwait">Kuwait</option>
			<option value="Kyrgyzstan">Kyrgyzstan</option>
			<option value="Laos">Laos</option>
			<option value="Latvia">Latvia</option>
			<option value="Lebanon">Lebanon</option>
			<option value="Lesotho">Lesotho</option>
			<option value="Liberia">Liberia</option>
			<option value="Libyan Arab Jamahiriya">Libya</option>
			<option value="Liechtenstein">Liechtenstein</option>
			<option value="Lithuania">Lithuania</option>
			<option value="Luxembourg">Luxembourg</option>
			<option value="Macao">Macao</option>
			<option value="Macedonia, the Former Yugoslav Republic of">North Macedonia</option>
			<option value="Madagascar">Madagascar</option>
			<option value="Malawi">Malawi</option>
			<option value="Malaysia">Malaysia</option>
			<option value="Maldives">Maldives</option>
			<option value="Mali">Mali</option>
			<option value="Malta">Malta</option>
			<option value="Marshall Islands">Marshall Islands</option>
			<option value="Martinique">Martinique</option>
			<option value="Mauritania">Mauritania</option>
			<option value="Mauritius">Mauritius</option>
			<option value="Mayotte">Mayotte</option>
			<option value="Mexico">Mexico</option>
			<option value="Micronesia, Federated States of">Micronesia</option>
			<option value="Moldova, Republic of">Moldova</option>
			<option value="Monaco">Monaco</option>
			<option value="Mongolia">Mongolia</option>
			<option value="Montenegro">Montenegro</option>
			<option value="Montserrat">Montserrat</option>
			<option value="Morocco">Morocco</option>
			<option value="Mozambique">Mozambique</option>
			<option value="Myanmar">Myanmar (Burma)</option>
			<option value="Namibia">Namibia</option>
			<option value="Nauru">Nauru</option>
			<option value="Nepal">Nepal</option>
			<option value="Netherlands">Netherlands</option>
			<option value="Netherlands Antilles">Curaçao</option>
			<option value="New Caledonia">New Caledonia</option>
			<option value="New Zealand">New Zealand</option>
			<option value="Nicaragua">Nicaragua</option>
			<option value="Niger">Niger</option>
			<option value="Nigeria">Nigeria</option>
			<option value="Niue">Niue</option>
			<option value="Norfolk Island">Norfolk Island</option>
			<option value="Northern Mariana Islands">Northern Mariana Islands</option>
			<option value="Norway">Norway</option>
			<option value="Oman">Oman</option>
			<option value="Pakistan">Pakistan</option>
			<option value="Palau">Palau</option>
			<option value="Palestinian Territory, Occupied">Palestine</option>
			<option value="Panama">Panama</option>
			<option value="Papua New Guinea">Papua New Guinea</option>
			<option value="Paraguay">Paraguay</option>
			<option value="Peru">Peru</option>
			<option value="Philippines">Philippines</option>
			<option value="Pitcairn">Pitcairn Islands</option>
			<option value="Poland">Poland</option>
			<option value="Portugal">Portugal</option>
			<option value="Puerto Rico">Puerto Rico</option>
			<option value="Qatar">Qatar</option>
			<option value="Reunion">Réunion</option>
			<option value="Romania">Romania</option>
			<option value="Russian Federation">Russia</option>
			<option value="Rwanda">Rwanda</option>
			<option value="Saint Barthelemy">St. Barthélemy</option>
			<option value="Saint Helena">St. Helena</option>
			<option value="Saint Kitts and Nevis">St. Kitts & Nevis</option>
			<option value="Saint Lucia">St. Lucia</option>
			<option value="Saint Martin">St. Martin</option>
			<option value="Saint Pierre and Miquelon">St. Pierre & Miquelon</option>
			<option value="Saint Vincent and the Grenadines">St. Vincent & Grenadines</option>
			<option value="Samoa">Samoa</option>
			<option value="San Marino">San Marino</option>
			<option value="Sao Tome and Principe">São Tomé & Príncipe</option>
			<option value="Saudi Arabia">Saudi Arabia</option>
			<option value="Senegal">Senegal</option>
			<option value="Serbia">Serbia</option>
			<option value="Serbia and Montenegro">Serbia</option>
			<option value="Seychelles">Seychelles</option>
			<option value="Sierra Leone">Sierra Leone</option>
			<option value="Singapore">Singapore</option>
			<option value="Sint Maarten">Sint Maarten</option>
			<option value="Slovakia">Slovakia</option>
			<option value="Slovenia">Slovenia</option>
			<option value="Solomon Islands">Solomon Islands</option>
			<option value="Somalia">Somalia</option>
			<option value="South Africa">South Africa</option>
			<option value="South Georgia and the South Sandwich Islands">South Georgia & South Sandwich Islands</option>
			<option value="South Sudan">South Sudan</option>
			<option value="Spain">Spain</option>
			<option value="Sri Lanka">Sri Lanka</option>
			<option value="Sudan">Sudan</option>
			<option value="Suriname">Suriname</option>
			<option value="Svalbard and Jan Mayen">Svalbard & Jan Mayen</option>
			<option value="Swaziland">Eswatini</option>
			<option value="Sweden">Sweden</option>
			<option value="Switzerland">Switzerland</option>
			<option value="Syrian Arab Republic">Syria</option>
			<option value="Taiwan, Province of China">Taiwan</option>
			<option value="Tajikistan">Tajikistan</option>
			<option value="Tanzania, United Republic of">Tanzania</option>
			<option value="Thailand">Thailand</option>
			<option value="Timor-Leste">Timor-Leste</option>
			<option value="Togo">Togo</option>
			<option value="Tokelau">Tokelau</option>
			<option value="Tonga">Tonga</option>
			<option value="Trinidad and Tobago">Trinidad & Tobago</option>
			<option value="Tunisia">Tunisia</option>
			<option value="Turkey">Turkey</option>
			<option value="Turkmenistan">Turkmenistan</option>
			<option value="Turks and Caicos Islands">Turks & Caicos Islands</option>
			<option value="Tuvalu">Tuvalu</option>
			<option value="Uganda">Uganda</option>
			<option value="Ukraine">Ukraine</option>
			<option value="United Arab Emirates">United Arab Emirates</option>
			<option value="United Kingdom">United Kingdom</option>
			<option value="United States">United States</option>
			<option value="U.S. Outlying Islands">U.S. Outlying Islands</option>
			<option value="Uruguay">Uruguay</option>
			<option value="Uzbekistan">Uzbekistan</option>
			<option value="Vanuatu">Vanuatu</option>
			<option value="Venezuela">Venezuela</option>
			<option value="Viet Nam">Vietnam</option>
			<option value="British Virgin Islands">British Virgin Islands</option>
			<option value="Virgin Islands, U.s.">U.S. Virgin Islands</option>
			<option value="Wallis and Futuna">Wallis & Futuna</option>
			<option value="Western Sahara">Western Sahara</option>
			<option value="Yemen">Yemen</option>
			<option value="Zambia">Zambia</option>
			<option value="Zimbabwe">Zimbabwe</option>';			
			
			
			if($action == 'uploadproductimages'){			
				  
				  if($this->request->getFileMultiple('files'))
				  {
					  $files = $this->request->getFileMultiple('files');

					  $imagesFiles = array();
					  foreach ($files as $file) {		   
						  
						  // create thumbs
						 \Config\Services::image()
		                 ->withFile($file)
		                 ->resize(300, 300, false, 'height')
		                 ->save($dir .'thumbnails/'.$file->getName());
						 
						 // create icons
						 \Config\Services::image()
		                 ->withFile($file)
		                 ->resize(100, 100, false, 'height')
		                 ->save($dir .'icons/'.$file->getName());						 
						  
						  // save original
						  $file->move($dir);					
						  $imagename = $file->getName();
						  $imagesFiles[] = $imagename;
						  						               
					  }
					  
					$filesUploaded = implode(",", $imagesFiles);
					$response = ['result' => $filesUploaded,'token' => csrf_hash()];
					return $this->response->setJSON($response); 
				  }			  


			}elseif($action == 'setRecordperpage'){
				
				$vals = $this->request->getVar('vals');
				if(!empty($vals)){
					
					$session = session();
					$session->set('record_pr_page', $vals);
					echo $vals;
					
				};
				
				
			// get sub categories list
			}elseif($action == 'getsubcats'){
				
				$catid = $this->request->getVar('mcat');
				if(!empty($catid)){
					
					$where_cat = "active_status = 1 AND cat_parent = '".$catid."' ";
				    $subcategories = $categoryModel->where($where_cat)->orderBy('catid', 'ASC')->findAll();
					
					foreach($subcategories as $subcat):
					
					   echo '<div class="mb-1"><input type="checkbox" name="product_categories[]" id="product_categories_'.$subcat['catid'].'" value="'.$subcat['catid'].'"> '.$subcat['cat_name'].'</div>';
					  
					
					endforeach;
					
				}
				
			}elseif($action == 'addnew'){
				
				// add new product				
				$prodname = $this->request->getVar('product_name');
				$newprod = $productModel->where('product_name', $prodname)->first();
				
				if(empty($newprod['product_name'])){
					
				    if(!empty($this->request->getVar('product_categories'))){
					    $categories = ','.implode(",",$this->request->getVar('product_categories'));
					}else{
						$categories = '';
					};
					
					$data = [
						'product_code' => $this->request->getVar('product_code'),
						'product_name' => $this->request->getVar('product_name'),
						'product_slug' => slug($this->request->getVar('product_name')),
						'product_sub_text' => $this->request->getVar('product_sub_text'),
						'product_categories' => $this->request->getVar('main_categories').$categories,
						'gender' => $this->request->getVar('gender'),
						'product_price' => $this->request->getVar('product_price'),
						'sale_price' => $this->request->getVar('sale_price'),
						'discounts' => $this->request->getVar('discounts'),
						'product_desc' => $this->request->getVar('product_desc'),
						'product_images' => $this->request->getVar('product_images'),
						'product_video' => $this->request->getVar('product_video'),
						
						'key_features' => $this->request->getVar('key_features'),
						'meta_title' => $this->request->getVar('meta_title'),
						'meta_keywords' => $this->request->getVar('meta_keywords'),
						'meta_description' => $this->request->getVar('meta_description'),
						'product_brand' => $this->request->getVar('product_brand'),
						'available_stock' => $this->request->getVar('available_stock'),
						'age_group' => $this->request->getVar('age_group'),
						
						'delivery_condition' => $this->request->getVar('delivery_condition'),
						'product_status' => $this->request->getVar('product_status'),
						'prod_length' => $this->request->getVar('prod_length'),
						'prod_width' => $this->request->getVar('prod_width'),
						'prod_height' => $this->request->getVar('prod_height'),
						'prod_weight' => $this->request->getVar('prod_weight'),
						'weight_option' => $this->request->getVar('weight_option'),
						'product_color' => $this->request->getVar('product_color'),
						'product_matetial' => $this->request->getVar('product_matetial'),
						'product_no_component' => $this->request->getVar('product_no_component'),
						'product_qty' => $this->request->getVar('product_qty'),
						'product_content_inside' => $this->request->getVar('product_content_inside'),
						'is_exclusive' => $this->request->getVar('is_exclusive'),
						'best_seller' => $this->request->getVar('best_seller'),
												
						'battery_required' => $this->request->getVar('battery_required'),
						'battery_type' => $this->request->getVar('battery_type'),
						'batteries_included' => $this->request->getVar('batteries_included'),
						'no_of_battery' => $this->request->getVar('no_of_battery'),
						'assembly_required' => $this->request->getVar('assembly_required'),
						'washable' => $this->request->getVar('washable'),
						'charger_included' => $this->request->getVar('charger_included'),
						'style_code' => $this->request->getVar('style_code'),
						'country_of_origin' => $this->request->getVar('country_of_origin'),
						'commodity_name' => $this->request->getVar('commodity_name'),
						'care_instructions' => $this->request->getVar('care_instructions'),
						'safety_warning' => $this->request->getVar('safety_warning'),
						'marketed_by' => $this->request->getVar('marketed_by'),
						'manufacturer' => $this->request->getVar('manufacturer'),
						'vendor_group' => $this->request->getVar('vendor_group'),
						'customer_care_address' => $this->request->getVar('customer_care_address'),
						'manufacturer_address' => $this->request->getVar('manufacturer_address'),						
						'marketer_address' => $this->request->getVar('marketer_address'),
						'importer_address' => $this->request->getVar('importer_address'),
						'manufacturing_date' => $this->request->getVar('manufacturing_date'),						
						'date_created' => date('Y-m-d h:i:s'),
						'author' => $logged_admin						
					];
				   
					$result = $productModel->insert($data);
					if($result){ 
					$message = '<div class="callout callout-success rounded-0 py-2">Product added successfully!</div>';					  
					}else{ 
					$message = '<div class="callout callout-danger rounded-0 py-2">Unable to add product!</div>';
					}
					
                    $response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);	
					
				}else{
					
					$response = ['message' => '<div class="callout callout-danger rounded-0 py-2">Duplicate product name!</div>','token' => csrf_hash()];
					return $this->response->setJSON($response);
					
				};
				
			
			
			}elseif($action == 'updateproduct'){
				
				
				// update product
				if(!empty($this->request->getVar('product_categories'))){
					$categories = ','.implode(",",$this->request->getVar('product_categories'));
				}else{
					$categories = '';
				};
					
				$updatedata = [					
					'product_name' => $this->request->getVar('product_name'),
					'product_slug' => slug($this->request->getVar('product_name')),
					'product_sub_text' => $this->request->getVar('product_sub_text'),
					'product_categories' => $this->request->getVar('main_categories').','.$categories,
					'gender' => $this->request->getVar('gender'),
					'product_price' => $this->request->getVar('product_price'),
					'sale_price' => $this->request->getVar('sale_price'),
					'discounts' => $this->request->getVar('discounts'),
					'product_desc' => $this->request->getVar('product_desc'),
					'product_images' => $this->request->getVar('product_images'),
					'product_video' => $this->request->getVar('product_video'),
					
					'key_features' => $this->request->getVar('key_features'),
					'meta_title' => $this->request->getVar('meta_title'),
					'meta_keywords' => $this->request->getVar('meta_keywords'),
					'meta_description' => $this->request->getVar('meta_description'),
					'product_brand' => $this->request->getVar('product_brand'),
					'available_stock' => $this->request->getVar('available_stock'),
					'age_group' => $this->request->getVar('age_group'),
					
					'delivery_condition' => $this->request->getVar('delivery_condition'),
					'product_status' => $this->request->getVar('product_status'),
					'prod_length' => $this->request->getVar('prod_length'),
					'prod_width' => $this->request->getVar('prod_width'),
					'prod_height' => $this->request->getVar('prod_height'),
					'prod_weight' => $this->request->getVar('prod_weight'),
					'weight_option' => $this->request->getVar('weight_option'),
					'product_color' => $this->request->getVar('product_color'),
					'product_matetial' => $this->request->getVar('product_matetial'),
					'product_no_component' => $this->request->getVar('product_no_component'),
					'product_qty' => $this->request->getVar('product_qty'),
					'product_content_inside' => $this->request->getVar('product_content_inside'),
					'is_exclusive' => $this->request->getVar('is_exclusive'),
					'best_seller' => $this->request->getVar('best_seller'),
											
					'battery_required' => $this->request->getVar('battery_required'),
					'battery_type' => $this->request->getVar('battery_type'),
					'batteries_included' => $this->request->getVar('batteries_included'),
					'no_of_battery' => $this->request->getVar('no_of_battery'),
					'assembly_required' => $this->request->getVar('assembly_required'),
					'washable' => $this->request->getVar('washable'),
					'charger_included' => $this->request->getVar('charger_included'),
					'style_code' => $this->request->getVar('style_code'),
					'country_of_origin' => $this->request->getVar('country_of_origin'),
					'commodity_name' => $this->request->getVar('commodity_name'),
					'care_instructions' => $this->request->getVar('care_instructions'),
					'safety_warning' => $this->request->getVar('safety_warning'),
					'marketed_by' => $this->request->getVar('marketed_by'),
					'manufacturer' => $this->request->getVar('manufacturer'),
					'vendor_group' => $this->request->getVar('vendor_group'),
					'customer_care_address' => $this->request->getVar('customer_care_address'),
					'manufacturer_address' => $this->request->getVar('manufacturer_address'),						
					'marketer_address' => $this->request->getVar('marketer_address'),
					'importer_address' => $this->request->getVar('importer_address'),
					'manufacturing_date' => $this->request->getVar('manufacturing_date')		
				];
			   
				$pid = $this->request->getVar('pid');
				$result = $productModel->update($pid, $updatedata);
				if($result){ 
				$message = '<div class="callout callout-success rounded-0 py-2">Product updated successfully!</div>';					  
				}else{ 
				$message = '<div class="callout callout-danger rounded-0 py-2">Unable to add product!</div>';
				}
				
				$response = ['message' => $message,'token' => csrf_hash()];
				return $this->response->setJSON($response);
					
									
				
			
			}elseif($action == 'edit'){
				
				$message = '';
				// get editable product and update details
				$prodid = $this->request->getVar('prodid');
				$where = "pid = '$prodid'";
				$data['edit'] = $productModel->where($where)->first();
				
				$where_brand = "active_status = 1";
				$data['brands'] = $brandModel->where($where_brand)->orderBy('brandid', 'ASC')->findAll();
				
				$where_cat = "active_status = 1 AND cat_parent = 0";
				$data['categories'] = $categoryModel->where($where_cat)->orderBy('catid', 'ASC')->findAll();			
															
								
				$viewtype = ['pagetitle' => 'Edit product', 'message' => $message ];
				$datas = array_merge($viewtype, $data);				
				
				echo view('admin/include/header',$viewtype);
				echo view('admin/edit-product', $datas);
				echo view('admin/include/footer');				
				
				
			
			/* ***************************  LIST ADDED PRODUCTS ******************** */
			
			}elseif($action == 'list'){
				
				// delete selected product
				$deleteprod = $this->request->getVar('deleteprod');
				if(!empty($deleteprod)){					
					$result = $productModel->where('pid', $deleteprod)->delete();
					if($result){
					  $message = '<div class="callout callout-danger rounded-0 py-2">Product permanently deleted!</div>';	
					}					
				}else{
					$message = '';
				};
				
				$currentURL = current_url();
                $params   = $_SERVER['QUERY_STRING'];
                $fullURL = $currentURL . '?' . $params;
				
				//record_pr_page				
				$session = session();
				$record_pr_page = $session->get('record_pr_page');
				if(!empty($record_pr_page)){$record_pr_page = $record_pr_page;}else{$record_pr_page = 10;};				
                if(isset($_GET['pageno'])){$pageno = $_GET['pageno'];}else{$pageno = 1;}				
				$offset = ($pageno-1) * $record_pr_page;
				
				if(isset($_GET['submit'])){
					
					$gender = $this->request->getVar('gender');
					$agegroup = $this->request->getVar('agegroup');
					$delivertype = $this->request->getVar('delivertype');
					$brand = $this->request->getVar('brand');
					$category = $this->request->getVar('category');
					$origin = $this->request->getVar('origin');
					$status = $this->request->getVar('status');
					
					if(!empty($gender)){ $gender = " AND gender = '$gender' "; }
					if(!empty($agegroup)){ $agegroup = " AND age_group = '$agegroup' "; }
					if(!empty($delivertype)){ $delivertype = " AND delivery_condition = '$delivertype' "; }
					if(!empty($brand)){ $brand = " AND product_brand = '$brand' "; }
					if(!empty($origin)){ $origin = " AND country_of_origin = '$origin' "; }
					if(!empty($status)){ $status = " AND product_status = '$status' "; }
					if(!empty($category)){ $category = " AND product_categories LIKE '%$category%' "; }
					 
					$Swhere = " WHERE (author = 'admin' OR author = '$logged_admin') $gender $agegroup $delivertype $brand $origin $status $category ";
				}else{
					$Swhere = '';
				};
				
				// get total records
				$qrytotals = $db->query("SELECT * FROM mft_product ".$Swhere." ");
				$totalrecords = $qrytotals->getNumRows();
				
				$total_pages = ceil($totalrecords / $record_pr_page);
				
				$query = $db->query("SELECT * FROM mft_product ".$Swhere." ORDER By pid DESC LIMIT $offset, $record_pr_page");
				$results = $query->getResult();
				
				$totlDisp = 'Showing 1 to 10 of '.$totalrecords.' entries';
				
				// contents start				
				$products = '<table class="table table-sm table-bordered table-striped prodList">
				<thead>
				<tr>
				<th style="width:150px">IMAGES</th>
				<th>PRODUCT CODE</th>
				<th>PRODUCT NAME</th>
				<th class="keephidden">SUB TEXT</th>
				<th class="text-center">MRP</th>
				<th class="text-center">SALE</th>
				<th class="text-center">%BY</th>
				<th class="text-center keephidden">BRAND</th>
				<th class="text-center keephidden">CATEGORY</th>
				<th class="text-center keephidden">COLOR</th>
				<th class="text-center keephidden">MATERIAL</th>
				<th class="text-center keephidden">NO. OF COMPONENT</th>
				<th class="text-center keephidden">NET QTY</th>
				<th class="text-center keephidden">CONTENT INSIDE</th>
				<th class="text-center keephidden">IS EXCLUSIVE</th>
				<th class="text-center keephidden">BEST SELLER</th>
				<th class="text-center keephidden">BATTERIES</th>
				<th class="text-center keephidden">BATTERY TYPE</th>
				<th class="text-center keephidden">BATTERY INCLUDED</th>
				<th class="text-center keephidden">NO. OF BATTERY</th>
				<th class="text-center keephidden">ASSEMBLY REQ</th>
				<th class="text-center keephidden">WASHABLE</th>
				<th class="text-center keephidden">CHARGER</th>
				<th class="text-center keephidden">STYLE CODE</th>
				<th class="text-center keephidden">ORIGIN</th>
				<th class="text-center keephidden">COMMODITY</th>
				<th class="text-center keephidden">CARE INSTRUCTION</th>
				<th class="text-center keephidden">SAFTY WARNING</th>
				<th class="text-center keephidden">MARKETED BY</th>
				<th class="text-center keephidden">MANUFACTURER NAME</th>
				<th class="text-center keephidden">VENDOR NAME</th>
				<th class="text-center">STOCK</th>
				<th class="text-center">LENGTH</th>
				<th class="text-center">WIDTH</th>
				<th class="text-center">HEIGHT</th>
				<th class="text-center">STATUS</th>
				<th class="text-center">ACTIONS </th>
				</tr>
				</thead>
				<tbody>';
				
				if($results){
				foreach($results as $prod):	
				
				$products .= '<tr>
				<td height="50">
				<div class="position-relative" style="width:150px">';
				
				if(!empty($prod->product_images)){
					
					$pimages = explode(',', $prod->product_images);
					$margin = 0; $zindex = 1; $im = 0;
					foreach($pimages as $images): $im++;	
						
						if($im > 2){$products .= '+';}else{
						$products .= '<img src="'.base_url().'/uploads/products/icons/'.$images.'" id="ajaxImgUpload" alt="'.$prod->product_name.'" width="40" height="40" class="glImage" style="margin-left:'.$margin.'px; z-index:'.$zindex++.'">';
						}
						
						$margin =+ ($margin + 20);	
					endforeach;
					
				}else{
				    $products .= '<img src="'.base_url().'/uploads/products/thumbnails/mini-thumb.jpg" id="ajaxImgUpload" alt="product thumbnail" width="40" height="40">';
				}
				$products .= '</div>
				</td>
				<td><small>'.$prod->product_code.'</small></td>
				<td align="left" width="200"><div class="text-truncate" style="max-width:180px"><small>'.$prod->product_name.'</small></div></td>
				<td class="keephidden"><div class="text-truncate" style="max-width:180px"><small>'.$prod->product_sub_text.'</small></div></td>
				<td align="center" width="80"><small>Rs. '.$prod->product_price.'</small></td>
				<td align="center" width="80"><small>'; 
				if(!empty($prod->sale_price)){$products .= 'Rs. '.$prod->sale_price;}else{$products .= '--';} 
				$products .= '</small></td>
				<td align="center" width="80"><small>';
				if(!empty($prod->discounts)){$products .= $prod->discounts.'%';}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->product_brand)){$products .= $prod->product_brand;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';				
				if(!empty($prod->product_categories)){
				   $categories = $prod->product_categories;
				   $qrygetcats = $db->query("SELECT cat_name FROM mft_product_category WHERE FIND_IN_SET(catid, '$categories')");
				   $rescats = $qrygetcats->getResult();
				   foreach($rescats as $cats):
					   $products .= $cats->cat_name.'<br>';
				   endforeach;
				}else{
					$products .= '--';
				};				
				$products .='</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->product_color)){$products .= $prod->product_color;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->product_matetial)){$products .= $prod->product_matetial;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->product_no_component)){$products .= $prod->product_no_component;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->product_qty)){$products .= $prod->product_qty;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><div class="text-truncate" style="max-width:180px"><small>';
				if(!empty($prod->product_content_inside)){$products .= $prod->product_content_inside;}else{$products .= '--';}
				$products .= '</small></div></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->is_exclusive)){$products .= $prod->is_exclusive;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->best_seller)){$products .= $prod->best_seller;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->battery_required)){$products .= $prod->battery_required;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->battery_type)){$products .= $prod->battery_type;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->batteries_included)){$products .= $prod->batteries_included;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->no_of_battery)){$products .= $prod->no_of_battery;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->assembly_required)){$products .= $prod->assembly_required;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->washable)){$products .= $prod->washable;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->charger_included)){$products .= $prod->charger_included;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->style_code)){$products .= $prod->style_code;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->country_of_origin)){$products .= $prod->country_of_origin;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->commodity_name)){$products .= $prod->commodity_name;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><div class="text-truncate" style="max-width:180px"><small>';
				if(!empty($prod->care_instructions)){$products .= $prod->care_instructions;}else{$products .= '--';}
				$products .= '</small></div></td>
				<td class="text-center keephidden"><div class="text-truncate" style="max-width:180px"><small>';
				if(!empty($prod->safety_warning)){$products .= $prod->safety_warning;}else{$products .= '--';}
				$products .= '</small></div></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->marketed_by)){$products .= $prod->marketed_by;}else{$products .= '--';}
				$products .= '</small></td>
				<td class="text-center keephidden"><div class="text-truncate" style="max-width:180px"><small>';
				if(!empty($prod->manufacturer)){$products .= $prod->manufacturer;}else{$products .= '--';}
				$products .= '</small></div></td>
				<td class="text-center keephidden"><small>';
				if(!empty($prod->vendor_group)){$products .= $prod->vendor_group;}else{$products .= '--';}
				$products .= '</small></td>				
				<td align="center" width="60"><small>';				
				if(!empty($prod->available_stock)){$products .= $prod->available_stock;}else{$products .= '--';}
				$products .= '</small></td>
				<td align="center" width="60"><small>';
				if(!empty($prod->prod_length)){
					$products .= $prod->prod_length.'cm';}else{$products .= '--';}
					$products .= '</small></td>
				<td align="center" width="60"><small>';
				if(!empty($prod->prod_width)){
					$products .= $prod->prod_width.'cm';}else{$products .= '--';}
					$products .= '</small></td>
				<td align="center" width="60"><small>';
				if(!empty($prod->prod_height)){
					$products .= $prod->prod_height.'cm';}else{$products .= '--';}
					$products .= '</small></td>
				<td align="center" width="80"><small>';
				if($prod->product_status==1){
				$products .= '<i class="fas fa-check text-success mt-2"></i> Active';
				}else{
				$products .= '<i class="fas fa-times text-danger mt-2"></i> Inactive';
				}
				$products .= '</small>
				</td>
				<td align="center">
				<div style="width:130px">
				<small>
				<a href="'.base_url().'/admin/product?pm=products&cm=editproduct&action=edit&prodid='.$prod->pid.'" class="text-info mr-2 mt-3"><i class="far fa-edit mt-2"></i> Edit</a>
				<a href="'.base_url().'/admin/product?pm=products&cm=editproduct&action=list&deleteprod='.$prod->pid.'" class="text-danger mt-3" onClick="return confirm("Delete confirm?")"><i class="far fa-trash-alt text-danger mt-2"></i> Delete</a>
				</small>
				</div>
				</td>
				</tr>';
				
				endforeach;
				}else{ $products .= '<tr><td colspan="36" align="left"> No records!</tr>';}				
				$products .= '</tbody></table>';				
				
				// paging start
				$pagings = '';				
				$pagings .= '<div class="text-left pb-3">';
				$total_pages = ceil($totalrecords / $record_pr_page);
				$self = $fullURL.'&pageno=';
				$current_page=1;
				if (!empty($pageno)){$current_page=$pageno;}if($current_page!=1){
				$previous =$current_page-1;
				$pagings .= "<a href='".$self."1' class='btn btn-light btn-sm'>First</a>&nbsp;&nbsp;";
				$pagings .= "<a href='".$self."".$previous."' class='btn btn-light btn-sm'>Previous</a>&nbsp;&nbsp;";
				}
				$x="";
				for($i=1;$i<=$total_pages;$i++) {
				if($i==$current_page) {
				$x.= "<strong><a href='".$self."".$i."' style='color:red;text-decoration:none' class='btn btn-light btn-sm'>".$i."</a></strong>&nbsp;&nbsp;";
				}
				elseif($i>4 && $i!=$total_pages) {
				$x.= ".";
				}else{
				$x.= "<a href='".$self."".$i."' class='btn btn-light btn-sm'>".$i."</a>&nbsp;&nbsp;";
				}}
				$pagings .= $x;
				if($current_page!=$total_pages){
				$next=$current_page+1;
				$pagings .= "<a href='".$self."".$next."' class='btn btn-light btn-sm'>Next</a>&nbsp;&nbsp;";
				$pagings .= "<a href='".$self."".$total_pages."' class='btn btn-light btn-sm'>Last</a>&nbsp;&nbsp;";
				}
				$pagings .= '</div>'; 
				
				// paging end
				
				// brandList
				$brandList = '';
				$data['brands'] = $brandModel->where('active_status', 1)->orderBy('brandid', 'ASC')->findAll();
				foreach($data['brands'] as $brand):
				  $brandList .= '<option value="'.$brand['brand_name'].'">'.$brand['brand_name'].'</option>';
				endforeach;
				 
				$categoryList = '';
				// categoryList	
				$data['categories'] = $categoryModel->where('active_status', 1)->orderBy('catid', 'ASC')->findAll();			
				foreach($data['categories'] as $cats):
				  $categoryList .= '<option value="'.$cats['catid'].'">'.$cats['cat_name'].'</option>';
				endforeach;
				 				
				$viewtype = ['pagetitle' => 'Product List', 'message' => $message, 'pagings' => $pagings, 'productList' => $products, 'totlDisp' => $totlDisp, 'categoryList' => $categoryList, 'brandList' => $brandList, 'countryList' => $countryList];
				echo view('admin/include/header',$viewtype);
				echo view('admin/product-list', $viewtype);
				echo view('admin/include/footer');									
				
				
			}else{
				
				// add new product		
				$data['productcode'] = $productModel->orderBy('pid', 'DESC')->first();
				$where_brand = "active_status = 1";
				$data['brands'] = $brandModel->where($where_brand)->orderBy('brandid', 'ASC')->findAll();
				
				$where_cat = "active_status = 1 AND cat_parent = 0";
				$data['categories'] = $categoryModel->where($where_cat)->orderBy('catid', 'ASC')->findAll();				
				
			    $head = ['pagetitle' => 'Add new product'];
			    echo view('admin/include/header',$head);
			    echo view('admin/product',$data);
			    echo view('admin/include/footer');				
				
				
				
			}




		/* **************************** product funcs end ******************************* */
		
				
		// homepage settings funcs start
		
		}elseif($page == 'homepage-settings'){		
			

			 $homepageModel = new HomepageModel();
             helper(['text','url','form']);
			 $request = service('request');
			 $action = $this->request->getVar('action');
			 
			 if(ENVIRONMENT=='development'){
				$dir = 'C:/xampp/htdocs/myfirstoys/uploads/home/';
			 }else{
				$dir = '/home/customer/www/myfirstoys.com/public_html/uploads/home/';
			 };			 
			 
			 
			 //$records = $homepageModel->where('id',20)->first();
					 
			 if($action == 'saveBlock'){
				 
				 // save homepage sections
				 $homeblock = $action = $this->request->getVar('homeblock');
				 
				 // BANNER SECTION 
				 if($homeblock == 'homebanners'){
					 
					if($this->request->getFileMultiple('files'))
					  {
						  $files = $this->request->getFileMultiple('files');
	
						  $imagesFiles = array();
						  foreach ($files as $file) {		   
							  
							  $file->move($dir);					
							  $imagename = $file->getName();
							  $imagesFiles[] = $imagename;
																   
						  }
						  
						$filesUploaded = implode(",", $imagesFiles);						
						// update records
                        $data = ['block_content' => $filesUploaded,'active_status' => 1];					
					    $result = $homepageModel->update(1, $data);			  
						if($result){
							$message = 'Banners saved successfully!';
						}else{
							$message = 'Something went wrong!';
						}
						$response = ['result' => $message,'token' => csrf_hash()];
						return $this->response->setJSON($response);						
						 
					  }					 
					 
				 };
					 
				 
				 // FIRST SECTION			 
				 if($homeblock == 'frmOne'){
					 
                    $records = $homepageModel->where('id',2)->first();
					$contents = json_decode($records['block_content'],true);
					
					if(!empty($_FILES['seasonBanner']['name'])) {						
						$input = $this->validate([
						  'seasonBanner' => [
							  'uploaded[seasonBanner]',
							  'mime_in[seasonBanner,image/jpg,image/jpeg,image/png,image/gif]',
							  'max_size[seasonBanner,4096]',
						  ]
						]);				  
						if(!$input) {
						  $message = 'Choose a valid file';
						} else{
						  $img = $this->request->getFile('seasonBanner');
						  $img->move($dir);					
						  $seasonBanner = $img->getName();					  
						}
											
					}else{
						$seasonBanner = $contents[0]['seasonBanner'];
					};
					
					$block_heading = $this->request->getVar('block_heading');
					$button_one_title = $this->request->getVar('button_one_title');
					$button_one_url = $this->request->getVar('button_one_url');
					$button_two_title = $this->request->getVar('button_two_title');
					$button_two_url = $this->request->getVar('button_two_url');
					$button_title = $this->request->getVar('button_title');
					$button_url = $this->request->getVar('button_url');
					$seasonBanner = $seasonBanner;
					
					$rowCategory = $this->request->getVar('rowCategory');
					$rowItem1 = $this->request->getVar('rowItem1');
					$rowItem2 = $this->request->getVar('rowItem2');
					$rowItem3 = $this->request->getVar('rowItem3');
					
					$items = array();
					foreach(array_keys($rowCategory) as $key) {
					  $items[] = '{"rowCategory":"'.$rowCategory[$key].'","rowItem1":"'.$rowItem1[$key].'","rowItem2":"'.$rowItem2[$key].'","rowItem3":"'.$rowItem3[$key].'"}';
                    }					
					$products = implode(',',$items);					

					
					$block_content = '[{"block_heading":"'.$block_heading.'","button_one_title":"'.$button_one_title.'","button_one_url":"'.$button_one_url.'","button_two_title":"'.$button_two_title.'","button_two_url":"'.$button_two_url.'","button_title":"'.$button_title.'","button_url":"'.$button_url.'","seasonBanner":"'.$seasonBanner.'"},'.$products.']';
					
					// update record
					$data = [
						'block_content' => $block_content,
						'active_status' => 1,
					];
					
					$result = $homepageModel->update(2, $data);			  
					if($result){ 
					$message = 'Details saved successfully!';					  
					}else{ 
					$message = 'Unable to update details!';
					}					
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);									
					 
				 };
				 
				 
                 // THIRD SECTION			 
				 if($homeblock == 'frmTree'){
					 					
					$age_title = $this->request->getVar('age_title');
					$age_sub_title = $this->request->getVar('age_sub_title');
					$season_assentials_title = $this->request->getVar('season_assentials_title');
					$season_assentials_sub_title = $this->request->getVar('season_assentials_sub_title');
					
					$prodName = $this->request->getVar('prodName');
					$prodUrl = $this->request->getVar('prodUrl');
					$disCount = $this->request->getVar('disCount');
					$prodImg = $this->request->getVar('prodImg');
					
					$items = array();
					foreach(array_keys($prodName) as $key) {
					  $items[] = '{"prodName":"'.$prodName[$key].'","prodUrl":"'.$prodUrl[$key].'","disCount":"'.$disCount[$key].'","prodImg":"'.$prodImg[$key].'"}';
                    }					
					$productsItems = implode(',',$items);
										
					$block_content = '[{"age_title":"'.$age_title.'","age_sub_title":"'.$age_sub_title.'","season_assentials_title":"'.$season_assentials_title.'","season_assentials_sub_title":"'.$season_assentials_sub_title.'"},'.$productsItems.']';
					
					// update record
					$data = [
						'block_content' => $block_content,
						'active_status' => 1,
					];
					
					$result = $homepageModel->update(4, $data);			  
					if($result){ 
					$message = 'Details saved successfully!';					  
					}else{ 
					$message = 'Unable to update details!';
					}					
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);										
					 
				 };
				 
				 
                 // Four SECTION			 
				 if($homeblock == 'frmFour'){
					 					
					$outwear_edit_title = $this->request->getVar('outwear_edit_title');
					$outwear_edit_sub_title = $this->request->getVar('outwear_edit_sub_title');
					
					$prodName = $this->request->getVar('prodName');
					$prodUrl = $this->request->getVar('prodUrl');
					$disCount = $this->request->getVar('disCount');
					$prodImg = $this->request->getVar('prodImg');
					
					$items = array();
					foreach(array_keys($prodName) as $key) {
					  $items[] = '{"prodName":"'.$prodName[$key].'","prodUrl":"'.$prodUrl[$key].'","disCount":"'.$disCount[$key].'","prodImg":"'.$prodImg[$key].'"}';
                    }					
					$productsItems = implode(',',$items);
										
					$block_content = '[{"outwear_edit_title":"'.$outwear_edit_title.'","outwear_edit_sub_title":"'.$outwear_edit_sub_title.'"},'.$productsItems.']';
					
					// update record
					$data = [
						'block_content' => $block_content,
						'active_status' => 1,
					];
					
					$result = $homepageModel->update(5, $data);			  
					if($result){ 
					$message = 'Details saved successfully!';					  
					}else{ 
					$message = 'Unable to update details!';
					}					
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);										
					 
				 };


                 // FIVE SECTION			 
				 if($homeblock == 'frmFive'){
					 					
					$assentials_title = $this->request->getVar('assentials_title');
					$assentials_sub_title = $this->request->getVar('assentials_sub_title');
					
					$prodName = $this->request->getVar('prodName');
					$prodUrl = $this->request->getVar('prodUrl');
					$disCount = $this->request->getVar('disCount');
					$prodImg = $this->request->getVar('prodImg');
					
					$items = array();
					foreach(array_keys($prodName) as $key) {
					  $items[] = '{"prodName":"'.$prodName[$key].'","prodUrl":"'.$prodUrl[$key].'","disCount":"'.$disCount[$key].'","prodImg":"'.$prodImg[$key].'"}';
                    }					
					$productsItems = implode(',',$items);
										
					$block_content = '[{"assentials_title":"'.$assentials_title.'","assentials_sub_title":"'.$assentials_sub_title.'"},'.$productsItems.']';
					
					// update record
					$data = [
						'block_content' => $block_content,
						'active_status' => 1,
					];
					
					$result = $homepageModel->update(6, $data);			  
					if($result){ 
					$message = 'Details saved successfully!';					  
					}else{ 
					$message = 'Unable to update details!';
					}					
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);										
					 
				 };
				 
				 
				 // SIX SECTION
				 
				 
				 // SEVEN SECTION 
				 if($homeblock == 'frmSeven'){
					 
                    $records = $homepageModel->where('id',8)->first();
					$contents = json_decode($records['block_content'],true);
					
					if(!empty($_FILES['dailyCarebanner']['name'])) {						
						$input = $this->validate([
						  'dailyCarebanner' => [
							  'uploaded[dailyCarebanner]',
							  'mime_in[dailyCarebanner,image/jpg,image/jpeg,image/png,image/gif]',
							  'max_size[dailyCarebanner,4096]',
						  ]
						]);				  
						if(!$input) {
						  $message = 'Choose a valid file';
						} else{
						  $img = $this->request->getFile('dailyCarebanner');
						  $img->move($dir);					
						  $dailyCarebanner = $img->getName();					  
						}
											
					}else{
						$dailyCarebanner = $contents[0]['dailyCarebanner'];
					};
					
					$block_one_title = $this->request->getVar('block_one_title');
					$bnrUrl = $this->request->getVar('bnrUrl');
					$block_two_title = $this->request->getVar('block_two_title');
					$dailyCarebanner = $dailyCarebanner;
					
					// Baby Diapers & more
					$prodName = $this->request->getVar('prodName');
					$prodUrl = $this->request->getVar('prodUrl');
					$prodImg = $this->request->getVar('prodImg');
					
					$itemsone = array();
					foreach(array_keys($prodName) as $key) {
					  $itemsone[] = '{"prodName":"'.$prodName[$key].'","prodUrl":"'.$prodUrl[$key].'","prodImg":"'.$prodImg[$key].'"}';
                    }					
					$products = implode(',',$itemsone);
					
					$block_content_seven = '[{"block_one_title":"'.$block_one_title.'","bnrUrl":"'.$bnrUrl.'","block_two_title":"'.$block_two_title.'","dailyCarebanner":"'.$dailyCarebanner.'"},'.$products.']';
					
					
					// Bath & Skincare
					$prodNames = $this->request->getVar('prodNames');
					$prodUrls = $this->request->getVar('prodUrls');
					$prodImgs = $this->request->getVar('prodImgs');
					
					$itemstwo = array();
					foreach(array_keys($prodNames) as $key) {
					  $itemstwo[] = '{"prodNames":"'.$prodNames[$key].'","prodUrls":"'.$prodUrls[$key].'","prodImgs":"'.$prodImgs[$key].'"}';
                    }					
					$block_content_twentone = '['.implode(',',$itemstwo).']';				
					
							
					// update record
					$data = [ 'block_content' => $block_content_seven,'active_status' => 1 ];
					$homepageModel->update(8, $data);
					
					$data2 = [ 'block_content' => $block_content_twentone,'active_status' => 1 ];					
					$result = $homepageModel->update(21, $data2);			  
					if($result){ 
					$message = 'Details saved successfully!';					  
					}else{ 
					$message = 'Unable to update details!';
					}					
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);									
					 
				 };
				 
				 
				 // EIGHT SECTION 
				 if($homeblock == 'frmEight'){
					 
                    $records = $homepageModel->where('id',9)->first();
					$contents = json_decode($records['block_content'],true);
					
					if(!empty($_FILES['FeedingBanner']['name'])) {						
						$input = $this->validate([
						  'FeedingBanner' => [
							  'uploaded[FeedingBanner]',
							  'mime_in[FeedingBanner,image/jpg,image/jpeg,image/png,image/gif]',
							  'max_size[FeedingBanner,4096]',
						  ]
						]);				  
						if(!$input) {
						  $message = 'Choose a valid file';
						} else{
						  $img = $this->request->getFile('FeedingBanner');
						  $img->move($dir);					
						  $FeedingBanner = $img->getName();					  
						}
											
					}else{
						$FeedingBanner = $contents[0]['FeedingBanner'];
					};
					
					$bnrUrl = $this->request->getVar('bnrUrl');
					$FeedingBanner = $FeedingBanner;
					
					// Baby Diapers & more
					$prodName = $this->request->getVar('prodName');
					$prodUrl = $this->request->getVar('prodUrl');
					$prodImg = $this->request->getVar('prodImg');
					
					$itemsone = array();
					foreach(array_keys($prodName) as $key) {
					  $itemsone[] = '{"prodName":"'.$prodName[$key].'","prodUrl":"'.$prodUrl[$key].'","prodImg":"'.$prodImg[$key].'"}';
                    }					
					$products = implode(',',$itemsone);
					
					$block_content = '[{"FeedingBanner":"'.$FeedingBanner.'","bnrUrl":"'.$bnrUrl.'"},'.$products.']';			
					
							
					// update record
					$data = [ 'block_content' => $block_content,'active_status' => 1 ];
					$result = $homepageModel->update(9, $data);
			  
					if($result){ 
					$message = 'Details saved successfully!';					  
					}else{ 
					$message = 'Unable to update details!';
					}					
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);									
					 
				 };
				 
				 
				 
				 
				 // NINE SECTION
				 
				 
				 
				 // TEN SECTION 
				 if($homeblock == 'frmTen'){
					 
                    $records = $homepageModel->where('id',11)->first();
					$contents = json_decode($records['block_content'],true);
					
					if(!empty($_FILES['toysBanner']['name'])) {						
						$input = $this->validate([
						  'toysBanner' => [
							  'uploaded[toysBanner]',
							  'mime_in[toysBanner,image/jpg,image/jpeg,image/png,image/gif]',
							  'max_size[toysBanner,4096]',
						  ]
						]);				  
						if(!$input) {
						  $message = 'Choose a valid file';
						} else{
						  $img = $this->request->getFile('toysBanner');
						  $img->move($dir);					
						  $toysBanner = $img->getName();					  
						}
											
					}else{
						$toysBanner = $contents[0]['toysBanner'];
					};
					
					$bnrUrl = $this->request->getVar('bnrUrl');
					$toysBanner = $toysBanner;
					
					
					$prodName = $this->request->getVar('prodName');
					$prodUrl = $this->request->getVar('prodUrl');
					$prodImg = $this->request->getVar('prodImg');
					
					$itemsone = array();
					foreach(array_keys($prodName) as $key) {
					  $itemsone[] = '{"prodName":"'.$prodName[$key].'","prodUrl":"'.$prodUrl[$key].'","prodImg":"'.$prodImg[$key].'"}';
                    }					
					$products = implode(',',$itemsone);
					
					$block_content = '[{"toysBanner":"'.$toysBanner.'","bnrUrl":"'.$bnrUrl.'"},'.$products.']';					
							
					// update record
					$data = [ 'block_content' => $block_content,'active_status' => 1 ];
					$result = $homepageModel->update(11, $data);
			  
					if($result){ 
					$message = 'Details saved successfully!';					  
					}else{ 
					$message = 'Unable to update details!';
					}					
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);									
					 
				 };
				 
				 
				 // ELEVEN SECTION 
				 if($homeblock == 'frmEleven'){
					 
                    $records = $homepageModel->where('id',12)->first();
					$contents = json_decode($records['block_content'],true);
					
					if(!empty($_FILES['gearBanner']['name'])) {						
						$input = $this->validate([
						  'gearBanner' => [
							  'uploaded[gearBanner]',
							  'mime_in[gearBanner,image/jpg,image/jpeg,image/png,image/gif]',
							  'max_size[gearBanner,4096]',
						  ]
						]);				  
						if(!$input) {
						  $message = 'Choose a valid file';
						} else{
						  $img = $this->request->getFile('gearBanner');
						  $img->move($dir);					
						  $gearBanner = $img->getName();					  
						}
											
					}else{
						$gearBanner = $contents[0]['gearBanner'];
					};
					
					$bnrUrl = $this->request->getVar('bnrUrl');
					$gearBanner = $gearBanner;					
					
					$prodName = $this->request->getVar('prodName');
					$prodUrl = $this->request->getVar('prodUrl');
					$prodImg = $this->request->getVar('prodImg');
					
					$itemsone = array();
					foreach(array_keys($prodName) as $key) {
					  $itemsone[] = '{"prodName":"'.$prodName[$key].'","prodUrl":"'.$prodUrl[$key].'","prodImg":"'.$prodImg[$key].'"}';
                    }					
					$products = implode(',',$itemsone);
					
					$block_content = '[{"gearBanner":"'.$gearBanner.'","bnrUrl":"'.$bnrUrl.'"},'.$products.']';					
							
					// update record
					$data = [ 'block_content' => $block_content,'active_status' => 1 ];
					$result = $homepageModel->update(12, $data);
			  
					if($result){ 
					$message = 'Details saved successfully!';					  
					}else{ 
					$message = 'Unable to update details!';
					}					
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);									
					 
				 };


				 // TWELVE SECTION 
				 if($homeblock == 'frmTwelve'){
					 
                    $records = $homepageModel->where('id',13)->first();
					$contents = json_decode($records['block_content'],true);
					
					if(!empty($_FILES['libraryBanner']['name'])) {						
						$input = $this->validate([
						  'libraryBanner' => [
							  'uploaded[libraryBanner]',
							  'mime_in[libraryBanner,image/jpg,image/jpeg,image/png,image/gif]',
							  'max_size[libraryBanner,4096]',
						  ]
						]);				  
						if(!$input) {
						  $message = 'Choose a valid file';
						} else{
						  $img = $this->request->getFile('libraryBanner');
						  $img->move($dir);					
						  $libraryBanner = $img->getName();					  
						}
											
					}else{
						$libraryBanner = $contents[0]['libraryBanner'];
					};
					
					if(!empty($_FILES['authorsBanner']['name'])) {						
						$input = $this->validate([
						  'authorsBanner' => [
							  'uploaded[authorsBanner]',
							  'mime_in[authorsBanner,image/jpg,image/jpeg,image/png,image/gif]',
							  'max_size[authorsBanner,4096]',
						  ]
						]);				  
						if(!$input) {
						  $message = 'Choose a valid file';
						} else{
						  $img = $this->request->getFile('authorsBanner');
						  $img->move($dir);					
						  $authorsBanner = $img->getName();					  
						}
											
					}else{
						$authorsBanner = $contents[0]['authorsBanner'];
					};
					
					
					$bnrUrl = $this->request->getVar('bnrUrl');
					$buttonTitle = $this->request->getVar('buttonTitle');
					$buttonUrl = $this->request->getVar('buttonUrl');
					$libraryBanner = $libraryBanner;
					$authorsBanner = $authorsBanner;					
					
					$prodName = $this->request->getVar('prodName');
					$prodUrl = $this->request->getVar('prodUrl');
					$prodImg = $this->request->getVar('prodImg');
					
					$itemsone = array();
					foreach(array_keys($prodName) as $key) {
					  $itemsone[] = '{"prodName":"'.$prodName[$key].'","prodUrl":"'.$prodUrl[$key].'","prodImg":"'.$prodImg[$key].'"}';
                    }					
					$products = implode(',',$itemsone);
					
					$block_content = '[{"bnrUrl":"'.$bnrUrl.'","buttonTitle":"'.$buttonTitle.'","buttonUrl":"'.$buttonUrl.'","libraryBanner":"'.$libraryBanner.'","authorsBanner":"'.$authorsBanner.'"},'.$products.']';					
							
					// update record
					$data = [ 'block_content' => $block_content,'active_status' => 1 ];
					$result = $homepageModel->update(13, $data);
			  
					if($result){ 
					$message = 'Details saved successfully!';					  
					}else{ 
					$message = 'Unable to update details!';
					}					
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);									
					 
				 };	
				 
				 
				 // THIRTEEN SECTION 
				 if($homeblock == 'frmThirteen'){
					 
                    $records = $homepageModel->where('id',14)->first();
					$contents = json_decode($records['block_content'],true);
					
					if(!empty($_FILES['bnrsport']['name'])) {						
						$input = $this->validate([
						  'bnrsport' => [
							  'uploaded[bnrsport]',
							  'mime_in[bnrsport,image/jpg,image/jpeg,image/png,image/gif]',
							  'max_size[bnrsport,4096]',
						  ]
						]);				  
						if(!$input) {
						  $message = 'Choose a valid file';
						} else{
						  $img = $this->request->getFile('bnrsport');
						  $img->move($dir);					
						  $bnrsport = $img->getName();					  
						}
											
					}else{
						$bnrsport = $contents[0]['bnrsport'];
					};
					
					$bnrUrl = $this->request->getVar('bnrUrl');
					$bnrsport = $bnrsport;					
					
					$prodName = $this->request->getVar('prodName');
					$prodUrl = $this->request->getVar('prodUrl');
					$prodImg = $this->request->getVar('prodImg');
					
					$itemsone = array();
					foreach(array_keys($prodName) as $key) {
					  $itemsone[] = '{"prodName":"'.$prodName[$key].'","prodUrl":"'.$prodUrl[$key].'","prodImg":"'.$prodImg[$key].'"}';
                    }					
					$products = implode(',',$itemsone);
					
					$block_content = '[{"bnrsport":"'.$bnrsport.'","bnrUrl":"'.$bnrUrl.'"},'.$products.']';					
							
					// update record
					$data = [ 'block_content' => $block_content,'active_status' => 1 ];
					$result = $homepageModel->update(14, $data);
			  
					if($result){ 
					$message = 'Details saved successfully!';					  
					}else{ 
					$message = 'Unable to update details!';
					}					
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);									
					 
				 };	
				 
				 
				 // FORTEEN SECTION 
				 if($homeblock == 'frmForteen'){
					 
                    $records = $homepageModel->where('id',15)->first();
					$contents = json_decode($records['block_content'],true);
					
					if(!empty($_FILES['bnrgadget']['name'])) {						
						$input = $this->validate([
						  'bnrgadget' => [
							  'uploaded[bnrgadget]',
							  'mime_in[bnrgadget,image/jpg,image/jpeg,image/png,image/gif]',
							  'max_size[bnrgadget,4096]',
						  ]
						]);				  
						if(!$input) {
						  $message = 'Choose a valid file';
						} else{
						  $img = $this->request->getFile('bnrgadget');
						  $img->move($dir);					
						  $bnrgadget = $img->getName();					  
						}
											
					}else{
						$bnrgadget = $contents[0]['bnrgadget'];
					};
					
					$bnrUrl = $this->request->getVar('bnrUrl');
					$bnrgadget = $bnrgadget;					
					
					$prodName = $this->request->getVar('prodName');
					$prodUrl = $this->request->getVar('prodUrl');
					$prodImg = $this->request->getVar('prodImg');
					
					$itemsone = array();
					foreach(array_keys($prodName) as $key) {
					  $itemsone[] = '{"prodName":"'.$prodName[$key].'","prodUrl":"'.$prodUrl[$key].'","prodImg":"'.$prodImg[$key].'"}';
                    }					
					$products = implode(',',$itemsone);
					
					$block_content = '[{"bnrgadget":"'.$bnrgadget.'","bnrUrl":"'.$bnrUrl.'"},'.$products.']';					
							
					// update record
					$data = [ 'block_content' => $block_content,'active_status' => 1 ];
					$result = $homepageModel->update(15, $data);
			  
					if($result){ 
					$message = 'Details saved successfully!';					  
					}else{ 
					$message = 'Unable to update details!';
					}					
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);									
					 
				 };					 			 			 
				 				 
				 
				 
				 
				 
				 
				 
				 // NINTEENTH SECTION
				 if($homeblock == 'frmNinteen'){
					 
					 $records = $homepageModel->where('id',20)->first();
					 $jsonObj = json_decode($records['block_content'],true);
					 
					 // img one
					 if(!empty($_FILES['bnrone']['name'])) {
						
						$input = $this->validate([
						  'bnrone' => [
							  'uploaded[bnrone]',
							  'mime_in[bnrone,image/jpg,image/jpeg,image/png,image/gif]',
							  'max_size[bnrone,4096]',
						  ]
						]);				  
						if(!$input) {
						  $message = 'Choose a valid file';
						} else{
						  $img = $this->request->getFile('bnrone');
						  $img->move($dir);					
						  $bnrone = $img->getName();					  
						}
											
					}else{
						$bnrone = $jsonObj[0]['bnrone'];
					};
					
					 // img two
					 if(!empty($_FILES['bnrtwo']['name'])) {
						
						$input = $this->validate([
						  'bnrtwo' => [
							  'uploaded[bnrtwo]',
							  'mime_in[bnrtwo,image/jpg,image/jpeg,image/png,image/gif]',
							  'max_size[bnrtwo,4096]',
						  ]
						]);				  
						if(!$input) {
						  $message = 'Choose a valid file';
						} else{
						  $img = $this->request->getFile('bnrtwo');
						  $img->move($dir);					
						  $bnrtwo = $img->getName();					  
						}
											
					}else{
						$bnrtwo = $jsonObj[0]['bnrtwo'];
					};

					 // img one
					 if(!empty($_FILES['bnrthree']['name'])) {
						
						$input = $this->validate([
						  'bnrthree' => [
							  'uploaded[bnrthree]',
							  'mime_in[bnrthree,image/jpg,image/jpeg,image/png,image/gif]',
							  'max_size[bnrthree,4096]',
						  ]
						]);				  
						if(!$input) {
						  $message = 'Choose a valid file';
						} else{
						  $img = $this->request->getFile('bnrthree');
						  $img->move($dir);					
						  $bnrthree = $img->getName();					  
						}
											
					}else{
						$bnrthree = $jsonObj[0]['bnrthree'];
					};
					
					$bl19_bnrone_url = $this->request->getVar('bl19_bnrone_url');
					$bl19_bnrtwo_url = $this->request->getVar('bl19_bnrtwo_url');
					$bl19_bnrthree_url = $this->request->getVar('bl19_bnrthree_url');
					$bullet_1 = $this->request->getVar('bullet_1');
					$bullet_2 = $this->request->getVar('bullet_2');
					$bullet_3 = $this->request->getVar('bullet_3');
					$bullet_4 = $this->request->getVar('bullet_4');
					$bullet_5 = $this->request->getVar('bullet_5');

					$block_content = '[{"bnrone":"'.$bnrone.'","bnrtwo":"'.$bnrtwo.'","bnrthree":"'.$bnrthree.'","bl19_bnrone_url":"'.$bl19_bnrone_url.'","bl19_bnrtwo_url":"'.$bl19_bnrtwo_url.'","bl19_bnrthree_url":"'.$bl19_bnrthree_url.'","bullet_1":"'.$bullet_1.'","bullet_2":"'.$bullet_2.'","bullet_3":"'.$bullet_3.'","bullet_4":"'.$bullet_4.'","bullet_5":"'.$bullet_5.'"}]';
					// update record
					$data = [
						'block_content' => $block_content,
						'active_status' => 1,
					];
					
					$result = $homepageModel->update(20, $data);			  
					if($result){ 
					$message = 'Details saved successfully!';					  
					}else{ 
					$message = 'Unable to update details!';
					}					
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);				
					 
				 }				  
				 
				 
			 }else{
				 
				 $data['bnrs'] = $homepageModel->where('id',1)->first();
				 $data['sec_one'] = $homepageModel->where('id',2)->first();
				 $data['sec_two'] = $homepageModel->where('id',4)->first();
				 $data['sec_four'] = $homepageModel->where('id',5)->first();
				 $data['sec_five'] = $homepageModel->where('id',6)->first();
				 
				 $data['sec_seven'] = $homepageModel->where('id',8)->first();
				 $data['sec_seven_two'] = $homepageModel->where('id',21)->first();
				 $data['sec_eight'] = $homepageModel->where('id',9)->first();
				 
				 $data['sec_ten'] = $homepageModel->where('id',11)->first();
				 $data['sec_eleven'] = $homepageModel->where('id',12)->first();
				 $data['sec_twelve'] = $homepageModel->where('id',13)->first();
				 $data['sec_thirteen'] = $homepageModel->where('id',14)->first();
				 $data['sec_forteen'] = $homepageModel->where('id',15)->first();
				 
				 $data['frmNinteen'] = $homepageModel->where('id',20)->first();
				 
				 $head = ['pagetitle' => 'Homepage Settings'];
				 echo view('admin/include/header',$head);
				 echo view('admin/homepage-settings',$data);
				 echo view('admin/include/footer');
			 
			 };
			 
			 									 		
		
		
		// homepage settings funcs end ...............................................................
		
		
		}elseif($page == 'menus'){			
					
			$menuModel = new MenuModel();
			helper(['text','url','form']);
			$request = service('request');
			$action = $this->request->getVar('action');
			
			// update parents
			if($action == 'saveparents'){
				
			   if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}					
			   $data = [
				  'menu_type' => $this->request->getVar('menu_type'),
				  'menu_parent' => '0',
				  'menu_title' => $this->request->getVar('parent_menu_title'),
				  'is_parent_cat' => '2',
				  'menu_url' => $this->request->getVar('parent_menu_url'),
				  'menu_target' => $this->request->getVar('menu_target'),
				  'menu_order' => $this->request->getVar('parent_menu_order'),
				  'active_status' => $active_status,
			  ];
			  
			  $id = $this->request->getVar('updateid');
			  $result = $menuModel->update($id, $data);			  
			  if($result){ 
			  $message = '<div class="callout callout-success py-1">Menu updated successfully!</div>';					  
			  }else{ 
			  $message = '<div class="callout callout-danger py-1">Unable to update product!</div>';
			  }
			  
			};
			
            // update childs
			if($action == 'savechilds'){
				
				 if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}
				 if($this->request->getVar('menu_parent')==2){
					 $is_parent_cat = 1;
					 $menu_parent = 17;
				 }else{
					$is_parent_cat = 2;
					$menu_parent = $this->request->getVar('menu_parent');
				 };					 					
				 $data = [
					'menu_parent' => $menu_parent,
					'is_parent_cat' => $is_parent_cat,
					'menu_title' => $this->request->getVar('child_menu_title'),
					'menu_url' => $this->request->getVar('child_menu_url'),
					'menu_target' => $this->request->getVar('child_menu_target'),
					'menu_order' => $this->request->getVar('child_menu_order'),
					'active_status' => $active_status,
				];
			   
				$id = $this->request->getVar('updateid');
				$result = $menuModel->update($id, $data);
				if($result){ 
				$message = '<div class="callout callout-success py-1">Menu updated successfully!</div>';					  
				}else{ 
				$message = '<div class="callout callout-danger py-1">Unable to update product!</div>';
				}
			};
			
			// update footer menus			
			if($action == 'savefoomenu'){
				
				 if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}				 		 					
				 $data = [					
					'block_name' => $this->request->getVar('menu_block'),
					'menu_title' => $this->request->getVar('menu_title'),
					'menu_url' => $this->request->getVar('menu_url'),
					'menu_target' => $this->request->getVar('menu_target'),
					'menu_order' => $this->request->getVar('menu_order'),
					'active_status' => $active_status,
				];
			   
				$id = $this->request->getVar('updateid');
				$result = $menuModel->update($id, $data);
				if($result){ 
				$message = '<div class="callout callout-success py-1">Menu updated successfully!</div>';					  
				}else{ 
				$message = '<div class="callout callout-danger py-1">Unable to update product!</div>';
				}
			};			 			
			
			
		   $head = ['pagetitle' => 'Manage Menus'];
		   echo view('admin/include/header',$head);
		   echo view('admin/menus');
		   echo view('admin/include/footer');
			 
		
		}elseif($page == 'managemenus'){	 
			 
			$menuModel = new MenuModel();
			helper(['text','url','form']);
			helper('slug_helper');
			$request = service('request');
			$action = $this->request->getVar('action');
			
			// edit main menu content
			if($action == 'editmainmenu'){
				
				$menuid = $this->request->getVar('menuid');
				$menuItem = $menuModel->where('id',$menuid)->first();
				
				if($menuItem['active_status']==1){$mnu_status='checked';}else{$mnu_status='';}
				
				echo '<div class="row py-2">				
				<input type="hidden" name="menu_type" id="menu_type" value="topmenu">
				<input type="hidden" name="updateid" id="updateid" value="'.$menuItem['id'].'">
				<div class="row p-2">
				<div style="padding:15px; background:#DDD; border-radius:10px">
				<div class="row">
				<div class="col-sm-2">
				<label for="url_type" class="col-sm-12 col-form-label">URL Type<span class="text-danger">*</span></label>
				<select class="custom-select" name="url_type" id="url_type" required>
				<option value="product" selected>Product</option>
				<option value="page">Page</option>
				<option value="post">Post</option>
				</select>
				</div>
				<div class="col-sm-4">
				<label for="parent_menu_title" class="col-sm-12 col-form-label">Parent Menu Title<span class="text-danger">*</span></label>
				<input type="text" class="form-control" name="parent_menu_title" id="parent_menu_title" placeholder="Menu title" required autocomplete="off" value="'.$menuItem['menu_title'].'">
				</div>
				<div class="col-sm-6">
				<label for="parent_menu_url" class="col-sm-12 col-form-label">Parent Menu URL<span class="text-danger">*</span></label>
				<input type="text" class="form-control" name="parent_menu_url" id="parent_menu_url" placeholder="Menu url" required autocomplete="off"  value="'.$menuItem['menu_url'].'">
				</div>
				<div class="col-sm-2 text-center">
				<label for="parent_menu_order" class="col-sm-12 col-form-label">Position 1-9</label>
				<input type="number" class="form-control text-center" name="parent_menu_order" id="parent_menu_order" placeholder="Order" value="'.$menuItem['menu_order'].'">
				</div>
				<div class="col-sm-3">
				<label for="menu_order" class="col-sm-12 col-form-label">Target</label>
				<select class="form-control" name="menu_target" id="menu_target">
				<option value="'.$menuItem['menu_target'].'" selected>'.$menuItem['menu_target'].'</option>
				<option value="_self">Self</option>
				<option value="_blank">Other Window</option>
				</select>
				</div>
				<div class="col-sm-1 text-center">
				<label for="delmenu" class="col-sm-12 col-form-label">Status</label>
				<input type="checkbox" name="active_status" id="active_status" value="1" '.$mnu_status.'>
				</div>
				<div class="col-sm-6 pt-5 text-right">
				<input type="reset" name="reset" class="btn btn-light btn-sm" value="RESET">
				<input type="submit" name="savepmenu" id="savepmenu" class="btn btn-info btn-sm" value="UPDATE MENU">
				</div>
				</div>
				</div>
				</div>
				</div>';				
			}
			
			
			// edit child menu content
			if($action == 'editchildmenu'){
				
			    $data['pcats'] = $menuModel->where('is_parent_cat',1)->orderBy('menu_order', 'ASC')->findAll();
				
				$menuid = $this->request->getVar('menuid');
				$menuItem = $menuModel->where('id',$menuid)->first();
				
				if($menuItem['active_status']==1){$mnu_status='checked';}else{$mnu_status='';}				
				
				echo '<div class="row p-2">
				<div style="padding:15px; background:#DDD; border-radius:10px">
				<div class="row">
				<div class="col-sm-3">
				<input type="hidden" name="updateid" id="updateid" value="'.$menuItem['id'].'">
				<label for="menu_parent" class="col-sm-12 col-form-label">Parent Category<span class="text-danger">*</span></label>
				<select class="custom-select" name="menu_parent" id="menu_parent" required>
				<option value="2" selected>None</option>';
				foreach($data['pcats'] as $pcat):
				 echo '<option value="'.$pcat['id'].'" ';if($pcat['id']==$menuItem['menu_parent']){echo 'selected';}echo'>'.$pcat['menu_title'].'</option>';
				endforeach;
				echo '</select>
				</div>
				<div class="col-sm-4">
				<label for="parent_menu_title" class="col-sm-12 col-form-label">Menu Title<span class="text-danger">*</span></label>
				<input type="text" class="form-control" name="child_menu_title" id="child_menu_title" placeholder="Menu title" required autocomplete="off" value="'.$menuItem['menu_title'].'">
				</div>
				<div class="col-sm-5">
				<label for="parent_menu_url" class="col-sm-12 col-form-label">Menu URL<span class="text-danger">*</span></label>
				<input type="text" class="form-control" name="child_menu_url" id="child_menu_url" placeholder="Menu url" required autocomplete="off" value="'.$menuItem['menu_url'].'">
				</div>
				<div class="col-sm-3">
				<label for="child_menu_order" class="col-sm-12 col-form-label">Menu Order 1-~</label>
				<input type="number" class="form-control text-center" name="child_menu_order" id="child_menu_order" placeholder="Order" value="'.$menuItem['menu_order'].'">
				</div>
				<div class="col-sm-3">
				<label for="child_menu_target" class="col-sm-12 col-form-label">Target</label>
				<select class="form-control" name="child_menu_target" id="child_menu_target">
				<option value="'.$menuItem['menu_target'].'" selected>'.$menuItem['menu_target'].'</option>
				<option value="_blank">_blank</option>
				<option value="_self">_self</option>
				</select>
				</div>
				<div class="col-sm-2 text-center">
				<label for="delmenu" class="col-sm-12 col-form-label">Status</label>
				  <input type="checkbox" name="active_status" id="active_status" value="1" '.$mnu_status.'>
				</div>
				<div class="col-sm-4 text-right mt-4 pt-3">
				<input type="reset" name="reset" id="refrmChmenu" value="RESET" class="btn btn-light btn-sm">
				<input type="submit" name="savecmenu" id="savecmenu" class="btn btn-primary btn-sm" value="SAVE MENU">
				</div>
				</div>
				</div>
				</div>';				
			}
			
			
			if($action == 'editfoo'){
				
				$menuid = $this->request->getVar('mid');
				$menuItem = $menuModel->where('id',$menuid)->first();
				
				if($menuItem['active_status']==1){$mnu_status='checked';}else{$mnu_status='';}
				echo '
				<div class="row">
				<div class="col-sm-3">
				<input type="hidden" name="updateid" id="updateid" value="'.$menuItem['id'].'">
				<label for="menu_block" class="col-sm-12 col-form-label">Block<span class="text-danger">*</span></label>
				<select class="form-control" name="menu_block" id="menu_block" required>
				<option value="'.$menuItem['block_name'].'" selected>'.$menuItem['block_name'].'</option>
				<option value="CATEGORIES">CATEGORIES</option>
				<option value="COMPANY INFO">COMPANY INFO</option>
				<option value="MYFIRSTOYS PARENTING">MYFIRSTOYS PARENTING</option>
				<option value="REGIONAL PARENTING">REGIONAL PARENTING</option>
				<option value="SHIPPING AND POLICIES">SHIPPING AND POLICIES</option>
				<option value="CONNECT WITH US">CONNECT WITH US</option>
				<option value="OUR APPS">OUR APPS</option>
				<option value="KIDS LEARNING AND EDUCATIONAL APPS">KIDS LEARNING AND EDUCATIONAL APPS</option>
				<option value="SHOP INTERNATIONAL">SHOP INTERNATIONAL</option>
				</select>
				</div>
				<div class="col-sm-4">
				<label for="parent_menu_title" class="col-sm-12 col-form-label">Menu Title<span class="text-danger">*</span></label>
				<input type="text" class="form-control" name="menu_title" id="menu_title" placeholder="Menu title" required autocomplete="off" value="'.$menuItem['menu_title'].'">
				</div>
				<div class="col-sm-5">
				<label for="parent_menu_url" class="col-sm-12 col-form-label">Menu URL<span class="text-danger">*</span></label>
				<input type="text" class="form-control" name="menu_url" id="menu_url" placeholder="Menu url" required autocomplete="off" value="'.$menuItem['menu_url'].'">
				</div>				
				<div class="col-sm-3">
				<label for="menu_order" class="col-sm-12 col-form-label">Target</label>
				<select class="form-control" name="menu_target" id="menu_target">
				<option value="'.$menuItem['menu_target'].'" selected>'.$menuItem['menu_target'].'</option>
				<option value="_self">_self</option>
				<option value="_blank">_blank</option>
				</select>
				</div>				
				<div class="col-sm-3 text-center">
				<label for="parent_menu_order" class="col-sm-12 col-form-label">Position 1-~</label>
				<input type="number" class="form-control text-center" name="menu_order" id="menu_order" placeholder="Order" value="'.$menuItem['menu_order'].'">
				</div>
				<div class="col-sm-1 text-center">
				<label for="delmenu" class="col-sm-12 col-form-label">Status</label>
				  <input type="checkbox" name="active_status" id="active_status" value="1" '.$mnu_status.'>
				</div>				
				<div class="col-sm-5 text-right pt-5">
				<input type="reset" name="resetFform" id="resetFform" class="btn btn-light btn-sm" value="RESET">
				<input type="submit" name="savefoomenu" id="savefoomenu" class="btn btn-info btn-sm" value="SAVE MENU">
				</div>
				</div>				
				';
				
			}
			
			
			// list main menus
			if($action == 'getmenus'){
				
				$menutype = $this->request->getVar('menutype');
				
				if($menutype == 'admParentmenu'){
					
					$menus = '';
					$whereparent = "menu_type = 'topmenu' AND menu_parent = 0";
					$data['mainmenus'] = $menuModel->where($whereparent)->orderBy('menu_order', 'ASC')->findAll();
					foreach($data['mainmenus'] as $parent):
					
                     $menus .= '<div class="border mb-3">';
					 $menus .= '<div class="p-2 bg-dark text-white">
					   <div class="row">
					   <div class="col-sm-6">'.$parent['menu_title'].'</div>
					   <div class="col-sm-6 text-right">
					   <a onClick="editParent('.$parent['id'].');"><i class="fas fa-edit text-white mr-2"></i></a>
					   <a onClick="deleteParent('.$parent['id'].');"><i class="fas fa-trash-alt text-danger"></i></a>
					   </div>';
					 $menus .= '</div></div>';					   
					   
					   // child menus
					   $wherechildparent = "menu_type = 'topmenu' AND menu_parent = '".$parent['id']."' ";
					   $data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
					   
					     if($data['childparents']){
						   $menus .= '<div class="row p-2">';
						   foreach($data['childparents'] as $childpt):
						   
							  $menus .= '<div class="col-sm-2 bg-white" style="font-size:14px">
							  <p class="mb-1 position-relative">
							  <strong>'.$childpt['menu_title'].'
							  <small class="button-block">
								       <a onClick="editMenu('.$childpt['id'].');"><i class="far fa-edit text-info mr-2 ml-2"></i></a>
								       <a onClick="deleteMenu('.$childpt['id'].');"><i class="far fa-trash-alt text-danger"></i></a></small></strong>';
							  
							  // sub child menus
							  $wheresubch = "menu_type = 'topmenu' AND menu_parent = '".$childpt['id']."' ";
							  $data['subchilds'] = $menuModel->where($wheresubch)->orderBy('menu_order', 'ASC')->findAll();
							  
							  if($data['subchilds']){
								  
								  foreach($data['subchilds'] as $subchild):
								  
								   $menus .= '<div class="py-1 position-relative">'.$subchild['menu_title'].'
								   <small class="button-block">
								       <a onClick="editMenu('.$subchild['id'].');"><i class="far fa-edit text-info mr-2 ml-2"></i></a>
								       <a onClick="deleteMenu('.$subchild['id'].');"><i class="far fa-trash-alt text-danger"></i></a></small>
								   </div>';
								  
								  endforeach;								  
							  }
							  
							  $menus .= '</p></div>';
						   
						   endforeach;
						   $menus .= '</div>';
						 }
						    
					   
					$menus .= '</div>';
					endforeach;
					
					echo $menus;
					
				};
				
				if($menutype == 'admBottommenu'){
					
					$db = \Config\Database::connect();				 
					$query   = $db->query("Select distinct(block_name) from mft_menus where menu_type = 'foomenu'");
					$results = $query->getResult();

					if($results){
						$menus = '<div class="row p-2">';
						foreach($results as $foo):
						
						   $menus .= '<div class="col-sm-3 bg-white" style="font-size:14px">
						   <div class="mb-1 position-relative bg-dark p-1">
						   <strong>'.$foo->block_name.'</strong>';
							$menus .= '</div>';
							
							// show shild
							$whchild = "menu_type = 'foomenu' AND block_name = '".$foo->block_name."' ";
							$data['childs'] = $menuModel->where($whchild)->orderBy('menu_order', 'ASC')->findAll();

							if($data['childs']){

								foreach($data['childs'] as $child):
								$menus .= '<div class="mb-1 position-relative bg-light p-1">
						                  <strong>'.$child['menu_title'].'</strong>
						                  <small class="button-block">
									      <a onClick="editFoo('.$child['id'].');"><i class="far fa-edit text-info mr-2 ml-2"></i></a>
									      <a onClick="deleteFoo('.$child['id'].');"><i class="far fa-trash-alt text-danger"></i></a>
							              </small></div>';
								endforeach;

							}
														
							$menus .= '</div>';

						endforeach;
						$menus .= '</div>';

						echo $menus; 
					}; 

					
				}
				
			}
			
			// return slugs of menus			
			if($action == 'get_menu_slug'){					
				$newslug = $this->request->getVar('newslug');
				echo slug(base64_decode($newslug));
			}
			
			// save main menus			
			if($action == 'saveparents'){				
                     
					 if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}					
					 $data = [
						'menu_type' => $this->request->getVar('menu_type'),
						'menu_parent' => '0',
						'menu_title' => $this->request->getVar('parent_menu_title'),
						'is_parent_cat' => '2',
						'menu_url' => $this->request->getVar('parent_menu_url'),
						'menu_target' => $this->request->getVar('menu_target'),
						'menu_order' => $this->request->getVar('parent_menu_order'),
						'active_status' => $active_status,
					];
					
					$result = $menuModel->insert($data);										
					if($result){ 
					$message = '<div class="callout callout-success py-1">Menu created successfully!</div>';					  
					}else{ 
					$message = '<div class="callout callout-danger py-1">Unable to add product!</div>';
					}
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);													
				
			};
			
			// save child menus
			if($action == 'savechilds'){
				
                     if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}
					 if($this->request->getVar('menu_parent')==2){
						 $is_parent_cat = 1;
						 $menu_parent = 17;
					 }else{
					    $is_parent_cat = 2;
						$menu_parent = $this->request->getVar('menu_parent');
					 };					 					
					 $data = [
						'menu_type' => $this->request->getVar('menu_type'),
						'menu_parent' => $menu_parent,
						'is_parent_cat' => $is_parent_cat,
						'menu_title' => $this->request->getVar('child_menu_title'),
						'menu_url' => $this->request->getVar('child_menu_url'),
						'menu_target' => $this->request->getVar('child_menu_target'),
						'menu_order' => $this->request->getVar('child_menu_order'),
						'active_status' => $active_status,
					];
				   
					$result = $menuModel->insert($data);
					if($result){ 
					$message = '<div class="callout callout-success py-1">Menu created successfully!</div>';					  
					}else{ 
					$message = '<div class="callout callout-danger py-1">Unable to add product!</div>';
					}
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);
				
			};
			
			// save footer menus
			if($action == 'addfoomenu'){
				
				    if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}					
					 $data = [
						'menu_type' => 'foomenu',
						'menu_parent' => '0',						
						'block_name' => $this->request->getVar('menu_block'),
						'menu_title' => $this->request->getVar('menu_title'),
						'is_parent_cat' => '2',
						'menu_url' => $this->request->getVar('menu_url'),
						'menu_target' => $this->request->getVar('menu_target'),
						'menu_order' => $this->request->getVar('menu_order'),
						'active_status' => $active_status,
					];
					
					$result = $menuModel->insert($data);										
					if($result){ 
					$message = '<div class="callout callout-success py-1">Menu created successfully!</div>';					  
					}else{ 
					$message = '<div class="callout callout-danger py-1">Unable to add product!</div>';
					}
					
					$response = ['message' => $message,'token' => csrf_hash()];
					return $this->response->setJSON($response);	
				
			};
			
			// get parent categories list			
			if($action == 'get_pcategories'){
				
				 $data['pcats'] = $menuModel->where('is_parent_cat',1)->orderBy('menu_order', 'ASC')->findAll();
				 
				 if($data['pcats']){
					 
					 $options = '<option value="2" selected>None</option>';
					 foreach($data['pcats'] as $pcat):
					 
					   $options .= '<option value="'.$pcat['id'].'">'.$pcat['menu_title'].'</option>';
					 
					 endforeach;
					 
					 echo $options;
					 
				 }else{
					 
					 echo '<option value="2" selected>None</option>';
					 
				 };
				
			}
			
			
			if($action == 'deletefoo'){
				
				$menuid = $this->request->getVar('mid');
				$result = $menuModel->where('id', $menuid)->delete();
				if($result){ echo 1; }
				
			};
			
			if($action == 'deletemenus'){
				
				$menuid = $this->request->getVar('mid');
				$result = $menuModel->where('id', $menuid)->delete();
				if($result){ echo 1; }
				
			};
			
			if($action == 'deleteparent'){
				
				$menuid = $this->request->getVar('mid');
				$result = $menuModel->where('id', $menuid)->delete();
				$result = $menuModel->where('menu_parent', $menuid)->delete();
				if($result){ echo 1; }
				
			};			
			
			
			
			//  END MENU SEC .................................................
						 		
		
		}else{
			
			// page not found
			echo view('404');
			
		}
		
	}
	
	

		
		
}