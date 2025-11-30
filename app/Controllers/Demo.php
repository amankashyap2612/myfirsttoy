<?php

namespace App\Controllers;

use App\Models\SearchModel;
use App\Models\PagesModel;

class Demo extends BaseController
{
	public function __construct()
	{
		helper(['url']);
		
	}

	public function index()
	{
		return view('demo/index');
	}

	public function search()
	{
		$term = $this->request->getVar('term');
		$searchModel = new SearchModel();
		$names = $searchModel->like('cat_name', $term, 'both')->limit(15)->findColumn('cat_name');
		return $this->response->setJSON($names);
	}
	
	public function find($keyword)
	{
		$searchModel = new SearchModel();
		$data['products'] = $searchModel->like('cat_name', $keyword, 'both')->findAll();
		return view('web/home', $data);
	}
	
	public function blogsearch()
	{
		$term = $this->request->getVar('term');
		$pagesModel = new PagesModel();
		$names1 = $pagesModel->like('page_title', $term, 'both')->limit(15)->findColumn('page_title');
		return $this->response->setJSON($names1);
	}
	
	public function find1($keyword)
	{
		$pagesModel = new PagesModel();
		$data['products'] = $pagesModel->like('page_title', $keyword, 'both')->findAll();
		return view('web/home', $data);
	}
	

}			