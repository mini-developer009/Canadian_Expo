<?php
	//app variables
	define('SITE_NAME', 'Canadian Exporter');
	define('ROOT_URL', (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' ? 'https://' : 'http://') . $_SERVER['SERVER_NAME'] . "/canadianexpo/");
	define('USER_ID_PREFIX', 'CE');
	define('ERP_PREFIX', '0');

	//database variables
	define('DB_HOST', 'localhost');
	define('DB_NAME', 'home_canadian_ex_db');
	define('DB_USER', 'root');
	define('DB_PASSWORD', '');

	
	//url path variables
	define('MINI_PRODUCT_IMG_PATH', 'content/assets/images/res/product-main-');
	define('MINI_LOGO_PATH', 'content/assets/images/res/logo-min-');
	define('MINI_GROUP_IMG_PATH', 'content/assets/images/res/group-min-');
	define('MINI_SLIDER_IMG_PATH', 'content/assets/images/res/slider-min-');
	define('MINI_CATEGORY_IMG_PATH', 'content/assets/images/res/category-min-');

	define('PRODUCT_DEFAULT_IMG_PATH', 'content/assets/images/placeholder/product_default.jpg');

	// Mobile app urls
	define('MOBILE_APP_QRCODE_PATH', 'content/assets/images/mobile_app/qrcode.png');
?>