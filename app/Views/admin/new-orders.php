<?php $session = session();?>
<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
    <?php if($viewtype == 'order-list'){ ?>
<h1 class="m-0">New Orders</h1>
<?php }elseif ($viewtype == 'view-order'){ ?>
<h1 class="m-0">View Order</h1>
<?php }elseif ($viewtype == 'cancelled-orders'){ ?>
<h1 class="m-0">Cancelled Orders</h1>
<?php }elseif ($viewtype == 'return-orders'){ ?>
<h1 class="m-0">Return Orders</h1>
<?php }elseif ($viewtype == 'archive-orders'){ ?>
<h1 class="m-0">Archived Orders</h1>
<?php }?>
</div> 
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="<?php echo base_url();?>" title="Dashboard">Home</a></li>
    <?php if($viewtype == 'order-list'){ ?>
<li class="breadcrumb-item active">Order List</li>
<?php }elseif ($viewtype == 'view-order'){ ?>
<li class="breadcrumb-item active">View Order</li>
<?php }elseif ($viewtype == 'cancelled-orders'){ ?>
<li class="breadcrumb-item active">Cancelled Orders</li>
<?php }elseif ($viewtype == 'return-orders'){ ?>
<li class="breadcrumb-item active">Return Orders</li>
<?php }elseif ($viewtype == 'archive-orders'){ ?>
<li class="breadcrumb-item active">Archived Orders</li>
<?php }?>
</ol>
</div>
</div>
</div>
</div>

<!-- page content start -->
<?php if($viewtype == 'order-list' || $viewtype == 'cancelled-orders' ||$viewtype == 'return-orders'||$viewtype == 'archive-orders'){?>



<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-10"></div>
<!--<div class="col-md-2 mb-2">-->
<!--<a href="<?php echo base_url();?>/admin/new-orders?pm=sales&action=add-new" class="btn btn-primary btn-block rounded-0"><i class="fas fa-user-plus"></i> Add New</a>-->
<!--</div>-->
<div class="col-md-12">
<div class="card rounded-0">
<div class="card-header bg-dark rounded-0">
<h3 class="card-title"><strong>New Order List</strong></h3>
</div>
<div class="card-body p-0">
<?php echo $message; ?>

<div class="table-responsive">
<table class="table table-sm">
<thead>
<tr>
<th>PP</th>
<th>Order ID</th>
<th>User Name</th>
<th>Product Code</th>
<th>Payment ID</th>
<th>Product Count</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php
if($orders){ 
foreach($orders as $order):
?>
<tr>
<td>
<?php if (!empty($order->product_images)): ?>
    <?php
    // Split the product_images string into an array
    $productImagesArray = explode(',', $order->product_images);
    
    // Check if there are any images
    if (!empty($productImagesArray)) {
        // Display the first image
        $firstImage = trim($productImagesArray[0]); // Trim to remove any leading/trailing whitespaces
        ?>
        <img src="<?php echo base_url('uploads/products/' . $firstImage); ?>" style="width:40px;height:40px;border-radius:100px;border:1px solid black;" alt="Product Image">
    <?php } else { ?>
        <!-- Display a placeholder or default image if there are no images -->
        <img src="<?php echo base_url('assets/imgs/default-user.jpg'); ?>" style="width:40px;height:40px;border-radius:100px;" alt="Default Image">
    <?php } ?>
<?php else: ?>
    <!-- Display a placeholder or default image if product_images is empty -->
    <img src="<?php echo base_url('assets/imgs/default-user.jpg'); ?>" style="width:40px;height:40px;border-radius:100px;" alt="Default Image">
<?php endif; ?>
</td>

<td><?=$order->order_id;?></td>
<td><?=$order->user_firstname;?></td>
<td><?=$order->product_code;?></td>
<td><?=$order->payment_id;?></td>
<td><?=$order->product_count;?></td>


<td align="center" width="80">
<?php 
    if($order->status == 'processed')
    {
        echo 'Order Processed';
    }
    if($order->status == 'order_confirm')
    {
        echo 'Order Confirmed';
    }
    if($order->status == 'shipped')
    {
        echo 'Shipped';
    }
    if($order->status == 'out_for_delivery')
    {
        echo 'Out For Delivery';
    }
    if($order->status == 'delivered')
    {
        echo 'Delivered';
    }
    if($order->status == 'cancelled')
    {
        echo 'Cancelled';
    }
    if($order->status == 'refunded')
    {
        echo 'Refunded';
    }
    if($order->status == 'returned')
    {
        echo 'Returned';
    }
    if($order->status == 'archived')
    {
        echo 'Archived';
    }
?>
</td>
<td width="120">
    <?php if($viewtype == 'order-list'){?>
    
<a href="<?php echo base_url();?>/admin/new-orders?pm=sales&action=view-order&order_id=<?=$order->id;?>" class="btn btn-app float-left m-1 p-2 admin-icon-button"><i class="fas fa-eye"></i></a>
<a href="<?php echo base_url();?>/admin/new-orders?pm=sales&do=trash-order&id=<?=$order->id;?>" class="btn btn-app float-right m-1 p-2 admin-icon-button onClick="return confirm('Delete selected order?')"><i class="fas fa-trash text-danger"></i></a>

<?php }elseif ($viewtype == 'cancelled-orders'){ ?>

<a href="<?php echo base_url();?>/admin/cancelled-orders?pm=sales&action=view-order&order_id=<?=$order->id;?>" class="btn btn-app float-left m-1 p-2 admin-icon-button"><i class="fas fa-eye"></i></a>
<a href="<?php echo base_url();?>/admin/cancelled-orders?pm=sales&do=trash-order&id=<?=$order->id;?>" class="btn btn-app float-right m-1 p-2 admin-icon-button onClick="return confirm('Delete selected order?')"><i class="fas fa-trash text-danger"></i></a>
<?php }elseif ($viewtype == 'return-orders'){ ?>

<a href="<?php echo base_url();?>/admin/return-orders?pm=sales&action=view-order&order_id=<?=$order->id;?>" class="btn btn-app float-left m-1 p-2 admin-icon-button"><i class="fas fa-eye"></i></a>
<a href="<?php echo base_url();?>/admin/return-orders?pm=sales&do=trash-order&id=<?=$order->id;?>" class="btn btn-app float-right m-1 p-2 admin-icon-button onClick="return confirm('Delete selected order?')"><i class="fas fa-trash text-danger"></i></a>
<?php }elseif ($viewtype == 'delivered-orders'){ ?>

<a href="<?php echo base_url();?>/admin/delivered-orders?pm=sales&action=view-order&order_id=<?=$order->id;?>" class="btn btn-app float-left m-1 p-2 admin-icon-button"><i class="fas fa-eye"></i></a>
<a href="<?php echo base_url();?>/admin/delivered-orders?pm=sales&do=trash-order&id=<?=$order->id;?>" class="btn btn-app float-right m-1 p-2 admin-icon-button onClick="return confirm('Delete selected order?')"><i class="fas fa-trash text-danger"></i></a>

<?php }elseif ($viewtype == 'archive-orders'){ ?>

<a href="<?php echo base_url();?>/admin/archive-orders?pm=sales&action=view-order&order_id=<?=$order->id;?>" class="btn btn-app float-left m-1 p-2 admin-icon-button"><i class="fas fa-eye"></i></a>

<?php } ?>
</td>
</tr>

<?php
endforeach;
}else{
	
echo '<tr><td colspan="6" class="text-info text-center p-4"> <i class="fas fa-info-circle text-danger"></i> No records! </td></tr>';	
	
}?>

</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
</div>
</section>

<?php }?>



<?php

    if($viewtype == 'view-order')
    {
  
    
    ?>
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                
                              
                
                    <div class="col-md-8" style="overflow-x: scroll;max-height:550px;">
                
                        <div class="card card-success card-outline">
                            <div class="card-header p-2">
                                <ul class="nav nav-pills">
                                    <li class="nav-item">
                                        <strong>Order Details</strong>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content">
                                    <div class="active tab-pane" id="settings"> 
                                     <div class="row">
                                    <div class="col-md-5 text-left">
                  
                     <?php
                        // Sample data, replace it with your actual data
                        $orderStatus = [
                        'PROCESSED' => [
                            'status' => $orders['processed_date'] ? 'active' : '',
                            'text' => 'We have received your order successfully',
                            'date' => $orders['processed_date'],
                        ],
                        'CONFIRMED' => [
                            'status' => $orders['order_confirm_date']? 'active' : '',
                            'text' => 'Your order is confirmed',
                            'date' => $orders['order_confirm_date'],
                        ],
                        'SHIPPED' => [
                            'status' => $orders['shipped_date'] ? 'active' : '',
                            'text' => 'Order is shipped',
                            'date' => $orders['shipped_date'],
                        ],
                        'OUT_FOR_DELIVERY' => [
                            'status' => $orders['out_for_delivery_date'] ? 'active' : '',
                            'text' => 'Your order will be reaching you soon',
                            'date' => 'Expected Delivery: <span>' . $orders['out_for_delivery_date'] . '</span>',
                        ],
                        'DELIVERED' => [
                            'status' => $orders['delivered_date'] ? 'active' : '',
                            'text' => 'Your order was delivered',
                            'date' => $orders['delivered_date'],
                        ],
                        'CANCELLED' => [
                            'status' => $orders['cancelled_date'] ? 'active' : '',
                            'text' => 'Your order is cancelled successfully',
                            'date' =>  $orders['cancelled_date'],
                        ],
                        ];
                        
                        // Start the <ul> element outside the loop
                        echo '<ul class="vertical-point-progress">';
                        
                        $cancelled = $orderStatus['CANCELLED']['status'] == 'active';

                            foreach ($orderStatus as $key => $status) {
                                if ($cancelled) {
                                    // If order is canceled and the status is 'active', show it
                                    if ($status['status'] == 'active') {
                                        echo '<li class="active">
                                                  <div class="status">' . $key . '</div>
                                                  <p>' . $status['text'] . '</p>
                                                  <p>' . $status['date'] . '</p>
                                              </li>';
                                    }
                                } else {
                                    echo '<li class="' . $status['status'] . '">
                                              <div class="status">' . $key . '</div>
                                              <p>' . $status['text'] . '</p>
                                              <p>' . $status['date'] . '</p>
                                          </li>';
                                }
                            }
                        
                        // End the </ul> element outside the loop
                        echo '</ul>';
                        ?>
                </div>
                
                                    <div class="col-md-5 text-left">
                                        <div class="table-responsive">
                                        <table class="table">
                                            <tbody>
                                                <tr class="">
                                                    <td scope="row">Order ID</td>
                                                    <td><? echo $orders['order_id']?$orders['order_id']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Order Status</td>
                                                    <td><?php 
                                        if($orders['status'] == 'processed')
                                        {
                                            echo 'Order Processed';
                                        }
                                        if($orders['status'] == 'order_confirm')
                                        {
                                            echo 'Order Confirmed';
                                        }
                                        if($orders['status'] == 'shipped')
                                        {
                                            echo 'Shipped';
                                        }
                                        if($orders['status'] == 'out_for_delivery')
                                        {
                                            echo 'Out For Delivery';
                                        }
                                        if($orders['status'] == 'delivered')
                                        {
                                            echo 'Delivered';
                                        }
                                        if($orders['status'] == 'cancelled')
                                        {
                                            echo 'Cancelled';
                                        }
                                        if($orders['status'] == 'refunded')
                                        {
                                            echo 'Refunded';
                                        }
                                        if($orders['status'] == 'returned')
                                        {
                                            echo 'Returned';
                                        }
                                        if($orders['status'] == 'archived')
                                        {
                                            echo 'Archived';
                                        }
                                    ?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Contact</td>
                                                    <td><? echo $users['user_contact']?"+".$users['user_country_code']."-".$users['user_contact']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Email</td>
                                                    <td><? echo $users['user_email']?$users['user_email']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">User Name</td>
                                                    <td><? echo $users['user_firstname']?$users['user_firstname']." ".$users['user_lastname']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">User Image</td>
                                                    <td>
                                                    <?php if (!empty($users['user_profile_pic'])){ ?>
                                      
                                        <img src="<?php echo base_url('uploads/users/customer/' . $users['user_profile_pic']); ?>" style="width:40px;height:40px;border-radius:100px;border:1px solid black;" alt="Product Image">
                                        <?php } else { ?>
                                            <!-- Display a placeholder or default image if there are no images -->
                                            <img src="<?php echo base_url('assets/imgs/default-user.jpg'); ?>" style="width:40px;height:40px;border-radius:100px;" alt="Default Image">
                                        <?php } ?>
                                                    </td>
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                    </div>
                                    </div>

                        
                                       
                        
                                    </div>
                                    
                                </div>
                        
                            </div>
                        </div> 
                        
                        <div class="card card-success card-outline">
                            <div class="card-header p-2">
                                <ul class="nav nav-pills">
                                    <li class="nav-item">
                                        <strong>Shipping Details</strong>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content">
                                    <div class="active tab-pane" id="settings"> 
                                    
                                    <div class="table-responsive">
                                        <table class="table">
                                            <tbody>
                                                <tr class="">
                                                    <td scope="row">Name</td>
                                                    <td><? echo $userShippingAddres['u_name']?$userShippingAddres['u_name']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Flat/House No./ Building</td>
                                                    <td><? echo $userShippingAddres['house_no']?$userShippingAddres['house_no']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Street/Colony</td>
                                                    <td><? echo $userShippingAddres['street_name']?$userShippingAddres['street_name']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Landmark</td>
                                                    <td>
                                                    <? echo $userShippingAddres['landmark']?$userShippingAddres['landmark']:'--';?>
                                                    </td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Pincode</td>
                                                    <td>
                                                    <? echo $userShippingAddres['pincode']?$userShippingAddres['pincode']:'--';?>
                                                    </td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">City Name</td>
                                                    <td>
                                                    <? echo $userShippingAddres['city_name']?$userShippingAddres['city_name']:'--';?>
                                                    </td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">State Name</td>
                                                    <td>
                                                    <? echo $userShippingAddres['state_name']?$userShippingAddres['state_name']:'--';?>
                                                    </td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Country</td>
                                                    <td>
                                                    <? echo $userShippingAddres['country']?$userShippingAddres['country']:'--';?>
                                                    </td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Mobile</td>
                                                    <td>
                                                    <? echo $userShippingAddres['country_code']?$userShippingAddres['country_code'].$userShippingAddres['mobile_number']:'--';?>
                                                    </td>
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                    </div>

                        
                                       
                        
                                    </div>
                                </div>
                        
                            </div>
                        </div> 
                        <div class="card card-success card-outline">
                            <div class="card-header p-2">
                                <ul class="nav nav-pills">
                                    <li class="nav-item">
                                        <strong>Payment Details</strong>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content">
                                    <div class="active tab-pane" id="settings"> 
                                    
                                    <div class="table-responsive">
                                        <table class="table">
                                            <tbody>
                                                <tr class="">
                                                    <td scope="row">Payment ID</td>
                                                    <td><? echo $payments['payment_id']?$payments['payment_id']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">No.of Products</td>
                                                    <td><? echo $payments['number_of_products']?$payments['number_of_products']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Product Value</td>
                                                    <td><? echo $payments['product_value']?$payments['product_value']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Discount</td>
                                                    <td><? echo $payments['discount']?$payments['discount']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Currency</td>
                                                    <td><? echo $payments['currency']?$payments['currency']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Estimated GST</td>
                                                    <td><? echo $payments['estimated_gst']?$payments['estimated_gst']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Shipping</td>
                                                    <td><? echo $payments['shipping']?$payments['shipping']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Sub Total</td>
                                                    <td><? echo $payments['sub_total']?$payments['sub_total']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Total Amount</td>
                                                    <td><? echo $payments['amount']?$payments['amount']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Status</td>
                                                    <td><? echo $payments['status']?ucfirst($payments['status']):'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Payment Date</td>
                                                    <td><? echo $payments['payment_date']?$payments['payment_date']:'--';?></td>
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                    </div>

                        
                                       
                        
                                    </div>
                                </div>
                        
                            </div>
                        </div> 
                        
                        <div class="card card-success card-outline">
                            <div class="card-header p-2">
                                <ul class="nav nav-pills">
                                    <li class="nav-item">
                                        <strong>Product Details</strong>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content">
                                    <div class="active tab-pane" id="settings"> 
                                    
                                    <div class="table-responsive">
                                        <table class="table">
                                            <tbody>
                                                <tr class="">
                                                    <td scope="row">Product Code</td>
                                                    <td><? echo $products['product_code']?$products['product_code']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Product Name</td>
                                                    <td><a href="<?php echo base_url('products/books/' . $products['product_slug']); ?>" target="_blank"><? echo $products['product_name']?$products['product_name']:'--';?></a></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Product Images</td>
                                                    <td>
                                                    <?php if (!empty($products['product_images'])): ?>
    <?php
    // Split the product_images string into an array
    $productImagesArray = explode(',', $products['product_images']);
    
    // Check if there are any images
    if (!empty($productImagesArray)) {
        // Display the first image
        $firstImage = trim($productImagesArray[0]); 
        $secondImage = trim($productImagesArray[1]); 
        $thirdImage = trim($productImagesArray[2]); 
        $fourthImage = trim($productImagesArray[3]); 
        ?>
        <?php if($firstImage){ ?>
        <img src="<?php echo base_url('uploads/products/' . $firstImage); ?>" style="width:90px;height:100px;border:1px solid black;" alt="Product Image">
        <?php } ?>
        <?php if($secondImage){ ?>
        <img src="<?php echo base_url('uploads/products/' . $secondImage); ?>" style="width:90px;height:100px;border:1px solid black;" alt="Product Image">
        <?php } ?>
        <?php if($thirdImage){ ?>
        <img src="<?php echo base_url('uploads/products/' . $thirdImage); ?>" style="width:90px;height:100px;border:1px solid black;" alt="Product Image">
        <?php } ?>
        <?php if($fourthImage){ ?>
        <img src="<?php echo base_url('uploads/products/' . $fourthImage); ?>" style="width:90px;height:100px;border:1px solid black;" alt="Product Image">
        <?php } ?>
       
    <?php } else { ?>
        <!-- Display a placeholder or default image if there are no images -->
        <img src="<?php echo base_url('assets/imgs/default-user.jpg'); ?>" style="width:80px;height:100px;" alt="Default Image">
    <?php } ?>
<?php else: ?>
    <!-- Display a placeholder or default image if product_images is empty -->
    <img src="<?php echo base_url('assets/imgs/default-user.jpg'); ?>" style="width:40px;height:40px;border-radius:100px;" alt="Default Image">
<?php endif; ?>
                                                    </td>
                                                </tr>
                                                
                                                
                                            </tbody>
                                        </table>
                                    </div>

                        
                                       
                        
                                    </div>
                                </div>
                        
                            </div>
                        </div> 
                    </div>
                    <div class="col-md-4">
                
                       <div class="card card-success card-outline">
                            <div class="card-header p-2">
                                <ul class="nav nav-pills">
                                    <li class="nav-item">
                                        <strong>Manage Order</strong>
                                    </li>
                                    <li class="nav-item ml-auto">
                                        <strong style="color:green;">
                                            <?php 
                                        if($orders['status'] == 'processed')
                                        {
                                            echo 'Order Processed';
                                        }
                                        if($orders['status'] == 'order_confirm')
                                        {
                                            echo 'Order Confirmed';
                                        }
                                        if($orders['status'] == 'shipped')
                                        {
                                            echo 'Shipped';
                                        }
                                        if($orders['status'] == 'out_for_delivery')
                                        {
                                            echo 'Out For Delivery';
                                        }
                                        if($orders['status'] == 'delivered')
                                        {
                                            echo 'Delivered';
                                        }
                                        if($orders['status'] == 'cancelled')
                                        {
                                            echo 'Cancelled';
                                        }
                                        if($orders['status'] == 'refunded')
                                        {
                                            echo 'Refunded';
                                        }
                                        if($orders['status'] == 'returned')
                                        {
                                            echo 'Returned';
                                        }
                                        if($orders['status'] == 'archived')
                                        {
                                            echo 'Archived';
                                        }
                                    ?>
                                        </strong>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content">
                                    <div class="active tab-pane" id="settings"> 
                                    
                                    <div class="table-responsive">
                                       <form action="<?php echo base_url();?>/admin/order-status" id="statusForm" method="post">
                                        <table class="table">
                                            <tbody>
                                                <tr class="">
                                                    <td scope="row">Change Order Status</td>
                                                    <td>
                                                    <select name="status" class="form-control">
                                                        <option>Select status</option>
                            <?php if($orders['status'] == 'processed'){?> 
        <option value="order_confirm" <?php echo ($orders['status'] == 'order_confirm') ? 'selected' : ''; ?>>Order Confirmed</option>
        <option value="cancelled" <?php echo ($orders['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
    <?php }?>
    <?php if($orders['status'] == 'order_confirm'){?> 
        <option value="shipped" <?php echo ($orders['status'] == 'shipped') ? 'selected' : ''; ?>>Shipped</option>
        <option value="cancelled" <?php echo ($orders['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
    <?php }?>
    <?php if($orders['status'] == 'shipped'){?> 
        <option value="out_for_delivery" <?php echo ($orders['status'] == 'out_for_delivery') ? 'selected' : ''; ?>>Out For Delivery</option>
        <option value="cancelled" <?php echo ($orders['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
    <?php }?>
    <?php if($orders['status'] == 'out_for_delivery'){?> 
        <option value="delivered" <?php echo ($orders['status'] == 'delivered') ? 'selected' : ''; ?>>Delivered</option>
        <option value="cancelled" <?php echo ($orders['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
    <?php }?>
    <?php if($orders['status'] == 'delivered'){?> 
        <option value="refunded" <?php echo ($orders['status'] == 'refunded') ? 'selected' : ''; ?>>Refunded</option>
        <option value="returned" <?php echo ($orders['status'] == 'returned') ? 'selected' : ''; ?>>Returned</option>
        <option value="archived" <?php echo ($orders['status'] == 'archived') ? 'selected' : ''; ?>>Archived</option>
        <option value="cancelled" <?php echo ($orders['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
    <?php }?>
                                                    </select>
                                                    </td>
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                        <input type="hidden" name="order_id" value="<?= $orders['id']; ?>">
                                        <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
                                        <button type="submit" class="btn btn-app float-left m-1 p-2 admin-icon-button bg-success" onclick="confirmSubmission()">Submit Changes</button>
                                       </form>
                                    </div>

                        
                                       
                        
                                    </div>
                                </div>
                        
                            </div>
                        </div> 
                        
                       <div class="card card-success card-outline">
                            <div class="card-header p-2">
                                <ul class="nav nav-pills">
                                    <li class="nav-item">
                                        <strong>Manage Expected Delivery</strong>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content">
                                    <div class="active tab-pane" id="settings"> 
                                    
                                    <div class="table-responsive">
                                       <form action="<?php echo base_url();?>/admin/order-delivery" id="deliveryForm" method="post">
                                        <table class="table">
                                            <tbody>
                                                <tr class="">
                                                    <td scope="row">Change Delivery Date</td>
                                                    <td>
                                                      <input type="date" class="form-control" name="exp_delivery_date" value="<?= date('Y-m-d', strtotime($orders['exp_delivery_date'])); ?>" min="<?= date('Y-m-d'); ?>">
                                                    </td>
                                                </tr>
                                                
                                            </tbody>
                                        </table>
                                        <input type="hidden" name="order_id" value="<?= $orders['id']; ?>">
                                        <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
                                        <button type="submit" class="btn btn-app float-left m-1 p-2 admin-icon-button bg-success" onclick="confirmSubmission1()">Submit Changes</button>
                                       </form>
                                    </div>

                        
                                       
                        
                                    </div>
                                </div>
                        
                            </div>
                        </div> 
               
                    </div>
                   
                    
                
                </div>
            </div>
        </section>
        <script>
            function confirmSubmission() {
                  var confirmed = confirm('Are you sure you want to change the order status?');
                if (confirmed) {
                    document.getElementById('statusForm').submit();
                } else {
                    // Prevent the default form submission
                    event.preventDefault();
            
                    // Optionally, you can add any additional actions or leave it empty
                    console.log('Submission canceled.');
                }
            }
            
            function confirmSubmission1() {
                  var confirmed = confirm('Are you sure you want to change the delivery date?');
                if (confirmed) {
                    document.getElementById('deliveryForm').submit();
                } else {
                    // Prevent the default form submission
                    event.preventDefault();
            
                    // Optionally, you can add any additional actions or leave it empty
                    console.log('Submission canceled.');
                }
            }
        </script>
   <?php }

?>