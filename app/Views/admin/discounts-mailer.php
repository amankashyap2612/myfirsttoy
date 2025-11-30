<?php 
$session = session();


?>
<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<h1 class="m-0">Discount Mailer</h1>
</div>
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="<?php echo base_url();?>" title="Dashboard">Home</a></li>
<li class="breadcrumb-item active">Discount Mailer</li>
</ol>
</div>
</div>
</div>
</div>

<!-- page content start -->
<?php if($viewtype == 'discount-mail'){?>


<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-10"></div>
<div class="col-md-2 mb-2">
</div>
<div class="col-md-12">
<div class="card rounded-0">
<div class="card-header bg-dark rounded-0">
<h3 class="card-title"><strong>Discount Mail</strong></h3>
</div>
<div>
<?php echo $message; ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <form id="create_form" method="POST" action="<?= base_url().'/admin/discount?&action=new-template'; ?>"
                                enctype="multipart/form-data">
             <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
                        <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="to_email_id">To Email ID</label>
                                                <select class="to_email_id form-control" name="to_email_id[]"
                                                    multiple="multiple">
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="subject">Subject</label>
                                                <input type="text" class="form-control" name="subject" id="subject"
                                                    value="<?= $discount?$discount['subject']:''; ?>" placeholder="Subject">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="body">Body</label>
                                                <textarea id="body" name="body" class="form-control"><?= $discount?$discount['body']:''; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div >
                                     <input type="hidden" name="submit" value="new template"/>
                                    <button type="submit" class="btn btn-success float-right mr-2 mb-3">Send</button>
                                </div>
                            </form>
                                
    </div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<script>
 $(document).ready(function() {
            $('.to_email_id').select2({
                tags: true,
                tokenSeparators: [',', '\n']
            });
        });
        
        
            ClassicEditor
        .create(document.querySelector('#body'))
        .catch(error => {
            console.error(error);
        });
</script>
<?php };?>



<!-- page content start -->
<?php if($viewtype == 'discount-list'){?>



<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-10"></div>
<div class="col-md-2 mb-2">
<a href="<?php echo base_url();?>/admin/discount?action=new-template" class="btn btn-primary btn-block rounded-0"><i class="fas fa-user-plus"></i> Add New</a>
</div>
<div class="col-md-12">
<div class="card rounded-0">
<div class="card-header bg-dark rounded-0">
<h3 class="card-title"><strong>New Template</strong></h3>
</div>
<div class="card-body p-0">
<?php echo $message; ?>

<div class="table-responsive">
<table class="table table-sm">
<thead>
<tr>
<th>Subject</th>
<th>Body</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php
if($discounts){ 
foreach($discounts as $discount):
?>
<tr>
<td><?=$discount->subject;?></td>
<td>
<?php
$htmlString = $discount->body;

$plainText = strip_tags($htmlString);

preg_match('/^(\S+\s+){1,10}/', $plainText, $matches);
$limitedString = trim($matches[0]);

echo $limitedString;
?>
</td>


<td width="120">
    <?php if($viewtype == 'discount-list'){?>
    
<a href="<?php echo base_url();?>/admin/discount?action=edit-template&temp_id=<?=$discount->id;?>" class="btn btn-app float-left m-1 p-2 admin-icon-button">Reuse</i></a>

<?php } ?>
</tr>

<?php
endforeach;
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

<?php }?>
