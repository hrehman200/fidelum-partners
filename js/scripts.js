jQuery(document).ready(function($) {
    $('.home-slider').slick({
    	dots: true,
        speed: 500,
        slidesToShow: 1,
        slidesToScroll: 1,
        prevArrow: "<span class='slick-prev'><i class='fa fa-angle-left' aria-hidden='true'></i></span>",
        nextArrow: "<span class='slick-next'><i class='fa fa-angle-right' aria-hidden='true'></i></span>",
        responsive: [
            {
              breakpoint: 991,
              settings: {
                dots: false
                
              }
            }
            // You can unslick at a given breakpoint now by adding:
            // settings: "unslick"
            // instead of a settings object
          ]
  });



$('.about-slider').slick({
        dots: true,
        speed: 500,
        slidesToShow: 1,
        slidesToScroll: 1,
        prevArrow: "<span class='slick-prev'><i class='fa fa-angle-left' aria-hidden='true'></i></span>",
        nextArrow: "<span class='slick-next'><i class='fa fa-angle-right' aria-hidden='true'></i></span>",
        responsive: [
            {
              breakpoint: 991,
              settings: {
                dots: false
                
              }
            }
            // You can unslick at a given breakpoint now by adding:
            // settings: "unslick"
            // instead of a settings object
          ]
  });

});

