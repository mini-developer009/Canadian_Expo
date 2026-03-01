<a target="_blank" href="https://api.whatsapp.com/send?phone=<?php echo preg_replace('/\s+/', '',$this->data["site_info"]['mobile']);?>&amp;text=Hello Sir" class="whatsapp-btn-wrapper">
    <div class="whatsapp-icon-box">
        <i class="fa fa-whatsapp" aria-hidden="true"></i>
        <span class="whatsapp-radar"></span>
        <span class="whatsapp-radar"></span>
    </div>
</a>

<button onclick="getBackToTop()" class="back-to-top" id="back-to-top">
    <i aria-hidden="true" class="fa fa-angle-up"></i>
</button>

<style>
    /* --- WhatsApp Button & Radar --- */
    .whatsapp-btn-wrapper {
        position: fixed;
        bottom: 83px;
        right: 30px;
        z-index: 10030;
        text-decoration: none;
    }

    .whatsapp-icon-box {
        background-color: #24c149;
        padding: 7px 10px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        position: relative;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .whatsapp-icon-box i {
        font-size: 30px;
        color: #ffffff;
        position: relative;
        z-index: 2;
    }

    /* Radar Animation for WhatsApp */
    .whatsapp-radar {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #24c149;
        border-radius: 50%;
        z-index: 1;
        opacity: 0;
    }

    .whatsapp-radar:nth-child(2) {
        animation: whatsapp-pulse 2s infinite;
    }

    .whatsapp-radar:nth-child(3) {
        animation: whatsapp-pulse 2s infinite 1s;
    }

    @keyframes whatsapp-pulse {
        0% {
            transform: scale(1);
            opacity: 0.6;
        }
        100% {
            transform: scale(2.2); /* Scans outward */
            opacity: 0;
        }
    }

    /* --- Back to Top Button (Squared) --- */
    .back-to-top {
        display: none; /* Controlled by JS */
        position: fixed;
        bottom: 20px;
        right: 30px;
        z-index: 10029;
        font-size: 22px;
        border: none;
        outline: none;
        background-color: #C62828; /* Muted Red Accent */
        color: white;
        cursor: pointer;
        width: 45px;
        height: 45px;
        border-radius: 4px; /* Squared */
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .back-to-top:hover {
        background-color: #1A237E; /* Deep Blue hover */
        transform: translateY(-3px);
    }
</style>

<script>
    window.onscroll = function() {scrollFunction()};

    function scrollFunction() {
        const btn = document.getElementById("back-to-top");
        if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
            btn.style.display = "flex";
        } else {
            btn.style.display = "none";
        }
    }

    function getBackToTop() {
        window.scrollTo({top: 0, behavior: 'smooth'});
    }
</script>