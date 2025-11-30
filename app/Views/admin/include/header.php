<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="base-url" content="<?= base_url() ?>">
<title>MFT Admin: <?php echo $pagetitle;?></title>
<link rel="shortcut icon" type="image/png" href="<?php echo base_url();?>/assets/imgs/favicon.png"/>
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
<link rel="stylesheet" href="<?php echo base_url();?>/assets/admin/plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>/assets/admin/dist/css/adminlte.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>/assets/admin/custom-css.css">
<link rel="stylesheet" href="<?php echo base_url();?>/assets/admin/plugins/select2/css/select2.min.css">

<script src="<?php echo base_url();?>/assets/admin/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url();?>/assets/admin/plugins/select2/js/select2.full.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<style>
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background: #080a0d;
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
</head>
<body class="hold-transition sidebar-mini">
<div class="globalLoader"><div></div></div>
<div class="wrapper">

<?php 
$session = session();

if(isset($_GET['pm'])){ $activeparent = $_GET['pm'];}else{$activeparent = '';}
if(isset($_GET['cm'])){ $activechild = $_GET['cm'];}else{$activechild = '';}

include('topbar.php');
include('navs.php');
?>

<div class="content-wrapper">
<!-- main wrapper start -->