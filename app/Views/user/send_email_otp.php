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
</style>

<div class="col-md-9 pt-5">
<!--edit email-->
    <form method="POST" action="<?=base_url();?>/user/verify-email-otp">
        <div id="editProfileSection">
        <div class="col-md-8">
            <input type="email" name="new_email" id="new_email" class="form-control" placeholder="Enter New Email ID" value="<?php echo $new_email_data;?>" readonly>
        </div>
        <div class="col-md-8">
            <input type="text" name="email_otp" id="email_otp" class="mt-2 form-control" placeholder="Enter OTP">
        </div>
        
        <input type="hidden" name="user_id" value="<?php echo $session->get('userid'); ?>">
        <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>

        <div class="col-md-8">
            <button type="submit" class="mt-3 btn btn-sm px-4 theme_bg_yellow text-white"  id="email_send_OTP">Verify OTP</button>
        </div>
    </div>
    </form>
<!-end-edit email-->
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
