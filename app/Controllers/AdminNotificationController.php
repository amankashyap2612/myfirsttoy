<?php

namespace App\Controllers;

use App\Models\AdminNotificationModel;
use App\Models\UserNotificationModel;

class AdminNotificationController extends BaseController
{
    public function getNotifications()
    {
        	helper(['url']);
$session = session();
    $admin_id = $session->get('user_iid');
    
    $notificationModel = new AdminNotificationModel();
    $notifications = $notificationModel
        ->where('admin_id', $admin_id)
        ->where('read_at', null) 
        ->orderBy('created_at', 'DESC')
        ->findAll();
        $response =['notifications' =>$notifications, 
        'csrf_name' => csrf_token(),
					    'csrf_token' => csrf_hash()];

     return $this->response->setJSON($response);	
    }
    public function getUserNotifications()
    {
        	helper(['url']);
        $session = session();
        $user_id = $session->get('user_id');
        
        $userNotificationModel = new UserNotificationModel();
        $notifications = $userNotificationModel
            ->where('user_id', $user_id)
            ->where('read_at', null) 
            ->orderBy('created_at', 'DESC')
            ->findAll();
            $response =['notifications' =>$notifications, 
            'csrf_name' => csrf_token(),
    					    'csrf_token' => csrf_hash()];
    
         return $this->response->setJSON($response);	
    }
   public function markreaduser($id)
    {
        helper(['url']);
        $session = session();
        $user_id = $session->get('user_id');
        
        $userNotificationModel = new UserNotificationModel();
        $notification = $userNotificationModel->find($id);
            $data = ['read_at' => date('Y-m-d H:i:s')];
			$userNotificationModel->update($id, $data);	    
            
                $response = [
                    'notifications' => $notifications, 
                    'csrf_name' => csrf_token(),
                    'csrf_token' => csrf_hash()
                ];
                return $this->response->setJSON($response);
    }
   public function adminmarkreaduser($id)
    {
        helper(['url']);
        $session = session();
        $user_id = $session->get('user_id');
        
        $adminNotificationModel = new AdminNotificationModel();
        $notification = $adminNotificationModel->find($id);
            $data = ['read_at' => date('Y-m-d H:i:s')];
			$adminNotificationModel->update($id, $data);	    
            
                $response = [
                    'notifications' => $notifications, 
                    'csrf_name' => csrf_token(),
                    'csrf_token' => csrf_hash()
                ];
                return $this->response->setJSON($response);
    }
}