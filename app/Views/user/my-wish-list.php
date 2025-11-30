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



<div class="col-md-9 pt-5">
<!--order history-->
<div class="row">
    <div class="col-md-12 my-3">
        <?php if (session()->has('success')) : ?>
    <div class="alert alert-success mb-2">
        <?= session('success') ?>
    </div>
<?php endif; ?>
     <?php 
     echo $wishlistData;
       ?>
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


