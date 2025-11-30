<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class ProductModel extends Model{
	
    protected $table = 'mft_product';
	protected $primaryKey = 'pid';    
    protected $allowedFields = [
        'product_code',
		'product_name',
		'cus_product_name',
		'cus_product_slug',
		'product_slug',
        'product_sub_text',
        'product_categories',
		'gnurl',
        'gender',
		'product_price',
		'sale_price',
		'discounts',
		'product_desc',
		'product_images',		
		'product_video',
		'key_features',
		'meta_title',
		'meta_keywords',
		'meta_description',
		'product_brand',
		'available_stock',
		'age_group',
		'delivery_condition',
		'product_status',		
		'prod_length',
		'prod_width',
		'prod_height',
		'prod_weight',
		'weight_option',
		'product_color',
		'product_matetial',
		'product_no_component',
		'product_qty',
		'product_content_inside',		
		'is_exclusive',
		'best_seller',
		'battery_required',
		'battery_type',
		'batteries_included',
		'no_of_battery',
		'assembly_required',
		'washable',
		'charger_included',
		'style_code',		
		'country_of_origin',
		'commodity_name',
		'care_instructions',
		'safety_warning',
		'marketed_by',
		'manufacturer',
		'vendor_group',
		'customer_care_address',
		'manufacturer_address',		
		'marketer_address',
		'importer_address',
		'manufacturing_date',		
		'date_created',
		'author'		
    ];
}
					

