<header class="header" id="main-header">
    <div class="container">
        
        <div class="header-top-bar">
            <div class="header-item-left">
                <div class="logo">
                    <a href="<?php echo ROOT_URL;?>" class="brand">
                        <img src="<?php echo ROOT_URL;?>content/assets/images/logo/logo.png" alt="Canadian Exporter Logo" class="header-logo">
                    </a>
                </div>
            </div>
            
            <div class="header-top-right">
                <div class="contact-block">
                    <div class="contact-icon"><i class="ion ion-md-mail"></i></div>
                    <div class="contact-text">
                        <span class="label">General Email</span>
                        <a href="mailto:canadianexporter.ca@gmail.com" class="value">canadianexporter.ca@gmail.com</a>
                    </div>
                </div>
                
                <div class="contact-block">
                    <div class="contact-icon"><i class="ion ion-md-call"></i></div>
                    <div class="contact-text">
                        <span class="label">Make a call</span>
                        <a href="tel:+14036150005" class="value">+1 (403) 615-0005</a>
                    </div>
                </div>
                
                <a href="<?php echo ROOT_URL;?>/product/order_form/1/" class="header-btn">
                    <i class="ion ion-md-pricetag"></i> ORDER FORM
                </a>
            </div>
        </div>

        <div class="header-bottom-nav wrapper" id="sticky-nav">
            
            <div class="sticky-logo" style="display: none;">
                <a href="<?php echo ROOT_URL;?>" class="brand">
                    <img src="<?php echo ROOT_URL;?>content/assets/images/logo/logo.png" alt="Canadian Exporter Logo">
                </a>
            </div>

            <div class="header-item-center">
                <div class="overlay"></div>
                <nav class="menu">
                    <div class="menu-mobile-header">
                        <button type="button" class="menu-mobile-arrow"><i class="ion ion-ios-arrow-back"></i></button>
                        <div class="menu-mobile-title">Menu</div>
                        <button type="button" class="menu-mobile-close"><i class="ion ion-ios-close"></i></button>
                    </div>
                    <ul class="menu-section mb-0">
                        <li><a href="<?php echo ROOT_URL;?>">Home</a></li>
                        <li><a href="<?php echo ROOT_URL;?>aboutUs/">About Us</a></li>
                        
                        <li class="menu-item-has-children">
                            <a>Products <i class="ion ion-ios-arrow-down"></i></a>
                            <div class="menu-subs menu-mega menu-column-4">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <div class="row">
                                        <?php foreach($this->product_group_list as $product_group){?>
                                            <div class="col-lx-3 col-lg-3 col-md-3 col-sm-12">
                                                <div class="list-item">
                                                    <strong class="title"><?php echo $product_group['name'];?></strong>
                                                    <ul class="list-unstyled">
                                                        <?php foreach($product_group['product_category_list'] as $category_list){ ?> 
                                                            <li class="px-2"><a class="text-danger" href="<?php echo ROOT_URL.'product/details/'. $category_list['id'] .'/'.preg_replace('/\s+/', '_', $category_list['name']);?>"><?php echo $category_list['name'];?></a></li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        <?php }?>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <?php foreach($this->product_group_list as $product_group){?>
                            <li class="menu-item-has-children">
                                <a><?php echo $product_group['name'];?> <i class="ion ion-ios-arrow-down"></i></a>
                                <div class="menu-subs menu-column-1">
                                    <ul class="list-unstyled">
                                        <?php foreach($product_group['product_category_list'] as $category_list){ ?> 
                                            <li class="px-2"><a class="text-danger" href="<?php echo ROOT_URL.'product/details/'. $category_list['id'] .'/'. preg_replace('/\s+/', '_', $category_list['name']);?>"><?php echo $category_list['name'];?></a></li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </li>
                        <?php }?>
                        
                        <li><a href="<?php echo ROOT_URL;?>contactUs/">Contact Us</a></li>
                    </ul>
                </nav>
            </div>

            <div class="header-item-right">
                <button type="button" class="menu-mobile-trigger">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
        
    </div>
</header>
<?php include_once "content/views_parts/top_navigation_btn.php";?>

<style>
/* --- Force the main header to scroll away normally --- */
#main-header {
    position: relative !important;
    top: auto !important;
    background-color: #F8F9FA; /* Very Light Gray */
    z-index: 100;
}

/* ========================================= */
/* --- HEADER TOP BAR (Logo & Contacts) ---  */
/* ========================================= */
.header-top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #F8F9FA; /* Very Light Gray */
    
    /* --- SIZE SECTION --- */
    padding: 30px 0; 
}

/* Main Logo */
.header-logo {
    transition: all 0.3s ease;
    max-width: 140px; 
}

.header-top-right {
    display: flex;
    align-items: center;
    gap: 30px; 
}

/* Contact Blocks (Email / Phone) */
.contact-block {
    display: flex;
    align-items: center;
    gap: 12px;
}

.contact-icon i {
    color: #C62828; /* Muted Red Accent */
    border: 1px solid #e0e0e0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    padding: 10px;
    width: 45px;
    height: 45px;
}

.contact-text {
    display: flex;
    flex-direction: column;
}

.contact-text .label {
    font-size: 13px;
    color: #333333; /* Dark Gray Text */
    line-height: 1.2;
}

.contact-text .value {
    color: #1A237E; /* Deep Blue */
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
}

/* Order Form Button */
.header-btn {
    background-color: #C62828; /* Muted Red Accent */
    color: #F8F9FA; /* Very Light Gray Text */
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: background 0.3s;
    padding: 14px 28px;
    border-radius: 30px;
    font-size: 15px;
}

.header-btn:hover {
    background-color: #1A237E; /* Deep Blue on hover */
    color: #F8F9FA;
}

/* ========================================= */
/* --- BOTTOM NAVIGATION (Base State) ---    */
/* ========================================= */
.header-bottom-nav {
    background-color: #1A237E; /* Deep Blue Background */
    position: relative;
    z-index: 99;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    display: flex;
    justify-content: center; 
    align-items: center;
    
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    
    /* --- SIZE SECTION --- */
    border-radius: 8px; 
    padding: 0 30px; 
    min-height: 70px; 
    margin-bottom: -35px; 
}

/* Navigation Links */
.menu-section {
    display: flex;
    align-items: center;
    height: 100%;
}

.menu-section > li > a {
    color: #F8F9FA !important; /* Very Light Gray text on Deep Blue */
    font-weight: 600;
    transition: color 0.3s;
    display: block;
    padding: 25px 22px; 
    font-size: 16px; 
}

.menu-section > li > a:hover {
    color: #C62828 !important; /* Muted Red on hover */
}

/* ========================================= */
/* --- THE STICKY STATE (On Scroll) ---      */
/* ========================================= */
.header-bottom-nav.is-sticky {
    position: fixed;
    top: 0;
    left: 0;
    background-color: #F8F9FA; /* Turns Very Light Gray on Scroll */
    justify-content: space-between; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.15); 
    border-radius: 0; 
    margin-bottom: 0;
    z-index: 9999;
    
    animation: stickySlideDown 0.3s ease-out forwards;
    
    /* --- SIZE SECTION --- */
    width: 100%;
    max-width: 100%; 
    padding: 0 5%; 
    min-height: 90px; 
}

/* Keyframes for the slide-down effect */
@keyframes stickySlideDown {
    from { transform: translateY(-100%); }
    to { transform: translateY(0); }
}

.header-bottom-nav.is-sticky .sticky-logo {
    display: flex !important;
    align-items: center;
}

.header-bottom-nav.is-sticky .sticky-logo img {
    max-width: 80px; 
}

/* Sticky Link Colors */
.header-bottom-nav.is-sticky .menu-section > li > a {
    color: #1A237E !important; /* Deep Blue text on Very Light Gray background */
    padding: 28px 18px; 
}

.header-bottom-nav.is-sticky .menu-section > li > a:hover {
    color: #C62828 !important; /* Muted Red on hover */
}

/* Mobile Adjustments */
@media only screen and (max-width: 991px) {
    .header-top-right {
        display: none; 
    }
    .header-bottom-nav {
        background-color: transparent;
        box-shadow: none;
        justify-content: flex-end; 
    }
    .header-bottom-nav.is-sticky {
        background-color: #F8F9FA; 
    }
}
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const stickyNav = document.getElementById("sticky-nav");
        const header = document.getElementById("main-header");
        
        if (stickyNav && header) {
            const placeholder = document.createElement('div');
            placeholder.style.display = 'none';
            stickyNav.parentNode.insertBefore(placeholder, stickyNav);

            window.addEventListener("scroll", function() {
                const triggerPoint = header.offsetTop + header.offsetHeight;

                if (window.scrollY > triggerPoint) {
                    placeholder.style.height = stickyNav.offsetHeight + 'px';
                    placeholder.style.display = 'block';
                    stickyNav.classList.add("is-sticky");
                } else {
                    placeholder.style.display = 'none';
                    stickyNav.classList.remove("is-sticky");
                }
            });
        }
    });
</script>