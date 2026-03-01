<?php
class ErrorPage extends Controller{
	function __construct(){
		$this->initialize();

		$this->data['page_controller'] = "errorPage";
	}
	
	function index($prms){

		$this->view('errorPage', ['page_title'=>'Error']);

	}
}
?>