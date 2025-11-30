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
        .table th, .table td {
            font-size:12px;
        }
</style>

<div class="col-md-9 pt-5">
<!--order history-->
<div class="row">
    <div class="col-md-12">
        <?php
        $productImagesArray = explode(',', $order->product_images);
        $firstImage = trim($productImagesArray[0]); 
        ?>
          <table width="100%" cellspacing="0" cellpadding="0" border="0">
        <tbody>
            <tr>
                <td valign="top" align="center">
                    <table width="750" cellspacing="0" cellpadding="0" border="0" align="center">
                        <tbody>
                            <tr>
                                <td height="20"></td>
                            </tr>
                            <tr>
                                <td valign="top" bgcolor="#FFFFFF" align="center" style="border-radius:8px">
                                    <table width="750" cellspacing="0" cellpadding="0" border="0">
                                        <tbody>
                                            <tr>
                                                <td valign="middle" height="100" align="center">
                                                    <table width="720" cellspacing="0" cellpadding="0" border="0">
                                                        <tbody>
                                                            <tr>
                                                                <td width="249" valign="middle" align="left">
                                                                    <table width="149" cellspacing="0" cellpadding="0"
                                                                        border="0" align="left">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td width="140" valign="middle"
                                                                                    height="52" align="center"><a
                                                                                        href="http://www.myfirstoys.com"
                                                                                        target="_blank"
                                                                                        data-saferedirecturl="https://www.google.com/url?q=http://www.myfirstoys.com"><img
                                                                                            src="https://www.myfirstoys.com/assets/imgs/mft_logo_new.png"
                                                                                            alt="MyFirstoys.com"
                                                                                            width="129" height="49"
                                                                                            style="display:block"
                                                                                            title="MyFirstoys.com"
                                                                                            border="0" class="CToWUd"
                                                                                            data-bit="iit"></a></td>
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
                                                    <table width="680" cellspacing="0" cellpadding="0" border="0">
                                                        <tbody>
                                                            <tr>
                                                                <td valign="top" align="left"
                                                                    style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;line-height:1.5em">
                                                                    Hi! <?= $order->user_firstname; ?>,<br>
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
                                                                                    <font face="Calibri, sans-serif">
                                                                                        <font size="2"><span lang="en"
                                                                                                style="font-style:normal;font-weight:normal;font-family:arial,helvetica,sans-serif;font-size:13px">We had
                                                                                                like to let you know
                                                                                                that the following
                                                                                                item(s) in your order
                                                                                                will be shipped soon.
                                                                                                Once these item(s) will
                                                                                                be shipped, we will send
                                                                                                you an email notifying
                                                                                                the shipment and
                                                                                                tracking details along
                                                                                                with the expected
                                                                                                delivery date
                                                                                            </span></font>
                                                                                    </font>
                                                                                </span></font>
                                                                        </strong></p>
                                                                    <p lang="en-IN"></p> Order Placed on:<?php 
                    $specificDate = strtotime($order->processed_date);
                   echo date("d M Y", $specificDate); 
                    ?>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td height="15"></td>
                                                            </tr>
                                                            <tr>
                                                                <td height="15">
                                                                    <table width="680" cellspacing="0" cellpadding="0"
                                                                        border="0">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td valign="top" bgcolor="#dddddb"
                                                                                    align="center">
                                                                                    <table width="680" cellspacing="1"
                                                                                        cellpadding="1" border="0">
                                                                                        <tbody>
                                                                                            <tr>
                                                                                                <td width="256"
                                                                                                    valign="middle"
                                                                                                    height="45"
                                                                                                    bgcolor="#eaeae7"
                                                                                                    align="center"
                                                                                                    style="font-family:arial,helvetica,sans- serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                    Product Details
                                                                                                </td>

                                                                                                <td width="91"
                                                                                                    valign="middle"
                                                                                                    bgcolor="#eaeae7"
                                                                                                    align="center"
                                                                                                    style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                    MRP</td>
                                                                                                <td width="69"
                                                                                                    valign="middle"
                                                                                                    bgcolor="#eaeae7"
                                                                                                    align="center"
                                                                                                    style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                    Discount</td>
                                                                                                <td width="42"
                                                                                                    valign="middle"
                                                                                                    bgcolor="#eaeae7"
                                                                                                    align="center"
                                                                                                    style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                    Qty.</td>
                                                                                                <td width="104"
                                                                                                    valign="middle"
                                                                                                    bgcolor="#eaeae7"
                                                                                                    align="center"
                                                                                                    style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                    Sub Total</td>
                                                                                                <td width="99"
                                                                                                    valign="middle"
                                                                                                    bgcolor="#eaeae7"
                                                                                                    align="center"
                                                                                                    style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                    Tentative<br>
                                                                                                    Delivery Date</td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td valign="middle"
                                                                                                    height="120"
                                                                                                    bgcolor="#FFFFFF"
                                                                                                    align="center">
                                                                                                    <table
                                                                                                        cellspacing="0"
                                                                                                        cellpadding="0"
                                                                                                        width="230"
                                                                                                        border="0">
                                                                                                        <tbody>
                                                                                                            <tr>
                                                                                                                <td width="55"
                                                                                                                    valign="middle"
                                                                                                                    align="left"
                                                                                                                    rowspan="2">
                                                                                                                    <img width="52"
                                                                                                                        src="<?php echo base_url('uploads/products/' . $firstImage); ?>"
                                                                                                                        class="CToWUd"
                                                                                                                        data-bit="iit">
                                                                                                                </td>
                                                                                                                <td width="235"
                                                                                                                    valign="middle"
                                                                                                                    bgcolor="#FFFFFF"
                                                                                                                    align="left"
                                                                                                                    style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding-left:10px">
                                                                  <?php 
                    $catId = explode(',',$order->product_categories)[1];
                    $db = \Config\Database::connect();
                $categoryModel = new \App\Models\CategoryModel();	
		       $parent_category = $categoryModel->where('catid', $catId)->first();
                    ?>                                                      <a href="<?= base_url('products/'.$parent_category['cat_slug']."/"  . $order->cus_product_slug); ?>"
                                                                                                                        target="_blank"
                                                                                                                        data-saferedirecturl="https://www.google.com/url?q=https://www.Firstcry.com/RISING-STEP/Rising-Step-Battery-Operated-Bullet-Train-Toy-Set-Game-with-Tracks-and-Signals-Multicolor-(minqty-1)/9933252/Product-Detail?ref2%3DorderMail&amp;source=gmail&amp;ust=1706627751633000&amp;usg=AOvVaw0IMn402Uaw-pEH23Y8A-U9">
                                                                                                                        <?= $order->product_name; ?>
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
                                                                                                    Rs.<?= $order->product_value; ?></td>
                                                                                                <td valign="middle"
                                                                                                    bgcolor="#FFFFFF"
                                                                                                    align="center"
                                                                                                    style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                    Rs.<?= $order->discount; ?></td>
                                                                                                <td valign="middle"
                                                                                                    bgcolor="#FFFFFF"
                                                                                                    align="center"
                                                                                                    style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                    <?= $order->product_count; ?></td>
                                                                                                <td valign="middle"
                                                                                                    bgcolor="#FFFFFF"
                                                                                                    align="center"
                                                                                                    style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                    Rs.<?= $order->amount; ?></td>
                                                                                                <td valign="middle"
                                                                                                    bgcolor="#FFFFFF"
                                                                                                    align="center"
                                                                                                    style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                    <?php 
                    $exp_delivery_date = strtotime($order->exp_delivery_date);
                   echo date("d M Y", $exp_delivery_date); 
                    ?> </td>
                                                                                            </tr>
                                                         
                                                                                            <tr>
                                                                                                <td valign="middle"
                                                                                                    bgcolor="#FFFFFF"
                                                                                                    align="left"
                                                                                                    colspan="3"
                                                                                                    rowspan="7"
                                                                                                    style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px 10px 10px 40px">
                                                                                                    <strong>Shipping
                                                                                                        Address:</strong><br>
                                              <?= $order->user_firstname;?>&nbsp; 
                                              <?= $order->user_lastname;?>,
                                              <br>                                 <?= $order->street_name;?>, <?= $order->city_name;?>, , <?= $order->pincode;?>,<?= $order->country;?><br>Mobile No.:
                                                                                                    <?= $order->mobile_number; ?></td>
                                                                                                <td valign="middle"
                                                                                                    height="20"
                                                                                                    bgcolor="#FFFFFF"
                                                                                                    align="left"
                                                                                                    colspan="3"
                                                                                                    style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                    Item(s) Subtotal:
                                                                                                    Rs. <?= $order->product_value; ?></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td valign="middle"
                                                                                                    height="20"
                                                                                                    bgcolor="#FFFFFF"
                                                                                                    align="left"
                                                                                                    style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px"
                                                                                                    colspan="3">
                                                                                                    Estimated GST:(+)
                                                                                                    Rs. <?= $order->estimated_gst; ?></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td valign="middle"
                                                                                                    height="25"
                                                                                                    bgcolor="#FFFFFF"
                                                                                                    align="left"
                                                                                                    colspan="3"
                                                                                                    style="font-family:arial,helvetica,sans-serif;font-size:16px;font-weight:bold;text-decoration:none;color:#2b2b2b;padding:10px">
                                                                                                    Grand Total: Rs.
                                                                                                    <?= $order->amount; ?></td>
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
                                                                <td height="25"><br>
                                                                </td>
                                                            </tr>
                                                            
                                                            <tr>
                                                                <td height="20" align="left" valign="top">&nbsp;</td>
                                                            </tr>
                                                            <tr>
                                                                <td valign="top" height="20" align="left"><br>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td valign="top" height="20" align="left"></td>
                                                            </tr>
                                                            <tr>
                                                                <td height="35" align="center" valign="top">
                                                                    <table width="680" border="0" cellspacing="0"
                                                                        cellpadding="0"
                                                                        style="border:#dddddb solid 1px">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td align="center" valign="top"
                                                                                    bgcolor="#F5F5F1">
                                                                                    <table width="640" border="0"
                                                                                        cellspacing="0" cellpadding="0">
                                                                                        <tbody>
                                                                                            <tr>
                                                                                                <td height="10"></td>
                                                                                                <td></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td height="30"
                                                                                                    valign="middle"
                                                                                                    style="font-family:arial,helvetica,sans-serif;font-size:14px;font-weight:normal;text-decoration:none;color:#4a4a4a;line-height:1.5em">
                                                                                                    Hassle Free Online
                                                                                                    Return, Cancellation
                                                                                                    and Change Address
                                                                                                </td>
                                                                                                <td align="right"
                                                                                                    valign="middle"
                                                                                                    style="font-family:arial,helvetica,sans-serif;font-size:14px;font-weight:normal;text-decoration:none;color:#4a4a4a;line-height:1.5em">
                                                                                                    <a href="http://www.myfirstoys.com"
                                                                                                        target="_blank"
                                                                                                        data-saferedirecturl="http://www.myfirstoys.com"><img
                                                                                                            width="158"
                                                                                                            border="0"
                                                                                                            height="29"
                                                                                                            src="https://ci3.googleusercontent.com/meips/ADKq_Na_WOtCNY219IoMCSRD0jt_7GZo9zDYlqRhYbdTOVlO6vSAgWqIm3GpxaRWD6_AQfp9fZCBfF_55IGQdNJm-MdXMJ91C3hS_9ZZxSGzBBzxWBAA=s0-d-e1-ft#http://cdn.firstcry.com/brainbees/email/Manage-Your-Order.gif"
                                                                                                            alt="Manage Your Order"
                                                                                                            title="Manage Your Order"
                                                                                                            style="display:block"
                                                                                                            class="CToWUd"
                                                                                                            data-bit="iit"></a>
                                                                                                </td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td height="10"></td>
                                                                                                <td></td>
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
                                                                <td valign="top" align="left"
                                                                    style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;line-height:1.5em">
                                                                    
                                                                    <span style="color:#e73131">P.S. - Please make sure
                                                                        that you are available to collect your Order at
                                                                        the designated Shipping Address at the time of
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
    <div class="col-md-12 mb-5"><a href="<?= base_url().'/useraccount/download-order-invoice/'.$order->order_id; ?>" class="float-right">Download<a></div>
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
