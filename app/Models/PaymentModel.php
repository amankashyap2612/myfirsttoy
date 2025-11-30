<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class PaymentModel extends Model{
	
     protected $table = 'mft_payments';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id', 'order_id', 'payment_id', 'number_of_products',
        'product_value', 'discount', 'estimated_gst', 'shipping',
        'sub_total', 'amount', 'currency', 'status',
        'payment_date', 'created_at', 'updated_at'
    ];
}
