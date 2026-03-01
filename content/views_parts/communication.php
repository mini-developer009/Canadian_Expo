<section class="communication-section">
    <div class="product-items">
        <div class="container-fluid px-md-5">
            <div class="row g-3">
                <div class="col-xl-4 col-md-4 col-sm-12">
                    <div class="card comm-card">
                        <div class="card-body">
                            <div class="media d-flex align-items-center">
                                <span class="me-3 comm-icon-box">
                                    <i class="fa fa-phone-square" aria-hidden="true"></i>
                                </span>
                                <div class="media-body">
                                    <h5 class="comm-title">Call Phone</h5>
                                    <h6 class="comm-value">
                                        <a href="tel:<?php echo preg_replace('/\s+/', '',$this->data["site_info"]["mobile"]); ?>">
                                            <?php echo $this->data["site_info"]["mobile"]; ?>
                                        </a>
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-4 col-sm-12">
                    <div class="card comm-card">
                        <div class="card-body">
                            <div class="media d-flex align-items-center">
                                <span class="me-3 comm-icon-box">
                                    <i class="fa fa-whatsapp" aria-hidden="true"></i>
                                </span>
                                <div class="media-body">
                                    <h5 class="comm-title">WhatsApp Business</h5>
                                    <h6 class="comm-value">
                                        <a target="_blank" href="https://api.whatsapp.com/send?phone=<?php echo preg_replace('/\s+/', '',$this->data["site_info"]['mobile']);?>&amp;text=Hello Sir">
                                            <?php echo $this->data["site_info"]["mobile"]; ?>
                                        </a>
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-4 col-sm-12">
                    <div class="card comm-card">
                        <div class="card-body">
                            <div class="media d-flex align-items-center">
                                <span class="me-3 comm-icon-box">
                                    <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                </span>
                                <div class="media-body">
                                    <h5 class="comm-title">Official Email</h5>
                                    <h6 class="comm-value">
                                        <a href="mailto:<?php echo $this->data["site_info"]["email"]; ?>">
                                            <?php echo $this->data["site_info"]["email"]; ?>
                                        </a>
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
            </div>
        </div>
    </div>
</section>

<style>
/* ========================================= */
/* --- COMMUNICATION SECTION STYLES ---      */
/* ========================================= */

.communication-section {
    background-color: #F8F9FA; /* Very Light Gray Background */
    padding: 30px 0;
    
    /* Full-width breakout fix */
    width: 100vw;
    margin-left: calc(-50vw + 50%);
    position: relative;
    left: 0;
}

/* Card Styling */
.comm-card {
    background-color: #1A237E !important; /* Deep Blue */
    border: none !important;
    border-radius: 8px !important;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.comm-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(26, 35, 126, 0.3);
}

/* Icon Box Styling */
.comm-icon-box {
    background-color: #C62828; /* Muted Red Accent */
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    box-shadow: inset 0 0 10px rgba(0,0,0,0.1);
}

.comm-icon-box i {
    font-size: 35px !important;
    color: #F8F9FA !important; /* Very Light Gray Icon */
}

/* Text Content Styling */
.comm-title {
    color: #F8F9FA !important;
    font-weight: 600 !important;
    margin-bottom: 5px !important;
    font-size: 18px !important;
}

.comm-value a {
    color: rgba(248, 249, 250, 0.8) !important;
    text-decoration: none !important;
    font-size: 15px !important;
    font-weight: 400 !important;
    transition: color 0.3s ease;
}

.comm-value a:hover {
    color: #C62828 !important; /* Muted Red hover text */
}

/* Mobile Adjustments */
@media (max-width: 767px) {
    .communication-section {
        padding: 15px 10px;
    }
    .comm-icon-box {
        width: 50px;
        height: 50px;
    }
    .comm-icon-box i {
        font-size: 28px !important;
    }
}
</style>