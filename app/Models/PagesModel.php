<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class PagesModel extends Model{	

    protected $table = 'mft_pages';
	protected $primaryKey = 'id';	
    protected $allowedFields = [
	'page_type',
	 'page_title',
	  'page_slug',
	   'page_content',
	   'page_cat',
	   'page_catslug',
	   'page_meta_title',
	   'page_meta_slug',
	    'page_meta_keyword',		 
		  'page_meta_description',
		   'page_funcs',
		   'page_css',
		   'page_author',
		    'page_feature_image',
			'page_slider',
			'date_created',
			 'comment_status',
			 'is_home',
			  'active_status'
			  ];
	
}
