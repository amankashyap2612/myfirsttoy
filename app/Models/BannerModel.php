<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class BannerModel extends Model{
	
    protected $table = 'mft_sliders';
	protected $primaryKey = 'id';    
    protected $allowedFields = [
        'slide_title',
		'slide_short_desc',
        'slide_url',
        'slide_parent_id',
        'slide_parent_title',
		'slide_img_url',
		'date_created',
		'active_status'
    ];
}
