<?php
    //include html head
    include_once "content/views_parts/html_head.php";
	include_once "content/views_parts/header.php";
    if($prms_in_view['type'] == 'export_factories'){
        include_once "content/views_parts/export_factories.php";
    }else if($prms_in_view['type'] == 'packaging_shipping'){
        include_once "content/views_parts/packaging_shipping.php";
    }else if($prms_in_view['type'] == 'quality_control'){
        include_once "content/views_parts/quality_control.php";
    }
    include_once "content/views_parts/footer.php";
    include_once "content/views_parts/html_footer.php";

?>