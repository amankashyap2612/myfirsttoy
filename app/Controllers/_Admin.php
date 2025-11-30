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
use App\Models\ChMenuModel;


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
			
			if($action == 'add'){				
			
				if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}					
				$data = [					
				'cat_name'  => $this->request->getVar('cat_name'),
				'cat_slug'  => slug($this->request->getVar('cat_name')),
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
				
				$where = "active_status = 1 OR active_status = 2";
				$data['categories'] = $categoryModel->where($where)->orderBy('catid', 'ASC')->findAll();
				
				$viewtype = ['pagetitle' => 'Product Category', 'message' => $message ];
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
				
				$where = "active_status = 1 OR active_status = 2";
				$data['categories'] = $categoryModel->where($where)->orderBy('catid', 'ASC')->findAll();
				
				$viewtype = ['pagetitle' => 'Product Category', 'message' => $message ];
				$datas = array_merge($viewtype, $data);
				echo view('admin/include/header',$viewtype);
				echo view('admin/product-category', $datas);
				echo view('admin/include/footer');
				
			
			}elseif($action == 'edit'){
				
				//
				$catid = $this->request->getVar('catid');
				$wheres = "catid = '$catid'";
				$editdata['edit'] = $categoryModel->where($wheres)->first();
								
				$message = '';
				$where = "active_status = 1 OR active_status = 2";
				$data['categories'] = $categoryModel->where($where)->orderBy('catid', 'ASC')->findAll();
				
				$viewtype = ['pagetitle' => 'Product Category', 'message' => $message ];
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
				
				//
				$where = "active_status = 1 OR active_status = 2";
				$data['categories'] = $categoryModel->where($where)->orderBy('catid', 'ASC')->findAll();
				
				$message = '';
				
				$viewtype = ['pagetitle' => 'Product Category', 'message' => $message ];
				$datas = array_merge($viewtype, $data);
				echo view('admin/include/header',$viewtype);
				echo view('admin/product-category', $datas);
				echo view('admin/include/footer');
			
			
			}
			
			
			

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
			
		
			$productModel = new ProductModel();
			$brandModel = new BrandModel();
			$categoryModel = new categoryModel();
			$productmetaModel = new ProductmetaModel();
			helper(['text','url','form']);
			helper('slug_helper');
			$request = service('request'); 
			$action = $this->request->getVar('action');
			
			if(ENVIRONMENT=='development'){
				$dir = 'C:/xampp/htdocs/myfirstoys/uploads/products/';
			}else{
				$dir = '/home/customer/www/myfirstoys.com/public_html/uploads/products/';
			};			
			
			if($action == 'addnew'){
				
				// add new product
				$product_name = $this->request->getVar('product_name');
				if(!empty($product_name)){				
					$input = $this->validate([
					'product_feature_image' => [
						'uploaded[file]',
						'mime_in[file,image/jpg,image/jpeg,image/png,image/gif]',
						'max_size[file,4096]',
					]
					]);				  
					if($input) {
					   $img = $this->request->getFile('product_feature_image');
					   $img->move($dir);					
					   $product_feature_image = $img->getName();					  
					}else{
					   $product_feature_image = '';
					};
									
					if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}
					if($this->request->getVar('stock_status')==1){$stock_status = 1;}else{$stock_status = 2;}
					
					 $data = [
						'product_name' => $this->request->getVar('product_name'),
						'product_slug' => slug($this->request->getVar('product_name')),
						'product_desc' => $this->request->getVar('product_desc'),
						'product_short_note' => $this->request->getVar('product_short_note'),
						'regular_price' => $this->request->getVar('regular_price'),
						'sale_price' => $this->request->getVar('sale_price'),
						'stock_value' => $this->request->getVar('stock_value'),
						'product_brand' => $this->request->getVar('product_brand'),
						'product_feature_image' => $product_feature_image,
						'product_categories' => $this->request->getVar('product_categories'),
						'product_gallery_images' => $this->request->getVar('product_gallery_images'),
						'product_meta_title' => $this->request->getVar('product_meta_title'),
						'product_meta_keyword' => $this->request->getVar('product_meta_keyword'),
						'product_meta_desc' => $this->request->getVar('product_meta_desc'),
						'colors' => $this->request->getVar('colors'),
						'sizes' => $this->request->getVar('sizes'),
						'weight' => $this->request->getVar('weight'),
						'dimension' => $this->request->getVar('dimension'),
						'date_created' => date('Y-m-d h:i:s'),
						'active_status' => $active_status,
						'stock_status' => $stock_status,
					];
				   
					$result = $productModel->insert($data);
					if($result){ 
					$message = '<div class="callout callout-success rounded-0 py-2">Product added successfully!</div>';					  
					}else{ 
					$message = '<div class="callout callout-danger rounded-0 py-2">Unable to add product!</div>';
					} 
				}else{				
				  $message = '';
				};
				
				$where_brand = "active_status = 1";
				$data['brands'] = $brandModel->where($where_brand)->orderBy('brandid', 'ASC')->findAll();
				
				$where_cat = "active_status = 1";
				$data['categories'] = $categoryModel->where($where_cat)->orderBy('catid', 'ASC')->findAll();
				
				$where_col = "attr = 'colors'";
				$data['coulors'] = $productmetaModel->where($where_col)->orderBy('id', 'ASC')->findAll();
				
				$where_siz = "attr = 'sizes'";
				$data['sizess'] = $productmetaModel->where($where_siz)->orderBy('id', 'ASC')->findAll();												
								
				$viewtype = ['pagetitle' => 'Add new product', 'message' => $message ];
				$datas = array_merge($viewtype, $data);				
				
				echo view('admin/include/header',$viewtype);
				echo view('admin/product', $datas);
				echo view('admin/include/footer');				
				
				
			}elseif($action == 'edit'){
				
				$message = '';
				// get editable product and update details
				$prodid = $this->request->getVar('prodid');
				$where = "pid = '$prodid'";
				$data['edit'] = $productModel->where($where)->first();
				
				$where_brand = "active_status = 1";
				$data['brands'] = $brandModel->where($where_brand)->orderBy('brandid', 'ASC')->findAll();
				
				$where_cat = "active_status = 1";
				$data['categories'] = $categoryModel->where($where_cat)->orderBy('catid', 'ASC')->findAll();
				
				$where_col = "attr = 'colors'";
				$data['coulors'] = $productmetaModel->where($where_col)->orderBy('id', 'ASC')->findAll();
				
				$where_siz = "attr = 'sizes'";
				$data['sizess'] = $productmetaModel->where($where_siz)->orderBy('id', 'ASC')->findAll();												
								
				$viewtype = ['pagetitle' => 'Edit product', 'message' => $message ];
				$datas = array_merge($viewtype, $data);				
				
				echo view('admin/include/header',$viewtype);
				echo view('admin/product', $datas);
				echo view('admin/include/footer');				
				
				
			}elseif($action == 'list'){
				
				// delete selected product
				$deleteprod = $this->request->getVar('deleteprod');
				if(!empty($deleteprod)){
					//fdfd
					$message = '';
				}else{
					$message = '';
				}
				
				// list products
				$data['products'] = $productModel->orderBy('pid', 'ASC')->findAll();				
				$viewtype = ['pagetitle' => 'Product List', 'message' => $message ];
				$datas = array_merge($viewtype, $data);				
				
				echo view('admin/include/header',$viewtype);
				echo view('admin/product', $datas);
				echo view('admin/include/footer');									
				
				
			}else{
				
				// add new default page
			   $head = ['pagetitle' => 'Add new product'];
			   echo view('admin/include/header',$head);
			   echo view('admin/product');
			   echo view('admin/include/footer');				
				
				
				
			}




		/* **************************** product funcs end ******************************* */
		
				
		// homepage settings funcs start
		}elseif($page == 'homepage-settings'){
			
			

			 $adminModel = new AdminModel();
			 $session = session();
			 $user_iid = $session->get('user_iid');
			 $where = "admin_id = '$user_iid'";
			 $data['admindata'] = $adminModel->where($where)->first();
					     
			 $head = ['pagetitle' => 'Settings'];
			 echo view('admin/include/header',$head);
			 echo view('admin/homepage-settings',$data);
			 echo view('admin/include/footer');
			 
			 									 		
		
		
		// homepage settings funcs end ...............................................................
		
		}elseif($page == 'menus'){			
					
			$menuModel = new MenuModel();
			$chmenuModel = new ChMenuModel();
			helper(['text','url','form']);
			$request = service('request');
			$savecols = $this->request->getVar('savecols');
			$saveblock = $this->request->getVar('saveblock');
			$savepmenuupdate = $this->request->getVar('savepmenuupdate');
			$saveblockupdate = $this->request->getVar('saveblockupdate');
			$savechmupdate = $this->request->getVar('savechmupdate');
			$foomenuupdate = $this->request->getVar('foomenuupdate');
			
			
			if(ENVIRONMENT=='development'){
				$dir = 'C:/xampp/htdocs/myfirstoys/uploads/images/';
			}else{
				$dir = '/home/customer/www/myfirstoys.com/public_html/uploads/images/';
			};			
	
			
			$message = '';
			
			// update foo menu
			if(!empty($foomenuupdate)){
				
				if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}
				$id = $this->request->getVar('updateid');			
					
				  $updateparent = [
					 'menu_title'  => $this->request->getVar('menu_title'),
					 'menu_url'  => $this->request->getVar('menu_url'),
					 'menu_order'  => $this->request->getVar('menu_order'),
					 'block_title'  => $this->request->getVar('menu_block'),
					 'active_status'  => $active_status
				  ];					  				
				  $result = $chmenuModel->update($id, $updateparent);
				  if($result){ $message = '<strong class="alert alert-success p-1">Footer Menu updated!</strong>'; }
				
			}			
			
			// update parent menu
			if(!empty($savepmenuupdate)){
				
				if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}
				$id = $this->request->getVar('updateid');
				
				if(!empty($_FILES['file']['name'])) {				   											  
					$validateImage = $this->validate([
					  'file' => [
						  'uploaded[file]',
						  'mime_in[file,image/jpg,image/jpeg,image/png,image/gif]',
						  'max_size[file,1024]',
					  ]
					]);											  
					if($validateImage) {								
					  $img = $this->request->getFile('file');
					  $img->move($dir);					
					  $has_banner = $img->getName();				  
					  $updateparent = [
					     'has_banner'  => $has_banner,
						 'menu_title'  => $this->request->getVar('parent_menu_title'),
						 'menu_url'  => $this->request->getVar('parent_menu_url'),
						 'menu_order'  => $this->request->getVar('parent_menu_order'),
						 'child_cols'  => $this->request->getVar('menu_cols'),
						 'active_status'  => $active_status
					  ];					  				
					  $result = $menuModel->update($id, $updateparent);
					  if($result){ $message = '<strong class="alert alert-success p-1">Menu updated!</strong>'; }
					} else {								
					  $message = '<strong class="alert alert-danger p-1">Invalid File type or size!</strong>';							  
					}
									
				}else{
					
					  $updateparent = [
						 'menu_title'  => $this->request->getVar('parent_menu_title'),
						 'menu_url'  => $this->request->getVar('parent_menu_url'),
						 'menu_order'  => $this->request->getVar('parent_menu_order'),
						 'child_cols'  => $this->request->getVar('menu_cols'),
						 'active_status'  => $active_status
					  ];					  				
					  $result = $menuModel->update($id, $updateparent);
					  if($result){ $message = '<strong class="alert alert-success p-1">Menu updated!</strong>'; }
					
				};
				
			}
			
			// update blocks
			if(!empty($saveblockupdate)){
				
				if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}
				$id = $this->request->getVar('updateid');
								
				$updateBlock = [
				   'block_title'  => $this->request->getVar('menu_block'),
				   'menu_url'  => $this->request->getVar('menu_url'),
				   'block_position'  => $this->request->getVar('block_position'),
				   'block_parent'  => $this->request->getVar('menu_parent'),
				   'active_status'  => $active_status
				];					  				
				$result = $chmenuModel->update($id, $updateBlock);
				if($result){ $message = '<strong class="alert alert-success p-1">Block updated!</strong>'; }
				
			}
			
			// update child menu
			if(!empty($savechmupdate)){
				
				if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}
				$id = $this->request->getVar('updateid');
								
				$updateCmenu = [
				   'menu_title'  => $this->request->getVar('menu_title'),
				   'menu_url'  => $this->request->getVar('menu_url'),
				   'menu_target'  => $this->request->getVar('menu_target'),
				   'active_status'  => $active_status
				];					  				
				$result = $chmenuModel->update($id, $updateCmenu);
				if($result){ $message = '<strong class="alert alert-success p-1">Menu updated!</strong>'; }
				
			}
			
			
			// save cols and banners ..............
			if(!empty($savecols)){				
				
			   if(!empty($_FILES['file']['name'])) {
				   											  
					$validateImage = $this->validate([
					  'file' => [
						  'uploaded[file]',
						  'mime_in[file,image/jpg,image/jpeg,image/png,image/gif]',
						  'max_size[file,1024]',
					  ]
					]);											  
					if($validateImage) {								
					  $img = $this->request->getFile('file');
					  $img->move($dir);					
					  $has_banner = $img->getName();							  							  
					  $id = $this->request->getVar('menu_parent');
					  if(!empty($this->request->getVar('shopbyage'))){$shopbyage = 1;}else{$shopbyage = 2;}
					  $shopbycat = $this->request->getVar('shopbycat');
					  $shopbybrand = $this->request->getVar('shopbybrand');					  
					  					  
					  $updateparent = [
					     'has_banner'  => $has_banner,
						 'child_cols'  => $this->request->getVar('menu_cols'),
						 'shopbyage'   => $shopbyage,
						 'shopbycat'   => $shopbycat,
						 'shopbybrand'   => $shopbybrand,						 
						 'has_child'   => 1
					  ];					  				
					  $result = $menuModel->update($id, $updateparent);
					  
					  if($result){ 
					    $message = '<strong class="alert alert-success p-1 mb-1">Menu settings saved successfully!</strong>'; }
					  } else {								
					    $message = '<strong class="alert alert-danger p-1 mb-1">Invalid File type or size!</strong>';							  
					  }
					  
                      $output = array('message' => $message, 'token' => csrf_hash());				  
				      echo json_encode($output);					  
									
				}else{
					
					  $id = $this->request->getVar('menu_parent');
                      if(!empty($this->request->getVar('shopbyage'))){$shopbyage = 1;}else{$shopbyage = 2;}
					  $shopbycat = $this->request->getVar('shopbycat');
					  $shopbybrand = $this->request->getVar('shopbybrand');					  					  
					  $updateparent = [
						 'child_cols'  => $this->request->getVar('menu_cols'),
						 'shopbyage'   => $shopbyage,
						 'shopbycat'   => $shopbycat,
						 'shopbybrand'   => $shopbybrand,
						 'has_child'   => 1
					  ];					  				
					  $result = $menuModel->update($id, $updateparent);
					  if($result){ 
					  $message = '<strong class="alert alert-success p-1">Menu settings saved successfully!</strong>'; 
					  }
                      $output = array('message' => $message, 'token' => csrf_hash());				  
				      echo json_encode($output);					  
					
				};				
			}		

			
			// save menu blocks ..............
			if(!empty($saveblock)){
				
				$insBlock = [
				   'menu_type'   => 'topmenu',
				   'menu_parent_id'  => $this->request->getVar('menu_parent'),
				   'block_title'  => $this->request->getVar('menu_block'),
				   'menu_url'  => $this->request->getVar('menu_url'),
				   'block_position'  => $this->request->getVar('block_position'),
				   'block_parent'  => $this->request->getVar('menu_parent')
				];					  				
				$result = $chmenuModel->insert($insBlock);
				if($result){ $message = '<strong class="alert alert-success p-1">Block created!</strong>'; }				
				
			}
			
			$data['message'] = ['message' => $message ]; 
			$data['parents'] = $menuModel->orderBy('menu_order', 'ASC')->findAll();
			
			$head = ['pagetitle' => 'Menus'];
			echo view('admin/include/header',$head);
			echo view('admin/menus',$data);
			echo view('admin/include/footer');					
		
		
		
		// add new menus 
		}elseif($page == 'managemenus'){
			
			$menuModel = new MenuModel();
			$chmenuModel = new ChMenuModel();
			helper(['text','url','form']);
			$request = service('request');
			$action = $this->request->getVar('action');
			
			if(ENVIRONMENT=='development'){
				$dir = 'C:/xampp/htdocs/myfirstoys/uploads/images/';
			}else{
				$dir = '/home/customer/www/myfirstoys.com/public_html/uploads/images/';
			};	
			
			
			if($action == 'addchildsettings'){			
								
				
               if(!empty($_FILES['file']['name'])) {
				   											  
					$validateImage = $this->validate([
					  'file' => [
						  'uploaded[file]',
						  'mime_in[file,image/jpg,image/jpeg,image/png,image/gif]',
						  'max_size[file,1024]',
					  ]
					]);											  
					if($validateImage) {								
					  $img = $this->request->getFile('file');
					  $img->move($dir);					
					  $has_banner = $img->getName();							  							  
					  $id = $this->request->getVar('menu_parent');
					  if(!empty($this->request->getVar('shopbyage'))){$shopbyage = 1;}else{$shopbyage = 2;}
					  $shopbycat = $this->request->getVar('shopbycat');
					  $shopbybrand = $this->request->getVar('shopbybrand');					  
					  					  
					  $updateparent = [
					     'has_banner'  => $has_banner,
						 'child_cols'  => $this->request->getVar('menu_cols'),
						 'shopbyage'   => $shopbyage,
						 'shopbycat'   => $shopbycat,
						 'shopbybrand'   => $shopbybrand,						 
						 'has_child'   => 1
					  ];					  				
					  $result = $menuModel->update($id, $updateparent);
					  
					  if($result){ 
					    $message = '<strong class="alert alert-success p-1 mb-1">Menu settings saved successfully!!</strong>'; }
					  } else {								
					    $message = '<strong class="alert alert-danger p-1 mb-1">Invalid File type or size!</strong>';							  
					  }
					  
                      $output = array('message' => $message, 'token' => csrf_hash());				  
				      echo json_encode($output);					  
									
				}else{
					
					  $id = $this->request->getVar('menu_parent');
                      if(!empty($this->request->getVar('shopbyage'))){$shopbyage = 1;}else{$shopbyage = 2;}
					  $shopbycat = $this->request->getVar('shopbycat');
					  $shopbybrand = $this->request->getVar('shopbybrand');					  					  
					  $updateparent = [
						 'child_cols'  => $this->request->getVar('menu_cols'),
						 'shopbyage'   => $shopbyage,
						 'shopbycat'   => $shopbycat,
						 'shopbybrand'   => $shopbybrand,
						 'has_child'   => 1
					  ];					  				
					  $result = $menuModel->update($id, $updateparent);
					  if($result){ 
					  $message = '<strong class="alert alert-success p-1">Menu settings saved successfully!</strong>'; 
					  }
                      $output = array('message' => $message, 'token' => csrf_hash());				  
				      echo json_encode($output);					  
					
				};				
				
			}
			
			
			if($action == 'getcategories'){
				
                $categoryModel = new CategoryModel();				
				$where = "active_status = 1";
				$data['categories'] = $categoryModel->where($where)->orderBy('catid', 'ASC')->findAll();
				
				echo '<div class="mb-2 p-2 bg-info text-white">
				<div class="row">
				<div class="col-6"><strong>Select Categories</strong></div>
				<div class="col-6 text-right"><i class="fa fa-close" onClick="closeCats();"></i></div>
				</div>
				</div>';
				foreach($data['categories'] as $category):
				
				    echo '<div><input class="scats" type="checkbox" name="categories" id="categories_'.$category['catid'].'" value="'.$category['cat_name'].'"> '.$category['cat_name'].'</div>';
				
				endforeach;
				echo '<div class="p-2 text-right"><button class="btn btn-sm btn-info" onClick="addselectedCats()">Add Selected</button></div>';
				
			}
			

			if($action == 'getbrands'){
				
                $brandModel = new BrandModel();				
				$where = "active_status = 1";
				$data['brands'] = $brandModel->where($where)->orderBy('brandid', 'ASC')->findAll();
				
				echo '<div class="mb-2 p-2 bg-primary text-white">
				<div class="row">
				<div class="col-6"><strong>Select Brands</strong></div>
				<div class="col-6 text-right"><i class="fa fa-close" onClick="closeBrands();"></i></div>
				</div>
				</div>';
				foreach($data['brands'] as $brand):
				
				    echo '<div><input class="sbrands" type="checkbox" name="brands" id="brands_'.$brand['brandid'].'" value="'.$brand['brand_name'].'"> '.$brand['brand_name'].'</div>';
				
				endforeach;
				echo '<div class="p-2 text-right"><button class="btn btn-sm btn-primary" onClick="addselectedBrands()">Add Selected</button></div>';
				
			}


			
			
			/* ******* DELETED CREATED MENUS ******** */
			
			// parent with childs + blocks
			if($action == 'deleteparent'){
								
				$prmenuid = $this->request->getVar('menuid');								
				$res1 = $chmenuModel->where('menu_parent_id', (int)$prmenuid)->delete();
				$menuModel->where('id', $prmenuid)->delete($prmenuid);
				if($res1){echo 1;}else{echo 'failed';}
				
			}
			// delete blocks
			if($action == 'deleteblock'){
								
				$blkid = $this->request->getVar('blkid');
				$chmenuModel->where('block_title', (int)$blkid)->delete();								
				$res1 = $chmenuModel->where('id', (int)$blkid)->delete();				
				if($res1){echo 1;}else{echo 'failed';}
				
			}
			// delete menus
			if($action == 'deletemenus'){
								
				$mid = $this->request->getVar('mid');								
				$res1 = $chmenuModel->where('id', (int)$mid)->delete();				
				if($res1){echo 1;}else{echo 'failed';}
				
			}						
			
			/* ******* DELETED MENUS ENDS ******** */
			
			if($action == 'addfoomenu'){
				
				if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}					
				$data = [
				  'menu_type'   => 'foomenu',
				  'block_title' => $this->request->getVar('menu_block'),
				  'menu_order' => $this->request->getVar('menu_order'),
				  'menu_title' => $this->request->getVar('menu_title'),
				  'menu_url' => $this->request->getVar('menu_url'),
				  'active_status' => $active_status
				];			 
				$result = $chmenuModel->insert($data);
				if($result){$status = '<span class="alert alert-success p-1">Footer Menu added</span>';}else{$result = '<span class="alert alert-danger p-1">Failed</span>';}								
				$output = array('message' => $status, 'token' => csrf_hash());				  
				echo json_encode($output);
				
			}
			
			// add parent menus ...			
			if($action == 'addparents'){
				
				// insert
				if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}					
				$data = [
				  'menu_title' => $this->request->getVar('parent_menu_title'),
				  'menu_url' => $this->request->getVar('parent_menu_url'),
				  'menu_order' => $this->request->getVar('parent_menu_order'),
				  'active_status' => $active_status
				];			 
				$result = $menuModel->insert($data);
				if($result){$status = '<span class="alert alert-success p-1">Menu added</span>';}else{$result = '<span class="alert alert-danger p-1">Failed</span>';}								
				$output = array('message' => $status, 'token' => csrf_hash());				  
				echo json_encode($output);
				
			};
			
			// add child menus ...
			if($action == 'addchilds'){
				
				// insert
				if($this->request->getVar('active_status')==1){$active_status = 1;}else{$active_status = 2;}					
				$data = [
				  'menu_type'   => 'topmenu',
				  'menu_parent_id' => $this->request->getVar('menu_parent_id'),
				  'menu_target' => $this->request->getVar('menu_target'),
				  'menu_order' => $this->request->getVar('menu_order'),
				  'menu_title' => $this->request->getVar('child_menu_title'),
				  'menu_url' => $this->request->getVar('child_menu_url'),
				  'active_status' => $active_status
				];			 
				$result = $chmenuModel->insert($data);
				if($result){$status = '<span class="alert alert-success p-1">Menu added successfully</span>';}else{$result = '<span class="alert alert-danger p-1">Failed, something went wrong</span>';}								
				$output = array('message' => $status, 'token' => csrf_hash());				  
				echo json_encode($output);
				
			};
			
			// get parent menu editable content
			if($action == 'editparent'){
				//
				$menuModel = new MenuModel();				
				$prid = $this->request->getVar('editparent');
				$editparent = $menuModel->where('id', $prid)->first();
				
				if($editparent['active_status'] == 1){$status = 'checked';}else{$status = '';}
				echo '
				<div class="row">
				<div class="col-sm-2">
				<label for="url_type" class="col-sm-12 col-form-label">URL Type<span class="text-danger">*</span></label>
				<select class="custom-select" name="url_type" id="url_type" required>
				<option value="page">Page</option>
				<option value="post">Post</option>
				<option value="product" selected>Product</option>
				</select>
				</div>				
				<div class="col-sm-3">
				<label for="parent_menu_title" class="col-sm-12 col-form-label">Parent Menu Title<span class="text-danger">*</span></label>
				<input type="text" class="form-control" name="parent_menu_title" id="parent_menu_title" placeholder="Menu title" required autocomplete="off" value="'.$editparent['menu_title'].'">
				</div>
				<div class="col-sm-4">
				<label for="parent_menu_url" class="col-sm-12 col-form-label">Parent Menu URL<span class="text-danger">*</span></label>
				<input type="text" class="form-control" name="parent_menu_url" id="parent_menu_url" placeholder="Menu url" required autocomplete="off" value="'.$editparent['menu_url'].'">
				</div>
				<div class="col-sm-2 text-center">
				<label for="parent_menu_order" class="col-sm-12 col-form-label">Position 1-9</label>
				<input type="number" class="form-control text-center" name="parent_menu_order" id="parent_menu_order" placeholder="Order"  value="'.$editparent['menu_order'].'">
				</div>
				<div class="col-sm-1 text-center">
				<label for="delmenu" class="col-sm-12 col-form-label">Status</label>
				  <input type="checkbox" name="active_status" id="active_status" value="1" '.$status.'>
				</div>
				</div>
				<div class="row mt-4">
				<div class="col-sm-4">
				<label>Menu Cols<span class="text-danger">*</span></label>
				<select class="custom-select" name="menu_cols" id="menu_cols" required>
				<option value="'.$editparent['child_cols'].'" selected>'.$editparent['child_cols'].'</option>
				<option value="1">1</option>
				<option value="2">2</option>
				<option value="3">3</option>
				<option value="4">4</option>
				<option value="6">6</option>
				</select>				
				</div>
				<div class="col-sm-4">
				<label>Select Banner</label>
				<input type="file" name="file">
				</div>
				<div class="col-sm-2">
				<label>Added Banner</label>';
				if(!empty($editparent['has_banner'])){echo '<img src="'.base_url().'/uploads/images/'.$editparent['has_banner'].'" style="width:50px">';}
				echo '</div>
				<div class="col-sm-2 text-right pt-4">
				<input type="hidden" name="updateid" value="'.$editparent['id'].'">
				<input type="submit" name="savepmenuupdate" id="savepmenuupdate" class="btn btn-info btn-sm" value="UPDATE">
				</div>				
				</div>';				
			};
			
			// get block editable content
			if($action == 'updateblock'){
				
				$blkid = $this->request->getVar('editblock');
				$editblk = $chmenuModel->where('id', $blkid)->first();
				// get cols
				$clid = $editblk['menu_parent_id'];
				$edtcols = $menuModel->where('id', $clid)->first();
				$totCols = $edtcols['child_cols'];				
				if($editblk['active_status']==1){$blk_status='checked';}else{$blk_status='';}
				
				echo '
				<div class="row">
				<div class="col-sm-2">
				<label>Block Position<span class="text-danger">*</span></label>
				<select class="custom-select ct" name="block_position" id="block_position" required>
				<option value="'.$editblk['block_position'].'" selected>'.$editblk['block_position'].'</option>';				
				for ($x = 1; $x <= $totCols; $x++) {
					echo '<option value="'.$x.'">'.$x.'</option>';
				}				
				echo '</select>
				</div>
				<div class="col-sm-3">
				<label>Block Title<span class="text-danger">*</span></label>
				<input type="text" name="menu_block" id="menu_block" class="form-control" required autocomplete="off" value="'.$editblk['block_title'].'">
				</div>
				<div class="col-sm-4">
				<label>Block URL</label>
				<input type="text" name="menu_url" id="menu_url" class="form-control" autocomplete="off" value="'.$editblk['menu_url'].'">
				</div>
				<div class="col-sm-1 text-center">
				<label class="col-sm-12 col-form-label">Status</label>
				<input type="checkbox" name="active_status" id="active_status" value="1" '.$blk_status.'>
				</div>
				<div class="col-sm-2 text-right">
				<label>.&nbsp;</label>
				<input type="hidden" name="updateid" value="'.$editblk['id'].'">
				<input type="submit" name="saveblockupdate" id="saveblockupdate" class="btn btn-primary btn-sm btn-block" value="UPDATE">
				</div>
				</div>
				';				
			}
			
			// get child menu editable content
			if($action == 'updatemenu'){
				
				$menuid = $this->request->getVar('editmenuid');
				$menus = $chmenuModel->where('id', $menuid)->first();
				if($menus['active_status']==1){$mnu_status='checked';}else{$mnu_status='';}
				
				echo '
				<div class="row">
				<div class="col-sm-3">
				<label>Block Title<span class="text-danger">*</span></label>
				<input type="text" name="menu_title" id="menu_title" class="form-control" required autocomplete="off" value="'.$menus['menu_title'].'">
				</div>
				<div class="col-sm-3">
				<label>Block URL</label>
				<input type="text" name="menu_url" id="menu_url" class="form-control" autocomplete="off" value="'.$menus['menu_url'].'">
				</div>
				<div class="col-sm-3">
				<label>Open Target</label>
                <input type="text" name="menu_target" id="menu_target" class="form-control" autocomplete="off" value="'.$menus['menu_target'].'" placeholder="_blank">
				</div>				
				<div class="col-sm-1 text-center">
				<label class="col-sm-12 col-form-label">Status</label>
				<input type="checkbox" name="active_status" id="active_status" value="1" '.$mnu_status.'>
				</div>								
				<div class="col-sm-2 text-right">
				<label>.&nbsp;</label>
				<input type="hidden" name="updateid" value="'.$menus['id'].'">
				<input type="submit" name="savechmupdate" id="savechmupdate" class="btn btn-primary btn-sm btn-block" value="UPDATE">
				</div>
				</div>
				';				
			}
			
			// edit footer menu
			
			if($action == 'editfoo'){
				
				$menuid = $this->request->getVar('editid');
				$menus = $chmenuModel->where('id', $menuid)->first();
				if($menus['active_status']==1){$mnu_status='checked';}else{$mnu_status='';}
				
				echo '
				  <div class="row">
				  <div class="col-sm-3">
				  <label for="menu_block" class="col-sm-12 col-form-label">Block<span class="text-danger">*</span></label>
				  <select class="form-control" name="menu_block" id="menu_block" required>
				  <option value="'.$menus['block_title'].'" selected>'.$menus['block_title'].'</option>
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
				  <div class="col-sm-3">
				  <label for="menu_title" class="col-sm-12 col-form-label">Menu Title<span class="text-danger">*</span></label>
				  <input type="text" class="form-control" name="menu_title" id="menu_title" placeholder="Menu title" required autocomplete="off" value="'.$menus['menu_title'].'">
				  </div>
				  <div class="col-sm-3">
				  <label for="menu_url" class="col-sm-12 col-form-label">Menu URL<span class="text-danger">*</span></label>
				  <input type="text" class="form-control" name="menu_url" id="menu_url" placeholder="Menu url" required autocomplete="off" value="'.$menus['menu_url'].'">
				  </div>
				  <div class="col-sm-2 text-center">
				  <label for="parent_menu_order" class="col-sm-12 col-form-label">Position 1-~</label>
				  <input type="number" class="form-control text-center" name="menu_order" id="menu_order" placeholder="Order" value="'.$menus['menu_order'].'">
				  </div>
				  <div class="col-sm-1 text-center">
				  <label for="delmenu" class="col-sm-12 col-form-label">Status</label>
					<input type="checkbox" name="active_status" id="active_status" value="1" '.$mnu_status.'>
				  </div>
				  </div>
				  <div class="row mt-4 text-right">
				  <div class="col-sm-12 text-right">
				  <input type="hidden" name="updateid" id="updateid" value="'.$menus['id'].'">
                  <input type="reset" name="resetFform" id="resetFform" class="btn btn-light btn-sm" value="RESET">
                  <input type="submit" name="foomenuupdate" id="foomenuupdate" class="btn btn-info btn-sm" value="UPDATE">				   
				  </div>
				  </div>
				';				
			}			
			
		
		
		// refresh menus
		}elseif($page == 'getmenus'){
			
			$menuModel = new MenuModel();
			$chmenuModel = new ChMenuModel();
			helper(['text','url','form']);
			$request = service('request');
			$menutype = $this->request->getVar('menutype');
			
			
			if($menutype == 'admBottommenu'){				
			
				$wherefoo = " menu_type = 'foomenu' ";
				$Foomenu['foos'] = $chmenuModel->distinct('block_title')->where($wherefoo)->orderBy('block_title', 'ASC')->findAll();
				
				foreach($Foomenu['foos'] as $foom):				
				
				 echo '<div class="row mb-2 border">
					   <div class="col-sm-6"><strong>'.$foom['block_title'].'</strong> > '.$foom['menu_title'].'</div>
					   <div class="col-sm-6 text-right">
					   <a onClick="editFoo('.$foom['id'].');"><i class="fas fa-edit text-info mr-2"></i></a>
					   <a onClick="deleteFoo('.$foom['id'].');"><i class="fas fa-trash-alt text-danger"></i></a>
					   </div>
					   </div>';
				
				endforeach;
				
			}
			
			if($menutype == 'admParentmenu'){
				
				 $data['parents'] = $menuModel->orderBy('menu_order', 'ASC')->findAll();				 
				 $menus = '';
				 foreach($data['parents'] as $parent):				 
				 
				     $menus .= '<div class="border border-dark mb-3">';
					 $menus .= '<div class="p-2 bg-dark text-white">
					   <div class="row">
					   <div class="col-sm-6">'.$parent['menu_title'].'</div>
					   <div class="col-sm-6 text-right">
					   <a onClick="editParent('.$parent['id'].');"><i class="fas fa-edit text-white mr-2"></i></a>
					   <a onClick="deleteParent('.$parent['id'].');"><i class="fas fa-trash-alt text-danger"></i></a>
					   </div>
					   </div>
					 </div>';
					 
					   if($parent['child_cols'] > 0){
						   // show childs
						   
						   $totCols = $parent['child_cols'];
                           $wherechild = " menu_parent_id = '".$parent['id']."' ";
						   $Chmenus['childMenus'] = $chmenuModel->where($wherechild)->orderBy('menu_order', 'ASC')->findAll();   						   
						   
						   $menus .= '<table border="1" class="table table-sm table-bordered mb-0"><tr>';
						   
						   $totalChilds = count($Chmenus['childMenus']);
						   $newColcount = round($totalChilds/$totCols);						   							 
								 
                                  $x = 0;
								  foreach($Chmenus['childMenus'] as $chm): 
								  
								    $x++;
									if($x == 1){$menus .= '<td>';}
									if($x == ($newColcount+1)){$menus .= '</td><td>';}								 
									
								      $menus .= '<p class="mb-1">
									   &nbsp; '.$chm['menu_title'].'
									   <small class="float-right">
								       <a onClick="editMenu('.$chm['id'].');"><i class="far fa-edit text-info mr-2 ml-2"></i></a>
								       <a onClick="deleteMenu('.$chm['id'].');"><i class="far fa-trash-alt text-danger"></i></a></small>
									   </p>';
									   
								     if($x == $totalChilds){$menus .= '</td>';}
									   
								   endforeach;								 
		 
							 // if Shop by Category
							 if(!empty($parent['shopbycat'])){
							    $menus .= '<td width="150"><strong>Shop by Category</strong>';							
								$categories = explode(',', $parent['shopbycat']); 
								foreach($categories as $category):
								   $menus .= '<p class="mb-1"> &nbsp; '.$category.'</p>';	
							    endforeach;
								
							    $menus .= '</td>';
							 }
							 
							 // if Shop by Brand
                             if(!empty($parent['shopbybrand'])){
							    $menus .= '<td width="150"><strong>Shop by Brand</strong>';
								
								$ourbrands = explode(',', $parent['shopbybrand']); 
								foreach($ourbrands as $brand):
								   $menus .= '<p class="mb-1"> &nbsp; '.$brand.'</p>';	
							    endforeach;	
							 
							    $menus .= '</td>';
							 }							 
							 
							 // if Shop by Age
							 if(!empty($parent['shopbyage'])){
							    $menus .= '<td width="150"><strong>Shop by Age</strong>';
			 
								  $menus .= '<p class="mb-1"> &nbsp; New Born (0-3 M)</p>';
								  $menus .= '<p class="mb-1"> &nbsp; 3-6 Months</p>';
								  $menus .= '<p class="mb-1"> &nbsp; 6-9 Months</p>';
								  $menus .= '<p class="mb-1"> &nbsp; 9-12 Months</p>';
								  $menus .= '<p class="mb-1"> &nbsp; 12-18 Months</p>';
								  $menus .= '<p class="mb-1"> &nbsp; 18-24 Months</p>';
								  $menus .= '<p class="mb-1"> &nbsp; 2 to 4 Years</p>';
								  $menus .= '<p class="mb-1"> &nbsp; 4 to 6 Years</p>';
								  $menus .= '<p class="mb-1"> &nbsp; 6 to 8 Years</p>';
								  $menus .= '<p class="mb-1"> &nbsp; 8+ Years</p>';
						 
							    $menus .= '</td>';
							 }
							 
							 // if menu banner added
							 if(!empty($parent['has_banner'])){
							   $menus .= '<td width="200">';
							   $menus .= '<img src="'.base_url().'/uploads/images/'.$parent['has_banner'].'" style="width:200px">';
							   $menus .= '</td>';
							 }
							 
							 
						   $menus .= '</tr></table>';
						   
					   }
					 
					 $menus .= '</div>';			     
				 
				 endforeach;
				 				 
				 echo $menus;
				
			};
		
		
		}elseif($page == 'getmenublock'){
			
			
			$chmenuModel = new ChMenuModel();
			helper(['text','url','form']);
			$request = service('request');
			$parentis = $this->request->getVar('parentis');
			
			$data['blocks'] = $chmenuModel->where('block_parent', $parentis)->orderBy('block_title', 'ASC')->findAll();
			
			echo '<option value="" selected>Select Menu Block</option>';
			foreach($data['blocks'] as $parent):
			
			  echo '<option value="'.$parent['id'].'">'.$parent['block_title'].'</option>';
			
			endforeach;
			
		
		
		}elseif($page == 'getmenuCols'){
			
			
			$menuModel = new MenuModel();
            helper(['text','url']);
			$request = service('request');
			$parent_menu_id = $this->request->getVar('mparent');
			$validatecols_id = $this->request->getVar('validatecols');
			
			// validate child settings created or not
			if(!empty($parent_menu_id)){
				//
				$cols = $menuModel->where('id', $parent_menu_id)->first();			
				$totCols = $cols['child_cols'];
				$shopbycat = $cols['shopbycat'];
				$shopbybrand = $cols['shopbybrand'];
				$shopbyage = $cols['shopbyage'];
				
				if($cols['child_cols'] > 0){				
					
                    $output = array(
					'message' => 'Child menu settings saved successfully!',
					'menu_cols' => $totCols,
					'shopbycat' => $shopbycat,
					'shopbybrand' => $shopbybrand,
					'shopbyage' => $shopbyage
					);				  
				    					
				}else{
					$output = array('message' => 1);
				}
				echo json_encode($output);
			}
			
			
			if(!empty($validatecols_id)){
				//
				$cols = $menuModel->where('id', $validatecols_id)->first();			
				if($cols['child_cols'] > 0){				
					echo 2;
				}
			}			
		
		
		}else{
			
			// page not found
			echo view('404');
			
		}
		
	}
	
	

		
		
}
