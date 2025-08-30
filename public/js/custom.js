$(document).ready(function () {
    // fixed header
    $(window).on('scroll', function () {
        if ($(window).scrollTop() > 100) {
            $('#fixedHeader').addClass('header-fixed');
        }
        else {
            $('#fixedHeader').removeClass('header-fixed');
        }
    });
    //mobile menu
    $('#humBurger').on('click', function () {
        $(this).toggleClass('active');
        $('.mobile-menu-container').toggleClass('active');
    });
    // mobile mega menu
    $('.menu-has-dropdown').on('click', function () {
        $(this).next('.mobile-mega-menu').slideToggle(300);
        $(this).find('i').toggleClass('active');
    });
    // sub menu
    $('.mob-menu-has-child-sub').on('click', function () {
        $(this).find('.mob-mm-nest').slideToggle(300);
    });
    // banner slider
    var owl = $('.banner-section .owl-carousel');
    owl.owlCarousel({
        items: 1,
        loop: true,
        margin: 0,
        dots: false,
        nav: false,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverpause: false,
        responsive: {
            0: {
                dots: false,
                nav: false,
            },
            600: {
                dots: false,
                nav: false,
            },
            1000: {
                dots: false,
            }
        }
    });
    $('.play').on('click', function () {
        owl.trigger('play.owl.autoplay', [1000])
    })
    $('.stop').on('click', function () {
        owl.trigger('stop.owl.autoplay')
    });
    // arrow img
    let prevArrow = '<img src="./img/arrowPrev.png" alt="arrow-prev-img" title="arrow-prev" />';
    let nextArrow = '<img src="./img/arrowNext.png" alt="arrow-prev-img" title="arrow-prev" />';

    // feature slider
    var owl = $('.f-product-slider-section .owl-carousel');
    owl.owlCarousel({
        items: 3,
        loop: true,
        margin: 20,
        dots: false,
        nav: true,
        navText: [
            prevArrow,
            nextArrow
        ],
        autoplay: false,
        autoplayTimeout: 5000,
        autoplayHoverpause: false,
        responsive: {
            0: {
                dots: false,
                nav: true,
                items: 1,
            },
            600: {
                dots: false,
                nav: true,
                items: 2,
            },
            1000: {
                nav: true,
                dots: false,
                items: 3,
            }
        }
    });
    // sensory product
    var owl = $('.sensory-slider .owl-carousel');
    owl.owlCarousel({
        items: 4,
        loop: true,
        margin: 40,
        dots: false,
        nav: true,
        navText: [
            prevArrow,
            nextArrow
        ],
        autoplay: false,
        autoplayTimeout: 5000,
        autoplayHoverpause: false,
        responsive: {
            0: {
                dots: false,
                nav: true,
                items: 1,
            },
            600: {
                dots: false,
                nav: true,
                items: 2,
            },
            1000: {
                nav: true,
                dots: false,
                items: 4,
            }
        }
    });
    // testimonial slider
    var owl = $('.testimonial-container .owl-carousel');
    owl.owlCarousel({
        items: 4,
        loop: true,
        margin: 40,
        dots: false,
        nav: true,
        navText: [
            prevArrow,
            nextArrow
        ],
        autoplay: false,
        autoplayTimeout: 3000,
        autoplayHoverpause: false,
        responsive: {
            0: {
                dots: false,
                nav: true,
                items: 1,
            },
            600: {
                dots: false,
                nav: true,
                items: 2,
            },
            1000: {
                nav: true,
                dots: false,
                items: 4,
            }
        }
    });
    // brand slider
    var owl = $('.brand-slider .owl-carousel');
    owl.owlCarousel({
        items: 5,
        loop: true,
        margin: 40,
        dots: false,
        nav: true,
        navText: [
            prevArrow,
            nextArrow
        ],
        autoplay: false,
        autoplayTimeout: 3000,
        autoplayHoverpause: false,
        responsive: {
            0: {
                dots: false,
                nav: true,
                items: 2,
            },
            600: {
                dots: false,
                nav: true,
                items: 4,
            },
            1000: {
                nav: true,
                dots: false,
                items: 5,
            }
        }
    });
    // filter drop down
    $('.filter-box-header').on('click', function () {
        $(this).find('.filter-icon').toggleClass('active');
        $(this).next('.filter-box-content').slideToggle(300);

    });
    // range slider
    const rangeInput = document.querySelectorAll(".range-input input"),
        priceInput = document.querySelectorAll(".price-input input"),
        range = document.querySelector(".slider .progress");
    let priceGap = 1000;

    rangeInput.forEach(input => {
        input.addEventListener("input", e => {
            let minVal = parseInt(rangeInput[0].value),
                maxVal = parseInt(rangeInput[1].value);

            range.style.left = ((minVal / rangeInput[0].max) * 100) + "%";
            range.style.right = 100 - (maxVal / rangeInput[1].max) * 100 + "%";

            if ((maxVal - minVal) < priceGap) {
                if (e.target.className === "range-min") {
                    rangeInput[0].value = maxVal - priceGap
                } else {
                    rangeInput[1].value = minVal + priceGap;
                }
            } else {
                range.style.left = ((minVal / rangeInput[0].max) * 100) + "%";
                range.style.right = 100 - (maxVal / rangeInput[1].max) * 100 + "%";
            }
        });
    });

    $('#rangeMin').on('input', function () {
        console.log($(this).val())
        let minChangePrice = $(this).val();
        $('#minPrice').html(minChangePrice);
    });
    $('#rangeMax').on('input', function () {
        let maxChangePrice = $(this).val();
        $('#maxPrice').html(maxChangePrice);
    });
    // filter menu
    $('.filter-link-icon').on('click', function () {
        console.log($(this).parent('li').find('.filter-mega-menu-container'));
        $(this).toggleClass('active');
        $(this).parent('li').find('.filter-mega-menu-container').first().slideToggle(300);
    });
    // list grid layout
    $('.list-grid-icon').on('click', function () {
        $('.list-grid-icon').removeClass('list-grid-active ');
        $(this).addClass('list-grid-active');
    });
    $('#gocList').on('click', function () {
        $('#searchResultProduct').addClass('list-layout');
        $('.list-layout .col-lg-4').addClass('col-lg-12');
    });
    $('#gocGrid').on('click', function () {
        $('#searchResultProduct').removeClass('list-layout');
        $('.serach-result-product .col-lg-4').removeClass('col-lg-12');

    });
    // product gallery
    $('.thum-img a').click(function (e) {
        e.preventDefault();
        let currentProductImg = $(this).attr('href');
        $('.main-product-img img').attr('src', currentProductImg);
    });
    // show product color img
    $('#moreProductColorImg').on('click', function () {
        $(this).hide(100);
        $('.hide-product-color-choice-img').show(300)
    });
    // product modal step 2
    $('.moreReviewImgNext img').on('click', function () {
        $('#moreProductReviewModal').removeClass('view-more-review-modal').addClass('headless-modal');
        $('#oldModalContent').hide();
        $('#newModalContent').show();
    });
    // close modal step two
    $('#StepTwoClose').on('click', function () {
        $('#moreProductReviewModal').addClass('view-more-review-modal').removeClass('headless-modal');
        $('#newModalContent').hide();
        $('#oldModalContent').show();
    });
    // back to user
    $('#backToUser').on('click', function () {
        $('#moreProductReviewModal').addClass('view-more-review-modal').removeClass('headless-modal');
        $('#newModalContent').hide();
        $('#oldModalContent').show();
    });
    // might like slider
    var owl = $('.owl-carousel.might-like');
    owl.owlCarousel({
        items: 3,
        loop: true,
        margin: 40,
        dots: false,
        nav: false,
        navText: [
            prevArrow,
            nextArrow
        ],
        autoplay: false,
        autoplayTimeout: 3000,
        autoplayHoverpause: false,
        responsive: {
            0: {
                dots: false,
                nav: false,
                items: 1,
            },
            600: {
                dots: false,
                nav: false,
                items: 2,
            },
            1000: {
                nav: false,
                dots: false,
                items: 3,
            }
        }
    });
    //  similar product
    var owl = $('.owl-carousel.goc-similar-product');
    owl.owlCarousel({
        items: 6,
        loop: true,
        margin: 40,
        dots: false,
        nav: false,
        navText: [
            prevArrow,
            nextArrow
        ],
        autoplay: true,
        autoplayTimeout: 4000,
        autoplayHoverpause: false,
        responsive: {
            0: {
                dots: false,
                nav: false,
                items: 2,
                margin: 20,

            },
            600: {
                dots: false,
                nav: false,
                items: 3,
            },
            1000: {
                nav: false,
                dots: false,
                items: 6,
            }
        }
    });
    // dec-show more
    $('.dec-show-more').on('click', function () {
        $('.dec-hidesec').slideDown('300');
        $(this).hide(100);
        $('.dec-show-less').show(200);
    });
    // show-less
    $('.dec-show-less').on('click', function () {
        $('.dec-hidesec').slideUp('300');
        $(this).hide(100);
        $('.dec-show-more').show(200);
    });
    // safety show more
    $('.sep-show-more').on('click', function () {
        $('.sep-hidesec').slideDown('300');
        $(this).hide(100);
        $('.sep-show-less').show(200)
    });
    // sep show less
    $('.sep-show-less').on('click', function () {
        $('.sep-hidesec').slideUp(300);
        $(this).hide(100);
        $('.sep-show-more').show(200);
    });
    // tab one info
    $('.add-info-one-show-more').on('click', function(){
         $('.add-info-one-hide-sec').slideDown(300);
         $(this).hide(100);
         $('.add-info-one-show-less').show(200)
    });
    // tab one show less
    $('.add-info-one-show-less').on('click', function(){
        $('.add-info-one-hide-sec').slideUp(300);
        $(this).hide(100);
        $('.add-info-one-show-more').show(200);
    });
       // tab two info
       $('.add-info-two-show-more').on('click', function(){
        $('.add-info-two-hide-sec').slideDown(300);
        $(this).hide(100);
        $('.add-info-two-show-less').show(200)
   });
   // tab two show less
   $('.add-info-two-show-less').on('click', function(){
       $('.add-info-two-hide-sec').slideUp(300);
       $(this).hide(100);
       $('.add-info-two-show-more').show(200);
   });
});
