<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class CancelledOrderModel extends Model{
	
      protected $table = 'mft_cancelled_orders';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'order_id',
        'user_id',
        'reason',
        'image',
        'created_at',
        'updated_at'
        ];
    
    
      
}
