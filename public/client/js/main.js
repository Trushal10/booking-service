(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner(0);
    
    
    // Initiate the wowjs
    new WOW().init();
    

    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 45) {
            $('.nav-bar').addClass('sticky-top shadow-sm').css('top', '0px');
        } else {
            $('.nav-bar').removeClass('sticky-top shadow-sm').css('top', '-100px');
        }
    });


    // Header carousel
    $(".header-carousel").owlCarousel({
        animateOut: 'fadeOut',
        items: 1,
        margin: 0,
        stagePadding: 0,
        autoplay: true,
        smartSpeed: 500,
        dots: true,
        loop: true,
        nav : true,
        navText : [
            '<i class="bi bi-arrow-left"></i>',
            '<i class="bi bi-arrow-right"></i>'
        ],
    });



    // testimonial carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1500,
        center: false,
        dots: false,
        loop: true,
        margin: 25,
        nav : true,
        navText : [
            '<i class="fa fa-arrow-right"></i>',
            '<i class="fa fa-arrow-left"></i>'
        ],
        responsiveClass: true,
        responsive: {
            0:{
                items:1
            },
            576:{
                items:1
            },
            768:{
                items:2
            },
            992:{
                items:2
            },
            1200:{
                items:2
            }
        }
    });


    // Facts counter
    $('[data-toggle="counter-up"]').counterUp({
        delay: 5,
        time: 2000
    });


   // Back to top button
   $(window).scroll(function () {
    if ($(this).scrollTop() > 300) {
        $('.back-to-top').fadeIn('slow');
    } else {
        $('.back-to-top').fadeOut('slow');
    }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });


})(jQuery);


$(document).ready(function()  {
    $(document).off('click', '.add-to-cart').on('click', '.add-to-cart', function(e) {
        const button = $(this);
        let url = $(button).data('url');
        let serviceId = $(button).data('service-id');
        let data = {
            _token: $('meta[name="csrf-token"]').attr('content'),
            serviceId: serviceId,
            quantity:1
        }
        button.attr('disabled', 'disabled');

        $.ajax({
            url: url,
            method: 'post',
            dataType: 'json',
            data: data,
            success: function(response) {
                if (response.success) {
                shoeCartModel(response.cart);
                $('#popupContainer, #popupOverlay').show();
                 button.removeAttr('disabled', 'disabled');

                showSweetAlert('success', response.message);
                } else  {
                    $('#popupContainer, #popupOverlay').show();
                    button.removeAttr('disabled', 'disabled');

                    showSweetAlert('info', response.message);
                }
                button.removeAttr('disabled', 'disabled');
            },
            error: function(xhr, status, errors) {
                console.log(xhr);
                if(xhr.status == 422) {
                    showSweetAlert('error', xhr.responseJSON.message)
                }
                button.removeAttr('disabled', 'disabled');
            }
        });
    });       
})
      

 