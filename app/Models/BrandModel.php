<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class BrandModel extends Model{
	
    protected $table = 'mft_product_brand';
	protected $primaryKey = 'brandid';    
    protected $allowedFields = [
        'brand_name',
		'brand_slug',
		'brand_short_desc',		
        'brand_thumb',
		'brand_meta_title',
		'brand_meta_keyword',
		'brand_meta_desc',
		'brand_product_count',
		'date_created',
        'active_status'
    ];	
	
}
