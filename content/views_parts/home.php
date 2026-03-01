<?php foreach($this->product_group_list as $product_group_list){ ?>

    <section class="product-home-item-2 section-bg-light">
        <div class="container-fluid px-md-5">
            <div class="heading mb-4">
                <h4 class="heading-title brand-deep-blue"><?php echo $product_group_list['name']?></h4>
                <div class="heading-group">
                    <span class="heading-group-append"></span>
                </div>
            </div>
            
            <div class="product-home-content">
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="owl-carousel owl-theme">
                            
                            <?php foreach($product_group_list['product_category_list'] as $category_product ){ ?>
                                <div class="item h-100">
                                    <div class="product-items h-100">
                                        <div class="card reveal-card h-100 d-flex flex-column">
                                            
                                            <div class="card-header border-0 bg-transparent">
                                                <h5 class="heading-card">
                                                    <a class="product-title-link" href="<?php echo ROOT_URL .'product/details/'.$category_product['id'].'/'.preg_replace('/\s+/', '_',$category_product['name']).'/';?>">
                                                        <?php echo $category_product['name']?>
                                                    </a>
                                                </h5>
                                                <div class="user-info">
                                                    <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="<?php echo $category_product['user_name'];?>">
                                                    <span class="text-secondary" style="font-size: 13px;">by</span>
                                                    <a class="author-link" href="<?php echo ROOT_URL .'product/details/'.$category_product['id'].'/'. preg_replace('/\s+/', '_',$category_product['name']).'/';?>">
                                                        <?php echo $category_product['user_name'];?>
                                                    </a>
                                                    <br>
                                                    <span class="dete-time text-secondary" style="font-size: 11px;">Posted on  
                                                        <span class="text-dark font-weight-bold"><?php echo date("F j, Y", strtotime($category_product['stamp']));?></span>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="img-wrapper">
                                                <a href="<?php echo ROOT_URL .'product/details/'.$category_product['id'].'/'.preg_replace('/\s+/', '_',$category_product['name']).'/';?>">
                                                    <img src="<?php echo ROOT_URL.'content/assets/images/user_by/'.$category_product['card_image_name'];?>" alt="" class="card-img-top rounded-0">
                                                </a>
                                            </div>

                                            <div class="card-body flex-grow-1">
                                                <p class="card-text text-dark-gray">
                                                    <?php echo $category_product['desc_sort'];?>
                                                </p>
                                            </div>

                                            <div class="card-footer bg-transparent text-center border-0 mb-3 mt-auto">
                                                <a href="<?php echo ROOT_URL .'product/details/'.$category_product['id'].'/'.preg_replace('/\s+/', '_',$category_product['name']).'/';?>" class="btn btn-brand-red btn-sm text-uppercase px-4 py-2">
                                                    Read More
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php } ?>

<style>
/* ========================================= */
/* --- COLOR PATTERN & ALIGNMENT FIXES ---   */
/* ========================================= */

.section-bg-light {
    background-color: #F8F9FA; /* Very Light Gray */
    padding: 60px 0;
}

.brand-deep-blue {
    color: #1A237E; /* Deep Blue */
    font-weight: 700;
}

/* Fix for equal row height */
.owl-stage {
    display: flex;
}

.product-items .card {
    background-color: #ffffff;
    border: none;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.06);
    /* Standardizing heights */
    height: 100%; 
    display: flex;
    flex-direction: column;
}

/* Fix for uneven images */
.img-wrapper {
    height: 200px;
    overflow: hidden;
    background: #eee;
}

.img-wrapper img {
    height: 100%;
    width: 100%;
    object-fit: cover; /* Prevents stretching and ensures same aspect ratio */
}

/* Standardizing the Card Body text area */
.card-body {
    display: -webkit-box;
    -webkit-line-clamp: 4; /* Limits text to 4 lines to keep rows even */
    -webkit-box-orient: vertical;
    overflow: hidden;
    padding: 1.25rem;
}

.card-text {
    color: #333333; /* Dark Gray Text */
    font-size: 14px;
}

.product-title-link {
    color: #1A237E !important; /* Deep Blue */
    font-weight: 700;
    text-decoration: none;
}

.btn-brand-red {
    color: #C62828; /* Muted Red Accent */
    border: 2px solid #C62828;
    border-radius: 30px;
    background: transparent;
    transition: all 0.3s;
}

.btn-brand-red:hover {
    background-color: #C62828;
    color: #ffffff;
}

/* Scroll Animation */
.reveal-card {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s ease-out;
}

.reveal-card.visible {
    opacity: 1;
    transform: translateY(0);
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const cards = document.querySelectorAll('.reveal-card');
    const revealOnScroll = () => {
        const triggerBottom = window.innerHeight * 0.9;
        cards.forEach(card => {
            if (card.getBoundingClientRect().top < triggerBottom) {
                card.classList.add('visible');
            }
        });
    }
    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll();
});
</script>


<!-- <section class="product-home-item-2">
    <div class="container-fluid">
        <div class="heading">
            <h1 class="heading-title"><?php echo $product_group_list['name']?></h1>
            <div class="heading-group">
                <span class="heading-group-append"></span>
            </div>
        </div>
        <div class="product-home-content">
            <div class="row">
                <div class="col-md-12 col-md-12 col-md-12 col-sm-12">
                    <div class="owl-carousel owl-theme">
                        <?php foreach($product_group_list['product_category_list'] as $category_product )?>
                        <div class="item">
                            <div class="product-items">
                                <div class="card">
                                    <div class="card-header border-0 bg-transparent">
                                        <h5 class="heading-card"><a class="text-dark" href="<?php echo ROOT_URL?>product/1/Beans/"><?php echo $category_product['name']?></a></h5>
                                        <div class="user-info">
                                            <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="Amadeus Bachari">
                                            <span class="text-secondary">by</span>
                                            <a href="<?php echo ROOT_URL?>product/1/Beans/">Amadeus Bachari</a>
                                            <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F m y");?></span></span>
                                        </div>
                                    </div>
                                    <a href="<?php echo ROOT_URL?>product/1/Beans/"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/bean-farming.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                    <div class="card-body">
                                        <p class="card-text text-monospace">Large number of varieties, kidney-shaped with a deep glossy red color (dark red kidneys) or deep glossy pink color (light red kidneys). They are smoother in taste and texture than the dark red kidney bean. This red bean is popular in the Caribbean region, where they are normally served with rice.</p>
                                    </div>
                                    <div class="card-footer bg-transparent text-center border-0 mb-2">
                                        <a href="<?php echo ROOT_URL?>product/1/Beans/" class="btn btn-outline-primary btn-sm text-uppercase">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="product-items">
                                <div class="card">
                                    <div class="card-header border-0 bg-transparent">
                                        <h5 class="heading-card"><a class="text-dark" href="<?php echo ROOT_URL?>product/1/Beans/">Beans</a></h5>
                                        <div class="user-info">
                                            <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="Amadeus Bachari">
                                            <span class="text-secondary">by</span>
                                            <a href="<?php echo ROOT_URL?>product/1/Beans/">Amadeus Bachari</a>
                                            <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F m y");?></span></span>
                                        </div>
                                    </div>
                                    <a href="<?php echo ROOT_URL?>product/1/Beans/"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/bean-farming.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                    <div class="card-body">
                                        <p class="card-text text-monospace">Large number of varieties, kidney-shaped with a deep glossy red color (dark red kidneys) or deep glossy pink color (light red kidneys). They are smoother in taste and texture than the dark red kidney bean. This red bean is popular in the Caribbean region, where they are normally served with rice.</p>
                                    </div>
                                    <div class="card-footer bg-transparent text-center border-0 mb-2">
                                        <a href="<?php echo ROOT_URL?>product/1/Beans/" class="btn btn-outline-primary btn-sm text-uppercase">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="product-items">
                                <div class="card">
                                    <div class="card-header border-0 bg-transparent">
                                        <h5 class="heading-card"><a class="text-dark" href="<?php echo ROOT_URL?>product/1/Beans/">Beans</a></h5>
                                        <div class="user-info">
                                            <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="Amadeus Bachari">
                                            <span class="text-secondary">by</span>
                                            <a href="<?php echo ROOT_URL?>product/1/Beans/">Amadeus Bachari</a>
                                            <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F m y");?></span></span>
                                        </div>
                                    </div>
                                    <a href="<?php echo ROOT_URL?>product/1/Beans/"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/bean-farming.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                    <div class="card-body">
                                        <p class="card-text text-monospace">Large number of varieties, kidney-shaped with a deep glossy red color (dark red kidneys) or deep glossy pink color (light red kidneys). They are smoother in taste and texture than the dark red kidney bean. This red bean is popular in the Caribbean region, where they are normally served with rice.</p>
                                    </div>
                                    <div class="card-footer bg-transparent text-center border-0 mb-2">
                                        <a href="<?php echo ROOT_URL?>product/1/Beans/" class="btn btn-outline-primary btn-sm text-uppercase">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="product-items">
                                <div class="card">
                                    <div class="card-header border-0 bg-transparent">
                                        <h5 class="heading-card"><a class="text-dark" href="<?php echo ROOT_URL?>product/1/Beans/">Beans</a></h5>
                                        <div class="user-info">
                                            <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="Amadeus Bachari">
                                            <span class="text-secondary">by</span>
                                            <a href="<?php echo ROOT_URL?>product/1/Beans/">Amadeus Bachari</a>
                                            <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F m y");?></span></span>
                                        </div>
                                    </div>
                                    <a href="<?php echo ROOT_URL?>product/1/Beans/"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/bean-farming.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                    <div class="card-body">
                                        <p class="card-text text-monospace">Large number of varieties, kidney-shaped with a deep glossy red color (dark red kidneys) or deep glossy pink color (light red kidneys). They are smoother in taste and texture than the dark red kidney bean. This red bean is popular in the Caribbean region, where they are normally served with rice.</p>
                                    </div>
                                    <div class="card-footer bg-transparent text-center border-0 mb-2">
                                        <a href="<?php echo ROOT_URL?>product/1/Beans/" class="btn btn-outline-primary btn-sm text-uppercase">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="product-items">
                                <div class="card">
                                    <div class="card-header border-0 bg-transparent">
                                        <h5 class="heading-card"><a class="text-dark" href="<?php echo ROOT_URL?>product/1/Beans/">Beans</a></h5>
                                        <div class="user-info">
                                            <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="Amadeus Bachari">
                                            <span class="text-secondary">by</span>
                                            <a href="<?php echo ROOT_URL?>product/1/Beans/">Amadeus Bachari</a>
                                            <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F m y");?></span></span>
                                        </div>
                                    </div>
                                    <a href="<?php echo ROOT_URL?>product/1/Beans/"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/bean-farming.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                    <div class="card-body">
                                        <p class="card-text text-monospace">Large number of varieties, kidney-shaped with a deep glossy red color (dark red kidneys) or deep glossy pink color (light red kidneys). They are smoother in taste and texture than the dark red kidney bean. This red bean is popular in the Caribbean region, where they are normally served with rice.</p>
                                    </div>
                                    <div class="card-footer bg-transparent text-center border-0 mb-2">
                                        <a href="<?php echo ROOT_URL?>product/1/Beans/" class="btn btn-outline-primary btn-sm text-uppercase">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="product-items">
                                <div class="card">
                                    <div class="card-header border-0 bg-transparent">
                                        <h5 class="heading-card"><a class="text-dark" href="<?php echo ROOT_URL?>product/1/Beans/">Beans</a></h5>
                                        <div class="user-info">
                                            <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="Amadeus Bachari">
                                            <span class="text-secondary">by</span>
                                            <a href="<?php echo ROOT_URL?>product/1/Beans/">Amadeus Bachari</a>
                                            <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F m y");?></span></span>
                                        </div>
                                    </div>
                                    <a href="<?php echo ROOT_URL?>product/1/Beans/"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/bean-farming.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                    <div class="card-body">
                                        <p class="card-text text-monospace">Large number of varieties, kidney-shaped with a deep glossy red color (dark red kidneys) or deep glossy pink color (light red kidneys). They are smoother in taste and texture than the dark red kidney bean. This red bean is popular in the Caribbean region, where they are normally served with rice.</p>
                                    </div>
                                    <div class="card-footer bg-transparent text-center border-0 mb-2">
                                        <a href="<?php echo ROOT_URL?>product/1/Beans/" class="btn btn-outline-primary btn-sm text-uppercase">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="product-items">
                                <div class="card">
                                    <div class="card-header border-0 bg-transparent">
                                        <h5 class="heading-card"><a class="text-dark" href="<?php echo ROOT_URL?>product/1/Beans/">Beans</a></h5>
                                        <div class="user-info">
                                            <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="Amadeus Bachari">
                                            <span class="text-secondary">by</span>
                                            <a href="<?php echo ROOT_URL?>product/1/Beans/">Amadeus Bachari</a>
                                            <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F m y");?></span></span>
                                        </div>
                                    </div>
                                    <a href="<?php echo ROOT_URL?>product/1/Beans/"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/bean-farming.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                    <div class="card-body">
                                        <p class="card-text text-monospace">Large number of varieties, kidney-shaped with a deep glossy red color (dark red kidneys) or deep glossy pink color (light red kidneys). They are smoother in taste and texture than the dark red kidney bean. This red bean is popular in the Caribbean region, where they are normally served with rice.</p>
                                    </div>
                                    <div class="card-footer bg-transparent text-center border-0 mb-2">
                                        <a href="<?php echo ROOT_URL?>product/1/Beans/" class="btn btn-outline-primary btn-sm text-uppercase">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="product-items">
                                <div class="card">
                                    <div class="card-header border-0 bg-transparent">
                                        <h5 class="heading-card"><a class="text-dark" href="#">Chickpeas</a></h5>
                                        <div class="user-info">
                                            <img class="avatar" src="<?php echo ROOT_URL;?>content/assets/images/user/user-image.png" alt="Amadeus Bachari">
                                            <span class="text-secondary">by</span>
                                            <a href="#"><span class="user-name px-2">Amadeus Bachari</span></a>
                                            <span class="dete-time pl-2 text-secondary">Posted on  <span class="text-dark"><?php echo date("F m y");?></span></span>
                                        </div>
                                    </div>
                                    <a href="#"><img src="<?php echo ROOT_URL;?>content/assets/images/user_by/indian-chickpeas-tariff.jpg" alt="" class="card-img-top rounded-top-0"></a>
                                    <div class="card-body">
                                        <p class="card-text text-monospace">Large number of varieties, kidney-shaped with a deep glossy red color (dark red kidneys) or deep glossy pink color (light red kidneys). They are smoother in taste and texture than the dark red kidney bean. This red bean is popular in the Caribbean region, where they are normally served with rice.</p>
                                    </div>
                                    <div class="card-footer bg-transparent text-center border-0 mb-2">
                                        <a href="#" class="btn btn-outline-primary btn-sm text-uppercase">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->

<!--------Product-home-item-2-------->

    <style>
    
        /*---------------*/

        /* .card {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.6s ease-out;
            background: #fff;
            border: 1px solid #ccc;
            padding: 40px;
            font-size: 1.2rem;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .card.visible {
            opacity: 1;
            transform: translateY(0);
        } */

    </style>
    <script>
        // const cards = document.querySelectorAll('.card');

        // function revealOnScroll() {
        //     const triggerBottom = window.innerHeight * 0.85;

        //     cards.forEach(card => {
        //         const cardTop = card.getBoundingClientRect().top;

        //         if (cardTop < triggerBottom) {
        //             card.classList.add('visible');
        //         } else {
        //             card.classList.remove('visible'); // optional if you want it to hide again
        //         }
        //     });
        // }

        // window.addEventListener('scroll', revealOnScroll);
        // window.addEventListener('load', revealOnScroll); // trigger on load

    </script>















