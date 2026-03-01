<?php
    include_once "content/views_parts/html_head.php";
    include_once "content/views_parts/header.php";
?>
    <main class="main" style="background-color: #F8F9FA; min-height: 80vh;">
        <div class="container-fluid pt-5 pb-5">
            <?php 
                if($prms_in_view['type'] == 'login'){
                    include_once "content/views_parts/admin_login.php";
                } elseif ($prms_in_view['type'] == 'dashboard') {
                    include_once "content/views_parts/admin_dashboard.php";
                }
            ?>
        </div>
    </main>
<?php 
    include_once "content/views_parts/footer.php";
    include_once "content/views_parts/html_footer.php";
?>