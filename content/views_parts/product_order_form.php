<style>
    .product-order-item-1{
        padding: 50px 0px 0px;
    }

    .product-order-item-1 .product-main-banner{
        position: relative;
    }
    .product-order-item-1 .product-main-banner .card .overlay{
        width: 100%;
        height: 100%;
        position: absolute;
        background: rgb(4 62 254 / 28%);
        left: 0;
        right: 0;
        bottom: 0;
    }
    .product-order-item-1 .product-main-banner .breadcrumb-nav{
        margin-top: 1rem;
        padding: 1rem;
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        font-size: 50px;
    }
    .product-order-item-1 .product-main-banner .breadcrumb-nav .breadcrumb{
        --bs-breadcrumb-divider-color: var(--bs-white);
    }
   
    .product-order-item-1 .product-order-content .product-order-form{
        padding: 15px 15px;
        margin: 10px 0px;
    }
    .product-order-item-1 .product-order-content .product-order-form .product-order-card {
        background: #fff;
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
        width: 100%;
        min-height: 600px;
        margin-bottom: 1rem;
    }
    .product-order-item-1 .product-order-content .product-order-form .product-order-card .contact-info {
        display: flex;
        flex-direction: column;
        gap: 14px;
        font-size: 15px;
    }

    .product-order-item-1 .product-order-content .product-order-form .product-order-card .contact-info .contact-item {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #444;
    }
    .product-order-item-1 .product-order-content .product-order-form .product-order-card .contact-info .contact-item .contact-item-left {
        background: #fff;
        border-radius: 50px;
        border: 1px solid #007bff;
        width: 40px;
        height: 40px;
    }
    .product-order-item-1 .product-order-content .product-order-form .product-order-card .contact-info .contact-item .contact-item-left i {
        color: #007bff;
        font-size: 20px;
        padding: 8px 10px;
    }
    .product-order-item-1 .product-order-content .product-order-form .product-order-card .contact-item.contact-map iframe{
        border-radius: 3px;
        width: 100%;
        height: 225px;
    }

    /* Redesigned Form Styles (Neutral structural improvements) */
    .product-order-form .form-label {
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 0.3rem;
    }
    .product-order-form .form-control, .product-order-form .form-select {
        padding: 0.6rem 0.75rem;
    }
    .product-order-form .section-heading {
        font-size: 0.85rem;
        letter-spacing: 1px;
        font-weight: 700;
    }

    @media only screen and (max-width: 768px){
        .product-order-item-1 .product-main-banner .breadcrumb-nav{
            font-size: 15px !important;
            bottom: -18px;
        }
        .product-order-item-1 .product-order-content .product-order-form{
            padding: 0px;
            margin: 0px;
        }
        .product-order-item-1 .product-order-content .product-order-form .product-order-card {
            width: 100%;
            min-height: 100%;
            margin-bottom: 1rem;
        }
        .product-order-item-1 .product-order-content .product-order-form .product-order-card .card-header{
            padding: 10px;
        }
        .product-order-item-1 .product-order-content .product-order-form .product-order-card .card-body.product-order-card-body{
            padding: 10px;
        }
    } 
</style>

<section class="product-order-item-1">
    <div class="product-main-banner">
        <div class="card">
            <img class="card-img-top" src="<?php echo ROOT_URL;?>content/assets/images/product_banner/product_order_1.jpg" alt="">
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
        <div class="product-order-content">
            <div class="product-order-form">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                    <div class="row error-message py-3">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <?php
                                if(isset($_SESSION["success_message"]))
                                {
                                    echo"<div class='alert alert-success text-center p-2'>". $_SESSION["success_message"] ."</div>";
                                    unset($_SESSION["success_message"]);
                                }else if(isset($_SESSION["error_message"])){
                                    echo"<div class='alert alert-danger text-center p-2'>".$_SESSION["error_message"]."</div>";
                                    unset($_SESSION["error_message"]);
                                }
                            ?>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-5 col-sm-12 mb-3">
                        <div class="card product-order-card">
                            <div class="card-header bg-transparent">
                                <h4 class="text-uppercase"><?php echo $this->product_title;?></h4>
                            </div>
                            <img src="<?php echo ROOT_URL.'content/assets/images/user_by/'.$this->product_order_images;?>" alt="" class="card-img-top rounded-0">
                            <div class="card-body">
                                <div class="contact-info">
                                    <div class="contact-item">
                                        <div class="contact-item-left"><i class="fa fa-map-marker"></i></div> 
                                        <div class="contact-item-right"><?php echo $this->data["site_info"]["address"]; ?></div>
                                    </div>
                                    <div class="contact-item">
                                        <div class="contact-item-left">
                                            <i class="fa fa-phone"></i>
                                        </div>   
                                        <div class="contact-item-right">
                                            <a href="tel:<?php echo $this->data["site_info"]["mobile"]; ?>"><?php echo $this->data["site_info"]["mobile"]; ?></a>
                                        </div>
                                    </div>
                                    <div class="contact-item">
                                        <div class="contact-item-left">
                                            <i class="fa fa-envelope" aria-hidden="true"></i> 
                                        </div>
                                        <div class="contact-item-right">
                                            <a href="mailto:<?php echo $this->data["site_info"]["email"]; ?>"><?php echo $this->data["site_info"]["email"]; ?></a>
                                        </div>
                                    </div>
                                    <div class="contact-item contact-map mt-3">
                                        <?php echo $this->data["site_info"]["map_iframe"]; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-8 col-lg-8 col-md-7 col-sm-12">
                        <form action="" method="POST">
                            <div class="card shadow-sm border-0 rounded-3 mb-4">
                                <div class="card-header bg-transparent border-bottom-0 pt-4 pb-2 px-md-4">
                                    <h3 class="text-uppercase mb-1">Buyer Request Form</h3>
                                    <p class="text-muted small mb-0">Please fill out the following order form and we will get in touch with you shortly.</p>
                                </div>
                                
                                <div class="card-body px-md-4 pb-4">
                                    
                                    <h6 class="section-heading text-uppercase text-secondary border-bottom pb-2 mb-3 mt-2">Contact Information</h6>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label for="name" class="form-label">Your Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control rounded-1" name="name" value="<?php echo isset($_POST['name']) ? $_POST['name'] : "";?>" placeholder="Full Name">
                                            <div class="invalid-feedback d-block">
                                                <?php if(isset($this->input_error_message['name']) && $this->input_error_message['name']) { echo '<span class="text-danger small">Name field is required</span>';} ?>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="company" class="form-label">Company Name</label>
                                            <input type="text" class="form-control rounded-1" name="company" value="<?php echo isset($_POST['company']) ? $_POST['company'] : "";?>" placeholder="Company Name (Optional)">
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control rounded-1" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : "";?>" placeholder="email@example.com">
                                            <div class="invalid-feedback d-block">
                                                <?php if(isset($this->input_error_message['email']) && $this->input_error_message['email']) { echo '<span class="text-danger small">Email field is required</span>';} ?>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="mobile" class="form-label">Mobile Number</label>
                                            <input type="number" class="form-control rounded-1" name="mobile" value="<?php echo isset($_POST['mobile']) ? $_POST['mobile'] : "";?>" placeholder="+1 (123) 456-7890">
                                            <div class="invalid-feedback d-block">
                                                <?php if(isset($this->input_error_message['mobile']) && $this->input_error_message['mobile']) { echo '<span class="text-danger small">Mobile field is required</span>';} ?>
                                            </div>
                                        </div>
                                    </div>

                                    <h6 class="section-heading text-uppercase text-secondary border-bottom pb-2 mb-3">Product Details</h6>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label for="product_list" class="form-label">Product List <span class="text-danger">*</span></label>
                                            <select class="form-select rounded-1" name="product_list">
                                                <option value="" selected>--- Choose Product ---</option>
                                                <?php foreach($this->product_order_list as $product_list){ ?>
                                                    <option value="<?php echo $product_list['id'];?>" <?php if((isset($_POST['product_list']) && $_POST['product_list'] == $product_list['id'])  || (isset($this->product_list_id) && $this->product_list_id ==  $product_list['id'])){ echo "selected";}?>><?php echo $product_list['title']?></option>
                                                <?php } ?>
                                            </select>
                                            <div class="invalid-feedback d-block">
                                                <?php if(isset($this->input_error_message['product_list']) && $this->input_error_message['product_list']) { echo '<span class="text-danger small">Product selection is required</span>';} ?>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-3 col-6">
                                            <label for="product_qty" class="form-label">Quantity <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control rounded-1" name="product_qty" value="<?php echo isset($_POST['product_qty']) ? $_POST['product_qty'] : "";?>" placeholder="0">
                                            <div class="invalid-feedback d-block">
                                                <?php if(isset($this->input_error_message['product_qty']) && $this->input_error_message['product_qty']) { echo '<span class="text-danger small">Qty required</span>';} ?>
                                            </div>
                                        </div>

                                        <div class="col-md-3 col-6">
                                            <label for="product_units_id" class="form-label">Units <span class="text-danger">*</span></label>
                                            <select class="form-select rounded-1" name="product_units_id">
                                                <option value="" selected>--- Units ---</option>
                                                <?php foreach($this->product_units_list as $product_units){ ?>
                                                    <option value="<?php echo $product_units['id'];?>" <?php if(isset($_POST['product_units_id']) && $_POST['product_units_id'] == $product_units['id']){ echo "selected";}?>><?php echo $product_units['name']?></option>
                                                <?php } ?>
                                            </select>
                                            <div class="invalid-feedback d-block">
                                                <?php if(isset($this->input_error_message['product_units_id']) && $this->input_error_message['product_units_id']) { echo '<span class="text-danger small">Unit required</span>';} ?>
                                            </div>
                                        </div>
                                    </div>

                                    <h6 class="section-heading text-uppercase text-secondary border-bottom pb-2 mb-3">Location</h6>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-4">
                                            <label for="countries_list" class="form-label">Country</label>
                                            <select class="form-select rounded-1" name="countries_list" id="get-countries-list" onchange="getCountriesList(this.value)">
                                                <option value="" selected>--- Country ---</option>
                                                <?php foreach($this->countries_list as $countries_list){ ?>
                                                    <option value="<?php echo $countries_list['id'];?>" <?php if(isset($_POST['countries_list']) && $_POST['countries_list'] == $countries_list['id']){ echo "selected";}?>><?php echo $countries_list['name']?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <label for="states_list" class="form-label">State/Province</label>
                                            <select class="form-select rounded-1" name="" id="get-states-list" onchange="getStatesList(this.value)">
                                                <option value="" selected>--- State ---</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="cities_id" class="form-label">City <span class="text-danger">*</span></label>
                                            <select class="form-select rounded-1" name="cities_id" id="get-city-list">
                                                <option value="" selected>--- City ---</option>
                                            </select>
                                            <div class="invalid-feedback d-block">
                                                <?php if(isset($this->input_error_message['cities_id']) && $this->input_error_message['cities_id']) { echo '<span class="text-danger small">City field is required</span>';} ?>
                                            </div>
                                        </div>
                                    </div>

                                    <h6 class="section-heading text-uppercase text-secondary border-bottom pb-2 mb-3">Additional Details</h6>
                                    <div class="row g-3 mb-4">
                                        <div class="col-12">
                                            <label for="object" class="form-label">Subject</label>
                                            <input type="text" class="form-control rounded-1" name="object" value="<?php echo isset($_POST['object']) ? $_POST['object'] : "";?>" placeholder="Inquiry Subject">
                                        </div>
                                        
                                        <div class="col-12">
                                            <label for="message" class="form-label">Your Message</label>
                                            <textarea class="form-control rounded-1" name="message" rows="4" placeholder="Write any extra details or requests here..."><?php echo isset($_POST['message']) ? $_POST['message'] : "";?></textarea>
                                        </div>
                                    </div>

                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4 pt-3 border-top">
                                        <button type="submit" class="btn btn-primary btn-lg px-5 shadow-sm" name="order_confirm">Submit Order Request</button>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
            </div>
        </div></div></section><script>
    function getCountriesList(str){
        if(str == ""){
            document.getElementById('get-states-list').innerHTML = "";
            return;
        }
        const xhttp = new XMLHttpRequest();
        xhttp.onload = function() {
            document.getElementById('get-states-list').innerHTML = this.responseText;
        }
        xhttp.open("GET", "<?php echo ROOT_URL;?>AjaxRequest/getStatesList?country_id="+str);
        xhttp.send();
    }

    function getStatesList(str){
        if(str == ""){
            document.getElementById('get-city-list').innerHTML = "";
            return;
        }
        const xhttp = new XMLHttpRequest();
        xhttp.onload = function() {
            document.getElementById('get-city-list').innerHTML = this.responseText;
        }
        xhttp.open("GET", "<?php echo ROOT_URL;?>AjaxRequest/getCityList?states_id="+str);
        xhttp.send();
    }
</script>