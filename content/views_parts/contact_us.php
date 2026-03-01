

<style>
    .product-home-item-4{
        padding: 50px 0px 0px;
    }

    .product-home-item-4 .product-main-banner{
        position: relative;
    }
    .product-home-item-4 .product-main-banner .card .overlay{
        width: 100%;
        height: 100%;
        position: absolute;
        background: rgb(4 62 254 / 28%);
        left: 0;
        right: 0;
        bottom: 0;

    }
    .product-home-item-4 .product-main-banner .breadcrumb-nav{
        margin-top: 1rem;
        padding: 1rem;
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        font-size: 50px;
    }
    .product-home-item-4 .product-main-banner .breadcrumb-nav .breadcrumb{
        --bs-breadcrumb-divider-color: var(--bs-white);
    }
   

    .product-home-item-4 .product-home-content .contact-us-form{
        padding: 15px 15px;
        margin: 10px 0px;
    }
    .product-home-item-4 .product-home-content .contact-us-form .contact-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        width: 100%;
        min-height: 600px;
        margin-bottom: 1rem;
    }

    .product-home-item-4 .product-home-content .contact-us-form .contact-card .contact-info {
        display: flex;
        flex-direction: column;
        gap: 15px;
        font-size: 15px;
    }

    .product-home-item-4 .product-home-content .contact-us-form .contact-card .contact-info .contact-item {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #444;
    }
    
    .product-home-item-4 .product-home-content .contact-us-form .contact-card .contact-item.contact-map iframe{
        border-radius: 3px;
        width: 100%;
        height: 425px;
    }

    .product-home-item-4 .product-home-content .contact-us-form .contact-card .contact-info .contact-item .contact-item-left i {
        color: #007bff;
        font-size: 20px;
        border: 2px solid #ddd;
        width: 40px;
        height: 40px;
        padding: 7px 10px;
        border-radius: 50px;
    }

    .product-home-item-4 .product-home-content .contact-us-form .contact-card a {
        display: inline-block;
        padding: 10px 10px;

    }
   
     @media only screen and (max-width: 768px){
        .product-home-item-4 .product-main-banner .breadcrumb-nav{
            font-size: 15px !important;
            bottom: -18px;
        }
        .product-home-item-4 .product-home-content .contact-us-form .contact-card {
            width: 100%;
            min-height: 100%;
            margin-bottom: 1rem;
        }
        .product-home-item-4 .product-home-content .contact-us-form .contact-card .contact-item.contact-map iframe{
            border-radius: 3px;
            width: 100%;
            height: 100%;

        }
     } 
</style>




<section class="product-home-item-4">
    <div class="product-main-banner">
        <div class="card">
            <img class="card-img-top" src="<?php echo ROOT_URL;?>content/assets/images/product_banner/contact_us.jpg" alt="">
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
        <div class="product-home-content">
            <div class="contact-us-form">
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
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3">
                        <div class="card contact-card">
                            <div class="card-header bg-transparent">
                                <h3>Have Any Questions?</h3>
                                <h6>Let's get for any suggestion or just to have a chat</h6>
                            </div>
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
                                    <div class="contact-item contact-map">
                                        <?php echo $this->data["site_info"]["map_iframe"]; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3">
                        <form action="" method="POST">
                            <div class="card contact-card">
                                <div class="card-header bg-transparent">
                                    <h3>Feedback</h3>
                                    <h6>Send a mail</h6>
                                    
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                            <div class="form-gruop mb-3">
                                                <label for="name" class="form-label">Client Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control focus-ring focus-ring-light rounded-0" name="name" value="<?php echo isset($_POST['name']) ? $_POST['name'] : "";?>" placeholder="Client Name">
                                                <div class="invalid-feedback d-block">
                                                    <?php if(isset($this->input_error_message['name']) && $this->input_error_message['name']) { echo '<span>Please chose the name field is empty</span>';} ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                            <div class="form-gruop mb-3">
                                                <label for="email" class="form-label">Client Email <span class="text-danger">*</span></label>
                                                <input type="email" class="form-control focus-ring focus-ring-light rounded-0" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : "";?>" placeholder="Client Email">
                                                <div class="invalid-feedback d-block">
                                                    <?php if(isset($this->input_error_message['email']) && $this->input_error_message['email']) { echo '<span>Please chose the email field is empty</span>';} ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                            <div class="form-gruop mb-3">
                                                <label for="mobile" class="form-label">Client Mobile</label>
                                                <input type="number" class="form-control focus-ring focus-ring-light rounded-0" name="mobile" value="<?php echo isset($_POST['mobile']) ? $_POST['mobile'] : "";?>" placeholder="Client mobile number">
                                                <div class="invalid-feedback d-block">
                                                    <?php if(isset($this->input_error_message['mobile']) && $this->input_error_message['mobile']) { echo '<span>Please chose the mobile field is empty</span>';} ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                            <div class="form-gruop mb-3">
                                                <label for="applicanet" class="form-label">Applicanet <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control focus-ring focus-ring-light rounded-0" name="applicanet" value="<?php echo isset($_POST['applicanet']) ? $_POST['applicanet'] : "";?>" placeholder="Applicanet">
                                                <div class="invalid-feedback d-block">
                                                    <?php if(isset($this->input_error_message['applicanet']) && $this->input_error_message['applicanet']) { echo '<span>Please chose the applicanet field is empty</span>';} ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                            <div class="form-gruop mb-3">
                                                <label for="subject" class="form-label">Subject</label>
                                                <input type="text" class="form-control focus-ring focus-ring-light rounded-0" name="subject" value="<?php echo isset($_POST['subject']) ? $_POST['subject'] : "";?>" placeholder="Subject">
                                            </div>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                            <div class="form-gruop mb-3">
                                                <label for="message" class="form-label">Write Your Message</label>
                                                <textarea type="text" class="form-control focus-ring focus-ring-light rounded-0" name="message" placeholder="Write your message"><?php echo isset($_POST['message']) ? $_POST['message'] : "";?></textarea>
                                                <div class="invalid-feedback d-block">
                                                    <?php if(isset($this->input_error_message['message']) && $this->input_error_message['message']) { echo '<span>Please chose the message field is empty</span>';} ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                            <div class="form-gruop float-end mb-3">
                                                <button type="submit" class="btn btn-primary" name="ifno_send">Your information Send</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div><!-------End off product home content-------->
    </div><!------End off container fluid-------->
</section><!------End off product home item 4----->