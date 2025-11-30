<?php // order confirmed ....?>

<div class="containers my-2">
<div class="row">
<div class="col-md-12">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 px-0 bg-transparent">
<li class="breadcrumb-item"><a href="<?=base_url()?>">Home</a></li>
<li class="breadcrumb-item active" aria-current="page"><?=$pages['page_title']?></li>
</ol>
</nav>
</div>
</div>
</div>

<div class="containers mt-2 mb-5">
<div class="row">
<div class="col-md-12">
<div class="card">

<div class="card-body text-center p-5">
<i class="mdi mdi-thumb-up order-confirmed-icon text-success"></i>
<h3 class="text-success mt-4">Order Confirmed!</h3>
<a href="<?= base_url(); ?>/useraccount/order-history">Go To Order List</a>
</div>

</div>
</div>
</div>
</div>