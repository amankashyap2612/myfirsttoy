<?php $session = session();?>
<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<h1 class="m-0">Product Review</h1>
</div> 
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="<?php echo base_url();?>" title="Dashboard">Home</a></li>
<li class="breadcrumb-item active">Review List</li>
</ol>
</div>
</div>
</div>
</div>


<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-10"></div>

<div class="col-md-12">
    <?php if (session()->has('success_delete')): ?>
    <div class="alert alert-success">
        <?= session('success_delete') ?>
    </div>
<?php endif; ?>
<div class="card rounded-0">
<div class="card-header bg-dark rounded-0">
<h3 class="card-title"><strong>Review List</strong></h3>
</div>
<div class="card-body p-0">
<?php echo $message; ?>

<div class="table-responsive">
<table class="table table-sm">
    
    <thead>
        <tr>
            <th>Sr.No</th>
            <th>User Name</th>
            <th>Product Code</th>
            <th>Review</th>
            <th>Rate</th>
            <th>Images</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    
    <?php
    if($reviews){ 
        $count =0;
        foreach($reviews as $review){
            $count++;
        ?>
        <tr>
            <td><?=$count;?></td>
            <td><?=$review->user_firstname ." ".$review->user_lastname."(".$review->user_id.")";?></td>
            <td><?=$review->product_code;?></td>
            <td><?=$review->description;?></td>
            <td>
                
            <?php for ($i = 1; $i <= 5; $i++): ?>
            <?php if ($i <= $review->rate): ?>
                <i class="fa fa-star" style="color: orange;" aria-hidden="true"></i>
            <?php else: ?>
                <i class="fa fa-star" style="color: black;" aria-hidden="true"></i>
            <?php endif; ?>
        <?php endfor; ?>
            </td>
            <td>
                <?php if (!empty($review->files)): ?>
        <div>
            <?php $images = explode(',', $review->files); ?>
            <?php foreach ($images as $image): ?>
                <img width="30px;" src="<?= base_url()."/uploads/users/review-rate/".esc($image) ?>" alt="Review Image">
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
            </td>
            
            
            <td align="center" width="80">
                <?php 
                    
                    if($review->status == 'draft')
                    {
                        echo 'Draft';
                    }
                    if($review->status == 'active')
                    {
                        echo 'Active';
                    }
                 
                ?>
            </td>
            <td>
                <?php
                 if($review->status == 'draft')
                    { ?>
                        <a href="<?php echo base_url();?>/admin/review-approve?status=<?=$review->id;?>">Approve</a>
                  <?php  }
                    if($review->status == 'active')
                    { ?>
                        <a href="<?php echo base_url();?>/admin/review-draft?status=<?=$review->id;?>">Reject</a>
                   <?php } ?>
                
                &nbsp;
                <a href="<?php echo base_url();?>/admin/review-delete?delete=<?=$review->id;?>">Delete</a>
            </td>
        </tr>
        
        <?php
            }
        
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

