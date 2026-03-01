<?php
    //include html head
    include_once "content/views_parts/html_head.php";
	include_once "content/views_parts/header.php";
    if($prms_in_view['type'] == 'blog_page'){
        include_once "content/views_parts/blog_page.php";
    }
    include_once "content/views_parts/footer.php";
    include_once "content/views_parts/html_footer.php";

?>