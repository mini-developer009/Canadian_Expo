<?php include_once "content/views_parts/communication.php";?>

<style>
/* ========================================= */
/* --- FOOTER STYLES ---                     */
/* ========================================= */
.footer-section {
    background-color: #1A237E; /* Deep Blue Background */
    color: #F8F9FA; /* Very Light Gray Text */
    font-family: inherit;
    position: relative;
    overflow: hidden;
    
    /* Force Full Screen Edge-to-Edge Width */
    width: 100vw;
    margin-left: calc(-50vw + 50%);
}

.footer-section::after {
    content: '';
    position: absolute;
    bottom: -50px;
    right: -50px;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(248,249,250,0.05) 0%, rgba(248,249,250,0) 70%); /* Lighter texture */
    pointer-events: none;
}

/* --- Main Top Footer --- */
.main-footer {
    padding: 60px 0 40px 0;
}

.footer-logo {
    max-width: 150px;
    margin-bottom: 20px;
    background-color: #F8F9FA; /* Very Light Gray block for logo contrast */
    padding: 10px;
    border-radius: 5px;
}

.footer-desc {
    font-size: 14px;
    line-height: 1.6;
    color: #F8F9FA;
    margin-bottom: 20px;
    text-align: justify;
}

/* Footer Headings with Muted Red Underline */
.footer-heading {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 25px;
    position: relative;
    padding-bottom: 12px;
    color: #F8F9FA; /* Very Light Gray */
}

.footer-heading::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 40px;
    height: 3px;
    background-color: #C62828; /* Muted Red Accent */
}

/* Contact List Styling */
.footer-contact-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-contact-list li {
    margin-bottom: 15px;
    font-size: 14px;
    color: #F8F9FA;
    line-height: 1.5;
}

.footer-contact-list li strong {
    color: #F8F9FA;
    font-weight: 600;
}

.footer-contact-list a {
    color: #F8F9FA;
    text-decoration: none;
    transition: color 0.3s;
}

.footer-contact-list a:hover {
    color: #C62828; /* Muted Red hover */
}

/* Menu Links Styling */
.footer-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-menu li {
    margin-bottom: 12px;
}

.footer-menu a {
    color: #F8F9FA;
    text-decoration: none;
    font-size: 14px;
    transition: color 0.3s;
}

.footer-menu a:hover {
    color: #C62828; /* Muted Red hover */
}

.footer-submenu {
    padding-left: 15px;
    margin-top: 8px;
    border-left: 1px solid rgba(248,249,250,0.2);
}

/* Toll Free & Order Button Styling */
.toll-free-number {
    font-size: 26px;
    font-weight: bold;
    color: #F8F9FA;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}

.toll-free-number i {
    color: #F8F9FA;
    font-size: 22px;
}

.footer-quote-text {
    font-size: 14px;
    color: #F8F9FA;
    margin-bottom: 20px;
}

.footer-order-btn {
    background-color: #C62828; /* Muted Red Accent */
    color: #F8F9FA; /* Very Light Gray Text */
    padding: 12px 30px;
    border-radius: 30px;
    font-weight: 600;
    display: inline-block;
    text-transform: uppercase;
    text-decoration: none;
    transition: background 0.3s, color 0.3s;
    border: none;
}

.footer-order-btn:hover {
    background-color: #F8F9FA; /* Flips to Very Light Gray on hover */
    color: #1A237E; /* Text turns Deep Blue on hover */
}

/* Social Icons */
.footer-social {
    margin-top: 15px;
}

.footer-social a {
    display: inline-block;
    margin-right: 12px;
    color: #F8F9FA;
    font-size: 22px;
    transition: transform 0.3s, color 0.3s;
}

.footer-social a:hover {
    color: #C62828;
    transform: translateY(-3px);
}

/* --- Bottom Footer Area --- */
.footer-bottom-area {
    background-color: rgba(0, 0, 0, 0.2); /* Deepens the blue slightly for separation */
    padding: 20px 0;
    position: relative;
    font-size: 13px;
    color: #F8F9FA;
}

.footer-bottom-area a {
    color: #F8F9FA;
    text-decoration: none;
    margin: 0 5px;
    transition: color 0.3s;
}

.footer-bottom-area a:hover {
    color: #C62828;
}

/* Mobile Adjustments */
@media only screen and (max-width: 991px) {
    .main-footer .col-md-6 {
        margin-bottom: 40px;
    }
    .footer-bottom-area {
        text-align: center;
    }
    .footer-bottom-area .text-md-end {
        text-align: center !important;
        margin-top: 10px;
    }
}
</style>

<section class="footer-section">
    <footer class="main-footer">
        <div class="container">
            <div class="row">
                
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                    <img src="<?php echo ROOT_URL . $this->data["site_info"]['logo_path']; ?>" alt="Canadian Exporter Logo" class="footer-logo">
                    <p class="footer-desc">
                        Canadian Exporter Services is a renowned Canadian producer, exporter, and supplier specializing in high-quality agricultural products, natural resources, and manufactured goods to the global market.
                    </p>
                    <div class="footer-social">
                        <?php
                            foreach ($this->data["site_info"]["social_links"] as $social_link) {
                                if($social_link["active"] != "1"){continue;}
                                echo "<a href='". $social_link['url'] ."'><i class='fa ". $social_link['fontawesome_icon'] ."'></i></a>";
                            }
                        ?>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                    <h4 class="footer-heading">Contact Us</h4>
                    <ul class="footer-contact-list">
                        <li><strong>Phone:</strong> <a href="tel:+14036150005">+1 (403) 615-0005</a></li>
                        <li><strong>Email:</strong> <a href="mailto:canadianexporter.ca@gmail.com">canadianexporter.ca@gmail.com</a></li>
                        <li><strong>Address:</strong> 2010 11th Avenue Regina, SK S4P 0J3 CANADA</li>
                        <li><strong>Time:</strong> <br><?php echo $this->data["site_info"]["office_hours"]; ?></li>
                    </ul>
                </div>

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                    <h4 class="footer-heading">Main Menu</h4>
                    <ul class="footer-menu">
                        <li><a href="<?php echo ROOT_URL;?>">Home</a></li>
                        <li><a href="<?php echo ROOT_URL;?>aboutUs/">About Us</a></li>
                        <li><a href="<?php echo ROOT_URL;?>products/">Products</a>
                            <!-- <ul class="footer-menu footer-submenu">
                                <?php foreach($this->product_group_list as $product_group_list){ ?>
                                    <?php foreach($product_group_list['product_category_list'] as $category_list){?>
                                        <li><a href="<?php echo ROOT_URL.'product/'.$category_list['id'].'/'. preg_replace('/\s+/', '_', $category_list['name']);?>"><?php echo $category_list['name'];?></a></li>
                                    <?php }?>
                                <?php } ?>
                            </ul> -->
                        </li>
                        <li><a href="<?php echo ROOT_URL;?>contactUs/">Contact Us</a></li>
                    </ul>
                </div>

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                    <h4 class="footer-heading">Toll Free</h4>
                    <div class="toll-free-number">
                        <i class="fa fa-phone-square"></i> +1 (403) 615-0005
                    </div>
                    <p class="footer-quote-text">Contact us now for a quote</p>
                    <a href="<?php echo ROOT_URL;?>/product/order_form/1/" class="footer-order-btn">ORDER FORM</a>
                    
                    <div class="mt-4 pt-3" style="border-top: 1px solid rgba(248,249,250,0.1);">
                        <p class="footer-quote-text mb-2">Sign up for our newsletter</p>
                        <div class="input-group">
                            <input type="text" class="form-control rounded-0 border-0" placeholder="Email Address" style="background-color: #F8F9FA; color: #333333;">
                            <button class="btn footer-order-btn rounded-0" style="padding: 10px 15px; margin-top: 0;" type="button"><i class="fa fa-paper-plane"></i></button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </footer>
    
    <div class="footer-bottom-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    © <script>document.write(new Date().getFullYear())</script> CANADIAN EXPORTER || <a href="https://mini-developer.com">Mini-Dev 🤍</a>
                </div>
              
                <div class="col-md-6 text-md-end">
                    <a href="#">Sitemap</a> • 
                    <a href="#">Terms of Service</a> • 
                    <a href="#">Privacy Policy</a>
                </div>
            </div>
        </div>
    </div>
</section>