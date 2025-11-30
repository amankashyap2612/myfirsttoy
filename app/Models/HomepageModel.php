<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class HomepageModel extends Model{
	
    protected $table = 'mft_homepage';
	protected $primaryKey = 'id';    
    protected $allowedFields = [
        'id',
		'block_title',
		'block_content',		
        'block_display_order',
        'active_status',
		'boutiques'
    ];	
	
}
