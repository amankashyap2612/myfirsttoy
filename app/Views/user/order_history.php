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
    .tooltip-container{
        cursor:pointer;
    }
    .delivery_tooltip {
      display: none;
       position: absolute;
          top: 100%;
          left: 50%;
          transform: translateX(-50%);
          padding: 10px;
          background-color: #333;
          color: #fff;
          border-radius: 5px;
          white-space: nowrap;
          z-index:999;
          font-size:14px;
    }
    .tooltip-container:hover .delivery_tooltip {
      display: block;
    }
    .rate {
    float: left;
    height: 46px;
    padding: 0 10px;
}
.rate:not(:checked) > input {
    position:absolute;
    top:-9999px;
}
.rate:not(:checked) > label {
    float:right;
    width:1em;
    overflow:hidden;
    white-space:nowrap;
    cursor:pointer;
    font-size:30px;
    color:#ccc;
}
.rate:not(:checked) > label:before {
    content: '★ ';
}
.rate > input:checked ~ label {
    color: #ffc700;    
}
.rate:not(:checked) > label:hover,
.rate:not(:checked) > label:hover ~ label {
    color: #deb217;  
}
.rate > input:checked + label:hover,
.rate > input:checked + label:hover ~ label,
.rate > input:checked ~ label:hover,
.rate > input:checked ~ label:hover ~ label,
.rate > label:hover ~ input:checked ~ label {
    color: #c59b08;
}

</style>

<div class="col-md-9 pt-5">
<!--order history-->
<div class="row">
    <div class="col-md-12 my-3">
        <?php if (session()->has('success')) : ?>
    <div class="alert alert-success mb-2">
        <?= session('success') ?>
    </div>
<?php endif; ?>
<?php $session = session(); ?>
<?php if ($session->has('success_message')): ?>
    <div class="alert alert-success">
        <?= $session->getFlashdata('success_message') ?>
    </div>
<?php endif ?>
     <?php 
        foreach($order_data as $order){ ?>
        <div class="card mb-3">
    <div class="card-header">
        <div class="row order_header">
                <div class="col-md-3">
                    <p class="head_para">ORDER PLACED</p>
                    <p><?php 
                    $specificDate = strtotime($order->processed_date);
                   echo date("d M Y", $specificDate); 
                    ?></p>
                </div>
                <div class="col-md-2">
                     <p class="head_para">TOTAL</p>
                    <p>₹<?= $order->amount; ?></p>
                </div>
                <div class="col-md-3">
                     <p class="head_para">SHIP TO</p>
                    <div class="tooltip-container">
                        <p><?= strtoupper($order->user_firstname.' '.$order->user_lastname);?></p>
                        <div class="delivery_tooltip">
                            <p style="font-size:13px;font-weight:600; color:white;"><?= $order->user_firstname.' '.$order->user_lastname;?></p>
                    
                            <p style="font-size:12px;font-weight:400;color:white;">
                                <?= $order->street_name.', '.$order->landmark.', '.$order->city_name.'-'.$order->pincode.', '.$order->country;?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <p class="head_para">ORDER #<?= $order->order_id; ?></p>
                    <a href="<?= base_url().'/useraccount/order-view/'.$order->order_id; ?>">View order details</a>&nbsp;&nbsp;|&nbsp;&nbsp;
                    <a href="<?= base_url().'/useraccount/order-invoice/'.$order->order_id; ?>">Invoice</a>
                </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
                <div class="col-md-3">
                    <p style="font-weight:bold;font-size:14px;margin-bottom:0px;">
                   <?php
                        // Delivery date string
                        $deliveryDateString = $order->processed_date;
                        
                        // Create a DateTime object for the order confirmation date
                        $orderDate = new DateTime($order->exp_delivery_date);
                        
                        // Add the specified number of days to the order confirmation date
                        // $orderDate->modify("+" . 6 . " days");
                        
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
                   <a target="_blank" href="<?=base_url('products/'.$parent_category['cat_slug']."/" . $order->product_slug); ?>"> <p style="font-weight:400;font-size:14px;"><?php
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
                        if ($daysDifference > 2) {
                           if($order->status != 'cancelled')
                           {
                                echo '<button data-toggle="modal" data-target="#cancelModal'.$order->order_id.'" class="btn track_btn my-2" >Cancel this delivery</button>';
                           }
                           
                        } else {
                            echo '<button href="#" class="btn track_btn  my-2 disabled">Cancel this delivery</button>';
                        }
                        ?>
                        <!-- Modal -->
                        <div class="modal fade" id="cancelModal<?= $order->order_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                          <div class="modal-dialog" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Cancel This Delivery</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <form method="post" action="<?=base_url();?>/cancel-order" enctype="multipart/form-data">
                              <div class="modal-body text-left">
                                    <div class="form-group">
                                    <label for="order_id">Order ID</label>
                                    <input type="text" id="order_id" class="form-control" value="<?= $order->order_id; ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                    <label for="reason">Reason</label>
                                    <textarea id="reason" class="form-control" name="reason"> </textarea>
                                    <div class="form-group">
                                        <label for="image">File</label>
                                        <input type="file" id="image" name="image" class="form-control">
                                    </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
                    <input type="hidden" name="user_id" value="<?php echo $session->get('user_id'); ?>">
                    <input type="hidden" name="order_id" value="<?php echo $order->id; ?>">
                                <button type="submit" class="btn btn-primary">Cancel this order</button>
                              </div>
                            </div>
                            
                              </form>
                          </div>
                        </div>
                        
                        </div>
                    <div class="mb-2">
                        <?php
                         if($order->status == 'delivered')
                            {
                                echo '<a href="#" class="btn track_btn" data-toggle="modal" data-target="#feedback">Leave product feedback</a>';
                            }else{
                                echo '<a href="#" class="btn track_btn disabled">Leave product feedback</a>';
                            }
                        
                        ?>
                        </div>
                        <!-- Modal -->
                            <div class="modal fade" id="feedback" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Leave Product Feedback</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <form method="post" action="<?=base_url();?>/user/product-feedback" enctype="multipart/form-data">
                                    <div class="modal-body text-left">
                                        <input type="hidden" name="user_id" value="<?= $order->user_id; ?>">
                                        <input type="hidden" name="product_id" value="<?= $order->product_id; ?>">
                                    
                                      <div class="row">
                                         <div class="col-lg-12">
                                              <div class="rate">
                                        <input type="radio" id="star5" name="rate" value="5" />
                                        <label for="star5" title="text">5 stars</label>
                                        <input type="radio" id="star4" name="rate" value="4" />
                                        <label for="star4" title="text">4 stars</label>
                                        <input type="radio" id="star3" name="rate" value="3" />
                                        <label for="star3" title="text">3 stars</label>
                                        <input type="radio" id="star2" name="rate" value="2" />
                                        <label for="star2" title="text">2 stars</label>
                                        <input type="radio" id="star1" name="rate" value="1" />
                                        <label for="star1" title="text">1 star</label>
                                      </div>
                                             </div>
                                         </div>
                                     <div class="row">
                                         <div class="col-lg-12">
                                              <div class="form-group">
                                                <label for="description">Description</label>
                                                 <textarea id="description" class="form-control" name="description"> </textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label for="files">File</label>
                                                    <input type="file" id="files" name="files[]" multiple class="form-control">
                                                </div>
                                             </div>
                                         </div>
                                   
                                  </div>
                                   <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Send</button>
                                  </div>
                                </form>
                                </div>
                              </div>
                            </div>
                </div>
            </div>
    </div>
    
  </div>
    </div>
        <?php } ?>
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


