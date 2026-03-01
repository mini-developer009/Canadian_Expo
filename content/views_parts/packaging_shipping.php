<section class="product-export-item-2">
   
    
    <style>
        .product-export-item-2{
            padding: 50px 0px 0px;
        }

        .product-export-item-2 .product-main-banner{
            position: relative;
        }
        .product-export-item-2 .product-main-banner .card .overlay{
            width: 100%;
            height: 100%;
            position: absolute;
            background: rgb(4 62 254 / 28%);
            left: 0;
            right: 0;
            bottom: 0;

        }
        .product-export-item-2 .product-main-banner .breadcrumb-nav{
            margin-top: 1rem;
            padding: 1rem;
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            font-size: 50px;
        }
        .product-export-item-2 .product-main-banner .breadcrumb-nav .breadcrumb{
            --bs-breadcrumb-divider-color: var(--bs-white);
        }

        .product-export-item-2 .product-export-content{
            padding-top: 50px;
            position: sticky;
            top: 50px;

        }
        .product-export-item-2 .product-export-content .product-export-items{
            margin-bottom: 1rem;
            width: 100%;
        }

        .product-export-item-2 .product-export-content .export-content.export-content-right{
            position: sticky !important;
            top: 50px;
        }
        .product-export-item-2 .product-export-content .export-content.export-content-right .featured-posts{
            border-bottom: 2px solid #ff0000;
        }
        .product-export-item-2 .product-export-content .export-content.export-content-right .media {
            margin-top: 15px;
            display: flex;
            border-bottom: 2px dotted #ddd;
        }
        .product-export-item-2 .product-export-content .export-content.export-content-right .media-body {
            width: 100%;
            margin-bottom: 1rem;
            margin-left: 1rem !important;
        }
        .product-export-item-2 .product-export-content .export-content.export-content-right .media-left{
            flex-shrink: 0 !important;
            max-width: 100px;
            height: 100px;
        }
        .product-export-item-2 .product-export-content .export-content.export-content-right .media-object {
            display: block;
            max-width: 100%;
            height: 100%;
            padding: 2px;
            border-radius: 3px;
            border: 1px solid #ddd;
            

        }
        .product-export-item-2 .product-export-content .export-content.export-content-right .media-body .media-heading {
            margin-top: 0rem;
            margin-bottom: 5px;
        }

        .product-export-item-2 .product-export-content .export-content.export-content-right .categoris{
            border-bottom: 1px solid #ddd;
        }
        .product-export-item-2 .product-export-content .export-content.export-content-right .categoris li ul li{
            padding: 5px 0px;
            margin: 5px 0px;
            width: 100%;
            padding-left: 15px;
        }

        .product-export-item-2 .product-export-content .export-content.export-content-right .categoris li ul li:hover{
            padding: 5px 0px;
            width: 100%;
            padding-left: 15px;
            color: #fff;
            background: #dc3545;
        }
        .product-export-item-2 .product-export-content .export-content.export-content-right .categoris > li > ul li a{
            padding: 5px 0px;
            --bs-text-opacity: 1;
            color: rgba(var(--bs-dark-rgb), var(--bs-text-opacity)) !important;
        }
        .product-export-item-2 .product-export-content .export-content.export-content-right .categoris > li > ul li:hover a{
            text-decoration: underline;
            text-underline-offset: 5px;
            background: #dc3545;
            padding: 5px 0px;
            color: #fff !important;
        }
        .product-export-item-2 .product-export-content .export-content.export-content-right .categoris li ul .active{ 
            background: rgb(16 28 206 / 72%);
            padding: 5px 15px;
            color: #fff !important;
        }

        .product-export-item-2 .product-export-content .export-content.export-content-right .categoris li ul .active a{ 
            color: #fff !important;
        }
        .product-export-item-2 .product-export-content .product-export-items a:hover{
            text-decoration: underline;
            text-underline-offset: 5px;
        }
        .product-export-item-2 .product-export-content .product-export-items .user-info:hover a{
            text-decoration: underline;
            text-underline-offset: 5px;
        }
        .product-export-item-2 .product-export-content .product-export-items .user-info .avatar{
            max-width: 25px; float: left; margin: 3px 5px 0px 0px;
        }
        
        @media only screen and (max-width: 768px){

            .product-export-item-2 .product-main-banner .breadcrumb-nav{
                font-size: 15px !important;
                bottom: -18px;
            }
            .product-export-item-2 .product-export-content {
                padding-top: 25px;
            }
        }
  

    </style>

    <div class="product-main-banner">
        <div class="card">
            <img class="card-img-top" src="<?php echo ROOT_URL;?>content/assets/images/product_banner/shipping.jpg" alt="">
            <div class="overlay"></div>
        </div>
        <nav class="breadcrumb-nav" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a class="text-white" href="<?php echo ROOT_URL;?>">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page"><?php echo (isset($prms_in_view['page_title']) ? ($prms_in_view['page_title']) : ""); ?></li>
            </ol>
        </nav>
    </div>
    <div class="container-fluid">
        <div class="product-export-content">
            <div class="row">
                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12">
                    <div class="product-export-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h5 class=""><a class="text-dark" href="#">Canadian Exporter bale package options (Double Compressed)</a></h5>
                                    <p class="user-info">
                                        <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="Amadeus Bachari">
                                        <span class="text-secondary">by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/grass_bales.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <h3 class="card-title text-uppercase text-danger">60kg full bale</h3>
                                    <ul class="list-unstyled">
                                        <li>
                                            <strong>Raw material:</strong>
                                            <span>big bale 4x4 or 3x4</span>
                                        </li>
                                        <li>
                                            <strong>Dimension:</strong>
                                            <span>21x24x18"</span>
                                        </li>
                                        <li>
                                            <strong>40 HiCube trailer:</strong>
                                            <span>416 bales</span>
                                        </li>
                                        <li>
                                            <strong>40' STD:</strong>
                                            <span>416 bales</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-2">
                                    <a href="#" class="btn btn-outline-primary text-uppercase">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-export-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                        <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h5 class=""><a class="text-dark" href="#">Canadian Exporter bale package options (Double Compressed)</a></h5>
                                    <p class="user-info">
                                        <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="Amadeus Bachari">
                                        <span class="text-secondary">by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/grass_bales-1.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <h3 class="card-title text-uppercase text-danger">60kg full bale</h3>
                                    <ul class="list-unstyled">
                                        <li>
                                            <strong>Raw material:</strong>
                                            <span>big bale 4x4 or 3x4</span>
                                        </li>
                                        <li>
                                            <strong>Dimension:</strong>
                                            <span>21x24x18"</span>
                                        </li>
                                        <li>
                                            <strong>40 HiCube trailer:</strong>
                                            <span>416 bales</span>
                                        </li>
                                        <li>
                                            <strong>40' STD:</strong>
                                            <span>416 bales</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-2">
                                    <a href="#" class="btn btn-outline-primary text-uppercase">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-export-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                        <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h5 class=""><a class="text-dark" href="#">Canadian Exporter bale package options (Double Compressed)</a></h5>
                                    <p class="user-info">
                                        <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="Amadeus Bachari">
                                        <span class="text-secondary">by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/grass_bales-2.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <h3 class="card-title text-uppercase text-danger">60kg full bale</h3>
                                    <ul class="list-unstyled">
                                        <li>
                                            <strong>Raw material:</strong>
                                            <span>big bale 4x4 or 3x4</span>
                                        </li>
                                        <li>
                                            <strong>Dimension:</strong>
                                            <span>21x24x18"</span>
                                        </li>
                                        <li>
                                            <strong>40 HiCube trailer:</strong>
                                            <span>416 bales</span>
                                        </li>
                                        <li>
                                            <strong>40' STD:</strong>
                                            <span>416 bales</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-2">
                                    <a href="#" class="btn btn-outline-primary text-uppercase">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-export-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                        <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h5 class=""><a class="text-dark" href="#">Canadian Exporter bale package options (Double Compressed)</a></h5>
                                    <p class="user-info">
                                        <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="Amadeus Bachari">
                                        <span class="text-secondary">by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/grass_bales-3.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <h3 class="card-title text-uppercase text-danger">60kg full bale</h3>
                                    <ul class="list-unstyled">
                                        <li>
                                            <strong>Raw material:</strong>
                                            <span>big bale 4x4 or 3x4</span>
                                        </li>
                                        <li>
                                            <strong>Dimension:</strong>
                                            <span>21x24x18"</span>
                                        </li>
                                        <li>
                                            <strong>40 HiCube trailer:</strong>
                                            <span>416 bales</span>
                                        </li>
                                        <li>
                                            <strong>40' STD:</strong>
                                            <span>416 bales</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-2">
                                    <a href="#" class="btn btn-outline-primary text-uppercase">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-export-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h5 class=""><a class="text-dark" href="#">Canadian Exporter bale package options (Double Compressed)</a></h5>
                                    <p class="user-info">
                                        <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="Amadeus Bachari">
                                        <span class="text-secondary">by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/grass_bales-5.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <h3 class="card-title text-uppercase text-danger">60kg full bale</h3>
                                    <ul class="list-unstyled">
                                        <li>
                                            <strong>Raw material:</strong>
                                            <span>big bale 4x4 or 3x4</span>
                                        </li>
                                        <li>
                                            <strong>Dimension:</strong>
                                            <span>21x24x18"</span>
                                        </li>
                                        <li>
                                            <strong>40 HiCube trailer:</strong>
                                            <span>416 bales</span>
                                        </li>
                                        <li>
                                            <strong>40' STD:</strong>
                                            <span>416 bales</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-2">
                                    <a href="#" class="btn btn-outline-primary text-uppercase">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div> 
                    <div class="product-export-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h5 class=""><a class="text-dark" href="#">Canadian Exporter bale package options (Double Compressed)</a></h5>
                                    <p class="user-info">
                                        <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="Amadeus Bachari">
                                        <span class="text-secondary">by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/grass_bales-4.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <h3 class="card-title text-uppercase text-danger">60kg full bale</h3>
                                    <ul class="list-unstyled">
                                        <li>
                                            <strong>Raw material:</strong>
                                            <span>big bale 4x4 or 3x4</span>
                                        </li>
                                        <li>
                                            <strong>Dimension:</strong>
                                            <span>21x24x18"</span>
                                        </li>
                                        <li>
                                            <strong>40 HiCube trailer:</strong>
                                            <span>416 bales</span>
                                        </li>
                                        <li>
                                            <strong>40' STD:</strong>
                                            <span>416 bales</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-2">
                                    <a href="#" class="btn btn-outline-primary text-uppercase">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                    <div class="export-content export-content-right">
                        <div class="card border-0">
                            <div class="card-header border-0 bg-transparent">
                                <ul class="list-unstyled categoris">
                                    <li><h3>Categoris <span class="fa fa-angle-down" aria-hidden="true"></span></h3></li>
                                    <li>
                                        <ul class="list-unstyled">
                                            <!-- <li class="<?php echo $_SESSION["current_method"] == "factories" ? "active" : ""; ?>"><a href="<?php echo ROOT_URL?>export/factories/">Export Facilities</a></li> -->
                                            <li class="<?php echo $_SESSION["current_method"] == "packaging" ? "active" : ""; ?>"><a href="<?php echo ROOT_URL?>export/packaging/">Packing & Shipping</a></li>
                                            <li class="<?php echo $_SESSION["current_method"] == "quality" ? "active" : ""; ?>"><a href="<?php echo ROOT_URL?>export/quality/">Quality Control</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="card-title pb-3 mb-3 border-bottom">
                                    <div class="input-group">
                                        <input type="text" class="form-control focus-ring focus-ring-light rounded-0" name="" value="" placeholder="Search">
                                        <div class="input-group-append ms-2">
                                            <button type="submit" name="" class="btn btn-danger input-group-text rounded-0">Search</button>
                                        </div>
                                    </div>
                                </div>
                                <h4 class="card-title featured-posts">Featured Posts</h4>
                                <div class="media">
                                    <div class="media-left">
                                        <a href="">
                                            <img class="media-object" src="<?php echo ROOT_URL;?>content/assets/images/user_by/grass_bales.jpg">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <a href="#" class="text-dark">
                                            <h5 class="media-heading">Canadian Exporter bale package options (Double Compressed)</h5>
                                        </a>
                                        <p class="posted-date p-0">
                                            <span class="text-secondary">Posted on</span> 
                                            <span class="text-dark"><?php echo date("F m y");?></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="media">
                                    <div class="media-left">
                                        <a href="">
                                            <img class="media-object" src="<?php echo ROOT_URL;?>content/assets/images/user_by/grass_bales-1.jpg">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <a href="#" class="text-dark">
                                            <h5 class="media-heading">Canadian Exporter bale package options (Double Compressed)</h5>
                                        </a>
                                        <p class="posted-date p-0">
                                            <span class="text-secondary">Posted on</span> 
                                            <span class="text-dark"><?php echo date("F m y");?></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="media">
                                    <div class="media-left">
                                        <a href="">
                                            <img class="media-object" src="<?php echo ROOT_URL;?>content/assets/images/user_by/grass_bales-2.jpg">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <a href="#" class="text-dark">
                                            <h5 class="media-heading">Canadian Exporter bale package options (Double Compressed)</h5>
                                        </a>
                                        <p class="posted-date p-0">
                                            <span class="text-secondary">Posted on</span> 
                                            <span class="text-dark"><?php echo date("F m y");?></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="media">
                                    <div class="media-left">
                                        <a href="">
                                            <img class="media-object" src="<?php echo ROOT_URL;?>content/assets/images/user_by/grass_bales-3.jpg">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <a href="#" class="text-dark">
                                            <h5 class="media-heading">Canadian Exporter bale package options (Double Compressed)</h5>
                                        </a>
                                        <p class="posted-date p-0">
                                            <span class="text-secondary">Posted on</span> 
                                            <span class="text-dark"><?php echo date("F m y");?></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="media">
                                    <div class="media-left">
                                        <a href="">
                                            <img class="media-object" src="<?php echo ROOT_URL;?>content/assets/images/user_by/grass_bales-5.jpg">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <a href="#" class="text-dark">
                                            <h5 class="media-heading">Canadian Exporter bale package options (Double Compressed)</h5>
                                        </a>
                                        <p class="posted-date p-0">
                                            <span class="text-secondary">Posted on</span> 
                                            <span class="text-dark"><?php echo date("F m y");?></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="media">
                                    <div class="media-left">
                                        <a href="">
                                            <img class="media-object" src="<?php echo ROOT_URL;?>content/assets/images/user_by/grass_bales-4.jpg">
                                        </a>
                                    </div>
                                    <div class="media-body">
                                        <a href="#" class="text-dark">
                                            <h5 class="media-heading">Canadian Exporter bale package options (Double Compressed)</h5>
                                        </a>
                                        <p class="posted-date p-0">
                                            <span class="text-secondary">Posted on</span> 
                                            <span class="text-dark"><?php echo date("F m y");?></span>
                                        </p>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!------End off product export content------>
    </div><!------End off container-fluid------>
</section><!------End off product export item 2------>