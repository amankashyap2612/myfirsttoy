<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class OrderModel extends Model{
	
      protected $table = 'mft_orders';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'order_id',
        'user_id',
        'product_id',
        'payment_id',
        'product_count',
        'status',
        'processed_date',
        'order_confirm_date',
        'shipped_date',
        'out_for_delivery_date',
        'delivered_date',
        'cancelled_date',
        'refunded_date',
        'refunded_date',
        'returned_date',
        'exp_delivery_date',
        'created_at',
        'updated_at'
        ];
    
    
      public function getOrdersWithUserAndPayment() {
        return $this->db->table('mft_orders as orders')
            ->select('orders.*,products.product_slug,products.product_categories, products.product_code,products.product_images,users.user_firstname, payments.number_of_products, payments.product_value, payments.discount, payments.estimated_gst, payments.shipping, payments.sub_total, payments.amount, payments.currency, payments.status as payment_status, payments.payment_date')
            ->join('mft_users as users', 'users.user_id = orders.user_id', 'left') // Assuming it's a left join, change to 'inner' or 'right' as needed
            ->join('mft_payments as payments', 'payments.order_id = orders.id', 'left')
            ->join('mft_product as products', 'products.pid = orders.product_id', 'left') 
            ->where('orders.status !=', 'archived')
            ->orderBy('orders.created_at', 'DESC')
            ->get()
            ->getResult();
      }
      
      public function getOrdersWithUserAndPaymentCancelled() {
        return $this->db->table('mft_orders as orders')
            ->select('orders.*,products.product_slug,products.product_categories, products.product_code,products.product_images,users.user_firstname, payments.number_of_products, payments.product_value, payments.discount, payments.estimated_gst, payments.shipping, payments.sub_total, payments.amount, payments.currency, payments.status as payment_status, payments.payment_date')
            ->join('mft_users as users', 'users.user_id = orders.user_id', 'left') // Assuming it's a left join, change to 'inner' or 'right' as needed
            ->join('mft_payments as payments', 'payments.order_id = orders.id', 'left')
            ->join('mft_product as products', 'products.pid = orders.product_id', 'left')
            ->where('orders.status', 'cancelled')
            ->orderBy('orders.created_at', 'DESC')
            ->get()
            ->getResult();
    }
      public function getOrdersWithUserAndPaymentDelivered() {
        return $this->db->table('mft_orders as orders')
            ->select('orders.*, products.product_code,products.product_slug,products.product_categories,products.product_images,users.user_firstname, payments.number_of_products, payments.product_value, payments.discount, payments.estimated_gst, payments.shipping, payments.sub_total, payments.amount, payments.currency, payments.status as payment_status, payments.payment_date')
            ->join('mft_users as users', 'users.user_id = orders.user_id', 'left') // Assuming it's a left join, change to 'inner' or 'right' as needed
            ->join('mft_payments as payments', 'payments.order_id = orders.id', 'left')
            ->join('mft_product as products', 'products.pid = orders.product_id', 'left')
            ->where('orders.status', 'delivered')
            ->orderBy('orders.created_at', 'DESC')
            ->get()
            ->getResult();
    }
      public function getOrdersWithUserAndPaymentReturned() {
        return $this->db->table('mft_orders as orders')
            ->select('orders.*, products.product_code,products.product_slug,products.product_categories,products.product_images,users.user_firstname, payments.number_of_products, payments.product_value, payments.discount, payments.estimated_gst, payments.shipping, payments.sub_total, payments.amount, payments.currency, payments.status as payment_status, payments.payment_date')
            ->join('mft_users as users', 'users.user_id = orders.user_id', 'left') // Assuming it's a left join, change to 'inner' or 'right' as needed
            ->join('mft_payments as payments', 'payments.order_id = orders.id', 'left')
            ->join('mft_product as products', 'products.pid = orders.product_id', 'left')
            ->where('orders.status', 'returned')
            ->orderBy('orders.created_at', 'DESC')
            ->get()
            ->getResult();
    }
      public function getOrdersWithUserAndPaymentArchived() {
        return $this->db->table('mft_orders as orders')
            ->select('orders.*, products.product_code,products.product_slug,products.product_categories,products.product_images,users.user_firstname, payments.number_of_products, payments.product_value, payments.discount, payments.estimated_gst, payments.shipping, payments.sub_total, payments.amount, payments.currency, payments.status as payment_status, payments.payment_date')
            ->join('mft_users as users', 'users.user_id = orders.user_id', 'left') // Assuming it's a left join, change to 'inner' or 'right' as needed
            ->join('mft_payments as payments', 'payments.order_id = orders.id', 'left')
            ->join('mft_product as products', 'products.pid = orders.product_id', 'left')
            ->where('orders.status', 'archived')
            ->orderBy('orders.created_at', 'DESC')
            ->get()
            ->getResult();
    }
      public function getOrdersByUser($user_id) {
        return $this->db->table('mft_orders as orders')
            ->select('orders.*, products.product_code,products.product_images,products.product_name,products.product_slug,products.product_categories,users.user_firstname,users.user_lastname, payments.number_of_products, payments.product_value, payments.discount, payments.estimated_gst, payments.shipping, payments.sub_total, payments.amount, payments.currency, payments.status as payment_status, payments.payment_date,shippings.street_name,shippings.landmark,shippings.city_name,shippings.pincode,shippings.country,shippings.country_code,shippings.mobile_number')
            ->join('mft_users as users', 'users.user_id = orders.user_id', 'left') // Assuming it's a left join, change to 'inner' or 'right' as needed
            ->join('mft_payments as payments', 'payments.order_id = orders.id', 'left')
            ->join('mft_product as products', 'products.pid = orders.product_id', 'left')
            ->join('mtf_shipping_address as shippings', 'shippings.user_id = orders.user_id', 'left')
            ->where('orders.status !=', 'archived')
            ->where('orders.user_id', $user_id)
            ->orderBy('orders.created_at', 'DESC')
            ->get()
            ->getResult();
    }
      public function getDeliverOrdersByUser($user_id) {
        return $this->db->table('mft_orders as orders')
            ->select('orders.*, products.product_code,products.product_images,products.product_name,products.product_slug,products.product_categories,users.user_firstname,users.user_lastname, payments.number_of_products, payments.product_value, payments.discount, payments.estimated_gst, payments.shipping, payments.sub_total, payments.amount, payments.currency, payments.status as payment_status, payments.payment_date,shippings.street_name,shippings.landmark,shippings.city_name,shippings.pincode,shippings.country,shippings.country_code,shippings.mobile_number')
            ->join('mft_users as users', 'users.user_id = orders.user_id', 'left') // Assuming it's a left join, change to 'inner' or 'right' as needed
            ->join('mft_payments as payments', 'payments.order_id = orders.id', 'left')
            ->join('mft_product as products', 'products.pid = orders.product_id', 'left')
            ->join('mtf_shipping_address as shippings', 'shippings.user_id = orders.user_id', 'left')
            ->where('orders.status', 'delivered')
            ->where('orders.user_id', $user_id)
            ->orderBy('orders.created_at', 'DESC')
            ->get()
            ->getResult();
    }
      public function getDeliver_Returned($user_id) {
        return $this->db->table('mft_orders as orders')
            ->select('orders.*, products.product_code,products.product_images,products.product_name,products.product_slug,products.product_categories,users.user_firstname,users.user_lastname, payments.number_of_products, payments.product_value, payments.discount, payments.estimated_gst, payments.shipping, payments.sub_total, payments.amount, payments.currency, payments.status as payment_status, payments.payment_date,shippings.street_name,shippings.landmark,shippings.city_name,shippings.pincode,shippings.country,shippings.country_code,shippings.mobile_number')
            ->join('mft_users as users', 'users.user_id = orders.user_id', 'left') // Assuming it's a left join, change to 'inner' or 'right' as needed
            ->join('mft_payments as payments', 'payments.order_id = orders.id', 'left')
            ->join('mft_product as products', 'products.pid = orders.product_id', 'left')
            ->join('mtf_shipping_address as shippings', 'shippings.user_id = orders.user_id', 'left')
            ->whereIn('orders.status', ['delivered','returned'])
            ->where('orders.user_id', $user_id)
            ->orderBy('orders.created_at', 'DESC')
            ->get()
            ->getResult();
    }
   public function getOrdersByUserFirst($product_id) {
        return $this->db->table('mft_orders as orders')
            ->select('orders.*, products.product_code, products.product_images,products.product_slug,products.product_categories, products.product_name,products.manufacturer,users.user_email, users.user_firstname, users.user_lastname, payments.number_of_products, payments.product_value, payments.discount, payments.estimated_gst, payments.shipping, payments.sub_total, payments.amount, payments.currency, payments.status as payment_status, payments.payment_date,shippings.street_name,shippings.landmark,shippings.city_name,shippings.pincode,shippings.country,shippings.country_code,shippings.mobile_number
            ')
            ->join('mft_users as users', 'users.user_id = orders.user_id', 'left')
            ->join('mft_payments as payments', 'payments.order_id = orders.id', 'left')
            ->join('mft_product as products', 'products.pid = orders.product_id', 'left')
            ->join('mtf_shipping_address as shippings', 'shippings.user_id = orders.user_id', 'left')
            ->where('orders.status !=', 'archived')
            ->where('orders.order_id', $product_id)
            ->orderBy('orders.created_at', 'DESC')
            ->get()
            ->getRow();
    }
   public function getOrdersByUserFirstRec($product_id) {
         return $this->db->table('mft_orders as orders')
        ->select('orders.*, products.product_code, products.product_images,products.product_slug,products.product_categories,products.product_categories, products.product_name, products.manufacturer, users.user_email, users.user_firstname, users.user_lastname, payments.number_of_products, payments.product_value, payments.discount, payments.estimated_gst, payments.shipping, payments.sub_total, payments.amount, payments.currency, payments.status as payment_status, payments.payment_date, shippings.street_name, shippings.landmark, shippings.city_name, shippings.pincode, shippings.country, shippings.country_code, shippings.mobile_number')
        ->join('mft_users as users', 'users.user_id = orders.user_id', 'left')
        ->join('mft_payments as payments', 'payments.order_id = orders.id', 'left')
        ->join('mft_product as products', 'products.pid = orders.product_id', 'left')
        ->join('mtf_shipping_address as shippings', 'shippings.user_id = orders.user_id', 'left')
        ->where('orders.id', $product_id)
        ->orderBy('orders.created_at', 'DESC')
        ->get()
        ->getRow();
    }
    
    public function getProductCategory($product_category_id) {
        return $this->db->table('mft_product_category as product_category')
        ->select('product_category.*')
        ->where('product_category.catid', '=', $product_category_id)
        ->get()
        ->getRow();
    }
}
