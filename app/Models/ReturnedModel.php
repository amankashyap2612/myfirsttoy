<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class ReturnedModel extends Model{
	
      protected $table = 'mft_returns';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'order_id',
        'description',
        'files',
        'created_at',
        'updated_at'
        ];
    
    
      
}
