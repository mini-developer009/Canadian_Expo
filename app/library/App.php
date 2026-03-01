<?php
class App
{
	protected $currentController = "ErrorPage";
	protected $currentMethod = "index";
	protected $params = [];
	protected $db_1;

	function __construct()
	{
		include_once "app/config.php";

		if(session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		$url = $this->getUrl();
		//current page url
		if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on'){
			$_SESSION["current_page_url"] = "https://";
		}else{
			$_SESSION["current_page_url"] = "http://";
		}
		$uri_parts = explode('?', $_SERVER['REQUEST_URI'], 2);
		$_SESSION["current_page_url"] .= $_SERVER['HTTP_HOST'] . $uri_parts[0];


		if($url != null && file_exists('app/controllers/' . ucwords($url[0]) . '.php')){
			$this->currentController = ucwords($url[0]);
			unset($url[0]);
		}elseif($url == null){
			$this->currentController = "Home";
		}
		
		require_once "app/controllers/" . $this->currentController . ".php";
		$this->currentController = new $this->currentController();
		$_SESSION["current_method"] = "";
		if(isset($url[1])){
			if(method_exists($this->currentController, $url[1])){
				$this->currentMethod = $url[1];
				$_SESSION["current_method"] = $url[1];
			}
			
			unset($url[1]);

		}
		
		$this->params = $url ? array_values($url) : [];

		call_user_func_array([$this->currentController, $this->currentMethod], $this->params == null ? [null] : [$this->params]);

		
	}


	function getUrl(){
		if(isset($_GET['req_prms'])){
			$url = urldecode($_GET['req_prms']);
			$url = rtrim($url, '/' );
			$url = explode('/', $url);
			return $url;
		}else{
			return null;
		}
	}
	
}

?>