


<!-- main wrapper closed -->
</div>
</div>
<script src="<?php echo base_url();?>/assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url();?>/assets/admin/custom-js.js"></script>
<script src="<?php echo base_url();?>/assets/admin/dist/js/adminlte.js"></script>
<?php if(isset($_GET['pm']) && ($_GET['pm']=='pages' || $_GET['pm']=='products' || $_GET['pm']=='menus' || $_GET['pm']=='homesettings')){?>
<script src="<?php echo base_url(); ?>/assets/admin/plugins/summernote/summernote-bs4.min.js"></script>
<script>
$(function () {
$('#page_content').summernote();
$('#key_features').summernote();

$('#product_desc').summernote();
$('#child_menu_content').summernote();
$('#footer_menu_content').summernote();
$('.homesettings').summernote();

}) 

</script>
<?php };?>
</body>
</html>