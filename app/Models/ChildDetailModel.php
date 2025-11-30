<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class ChildDetailModel extends Model{
	
    protected $table = 'mtf_child_details';
	protected $primaryKey = 'id';    
    protected $allowedFields = [
       'id',
        'user_id',
        'child_name',
        'dob',
		'gender',
		'child_image'
    ];
}
