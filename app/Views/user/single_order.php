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
<div class="col-md-12">';

// include('navs.php');
?>
 <?php
                    $successMessage = session()->getFlashdata('success');
                    $errorMessage = session()->getFlashdata('error');
                    if ($successMessage) {
                        echo '<div class="alert alert-success">'.$successMessage.'</div>';
                    }
                    if($errorMessage){
                         echo '<div class="alert alert-danger">'.$errorMessage.'</div>';
                    }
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
    
    
    /*timeline*/
      .vertical-point-progress {
        max-width: 400px;
        margin: 0 auto;
        list-style-type: none;
        margin: 0;
        font-family: Poppins;
    }
    .vertical-point-progress li.active {
      color: rgb(16, 16, 16);
    }
    .vertical-point-progress li .status {
     font-weight: bold;
    }
    .vertical-point-progress li p {
     margin: 5px 0px;
     font-size:12px;
    }
    .vertical-point-progress li {
        padding: 0 0 20px 50px;
        position: relative;
        color: rgb(202, 202, 202);
        margin: 0;
    }
    .vertical-point-progress li:after {
        position: absolute;
        top: 0;
        left: 0;
        content: "";
        /* counter-increment: none; */
        border: 1px solid rgb(202, 202, 202);
        border-radius: 50%;
        display: inline-block;
        height: 14px;
        width: 14px;
        text-align: center;
        line-height: 24px;
        background: rgb(202, 202, 202);
    }

    .vertical-point-progress li:before {
        position: absolute;
        left: 5.4px;
        top: 0;
        content: "";
        height: 100%;
        width: 0;
        border: 2px solid #EEF2F6;
    }
    .vertical-point-progress li.active:after {
        position: absolute;
        top: 0;
        left: 0;
        content: "";
        /* counter-increment: none; */
        border: 1px solid #ADB9C7;
        border-radius: 50%;
        display: inline-block;
        height: 14px;
        width: 14px;
        text-align: center;
        line-height: 24px;
        background: #00ca07;
    }

    .vertical-point-progress li.active:before {
        position: absolute;
        left: 5.4px;
        top: 0;
        content: "";
        height: 100%;
        width: 0;
        border: 2px solid #00ca07;
    }
</style>

<div class="col-md-12">
<!--order history-->
<div class="row">
    <div class="col-md-12">
        <div class="col-md-12 my-3">
        <?php if (session()->has('success')) : ?>
            <div class="alert alert-success mb-2">
                <?= session('success') ?>
            </div>
        <?php endif; ?>
        <div class="card mb-2">
    <div class="card-body" style="box-shadow: 0px 10px 15px -3px rgba(0,0,0,0.1);">
        <div class="row">
                <div class="col-md-4">
                    <p style="font-size:14px;font-weight:600;margin-bottom:10px;">Delivery Address</p>
                    <p style="font-size:13px;font-weight:600;"><?= $order->user_firstname.' '.$order->user_lastname;?></p>
                    
                    <p style="font-size:12px;font-weight:400;">
                        <?= $order->street_name.', '.$order->landmark.', '.$order->city_name.'-'.$order->pincode.', '.$order->country;?>
                    </p>
                    <p style="font-size:13px;font-weight:600;">Phone number <span style="font-size:13px;font-weight:400;"><?= $order->country_code.' '.$order->mobile_number; ?></span></p>
                </div>
                <div class="col-md-4 text-center border-left">
                   <p style="font-size:14px;font-weight:600;margin-bottom:10px;">Your Reward</p>
                    <p style="font-size:12px;font-weight:400;margin-bottom:0px;">22 supercoins cashback</p>
                    <p style="font-size:10px;font-weight:400;">Use it to save next order</p>
                </div>
                <div class="col-md-4 text-center border-left">
                   <p style="font-size:14px;font-weight:600;margin-bottom:10px;">More Actions</p>
                    <p style="font-size:12px;font-weight:400;margin-bottom:0px;">Download Invoice</p>
                   <a href="<?= base_url().'/useraccount/download-order-invoice/'.$order->order_id; ?>" class="btn" style="border:1px solid #007bff; border-radius:30px;padding:2px 6px;font-size:12px;cursor:pointer;">Download</a>
                </div>
                
            </div>
    </div>
  </div>
</div>
    <div class="col-md-12">
        <div class="card mb-2">
    <div class="card-body" style="box-shadow: 0px 10px 15px -3px rgba(0,0,0,0.1);">
        <div class="row">
                <div class="col-md-5 px-0">
                    <?php if (!empty($order->product_images)): ?>
                        <?php
                        // Split the product_images string into an array
                        $productImagesArray = explode(',', $order->product_images);
                        
                        // Check if there are any images
                        if (!empty($productImagesArray)) {
                            // Display the first image
                            $firstImage = trim($productImagesArray[0]); // Trim to remove any leading/trailing whitespaces
                            ?>
                            <img src="<?php echo base_url('uploads/products/' . $firstImage); ?>" style="width:250px;height:250px;" alt="Product Image">
                        <?php } else { ?>
                            <!-- Display a placeholder or default image if there are no images -->
                            <img src="<?php echo base_url('assets/imgs/default-user.jpg'); ?>" style="width:100px;height:100px;" alt="Default Image">
                        <?php } ?>
                    <?php else: ?>
                        <!-- Display a placeholder or default image if product_images is empty -->
                        <img src="<?php echo base_url('assets/imgs/default-user.jpg'); ?>" style="width:100px;height:100px;" alt="Default Image">
                    <?php endif; ?>
                        <?php 
                    $catId = explode(',',$order->product_categories)[0];
                    $db = \Config\Database::connect();
                $categoryModel = new \App\Models\CategoryModel();	
		       $parent_category = $categoryModel->where('catid', $catId)->first();
                    ?>
                     <a target="_blank" href="<?=base_url('products/' .$parent_category['cat_slug']."/" . $order->product_slug); ?>">
                     <p style="font-weight:400;font-size:12px;">
                         <?= $order->product_name; ?> 
                    </p> </a>
                    <p>Seller : <?= $order->manufacturer; ?></p>
                </div>
                <div class="col-md-7 text-center">
                    
                    <div id="app" class="container">
              <div class="row">
               <div class="col-md-12 text-left">
                  
                     <?php
                        // Sample data, replace it with your actual data
                        $orderStatus = [
                        'PROCESSED' => [
                            'status' => $order->processed_date ? 'active' : '',
                            'text' => 'We have received your order successfully',
                            'date' => $order->processed_date,
                        ],
                        'CONFIRMED' => [
                            'status' => $order->order_confirm_date ? 'active' : '',
                            'text' => 'Your order is confirmed',
                            'date' => $order->order_confirm_date,
                        ],
                        'SHIPPED' => [
                            'status' => $order->shipped_date ? 'active' : '',
                            'text' => 'Order is shipped',
                            'date' => $order->shipped_date,
                        ],
                        'OUT_FOR_DELIVERY' => [
                            'status' => $order->out_for_delivery_date ? 'active' : '',
                            'text' => 'Your order will be reaching you soon',
                            'date' => 'Expected Delivery: <span>' . $order->exp_delivery_date . '</span>',
                        ],
                        'DELIVERED' => [
                            'status' => $order->delivered_date ? 'active' : '',
                            'text' => 'Your order was delivered',
                            'date' => $order->delivered_date,
                        ],
                        'CANCELLED' => [
                            'status' => $order->cancelled_date ? 'active' : '',
                            'text' => 'Your order is cancelled successfully',
                            'date' => $order->cancelled_date,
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
                                    // If order is not canceled, show all statuses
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
