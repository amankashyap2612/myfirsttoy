<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class RateReviewModel extends Model{
	
      protected $table = 'mft_rate_reviews';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'product_id',
        'description',
        'rate',
        'files',
        'status',
        'created_at',
        'updated_at'
        ];
    
    
      
}
