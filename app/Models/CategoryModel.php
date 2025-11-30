<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class CategoryModel extends Model{
	
    protected $table = 'mft_product_category';
	protected $primaryKey = 'catid';    
    protected $allowedFields = [
        'cat_name',
		'cat_slug',
		'cat_parent',
		'cat_short_desc',		
        'cat_thumb',
		'cat_meta_title',
		'cat_meta_keyword',
		'cat_meta_desc',
		'cat_product_count',
		'date_created',
        'active_status'
    ];	
	
}
