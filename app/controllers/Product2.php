<?php

use function PHPSTORM_META\type;

class Product2 extends Controller{

	function __construct(){
		$this->initialize();

		$this->data['page_controller'] = 'Product2';
	}
	function index($prms){
		//$this->product_details($prms);

		$this->view('product2', ['page_title'=>'Product2', 'type'=>'product_items2']);
	}

	function product_details($prms){
		

		$this->view('product2', ['page_title'=>'Product Details', 'type'=>'product_details']);
	}
}

?>