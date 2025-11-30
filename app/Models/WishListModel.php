<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class WishListModel extends Model{
	
      protected $table = 'mft_wish_lists';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'product_id',
        'user_id',
        'created_at',
        'updated_at'
        ];
    
    
      
}
