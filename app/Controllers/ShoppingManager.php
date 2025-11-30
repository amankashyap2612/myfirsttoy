<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\OrderModel;
use App\Models\CancelledOrderModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Models\AdminNotificationModel;
use App\Models\UserModel;
use CodeIgniter\Database\ConnectionInterface;

class ShoppingManager extends BaseController {
 
	public function index() {		
		
		helper('cookie', 'url');		
		$action = $this->request->getVar('action');
		$pid = $this->request->getVar('pid');
		$qty = $this->request->getVar('qty');		
		
		//$session = session();
		
		
		/* MANAGE CART PRODUCTS */
		if($action == 'updateprodqty'){
			
			$currItems = unserialize(get_cookie('cartItems'));
			$newList = array();
			
			foreach ($currItems as $stuff) {
				
				if( (int)$stuff[0] == $pid){
				    $newItem = array($stuff[0],$qty);
				}else{
					$newItem = array($stuff[0],$stuff[1]);
				}
				
				array_push($newList,$newItem);
				
			}
			set_cookie('cartItems', serialize($newList),'0');
			
		}
		
		
		if($action == 'addtobasket'){
			
			// add basket			
			$currVal = get_cookie('cartItems');
			$currItems = unserialize(get_cookie('cartItems'));			
			  
			  if( strlen($currVal) > 0){
				  
				  // check duplicate
				  $pids = "";
				  foreach ($currItems as $stuff) {
					  $pids != "" && $pids .= ",";
					  $pids .= $stuff[0];
				   }
				   $items = explode(',', $pids);

				  if(in_array($pid, $items)){
					  // added already
				  }else{
				      $newItem = array($pid,$qty);
				      array_push($currItems,$newItem);
				      set_cookie('cartItems', serialize($currItems),'0');
				  }
				  
			  }else{
				  
				  $cartItems[] = array($pid,$qty);				  
				  set_cookie('cartItems', serialize($cartItems),'0');
			  
			  }
			
		};
		
		
		
		if($action == 'removetobasket'){
			
            // remove cart item
			$cartItems = unserialize(get_cookie('cartItems'));
			if(count($cartItems) > 1){				
		  		
				// multipal products in list
				$newList = array();
				foreach($cartItems as $item){
					
					$items = array($item[0],$item[1]);
					if($item[0] != $pid){
						array_push($newList,$items);
					}
					
				}
				set_cookie('cartItems', serialize($newList),'0');
				
				
			}else{
				
			    delete_cookie('cartItems');
				
			};
			
			
		};
		
		
	
		
		/* MANAGE SHORTLIST PRODUCTS */
		
		if($action == 'addtoshortlisted'){
			
			// add shortlist
			$currVal = get_cookie('wishList');
			$products = unserialize(get_cookie('wishList'));
			if(in_array($pid, $products)){
				// already added
			}else{
			  if( strlen($currVal) > 0){
				  
				  $products[] = $pid;
				  set_cookie('wishList', serialize($products),'0');
				  
			  }else{
				  
				  $products = array($pid);
				  set_cookie('wishList', serialize($products),'0');
			  
			  }
			}			
			
		};
		
		
		
		if($action == 'removetoshortlisted'){
			
			// remove shortlist
			$products = unserialize(get_cookie('wishList'));
			if(count($products) > 1){				
				
				// multipal products in list
				$newList = array();
				foreach($products as $product){
					
					if($product != $pid){
						array_push($newList,$product);
					}
					
				}
				set_cookie('wishList', serialize($newList),'0');
				
				
			}else{
				
				// delete list 			
			    delete_cookie('wishList');
				
			}
			
		};
		
		
		
		// MOVE TO SHORTLIST
		if($action == 'movetoshortlist'){
			
			// remove from cart
			$currVal = get_cookie('cartItems');			
			$cartItems = unserialize(get_cookie('cartItems'));
		
			if(count($cartItems) > 1){				
		  		
				$newList = array();
				foreach($cartItems as $item){
					
					$items = array($item[0],$item[1]);
					if($item[0] != $pid){
						array_push($newList,$items);
					}
					
				}
				set_cookie('cartItems', serialize($newList),'0');
				
				
			}else{
				
			    delete_cookie('cartItems');
				
			};
			
			// add to shortlist
			$currVal = get_cookie('wishList');
			$products = unserialize(get_cookie('wishList'));
			if( strlen($currVal) > 0){
				//
				if(in_array($pid, $products)){
					// already added
				}else{
				  if( strlen($currVal) > 0){
					  
					  $products[] = $pid;
					  set_cookie('wishList', serialize($products),'0');
					  
				  }else{
					  
					  $products = array($pid);
					  set_cookie('wishList', serialize($products),'0');
				  
				  }
				};
			}else{
				
				$products = array($pid);
				set_cookie('wishList', serialize($products),'0');
				
			}

		};
		
		
		
		// move to basket
		if($action == 'movetobasket'){
			
			// add to basket
			$currVal = get_cookie('cartItems');
			$currItems = unserialize(get_cookie('cartItems'));			
			
			if( strlen($currVal) > 0){
				
				$pids = "";
				foreach ($currItems as $stuff) {
					$pids != "" && $pids .= ",";
					$pids .= $stuff[0];
				 }
				 $items = explode(',', $pids);
			
				if(in_array($pid, $items)){
					// added already
				}else{
					$newItem = array($pid,1);
					array_push($currItems,$newItem);
					set_cookie('cartItems', serialize($currItems),'0');
				}
				
			}else{
				
				$cartItems[] = array($pid,1);				  
				set_cookie('cartItems', serialize($cartItems),'0');
			
			};
			
			// remove from shortlist
			$products = unserialize(get_cookie('wishList'));
			if(count($products) > 1){				
				
				$newList = array();
				foreach($products as $product){
					
					if($product != $pid){
						array_push($newList,$product);
					}
					
				}
				set_cookie('wishList', serialize($newList),'0');				
				
			}else{
				
			    delete_cookie('wishList');
				
			}
			
			
		};
		
		
		// gift wrap function
		if($action == 'addgiftwrap'){
			
			$sender = $this->request->getVar('sender');
			$recipient = $this->request->getVar('recipient');
			$message = $this->request->getVar('messages');
			
			$wrapVals = array($sender,$recipient,$message);
			set_cookie('giftWrap', serialize($wrapVals),'0');
			
		}
		
		
		
		
		
	
		//$myWishlist = unserialize(get_cookie('cartItems'));		
		//print_r($myWishlist);		
		//delete_cookie('cartItems'); 
		
		
		
		
	}
	
    public function place_order()
    {
        $request = service('request');
        $postData = $request->getPost();
    
        $data = [];
        $orderID = '';
    
        // Read new token and assign it to $data['token']
        $data['token'] = csrf_hash();
        $orderModel = new OrderModel();
        $paymentModel = new PaymentModel();
        $productModel = new ProductModel();
        $notificationModel = new AdminNotificationModel();
        
        // Loop through each set of values
        $orderIDs = []; 
        $sentEmail = false;
        for ($i = 0; $i < count($postData['user_id']); $i++) {
            // Generate order ID and other necessary data
            $digits = 6;
            $order_id =  'MFT' . str_pad(rand(0, pow(10, $digits) - 1), $digits, '0', STR_PAD_LEFT);
            $exp_delivery_date = date('Y-m-d H:i:s', strtotime('+6 days'));
            
            $orderData = [
                'order_id' => $order_id,
                'user_id' => $postData['user_id'][$i],
                'product_id' => $postData['product_id'][$i],
                'payment_id' => $postData['payment_id'],
                'product_count' => $postData['number_of_products'][$i],
                'status' => 'processed',
                'processed_date' => date('Y-m-d H:i:s'),
                'exp_delivery_date' => $exp_delivery_date,
                'created_at' => date('Y-m-d H:i:s'),
            ];
    
            // Insert order
            $order = $orderModel->insert($orderData);
            $orderID = $orderModel->insertID();
            
            if ($order) {
                $paymentData = [
                    'user_id' => $postData['user_id'][$i],
                    'order_id' => $orderID,
                    'payment_id' => $postData['payment_id'],
                    'number_of_products' => $postData['number_of_products'][$i],
                    'product_value' => $postData['product_value'][$i],
                    'discount' => $postData['discount'][$i],
                    'estimated_gst' => $postData['estimated_gst'][$i],
                    'shipping' => $postData['shipping'][$i],
                    'sub_total' => $postData['sub_total'][$i],
                    'amount' => $postData['amount'][$i],
                    'currency' => $postData['currency'][$i],
                    'status' => $postData['status'][$i],
                    'payment_date' => date('Y-m-d H:i:s'),
                    'created_at' => date('Y-m-d H:i:s'),
                ];
    
                // Insert payment
                $payment = $paymentModel->insert($paymentData);
            $orderIDs[] =  $orderID;   
                if ($payment) {
                    $product_id = $postData['product_id'][$i];
    
                    $where = "pid = " . $product_id;
    
                    $product_data = $productModel->where($where)->first();
                    if ($product_data) {
                        $current_stock = $product_data['available_stock'];
                        $number_of_products = $postData['number_of_products'][$i];
    
                        // Ensure that available stock doesn't go below zero
                        $available_stock = ($current_stock - $number_of_products);
    
                        $productData = [
                            'available_stock' => $available_stock,
                        ];
    
                        // Update product stock
                        $result = $productModel->update($product_id, $productData);
    
                        if ($result) {
                            $notificationData = [
                                'admin_id' => '1',
                                'url' => base_url('admin/new-orders?pm=sales&action=view-order&order_id=' . $orderID),
                                'message' => 'New order placed - ' . $order_id,
                                'created_at' => date('Y-m-d H:i:s')
                            ];
    
                            $notification = $notificationModel->insert($notificationData);
                            // $status = $this->order_to_user_email($orderIDs, 'processed');
                            // $admin_status = $this->order_to_admin_email($orderID, 'processed');
    
                            $response = [
                                'status' => 'success',
                                'token' => csrf_hash(),
                                'message' => 'Order Confirmed!',
                            ];
                        } else {
                            $response = [
                                'status' => 'error',
                                'token' => csrf_hash(),
                                'message' => 'Failed to update product stock!',
                            ];
                        }
                    } else {
                        $response = [
                            'status' => 'error',
                            'token' => csrf_hash(),
                            'message' => 'Product not found!',
                        ];
                    }
                } else {
                    $response = [
                        'status' => 'error',
                        'token' => csrf_hash(),
                        'message' => 'Failed to insert payment data!',
                    ];
                }
            } else {
                $response = [
                    'status' => 'error',
                    'token' => csrf_hash(),
                    'message' => 'Failed to insert order data!',
                ];
            }
        }
        
      if ($orderIDs) {
            $status = $this->order_to_user_email($orderIDs, 'processed');
            $admin_status = $this->order_to_admin_email($orderIDs, 'processed');
            return $this->response->setJSON($response);
        }
    
        
    }

    
    
     public function cancelled_order()
        {
        $request = service('request');
        $postData = $request->getPost();
        
        // Initialize models
        $cancelledOrderModel = new CancelledOrderModel();
        $orderModel = new OrderModel();
         $notificationModel = new AdminNotificationModel();
        
        $newFileName = ''; // Initialize $newFileName outside the if block
        
        if ($this->request->getFile('image')) {
            $file = $this->request->getFile('image');
               $rand = rand(10000,99999);
               $ext = $file->getClientExtension();
             move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/users/child'.$rand . '.' . $ext);
             
            $newFileName = $rand.'.'.$ext;
        }
        
        $cancelledOrderData = [
            'order_id' => $postData['order_id'],
            'user_id' => $postData['user_id'],
            'reason' => $postData['reason'],
            'image' => $newFileName,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        
        // Insert cancelled order
        $insertedCancelledOrder = $cancelledOrderModel->insert($cancelledOrderData);
        
        if ($insertedCancelledOrder) {
            $orderData = [
                'status' => 'cancelled', 
                'cancelled_date' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $order_id = $postData['order_id'];
         
         
            // Update order status
            $updatedOrder = $orderModel->update($postData['order_id'], $orderData);
             $where = "id = " . $postData['order_id'];
    
                $orderdataId = $orderModel->where($where)->first();
            $notificationData = [
                            'admin_id' => '1',
                            'url' => base_url('admin/new-orders?pm=sales&action=view-order&order_id=' . $postData['order_id']),
                            'message' => 'Cancelled order - ' . $orderdataId['order_id'],
                            'created_at' => date('Y-m-d H:i:s')
                        ];
                        
                        $notification = $notificationModel->insert($notificationData);
                        
             $status = $this->order_to_user_email($order_id, 'cancelled');
         $admin_status = $this->order_to_admin_email($order_id, 'cancelled');
            if ($updatedOrder) {
                return redirect()->back()->with('success', 'This item cancelled successfully.');
            } else {
                return redirect()->back()->with('error', 'Failed to update order status.');
            }
        } else {
            return redirect()->back()->with('error', 'Failed to insert cancelled order data.');
        }
    }
    private function order_to_user_email($order_id, $status){
        $orderModel = new OrderModel();
        $order = $orderModel->getOrdersByUserFirstRec($order_id[0]);
        $specificDate = strtotime($order->processed_date);
        $order_date =  date("d M Y", $specificDate);
        
        // var_dump($order_id[0]);exit;
         $exp_delivery_date = strtotime($order->exp_delivery_date);
         $exp_delivery_date =  date("d M Y", $exp_delivery_date);
         
         $cancelled_date = strtotime($order->cancelled_date);
         $cancelled_date =  date("d M Y", $cancelled_date);
          $productImagesArray = explode(',', $order->product_images);
        $firstImage = trim($productImagesArray[0]); 
	// send email	
	
	if($status == 'processed')
	{
	    	$subject = 'Confirmation mail for your MyFirstoys order no '.$order->order_id;
	    	$status_name = 'Order Placed';
	    	$status_date = $order_date;
	}
	if($status == 'cancelled')
	{
	    	$subject = 'Cancellation mail for your MyFirstoys order no '.$order->order_id;
	    	$status_name = 'Order Cancelled';
	    	$status_date = $cancelled_date;
	}
		
			
$message = '<div class="row">
        <div class="col-md-12">
            <table cellspacing="0" cellpadding="0" border="0">
                <tbody>
                    <tr>
                        <td valign="top" align="center">
                            <table cellspacing="0" cellpadding="0" border="0" align="center">
                                <tbody>
                                    <tr>
                                        <td height="20"></td>
                                    </tr>
                                    <tr>
                                        <td valign="top" bgcolor="#FFFFFF" align="center" style="border-radius:8px">
                                            <table cellspacing="0" cellpadding="0" border="0">
                                                <tbody>
                                                    <tr>
                                                        <td valign="middle" height="100" align="center">
                                                            <table cellspacing="0" cellpadding="0" border="0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td valign="middle" align="left">
                                                                            <table cellspacing="0" cellpadding="0"
                                                                                border="0" align="left">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td valign="middle" height="52"
                                                                                            align="center"><a
                                                                                                href="http://www.myfirstoys.com"
                                                                                                target="_blank"
                                                                                                data-saferedirecturl="https://www.google.com/url?q=http://www.myfirstoys.com"><img
                                                                                                    src="https://www.myfirstoys.com/assets/imgs/mft_logo_new.png"
                                                                                                    alt="MyFirstoys.com"
                                                                                                    height="49"
                                                                                                    style="display:block"
                                                                                                    title="MyFirstoys.com"
                                                                                                    border="0"
                                                                                                    class="CToWUd"
                                                                                                    data-bit="iit"></a>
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

                                                    <tr>
                                                        <td height="25"></td>
                                                    </tr>
                                                    <tr>
                                                        <td valign="top" align="center">
                                                            <table cellspacing="0" cellpadding="0" border="0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td valign="top" align="left"
                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;line-height:1.5em">
                                                                            Hi! '.$order->user_firstname.',
                                                                            <br>

                                                                            <p lang="en-IN">
                                                                                <font face="Calibri, sans-serif">
                                                                                    <font size="2"><span
                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px">Thank
                                                                                            you for shopping at
                                                                                            MyFirstoys.com</span></font>
                                                                                </font>
                                                                            </p>
                                                                            <p lang="en-IN"></p>
                                                                            <p lang="en-IN" align="LEFT"><strong>
                                                                                    <font color="#000000"><span
                                                                                            style="text-decoration:none">
                                                                                            <font
                                                                                                face="Calibri, sans-serif">
                                                                                                <font size="2"><span
                                                                                                        lang="en"
                                                                                                        style="font-style:normal;font-weight:normal;font-family:arial,helvetica,sans-serif;font-size:13px">We
                                                                                                        had
                                                                                                        like to let you
                                                                                                        know
                                                                                                        that the
                                                                                                        following
                                                                                                        item(s) in your
                                                                                                        order
                                                                                                        will be shipped
                                                                                                        soon.
                                                                                                        Once these
                                                                                                        item(s) will
                                                                                                        be shipped, we
                                                                                                        will send
                                                                                                        you an email
                                                                                                        notifying
                                                                                                        the shipment and
                                                                                                        tracking details
                                                                                                        along
                                                                                                        with the
                                                                                                        expected
                                                                                                        delivery date
                                                                                                    </span></font>
                                                                                            </font>
                                                                                        </span></font>
                                                                                </strong></p>
                                                                            <p lang="en-IN" style="font-weight:bold;"></p> '.$status_name.'
                                                                            on:'.$status_date.'
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td height="15"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td height="15">
                                                                            <table cellspacing="0" cellpadding="0"
                                                                                border="0">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td valign="top"
                                                                                            bgcolor="#dddddb"
                                                                                            align="center">
                                                                                            <table cellspacing="1"
                                                                                                cellpadding="1"
                                                                                                border="0">
                                                                                                <tbody>
                                                                                                    <tr>
                                                                                                        <td valign="middle"
                                                                                                            height="45"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans- serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Product
                                                                                                            Details
                                                                                                        </td>

                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            MRP</td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Discount
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Qty.</td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Sub Total
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Tentative<br>
                                                                                                            Delivery
                                                                                                            Date</td>
                                                                                                    </tr>';
            $t_amount =0;
            $t_p_value =0;
            $t_gst =0;
                                    
        for($i = 0; $i < count($order_id); $i++)
        {
            $orderNew = $orderModel->getOrdersByUserFirstRec($order_id[$i]);
            $specificDate = strtotime($orderNew->processed_date);
            $order_dateNew =  date("d M Y", $specificDate);
        
            $exp_delivery_dateNew = strtotime($orderNew->exp_delivery_date);
            $exp_delivery_dateNew =  date("d M Y", $exp_delivery_dateNew);
         
            $productImagesArrayNew = explode(',', $orderNew->product_images);
            $firstImageNew = trim($productImagesArrayNew[0]); 
            
            $t_amount += $orderNew->amount;
            $t_p_value += $orderNew->product_value;
            $t_gst += $order->estimated_gst;
            
                    $catId = explode(',',$order->product_categories)[0];
                    $db = \Config\Database::connect();
                $categoryModel = new \App\Models\CategoryModel();	
		       $parent_category = $categoryModel->where('catid', $catId)->first();

            
                        $message .= '<tr>
                                                                                                        <td valign="middle"
                                                                                                            height="120"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center">
                                                                                                            <table
                                                                                                                cellspacing="0"
                                                                                                                cellpadding="0"
                                                                                                                border="0">
                                                                                                    <tbody> <tr>
                                                                                                                        <td valign="middle"
                                                                                                                            align="left"
                                                                                                                            rowspan="2">
                                                                                                                            <img width="52"
                                                                                                                                src="'.base_url('uploads/products/' . $firstImageNew).'"
                                                                                                                                class="CToWUd"
                                                                                                                                data-bit="iit">
                                                                                                                        </td>
                                                                                                                        <td valign="middle" " width="300px"
                                                                                                                            bgcolor="#FFFFFF"
                                                                                                                            align="left"
                                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding-left:10px">
                                                                                                                            <a href="'.base_url('products/'.$parent_category['cat_slug']."/"  . $orderNew->product_slug).'"
                                                                                                                                target="_blank"
                                                                                                                                data-saferedirecturl="">
                                                                                                                                '.$orderNew->product_name.'
                                                                                                                            </a>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td valign="middle"
                                                                                                                            bgcolor="#FFFFFF"
                                                                                                                            align="left"
                                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                </tbody>
                                                                                                            </table>
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            Rs.'.$orderNew->product_value.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            Rs.'.$orderNew->discount.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            '.$orderNew->product_count.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            Rs.'.$orderNew->amount.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            '.$exp_delivery_dateNew.'
                                                                                                        </td>
                                                                                                    </tr>';
                    }

                                                                                $message .= '<tr>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="left"
                                                                                                            colspan="3"
                                                                                                            rowspan="7"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px 10px 10px 40px">
                                                                                                            <strong>Shipping
                                                                                                                Address:</strong><br>
                                                                                                            '.$order->user_firstname.'&nbsp;
                                                                                                            '.$order->user_lastname.',
                                                                                                            <br>
                                                                                                            '.$order->street_name.',
                                                                                                            '.$order->city_name.',
                                                                                                            '.$order->pincode.',
                                                                                                            '.$order->country.'<br>Mobile
                                                                                                            No.:
                                                                                                            '.$order->mobile_number.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            height="20"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="left"
                                                                                                            colspan="3"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            Item(s)
                                                                                                            Subtotal:
                                                                                                            Rs.
                                                                                                            '.$t_p_value.'
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                    <tr>
                                                                                                        <td valign="middle"
                                                                                                            height="20"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="left"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px"
                                                                                                            colspan="3">
                                                                                                            Estimated
                                                                                                            GST:(+)
                                                                                                            Rs.
                                                                                                            '.$t_gst.'
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                    <tr>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="left"
                                                                                                            colspan="3"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:16px;font-weight:bold;text-decoration:none;color:#2b2b2b;padding:10px">
                                                                                                            Grand Total:
                                                                                                            Rs.
                                                                                                            '.$t_amount.'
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
                                                                    <tr>

                                                                    <tr>
                                                                        <td height="25"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td valign="top" align="left"
                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;line-height:1.5em">

                                                                            <span style="color:#e73131">P.S. - Please
                                                                                make sure
                                                                                that you are available to collect your
                                                                                Order at
                                                                                the designated Shipping Address at the
                                                                                time of
                                                                                delivery. </span> <br>
                                                                            <br>
                                                                            Best Regards,<br>
                                                                            Team MyFirstoys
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
                                    <tr>
                                        <td height="10"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>';




    if($status == 'processed')
    {
        $order_status = "Processed";
    }
    if($status == 'cancelled')
    {
        $order_status = "Cancelled";
    }
			$email = \Config\Services::email();
            $email->setTo($order->user_email);
            $email->setFrom('contact@myfirstoys.com', 'Order '.$order_status);
            $email->setSubject($subject);
            $email->setMessage($message);
            if ($email->send()) {
                $mailstat = 1;
            } else {
                $mailstat = 2;
            }
		 
}	
private function order_to_admin_email($order_id, $status){
        $orderModel = new OrderModel();
        $order = $orderModel->getOrdersByUserFirstRec($order_id[0]);
        $specificDate = strtotime($order->processed_date);
        $order_date =  date("d M Y", $specificDate);
        
         $exp_delivery_date = strtotime($order->exp_delivery_date);
         $exp_delivery_date =  date("d M Y", $exp_delivery_date);
         
         $cancelled_date = strtotime($order->cancelled_date);
         $cancelled_date =  date("d M Y", $cancelled_date);
          $productImagesArray = explode(',', $order->product_images);
        $firstImage = trim($productImagesArray[0]); 
	// send email	
	

		
if($status == 'processed')
	{
	    	$admin_subject = 'Confirmation mail for your MyFirstoys order no '.$order->order_id;
	    	$status_name = 'Order Placed';
	    	$status_date = $order_date;
	    	$status_check = 'Placed';
	}
	if($status == 'cancelled')
	{
	    	$admin_subject = 'Cancellation mail for your MyFirstoys order no '.$order->order_id;
	    	$status_name = 'Order Cancelled';
	    	$status_date = $cancelled_date;
	    	$status_check = 'Cancelled';
	}
		
			
$admin_message = '<div class="row">
        <div class="col-md-12">
            <table width="100%" cellspacing="0" cellpadding="0" border="0">
                <tbody>
                    <tr>
                        <td valign="top" align="center">
                            <table cellspacing="0" cellpadding="0" border="0" align="center">
                                <tbody>
                                    <tr>
                                        <td height="20"></td>
                                    </tr>
                                    <tr>
                                        <td valign="top" bgcolor="#FFFFFF" align="center" style="border-radius:8px">
                                            <table cellspacing="0" cellpadding="0" border="0">
                                                <tbody>
                                                    <tr>
                                                        <td valign="middle" height="100" align="center">
                                                            <table cellspacing="0" cellpadding="0" border="0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td valign="middle" align="left">
                                                                            <table cellspacing="0" cellpadding="0"
                                                                                border="0" align="left">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td valign="middle" height="52"
                                                                                            align="center"><a
                                                                                                href="http://www.myfirstoys.com"
                                                                                                target="_blank"
                                                                                                data-saferedirecturl="https://www.google.com/url?q=http://www.myfirstoys.com"><img
                                                                                                    src="https://www.myfirstoys.com/assets/imgs/mft_logo_new.png"
                                                                                                    alt="MyFirstoys.com"
                                                                                                    height="49"
                                                                                                    style="display:block"
                                                                                                    title="MyFirstoys.com"
                                                                                                    border="0"
                                                                                                    class="CToWUd"
                                                                                                    data-bit="iit"></a>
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

                                                    <tr>
                                                        <td height="25"></td>
                                                    </tr>
                                                    <tr>
                                                        <td valign="top" align="center">
                                                            <table cellspacing="0" cellpadding="0" border="0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td valign="top" align="left"
                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;line-height:1.5em">
                                                                            Hi! Admin
                                                                            <br>

                                                                            <p lang="en-IN">
                                                                                <font face="Calibri, sans-serif">
                                                                                    <font size="2"><span
                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px">
                                                                                            '.ucfirst($order->user_firstname).' has '.$status_check.' the order.
                                                                                            MyFirstoys.com</span></font>
                                                                                </font>
                                                                            </p>
                                                                            <p lang="en-IN"></p>
                                                                            <p lang="en-IN" align="LEFT"><strong>
                                                                                    <font color="#000000"><span
                                                                                            style="text-decoration:none">
                                                                                            <font
                                                                                                face="Calibri, sans-serif">
                                                                                                <font size="2"><span
                                                                                                        lang="en"
                                                                                                        style="font-style:normal;font-weight:normal;font-family:arial,helvetica,sans-serif;font-size:13px">We
                                                                                                        had
                                                                                                        like to let you
                                                                                                        know
                                                                                                        that the
                                                                                                        following
                                                                                                        item(s) in your
                                                                                                        order
                                                                                                        will be shipped
                                                                                                        soon.
                                                                                                        Once these
                                                                                                        item(s) will
                                                                                                        be shipped, we
                                                                                                        will send
                                                                                                        you an email
                                                                                                        notifying
                                                                                                        the shipment and
                                                                                                        tracking details
                                                                                                        along
                                                                                                        with the
                                                                                                        expected
                                                                                                        delivery date
                                                                                                    </span></font>
                                                                                            </font>
                                                                                        </span></font>
                                                                                </strong></p>
                                                                            <p lang="en-IN" style="font-weight:bold;"></p> '.$status_name.'
                                                                            on:'.$status_date.'
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td height="15"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td height="15">
                                                                            <table cellspacing="0" cellpadding="0"
                                                                                border="0">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td valign="top"
                                                                                            bgcolor="#dddddb"
                                                                                            align="center">
                                                                                            <table cellspacing="1"
                                                                                                cellpadding="1"
                                                                                                border="0">
                                                                                                <tbody>
                                                                                                    <tr>
                                                                                                        <td valign="middle"
                                                                                                            height="45"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans- serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Product
                                                                                                            Details
                                                                                                        </td>

                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            MRP</td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Discount
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Qty.</td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Sub Total
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Tentative<br>
                                                                                                            Delivery
                                                                                                            Date</td>
                                                                                                    </tr>';
                                                                                                    
                                                                                                       $t_amount =0;
            $t_p_value =0;
            $t_gst =0;
                                    
        for($i = 0; $i < count($order_id); $i++)
        {
            $orderNew = $orderModel->getOrdersByUserFirstRec($order_id[$i]);
            $specificDate = strtotime($orderNew->processed_date);
            $order_dateNew =  date("d M Y", $specificDate);
        
            $exp_delivery_dateNew = strtotime($orderNew->exp_delivery_date);
            $exp_delivery_dateNew =  date("d M Y", $exp_delivery_dateNew);
         
            $productImagesArrayNew = explode(',', $orderNew->product_images);
            $firstImageNew = trim($productImagesArrayNew[0]); 
            
            $t_amount += $orderNew->amount;
            $t_p_value += $orderNew->product_value;
            $t_gst += $order->estimated_gst;
            
             
                    $catId = explode(',',$order->product_categories)[0];
                    $db = \Config\Database::connect();
                $categoryModel = new \App\Models\CategoryModel();	
		       $parent_category = $categoryModel->where('catid', $catId)->first();
            
                        $admin_message .= '<tr>
                                                                                                        <td valign="middle"
                                                                                                            height="120"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center">
                                                                                                            <table
                                                                                                                cellspacing="0"
                                                                                                                cellpadding="0"
                                                                                                                border="0">
                                                                                                    <tbody> <tr>
                                                                                                                        <td valign="middle"
                                                                                                                            align="left"
                                                                                                                            rowspan="2">
                                                                                                                            <img width="52"
                                                                                                                                src="'.base_url('uploads/products/' . $firstImageNew).'"
                                                                                                                                class="CToWUd"
                                                                                                                                data-bit="iit">
                                                                                                                        </td>
                                                                                                                        <td valign="middle" " width="300px"
                                                                                                                            bgcolor="#FFFFFF"
                                                                                                                            align="left"
                                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding-left:10px">
                                                                                                                            <a href="'.base_url('products/'.$parent_category['cat_slug']."/"  . $orderNew->product_slug).'"
                                                                                                                                target="_blank"
                                                                                                                                data-saferedirecturl="">
                                                                                                                                '.$orderNew->product_name.'
                                                                                                                            </a>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td valign="middle"
                                                                                                                            bgcolor="#FFFFFF"
                                                                                                                            align="left"
                                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                </tbody>
                                                                                                            </table>
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            Rs.'.$orderNew->product_value.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            Rs.'.$orderNew->discount.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            '.$orderNew->product_count.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            Rs.'.$orderNew->amount.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            '.$exp_delivery_dateNew.'
                                                                                                        </td>
                                                                                                    </tr>';
                    }

                                                                                        $admin_message .='<tr>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="left"
                                                                                                            colspan="3"
                                                                                                            rowspan="7"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px 10px 10px 40px">
                                                                                                            <strong>Shipping
                                                                                                                Address:</strong><br>
                                                                                                            '.$order->user_firstname.'&nbsp;
                                                                                                            '.$order->user_lastname.',
                                                                                                            <br>
                                                                                                            '.$order->street_name.',
                                                                                                            '.$order->city_name.',
                                                                                                            '.$order->pincode.',
                                                                                                            '.$order->country.'<br>Mobile
                                                                                                            No.:
                                                                                                            '.$order->mobile_number.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            height="20"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="left"
                                                                                                            colspan="3"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            Item(s)
                                                                                                            Subtotal:
                                                                                                            Rs.
                                                                                                            '.$t_p_value.'
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                    <tr>
                                                                                                        <td valign="middle"
                                                                                                            height="20"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="left"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px"
                                                                                                            colspan="3">
                                                                                                            Estimated
                                                                                                            GST:(+)
                                                                                                            Rs.
                                                                                                            '.$t_gst.'
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                    <tr>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="left"
                                                                                                            colspan="3"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:16px;font-weight:bold;text-decoration:none;color:#2b2b2b;padding:10px">
                                                                                                            Grand Total:
                                                                                                            Rs.
                                                                                                            '.$t_amount.'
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
                                                                    <tr>

                                                                    <tr>
                                                                        <td height="25"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td valign="top" align="left"
                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;line-height:1.5em">

                                                                            <span style="color:#e73131">P.S. - Please
                                                                                make sure
                                                                                that you are available to collect your
                                                                                Order at
                                                                                the designated Shipping Address at the
                                                                                time of
                                                                                delivery. </span> <br>
                                                                            <br>
                                                                            Best Regards,<br>
                                                                            Team MyFirstoys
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
                                    <tr>
                                        <td height="10"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>';
if($status == 'processed')
{
    $order_status = "Processed";
}
if($status == 'cancelled')
{
    $order_status = "Cancelled";
}
		
            
            // // Admin
            $adminemail = \Config\Services::email();
            $adminemail->setTo('hr@qdexitechnology.com');
            $adminemail->setFrom('contact@myfirstoys.com', 'Order '.$order_status);
            $adminemail->setSubject($admin_subject);
            $adminemail->setMessage($admin_message);
            
            if ($adminemail->send()) {
                $mailstat = 1;
            } else {
                $mailstat = 2;
            }
		 
	 }	
    
   

	
 
}
