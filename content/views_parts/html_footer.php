           
<script src="<?php echo ROOT_URL;?>content/assets/js/jquery.min.js"></script>
<script src="<?php echo ROOT_URL;?>content/assets/js/owl.carousel.js"></script>
<script src="<?php echo ROOT_URL;?>content/assets/js/bootstrap.min.js"></script>
<script src="<?php echo ROOT_URL;?>content/assets/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo ROOT_URL;?>content/assets/js/main.js"></script>
<script>
        // Get the button
        let backToTop = document.getElementById("back-to-top");

        // When the user scrolls down 20px from the top of the document, show the button
        window.onscroll = function() {scrollFunction()};

        function scrollFunction() {
                if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                        backToTop.style.display = "block";
                } else {
                        backToTop.style.display = "none";
                }
        }

        // When the user clicks on the button, scroll to the top of the document
        function getBackToTop() {
                document.body.scrollTop = 0;
                document.documentElement.scrollTop = 0;
        }
</script>

<script>
        //$('#get-countries-list').selectpicker();
        $(document).ready(function() {
        $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 10,
                responsiveClass: true,
                rewind: true,
                autoplay:true,	
                autoplayTimeout:2000,
                autoplayHoverPause:true,
                responsive: {
                        0: {
                        items: 1,
                        nav: true,
                        dots: false
                        },
                        600: {
                        items: 3,
                        nav: false,
                        dots: false
                        },
                        1000: {
                        items: 4,
                        nav: true,
                        loop: false,
                        dots: false,
                        margin: 15
                        }
                }
        })
        })
</script>
</body>
</html>