<?php 
namespace App\Controllers;
use App\Models\FormModel;
use CodeIgniter\Controller;
class SendMail extends Controller
{

    function sendOTPMail() {		 
      
        $email = \Config\Services::email();
        $email->setTo($to);
        $email->setFrom('noreply@myfirstoys.com', 'One Time Password (OTP) for Login');
        
        $email->setSubject($subject);
        $email->setMessage($message);
        if($email->send()){
			
            echo 'Email successfully sent';
			
         }else {
			 
            $data = $email->printDebugger(['headers']);
            print_r($data);
			
        }
    }
}