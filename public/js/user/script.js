$(document).ready(function(){
    var $carousel = $('.carousel');
    if ($carousel.length && !$carousel.hasClass('slick-initialized')) {
        var $slides = $carousel.find('img').length;

        $carousel.on('init', function() {
            $carousel.css('visibility', 'visible');
        });

        $carousel.slick({
            dots: $slides > 1,
            arrows: $slides > 1,
            infinite: $slides > 1,
            speed: 600,
            slidesToShow: 1,
            slidesToScroll: 1,
            adaptiveHeight: false,
            autoplay: $slides > 1,
            autoplaySpeed: 4500,
            pauseOnHover: true,
            pauseOnFocus: false,
            responsive: [
                { breakpoint: 768, settings: { arrows: false } }
            ]
        });

        // Ensure visible even if init fired before listener attached
        $carousel.css('visibility', 'visible');

        if ($slides <= 1) {
            $carousel.find('.slick-dots, .slick-arrow').hide();
        }
    }
});
