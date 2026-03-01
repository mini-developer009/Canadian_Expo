<?php

use function PHPSTORM_META\type;

class Export extends Controller{

	function __construct(){
		$this->initialize();

		$this->data['page_controller'] = 'export';
	}
	function index($prms){
		$this->factories($prms);
	}
	function factories($prms){

		
		$this->view('export', ['page_title'=>'Export Factories', 'type'=>'export_factories']);
	}

	function packaging($prms){
		

		$this->view('export', ['page_title'=>'Packaging Shipping', 'type'=>'packaging_shipping']);
	}
	function quality($prms){
		

		$this->view('export', ['page_title'=>'Quality Control', 'type'=>'quality_control']);
	}
	//
}

?>