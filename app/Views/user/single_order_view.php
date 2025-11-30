<?php
$session = session();
// breadcrums / page contents
echo '
<div class="container my-2 pb-4">
<div class="row">
<div class="col-md-12">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 px-0 bg-transparent">
<li class="breadcrumb-item"><a href="' . base_url() . '">Home</a></li>
<li class="breadcrumb-item active" aria-current="page">' . $pages['page_title'] . '</li>
</ol>
</nav>
</div>
<div class="col-md-12">
<div class="card rounded-0">';

include('navs.php');
?>

<style>
    .circleimg {
        width: 150px;
        height: 150px;
        object-fit: cover;
        overflow: hidden;
        border-radius: 50%;
        background-color: #000;
        border: 2px solid;
        object-fit: cover;
    }

    .userprofilepic {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .btn-pen {
        position: absolute;
        top: -5px;
        right: 32px;
        background: #ccc;
        padding: 2px 5px;
    }

    .profile-user-img {
        width: 125px;
        box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.12);
    }

    .avatar-upload {
        position: relative;
        max-width: 205px;
        margin: auto;
        margin-bottom: 20px;
    }

    .avatar-upload .avatar-edit {
        position: absolute;
        right: 40px;
        z-index: 1;
        top: 90px;
    }

    .avatar-upload .avatar-edit input {
        display: none;
    }

    .avatar-upload .avatar-edit input+label {
        display: inline-block;
        width: 34px;
        height: 34px;
        margin-bottom: 0;
        border-radius: 100%;
        background: #FFFFFF;
        border: 1px solid #d2d6de;
        box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.12);
        cursor: pointer;
        font-weight: normal;
        transition: all 0.2s ease-in-out;
    }

    .avatar-upload .avatar-edit input+label:hover {
        background: #f1f1f1;
        border-color: #d6d6d6;
    }

    .fa-camera:before {
        content: "\f030";
        padding: 0;
        position: absolute;
        top: 10px;
        left: 10px;
        color: cornflowerblue;
    }
    .order_header p{
        font-size:12px;
        margin-bottom:0px;
    }
    .order_header a{
        font-size:12px;
        margin-bottom:0px;
    }
    .head_para{
        font-weight:bold;
        color:black;
    }
    .track_btn{
        background-color:#FFD91C;
        padding:5px 15px;
        width:200px;
        border-radius:3px;
        border:1px solid #ffd91c;
        text-decoration:none;
        color:black;
    }
     a.disabled {
            color: gray;
            text-decoration: none;
            pointer-events: none;
            cursor: not-allowed;
        }
</style>

<div class="col-md-9 pt-5">
<!--order history-->
<div class="row">
    <div class="col-md-12">
         <?php if (session()->has('success')) : ?>
            <div class="alert alert-success mb-2">
                <?= session('success') ?>
            </div>
        <?php endif; ?>
        <div class="row">
            <div class="col-lg-12">
                <h4>Order Details</h4>
                <p style="margin-bottom:0px;">Ordered on <?php 
                    $specificDate = strtotime($order->order_confirm_date);
                   echo date("d M Y", $specificDate); 
                    ?> &nbsp;&nbsp;|&nbsp;&nbsp; Order #<?= $order->order_id; ?> <span class="float-right"><a href="<?= base_url().'/useraccount/download-order-invoice/'.$order->order_id; ?>">Invoice</a><span></p>
                </div>
            </div>
        <div class="card mb-2">
            <div class="card-body mb-2">
        <div class="row order_header">
                <div class="col-md-3">
                    <p class="head_para">Shipping Address</p>
                   <p style="font-size:13px;font-weight:600;"><?= $order->user_firstname.' '.$order->user_lastname;?></p>
                    
                    <p style="font-size:12px;font-weight:400;">
                        <?= $order->street_name.', '.$order->landmark.', '.$order->city_name.'-'.$order->pincode.', '.$order->country;?>
                    </p>
                </div>
                <div class="col-md-3">
                     <p class="head_para">Payment Method</p>
                    <p>Razorpay</p>
                </div>
                <div class="col-md-3">
                     <p class="head_para">Order Summery</p>
                    <p class="text-dark">Shipping:</p>
                    <p class="text-dark">Product Value:</p>
                    <p class="text-dark">Total Items:</p>
                    <p class="text-dark">Estimated GST:</p>
                    <p class="text-dark">Discount:</p>
                    <p class="text-dark">Sub Total:</p>
                    <p class="text-dark"style="font-weight:bold;">Grand Total</p>
                </div>
                <div class="col-md-3">
                    <p style="color:white;">.</p>
                    <p class="text-dark">₹<?= $order->shipping; ?></p>
                    <p class="text-dark">₹<?= $order->product_value; ?></p>
                    <p class="text-dark"><?= $order->number_of_products; ?></p>
                    <p class="text-dark">₹<?= $order->estimated_gst; ?></p>
                    <p class="text-dark">-₹<?= $order->discount; ?></p>
                    <p class="text-dark">₹<?= $order->sub_total; ?></p>
                    <p class="text-dark"style="font-weight:bold;">₹<?= $order->amount; ?></p>
                </div>
        </div>
    </div>
            </div>
        <div class="card mb-2">
    
    <div class="card-body">
        <div class="row">
                <div class="col-md-3">
                    <p style="font-weight:bold;font-size:14px;margin-bottom:0px;">
                   <?php
                        // Delivery date string
                        $deliveryDateString = $order->processed_date;
                        
                        // Create a DateTime object for the order confirmation date
                        $orderDate = new DateTime($deliveryDateString);
                        
                        // Add the specified number of days to the order confirmation date
                        $orderDate->modify("+" . 6 . " days");
                        
                        // Get the current date
                        $currentDate = new DateTime();
                        
                        // Calculate the difference in days between the updated order date and the current date
                        $interval = $currentDate->diff($orderDate);
                        $daysDifference = $interval->format("%a");
                        
                        // Output the result
                        if ($daysDifference == 0) {
                            echo "Arriving today.";
                        } elseif ($daysDifference == 1) {
                            echo "Arriving tomorrow";
                        } else {
                            echo "Arriving in $daysDifference days";
                        }
                        ?>
                    </p>
                    <p style="font-weight:bold;font-size:12px;color:green;margin-bottom:0px;">
                        <?php 
                            if($order->status == 'processed')
                            {
                                echo 'Processed';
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
                                echo 'Out for delivery';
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
                    </p>
                    <?php if (!empty($order->product_images)): ?>
                        <?php
                        // Split the product_images string into an array
                        $productImagesArray = explode(',', $order->product_images);
                        
                        // Check if there are any images
                        if (!empty($productImagesArray)) {
                            // Display the first image
                            $firstImage = trim($productImagesArray[0]); // Trim to remove any leading/trailing whitespaces
                            ?>
                            <img src="<?php echo base_url('uploads/products/' . $firstImage); ?>" style="width:100px;height:100px;" alt="Product Image">
                        <?php } else { ?>
                            <!-- Display a placeholder or default image if there are no images -->
                            <img src="<?php echo base_url('assets/imgs/default-user.jpg'); ?>" style="width:100px;height:100px;" alt="Default Image">
                        <?php } ?>
                    <?php else: ?>
                        <!-- Display a placeholder or default image if product_images is empty -->
                        <img src="<?php echo base_url('assets/imgs/default-user.jpg'); ?>" style="width:100px;height:100px;" alt="Default Image">
                    <?php endif; ?>
                </div>
                <div class="col-md-5">
                        <?php 
                    $catId = explode(',',$order->product_categories)[0];
                    $db = \Config\Database::connect();
                $categoryModel = new \App\Models\CategoryModel();	
		       $parent_category = $categoryModel->where('catid', $catId)->first();
                    ?>
                     <a target="_blank" href="<?=base_url('products/'.$parent_category['cat_slug']."/"  . $order->product_slug); ?>">
                    <p style="font-weight:400;font-size:14px;"><?php
                    if (strlen($order->product_name) > 200) {
                            $trimmedParagraph = substr($order->product_name, 0, 200) . "...";
                        } else {
                            $trimmedParagraph = $order->product_name;
                        }
                        echo $trimmedParagraph;
                    ?></p> </a>
                </div>
                
                <div class="col-md-4 text-center">
                    <div class="mb-2"><a href="<?= base_url().'/useraccount/order-history/'.$order->order_id; ?>" class="btn track_btn">Track Package</a></div>
                    <div class="mb-2">
                        <?php
                        // Delivery date string
                        $deliveryDateString = $order->order_confirm_date;
                        
                        // Create a DateTime object for the order confirmation date
                        $orderDate = new DateTime($deliveryDateString);
                        
                        // Add the specified number of days to the order confirmation date
                        $orderDate->modify("+" . 6 . " days");
                        
                        // Get the current date
                        $currentDate = new DateTime();
                        
                        // Calculate the difference in days between the updated order date and the current date
                        $interval = $currentDate->diff($orderDate);
                        $daysDifference = $interval->format("%a");
                        
                        // Output the result
                        if ($daysDifference > 4) {
                            echo '<a href="#" class="btn track_btn" >Cancel this delivery</a>';
                        } else {
                            echo '<a href="#" class="btn track_btn disabled">Cancel this delivery</a>';
                        }
                        ?>
                        
                        
                        </div>
                    <div class="mb-2">
                        <?php
                         if($order->status == 'delivered')
                            {
                                echo '<a href="#" class="btn track_btn">Leave seller feedback</a>';
                            }else{
                                echo '<a href="#" class="btn track_btn disabled">Leave seller feedback</a>';
                            }
                        
                        ?>
                        </div>
                </div>
            </div>
    </div>
  </div>
    </div>
</div>
<!--order history-->
</div>
</div>
<!-- profile tab end -->


</div>
</div>

</div>
</div>
<!-- /.container -->

</div>
</div>
</div>
</div>
