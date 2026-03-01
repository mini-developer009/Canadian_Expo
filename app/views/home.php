<?php
    //include html head
    include_once "content/views_parts/html_head.php";
	include_once "content/views_parts/header.php";
?>
    <!-----Satrt Section: Main----->
    <main class="main">
        <div class="container-fluid">
            <?php 
                //include_once "content/views_parts/video_banner.php";
                include_once "content/views_parts/banner_slider.php";
                if($prms_in_view['type'] == 'home'){
                    include_once "content/views_parts/home.php";
                }
                
                include_once "content/views_parts/footer.php";
            ?>
        </div>
    </main>
    <!------End off Section: Main----->
   <?php include_once "content/views_parts/html_footer.php";?>