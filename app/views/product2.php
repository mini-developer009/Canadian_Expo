<?php
    //include html head
    include_once "content/views_parts/html_head.php";
	include_once "content/views_parts/header.php";
    if($prms_in_view['type'] == 'product_items2'){
        include_once "content/views_parts/product_items2.php";
    }
    include_once "content/views_parts/footer.php";
    include_once "content/views_parts/html_footer.php";

?>