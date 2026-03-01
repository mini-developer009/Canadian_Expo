<!-------Satrt banner Slider------>
<style>
    /* ------BANNER SLIDER STYLE START--------*/
    .main-carousel-banner{
        margin-top: 3rem;;
    }
    .home-main-banner{
        position: relative;
        width: 100%;
        padding: 20% 0;
        /* height: 100vh; */
        background-color: aliceblue;
    }
    .home-main-banner .main-banner-item{
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 100%;
        background-origin: content-box;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
        transition: all 1s;
    }
    .home-main-banner .main-banner-item .banner-img{
        max-width: 100%;
        height: 100%;
        border-radius: 5px;
    } 
    .home-main-banner .main-banner-item .banner-text{
        position: absolute;
        bottom: 13%;
        width: 100%;
        background-color: #00000055;
        padding: 15px;
        text-align: center;
        color: #fff;
    }
    .home-main-banner .main-banner-item:first-child{
        left: 0;
    }

    .slide-active{
        left: 0px !important;
    }
    .slide-left{
        left: -100% !important;
    }
    .slide-right{
        left: 100% !important;
        transition: all 0s !important;
    }
    @media only screen and (max-width: 768px) {
        .home-main-banner .main-banner-item .banner-text{
            padding: 8px;
        }
        .home-main-banner .main-banner-item .banner-text h1{
            font-size: 16px;
        }
        .home-main-banner .main-banner-item .banner-text h4{
            font-size: 14px;
        }

    }
    /* ------BANNER SLIDER STYLE  END OFF--------*/
</style>


<section class="main-carousel-banner">
  <div class="home-main-banner" style="overflow: hidden;">
   
    <?php
     foreach ($this->data["slider_banner"] as $slider_banner){
        ?>
            <div class="main-banner-item">
                <img class="banner-img" src="<?php echo ROOT_URL."content/assets/images/slider/".$slider_banner["image_url"]; ?>"  alt="image not found">
                <div class="banner-text">
                        <h1> <?php echo $slider_banner["title"]; ?> </h1>
                        <h4>  <?php echo $slider_banner["sub_title"]; ?> </h4>
                    </div>
            </div>
        <?php
     }
    ?>
    
  </div>
</section>

<script>
    var bannerItems = document.getElementsByClassName("main-banner-item");
    var currentBannerItemsIndex = 0;

    function bannerSlider(){
        //bannerItems[currentBannerItemsIndex].style.left = "400px";
        for(var i = 0; i < bannerItems.length; i++){
        bannerItems[i].classList.remove("slide-active");
        bannerItems[i].classList.remove("slide-left");
        bannerItems[i].classList.remove("slide-right");
        }

        var prevSlideIndex = currentBannerItemsIndex - 1;
        if(prevSlideIndex < 0){
            prevSlideIndex = bannerItems.length - 1;
        }
        bannerItems[prevSlideIndex].classList.add("slide-right");

        bannerItems[currentBannerItemsIndex].classList.add("slide-left");
        currentBannerItemsIndex++;
        if(currentBannerItemsIndex >= bannerItems.length){
            currentBannerItemsIndex = 0;
        }
        bannerItems[currentBannerItemsIndex].classList.add("slide-active");

        setTimeout(bannerSlider, 5000);
    }

    window.onload = (event) => {
        bannerSlider();
    };
  
</script>

<!-------End off banner Slider------>