<?php

use function PHPSTORM_META\type;

class Blog extends Controller{

	function __construct(){
		$this->initialize();

		$this->data['page_controller'] = 'blog';
	}
	function index($prms){
		//$this->product_details($prms);

		$this->view('blog', ['page_title'=>'Blog Content', 'type'=>'blog_page']);
	}

	function page($prms){
		

		$this->view('blog', ['page_title'=>'Product Details', 'type'=>'product_details']);
	}
}

?>