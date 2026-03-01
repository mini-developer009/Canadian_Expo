<?php
    //include html head
    include_once "content/views_parts/html_head.php";
	include_once "content/views_parts/header.php";
    if($prms_in_view['type'] == 'product_detials'){
        include_once "content/views_parts/product_detials.php";
    }else if($prms_in_view['type'] == 'product_order_form'){
        include_once "content/views_parts/product_order_form.php";
    }
    include_once "content/views_parts/footer.php";
    include_once "content/views_parts/html_footer.php";

?>