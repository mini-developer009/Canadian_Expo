<section class="product-blog-item-1">
   
    
    <style>
        .product-blog-item-1{
            padding: 50px 0px 0px;
        }

        .product-blog-item-1 .product-main-banner{
            position: relative;
        }
        .product-blog-item-1 .product-main-banner .card .overlay{
            width: 100%;
            height: 100%;
            position: absolute;
            background: rgb(4 62 254 / 28%);
            left: 0;
            right: 0;
            bottom: 0;

        }
        .product-blog-item-1 .product-main-banner .breadcrumb-nav{
            margin-top: 1rem;
            padding: 1rem;
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            font-size: 50px;
        }
        .product-blog-item-1 .product-main-banner .breadcrumb-nav .breadcrumb{
            --bs-breadcrumb-divider-color: var(--bs-white);
        }

        .product-blog-item-1 .product-blog-content{
            padding-top: 50px;
            position: sticky;
            top: 50px;

        }
        .product-blog-item-1 .product-blog-content .product-blog-items{
            margin-bottom: 1rem;
            width: 100%;
        }
    </style>

    <div class="product-main-banner">
        <div class="card">
            <img class="card-img-top" src="<?php echo ROOT_URL;?>content/assets/images/product_banner/blog_banner.jpg" alt="">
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
        <div class="product-blog-content">
            <div class="row">
                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12">
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Wouldn’t you want to know some more about pulses?</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/red-beans-pulses.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">As humans, it is a popular saying that health is wealth. Rightly said isn’t?</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Some of the healthiest legumes you can enjoy</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/some-healthy-legumes-enjoy.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">Lentils should be a staple in everyone’s diet, low in calories and very high in nutrition…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Legumes are comprised of pulses and lentils</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/legumes-compromise-lentil-pulses.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">We all want to live well and have a healthy life, don’t we? Yes, we all…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Garbanzo beans: the darlings your body needs</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/your-body-needs-garbanzo-beans.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">While many of us would eat for the delicacy, there is a lot more food can…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Cooking and preservation of your pulses</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/cooking-preservation-your-pulses.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">Traditionally, very few meals can promise you as much powerful load of vital proteins as much…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Pulse flours a great addition for gluten-free foods</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/pulse-flours-gluten-free-foods.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">In our world today, it is right that we are placing a deserved quantity of emphasis…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Canadian Cranberry beans: A delicacy you shouldn’t be missing</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/canadian-cranberry-beans.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">While many of us would eat for the delicacy, there is a lot more food can…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Market News: U.S. soybean stocks restrict rising canola futures</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/us-soybean-stocks.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">On the ICE Futures Canada platform, canola contracts spiked up to its peak in recent months…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>India further increases import tariff on chickpea to 40%</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/india-chickpea-import-tariff-increases.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">India is stuffing more instability and uncertainty into the international chickpea market. While many exporters are…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Knowing your Pulses and Cereals Better</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/know-pulses-better.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">While commonly encompassed in the grain family, cereals and pulses share notable differences. Generally, grains are…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Identifying between Lentils and Split Peas</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/lentils-and-split-peas.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">Lentils and split peas hail from the general family of legumes. However looking deeper, we see…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Do you want your party to be a success? Include lentils in the menu!</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/lentils-foods-recipe.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">This past week-end I hosted my sister’s birthday party. While I was making the list of…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Canadian Grain Exports not Facing Crisis as Rumored</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/canadian-grain-exports-crisis.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">For some time, the general misconception circling around is that grain exports in Canada are suffering…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Some Tips on how to Multiply your Soybeans Harvest</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/soybeans-harvest.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">The ultimate joy of every farmer is a successful harvest. It is the deserved ending after…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>How you can Control the Effect of a Virus Attack on your Pulses</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/virus-attack-on-pulses.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">Pulses have come to establish themselves as staple meals for many across several cultures of the…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>India Unleashes 30 Percent Tariffs on Imports of Chickpeas and Lentils</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/indian-chickpeas-tariff.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">For some time now, lentil exporters, as well as the exporters of chickpeas, have been wailing…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>A Subtle Introduction to Bean Farming</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/bean-farming.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">Who doesn’t know about beans? Beans, without doubt, fill into that category of meals that have…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Some Destructive Insects you are Right to Fear as a Farmer</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/destructive-insects-in-farms.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">Butterflies are lovely romantic insects that get us tingling with the feeling of love. But the…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Pulses From An Indian Perspective And Health Benefits</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/pulses-perspective-health-benefits.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">Pulses are universal, there are meals various cultures and people resort to for their assured and…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Shouldn’t more people be adopting pulses into their meals?</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/adopting-pulses-into-meals.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">Before last year, pulses weren’t necessarily enjoying the amount of attention they should be receiving globally….</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-blog-items">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class=""><a class="text-dark" href="#"><span>Why you should be Eating more Kidney Beans</span></a></h4>
                                    <p class="user-info">
                                        <span class="fa fa-user text-secondary pl-2" aria-hidden="true"> by</span>
                                        <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                        <span class="dete-time text-secondary pl-2">Posted on <span class="text-dark"><?php echo date("F m y");?></span></span>
                                    </p>
                                </div>
                                <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/nutritional-vehemence-of-kidney-beans.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                <div class="card-body">
                                    <a href="#">
                                        <p class="card-text text-dark">Butterflies are lovely romantic insects that get us tingling with the feeling of love. But the…</p>
                                    </a>
                                
                                </div>
                                <div class="card-footer bg-transparent border-0 mb-3">
                                    <a href="#" class="btn btn-outline-primary text-uppercase px-3">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                    <style>
                        .blog-content.blog-content-right{
                            position: sticky !important;
                            top: 50px;
                        }
                        .blog-content.blog-content-right .featured-posts{
                            border-bottom: 2px solid #ff0000;
                        }
                        .blog-content.blog-content-right .media {
                            margin-top: 15px;
                            display: flex;
                            border-bottom: 2px dotted #ddd;
                        }
                        .blog-content.blog-content-right .media-body {
                            width: 100%;
                            margin-bottom: 1rem;
                            margin-left: 1rem !important;
                        }
                        .blog-content.blog-content-right .media-left{
                            flex-shrink: 0 !important;
                            max-width: 100px;
                            height: 100px;
                        }
                        .blog-content.blog-content-right .media-object {
                            display: block;
                            max-width: 100%;
                            height: 100%;
                            padding: 2px;
                            border-radius: 3px;
                            border: 1px solid #ddd;
                          

                        }
                        .media-heading {
                            margin-top: 0.5rem;
                            margin-bottom: 5px;
                        }
                        
                        /* .media-body .media-left {
                            display: table-cell;
                            vertical-align: top;
                        } */

                        /* .media-body .media-left, .media-right {
                            display: table-cell;
                            vertical-align: top;
                        } */

                        /* .media-left, .media>.pull-left {
                            padding-right: 10px;
                        } */
                    </style>
                    <div class="blog-content blog-content-right">
                        <div class="card border-0">
                            <div class="card-header border-0 bg-transparent">
                                <h4 class=""><a class="text-dark" href="#"><span>About Canadian Exporter</span></a></h4>
                                <p>We are a Canadian exporting company that securely delivers grains and pulses to buyers worldwide. We establish and value long-term relationship with our buyers and producers.</p>
                                
                            </div>
                            <div class="card-body">
                                <div class="card-title pb-3 mb-3 border-bottom">
                                    <div class="input-group">
                                        <input type="text" class="form-control focus-ring focus-ring-light rounded-0" name="" value="" placeholder="Search">
                                        <div class="input-group-append pr-2">
                                            <button type="submit" name="" class="btn btn-info input-group-text rounded-0">Search</button>
                                        </div>
                                    </div>
                                </div>
                                <h4 class="card-title featured-posts">Featured Posts</h4>
                                <div class="media">
                                    <div class="media-left">
                                        <a href="">
                                            <img class="media-object" src="<?php echo ROOT_URL;?>content/assets/images/user_by/red-beans-pulses.jpg">
                                        </a>
                                        
                                    </div>
                                    <div class="media-body">
                                        <a href="#" class="text-dark">
                                            <h5 class="media-heading">Wouldn’t you want to know some more about pulses?</h5>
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
                                            <img class="media-object" src="<?php echo ROOT_URL;?>content/assets/images/user_by/some-healthy-legumes-enjoy.jpg">
                                        </a>
                                        
                                    </div>
                                    <div class="media-body">
                                        <a href="#" class="text-dark">
                                            <h5 class="media-heading">Some of the healthiest legumes you can enjoy</h5>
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
                                            <img class="media-object" src="<?php echo ROOT_URL;?>content/assets/images/user_by/legumes-compromise-lentil-pulses.jpg">
                                        </a>
                                        
                                    </div>
                                    <div class="media-body">
                                        <a href="#" class="text-dark">
                                            <h5 class="media-heading">Legumes are comprised of pulses and lentils</h5>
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
                                            <img class="media-object" src="<?php echo ROOT_URL;?>content/assets/images/user_by/red-beans-pulses.jpg">
                                        </a>
                                        
                                    </div>
                                    <div class="media-body">
                                        <a href="#" class="text-dark">
                                            <h5 class="media-heading">Garbanzo beans: the darlings your body needs</h5>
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
                                            <img class="media-object" src="<?php echo ROOT_URL;?>content/assets/images/user_by/red-beans-pulses.jpg">
                                        </a>
                                        
                                    </div>
                                    <div class="media-body">
                                        <a href="#" class="text-dark">
                                            <h5 class="media-heading">Cooking and preservation of your pulses</h5>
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
                                            <img class="media-object" src="<?php echo ROOT_URL;?>content/assets/images/user_by/red-beans-pulses.jpg">
                                        </a>
                                        
                                    </div>
                                    <div class="media-body">
                                        <a href="#" class="text-dark">
                                            <h5 class="media-heading">Pulse flours a great addition for gluten-free foods</h5>
                                        </a>
                                        <p class="posted-date p-0">
                                            <span class="text-secondary">Posted on</span> 
                                            <span class="text-dark"><?php echo date("F m y");?></span>
                                        </p>
                                    </div>
                                </div>
                                
                                <!-- <div class="d-flex py-1">
                                    <div class="flex-shrink-0">
                                        <img src="<?php echo ROOT_URL;?>content/assets/images/user_by/red-beans-pulses.jpg" style="max-width: 100px; height: 100px;" alt="">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="posted-date p-0 text-secondary">Posted on <span class="text-dark"><?php echo date("F m y");?></span></div>
                                        <p>Wouldn’t you want to know some more about pulses? </p>    
                                    </div>
                                </div>
                                <div class="d-flex py-1">
                                    <div class="flex-shrink-0">
                                        <img src="<?php echo ROOT_URL;?>content/assets/images/user_by/red-beans-pulses.jpg" style="max-width: 100px; height: 100px;" alt="">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="posted-date p-0 text-secondary">Posted on <span class="text-dark"><?php echo date("F m y");?></span></div>
                                        <p>Wouldn’t you want to know some more about pulses? </p>    
                                    </div>
                                </div>
                                <div class="d-flex py-1">
                                    <div class="flex-shrink-0">
                                        <img src="<?php echo ROOT_URL;?>content/assets/images/user_by/red-beans-pulses.jpg" style="max-width: 100px; height: 100px;" alt="">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="posted-date p-0 text-secondary">Posted on <span class="text-dark"><?php echo date("F m y");?></span></div>
                                        <p>Wouldn’t you want to know some more about pulses? </p>    
                                    </div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>