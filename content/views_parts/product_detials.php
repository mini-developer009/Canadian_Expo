<section class="product-details-item-2">
   
    
    <style>
        .product-details-item-2{
            padding: 50px 0px 0px;
        }

        .product-details-item-2 .product-main-banner{
            position: relative;
        }
        .product-details-item-2 .product-main-banner .card .overlay{
            width: 100%;
            height: 100%;
            position: absolute;
            background: rgb(4 62 254 / 28%);
            left: 0;
            right: 0;
            bottom: 0;

        }
        .product-details-item-2 .product-main-banner .breadcrumb-nav{
            margin-top: 1rem;
            padding: 1rem;
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            font-size: 50px;
        }
        .product-details-item-2 .product-main-banner .breadcrumb-nav .breadcrumb{
            --bs-breadcrumb-divider-color: var(--bs-white);
        }

        .product-details-item-2 .product-details-content{
            padding-top: 50px;
            position: sticky;
            top: 50px;

        }
        .product-details-item-2 .product-details-content .product-details-items{
            margin-bottom: 1rem;
            width: 100%;
        }

        .product-details-item-2 .product-details-content .product-details-items .heading-card a{
            text-transform: uppercase;
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .product-details-item-2 .product-details-content .details-content.details-content-right{
            position: sticky !important;
            top: 50px;
        }
        .product-details-item-2 .product-details-content .details-content.details-content-right .featured-posts{
            border-bottom: 2px solid #ff0000;
        }
        .product-details-item-2 .product-details-content .details-content.details-content-right .media {
            margin-top: 15px;
            display: flex;
            border-bottom: 2px dotted #ddd;
        }
        .product-details-item-2 .product-details-content .details-content.details-content-right .media-body {
            width: 100%;
            margin-bottom: 1rem;
            margin-left: 1rem !important;
        }
        .product-details-item-2 .product-details-content .details-content.details-content-right .media-left{
            flex-shrink: 0 !important;
            max-width: 100px;
            height: 100px;
            margin-bottom: 1rem;
        }
        .product-details-item-2 .product-details-content .details-content.details-content-right .media-object {
            display: block;
            max-width: 100%;
            height: 100%;
            padding: 2px;
            border-radius: 3px;
            border: 1px solid #ddd;
            

        }
        .product-details-item-2 .product-details-content .details-content.details-content-right .media-body .media-heading {
            margin-top: 0rem;
            margin-bottom: 5px;
        }

        .product-details-item-2 .product-details-content .details-content.details-content-right .categoris{
            border-bottom: 1px solid #ddd;
            overflow: auto;
            height: 250px;
            scrollbar-width: none;
        }
        .product-details-item-2 .product-details-content .details-content.details-content-right .categoris li ul li{
            padding: 5px 0px;
            margin: 5px 0px;
            width: 100%;
            padding-left: 15px;
        }

        .product-details-item-2 .product-details-content .details-content.details-content-right .categoris li ul li:hover{
            padding: 5px 0px;
            width: 100%;
            padding-left: 15px;
            color: #fff;
            background: #dc3545;
        }
        .product-details-item-2 .product-details-content .details-content.details-content-right .categoris > li > ul li a{
            padding: 5px 0px;
            --bs-text-opacity: 1;
            color: rgba(var(--bs-dark-rgb), var(--bs-text-opacity)) !important;
        }
        .product-details-item-2 .product-details-content .details-content.details-content-right .categoris > li > ul li:hover a{
            text-decoration: underline;
            text-underline-offset: 5px;
            background: #dc3545;
            padding: 5px 0px;
            color: #fff !important;
        }
        .product-details-item-2 .product-details-content .details-content.details-content-right .categoris li ul .active{ 
            background: rgb(16 28 206 / 72%);
            padding: 5px 15px;
            color: #fff !important;
        }

        .product-details-item-2 .product-details-content .details-content.details-content-right .categoris li ul .active a{ 
            color: #fff !important;
        }
        .product-details-item-2 .product-details-content .product-details-items a:hover{
            text-decoration: underline;
            text-underline-offset: 5px;
        }
        .product-details-item-2 .product-details-content .product-details-items .user-info:hover a{
            text-decoration: underline;
            text-underline-offset: 5px;
        }
        .product-details-item-2 .product-details-content .product-details-items .user-info .avatar{
            max-width: 25px; float: left; margin: 3px 5px 0px 0px;
        }
        
        @media only screen and (max-width: 768px){

            .product-details-item-2 .product-main-banner .breadcrumb-nav{
                font-size: 15px !important;
                bottom: -18px;
            }
            .product-details-item-2 .product-details-content {
                padding-top: 25px;
            }
        }
  

    </style>

    <div class="product-main-banner">
        <div class="card">
            <!-- <img class="card-img-top" src="<?php echo ROOT_URL;?>content/assets/images/product_banner/blog_banner.jpg" alt=""> -->
            <img class="card-img-top" src="<?php echo ROOT_URL. 'content/assets/images/product_banner/'. $this->active_feature;?>" alt="">
            <div class="overlay"></div>
        </div>
        <nav class="breadcrumb-nav" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a class="text-white" href="<?php echo ROOT_URL;?>">Home</a></li>
                <!-- <li class="breadcrumb-item active text-white" aria-current="page"><?php echo (isset($prms_in_view['page_title']) ? ($prms_in_view['page_title']) : ""); ?></li> -->
                <li class="breadcrumb-item active text-white" aria-current="page"><?php echo $this->active_name;?></li>
                
            </ol>
        </nav>
    </div>
    <div class="container-fluid">
        <div class="product-details-content">
            <div class="row">
                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12">
                    <?php foreach($this->product_details as $product_details){?> 
                        <div class="product-details-items">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header border-0 bg-transparent">
                                        <h5 class="heading-card"><a class="text-dark" href="<?php echo ROOT_URL.'product/order_form/'.$product_details['id'].'/';?>"><?php echo $product_details['title']?></a></h5>
                                        <div class="user-info">
                                            <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="<?php echo $product_details['user_name'];?>">
                                            <span class="text-secondary">by</span>
                                            <a href="<?php echo ROOT_URL.'product/order_form/'.$product_details['id'].'/';?>"><span class="user-name px-2"><?php echo $product_details['user_name'];?></span></a>
                                            <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F j, Y", strtotime($product_details['stamp']));?></span></span>
                                        </div>
                                    </div>
                                    <a href="<?php echo ROOT_URL.'product/order_form/'.$product_details['id'].'/';?>"><img src="<?php echo ROOT_URL.'content/assets/images/user_by/'.$product_details['feature_image_name'];?>" alt="" class="card-img-top rounded-top-0"></a>
                                    <div class="card-body">
                                        <a href="<?php echo ROOT_URL.'product/order_form/'.$product_details['id'].'/';?>">
                                            <p class="card-text text-dark"><?php echo $product_details['description'];?></p>
                                        </a>
                                    
                                    </div>
                                    <div class="card-footer bg-transparent border-0 mb-2">
                                        <a href="<?php echo ROOT_URL.'product/order_form/'.$product_details['id'].'/';?>" class="btn btn-outline-primary text-uppercase">Order Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                    <div class="details-content details-content-right">
                        <div class="card border-0">
                            <div class="card-header border-0 bg-transparent">
                                <ul class="list-unstyled categoris">
                                    <li><h3>Categoris <span class="fa fa-angle-down" aria-hidden="true"></span></h3></li>
                                    <li>
                                        <ul class="list-unstyled">
                                            <?php foreach($this->product_category as $product_category){?> 
                                                <li class="<?php echo $_SESSION["current_method"] == "details" ? "active" : ""; ?>"><a href="<?php echo ROOT_URL.'product/details/'.$product_category['id'].'/'.preg_replace('/\s+/', '_',$product_category['name']);?>"><?php echo $product_category['name'];?></a></li>
                                            <?php } ?>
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
                                <?php foreach($this->product_details as $product_count){ 
                                    if(count($product_count) > 3){ ?>
                                        <div class="media">
                                            <div class="media-left">
                                                <a href="<?php echo ROOT_URL.'product/order_form/'. $product_count['id'].'/';?>">
                                                    <img class="media-object" src="<?php echo ROOT_URL.'content/assets/images/user_by/'.$product_count['feature_image_name'];?>">
                                                </a>
                                            </div>
                                            <div class="media-body">
                                                <a href="<?php echo ROOT_URL.'product/order_form/'. $product_count['id'].'/';?>" class="text-dark">
                                                    <h5 class="media-heading"><?php echo $product_count['title'];?></h5>
                                                </a>
                                                <p class="posted-date p-0">
                                                    <span class="text-secondary">Posted on</span> 
                                                    <span class="text-dark"><?php echo date("F j, Y", strtotime($product_count['stamp']));?></span>
                                                </p>
                                            </div>
                                        </div>
                                <?php } }?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!------End off product details content------>
    </div><!------End off container-fluid------>
</section><!------End off product details item 2------>







