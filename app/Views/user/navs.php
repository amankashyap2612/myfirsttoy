<div class="user-navs">
<div class="row">
<div class="col-md-3">
<ul class="nav nav-pills flex-column" id="myTab" role="tablist">
<li class="nav-item">
<a class="nav-link <?= $page_title == 'profile'?'active':'';?>"  href="<?php echo base_url();?>/useraccount/profile" ><i class="fas fa-user-circle menu-icon"></i> My Profile</a>
</li>
<li class="nav-item">
<a class="nav-link <?= $page_title == 'order-history'?'active':'';?>" href="<?php echo base_url();?>/useraccount/order-history" ><i class="fas fa-history menu-icon"></i> Order History</a>
</li>
<li class="nav-item">
<a class="nav-link <?= $page_title == 'manage-returns'?'active':'';?>" href="<?php echo base_url();?>/useraccount/manage-returns"><i class="fas fa-undo-alt menu-icon"></i>  Manage Returns</a>
</li>

<li class="nav-item">
<a class="nav-link <?= $page_title == 'quick-reorder'?'active':'';?>" href="<?php echo base_url();?>/useraccount/quick-reorder" ><i class="fas fa-retweet menu-icon"></i> Quick Reorder</a>
</li>


<li class="nav-item">
<a class="nav-link <?= $page_title == 'my-reviews-uploads'?'active':'';?>" href="<?php echo base_url();?>/useraccount/my-reviews-uploads"><i class="fas fa-quote-right menu-icon"></i> My Reviews &amp; Uploads</a>
</li>


<li class="nav-item">
<a class="nav-link <?= $page_title == 'my-wishlist'?'active':'';?>" href="<?php echo base_url();?>/useraccount/my-wishlist"><i class="fas fa-filter menu-icon"></i> My Wishlist</a>
</li>

<li class="nav-item">
<a class="nav-link" style="cursor:pointer;color:blue;" data-toggle="modal" data-target="#exampleModalCenter"><i class="fas fa-comments menu-icon"></i> Chat with us</a>
</li>
<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-lg-12">
            <h5>Contact With Us - Phone : 011 4053855</h5>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


<li class="nav-item">
<a class="nav-link bg-danger text-white" href="<?php echo base_url();?>/logout" aria-controls="my shortlist" aria-selected="false"><i class="fas fa-sign-out-alt"></i></i> Logout</a>
</li>
</ul>
</div>

