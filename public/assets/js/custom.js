// jQuery
jQuery(document).ready(function($) {

    // // Banner 高度自適應
    // function setBannerHeight() {
    //     var windowWidth = $(window).width();
    //     var bannerHeight;

    //     if (windowWidth <= 720) {
    //         bannerHeight = 'var(--banner-ratio-720)';
    //     } else if (windowWidth <= 1024) {
    //         bannerHeight = 'var(--banner-ratio-1024)';
    //     } else if (windowWidth <= 1280) {
    //         bannerHeight = 'var(--banner-ratio-1280)';
    //     } else if (windowWidth <= 1440) {
    //         bannerHeight = 'var(--banner-ratio-1440)';
    //     } else {
    //         bannerHeight = 'var(--banner-ratio-1920)';
    //     }

    //     $('.banner-section').css('height', bannerHeight);
    // }

    // // 初始設置
    // setBannerHeight();

    // // 窗口大小改變時重新設置
    // $(window).resize(function() {
    //     setBannerHeight();
    // });


    var swiper = new Swiper(".heroSwiper", {
            spaceBetween: 30,
            effect: "fade",
            loop: true,
            centeredSlides: true,
            speed: 1000,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            // navigation: {
            //     nextEl: ".swiper-button-next",
            //     prevEl: ".swiper-button-prev",
            // },
            // pagination: {
            //     el: ".swiper-pagination",
            //     clickable: true,
            // },
        });

    //

    function adjustSectionTopMargin() {
        const navigation = $('.navbar');
        $('.section-top').css('margin-top', navigation.outerHeight());
    }
    // 初始設置
    adjustSectionTopMargin();

    // 窗口大小改變時重新設置
    $(window).resize(function() {
        adjustSectionTopMargin();
    });

    function adjustOnilluImage() {
        $('.onillu_img').css({
            top: $('.onillu').height() * 0.5 - $('.onillu_img').height() * 0.5 - 20,
        })

        if ($(window).width() < 992) {
            $('.onillu_img').css({
                top: 50,
            });
            $('.onillu_content').css({
                marginTop: $('.onillu_img').height() + 50,
            });
        } else {
            $('.onillu_content').css({
                marginTop: 0,
            });
        }
    }

    // 初始設置
    adjustOnilluImage();

    // 窗口大小改變時重新設置
    $(window).resize(function() {
        adjustOnilluImage();
    });

    function adjustIlluImage() {
        $('.illu_img').css({
            top: $('.illu').height() * 0.5 - $('.illu_img').height() * 0.5,
        })

        if ($(window).width() < 992) {
            $('.illu_img').css({
                top: 0,
            })
            $('.illu_content').css({
                marginTop: 50,
                // marginBottom: $('.illu_img').height() + 50,
            });
        } else {
            $('.illu_content').css({
                marginTop: 0,
            });
        }
    }

    // 初始設置
    adjustIlluImage();

    // 窗口大小改變時重新設置
    $(window).resize(function() {
        adjustIlluImage();
    });

    function adjustContactInfoPosition() {
        const contactInfo = $('.contact-info');
        const contactSectionTop = $('.contact-section-top');
        const contactIntro = $('.contact-intro');

        contactInfo.css('top', -(contactInfo.height() / 2));
        contactIntro.css('padding-top', contactInfo.height() / 2 + 20);
        contactSectionTop.css('padding-bottom', contactInfo.height() / 2);

        if ($(window).width() < 768) {
            contactIntro.css('padding-top', contactInfo.height() / 3 * 1.25);
            contactSectionTop.css('padding-bottom', contactInfo.height() / 3 * 1.25);
        }

    }

    adjustContactInfoPosition();

    // 窗口大小改變時重新設置
    $(window).resize(function() {
        adjustContactInfoPosition();
    });

    function adjustProcessStepLastPosition() {
        const processStepContainer = $('.process-step-container');
        const progressSectionTop = $('.progress-section-top');
        const illuProcess = $('.illu_process');

        processStepContainer.css('top', -(processStepContainer.height() / 2));
        illuProcess.css('padding-top', processStepContainer.height() / 2 + 20);
        progressSectionTop.css('padding-bottom', processStepContainer.height() / 2);

        if ($(window).width() < 768) {
            illuProcess.css('padding-top', processStepContainer.height() / 3 * 2);
            progressSectionTop.css('padding-bottom', processStepContainer.height() / 3 * 1.5);
        }
    }

    adjustProcessStepLastPosition();

    // 窗口大小改變時重新設置
    $(window).resize(function() {
        adjustProcessStepLastPosition();
    });


    if ($('#main').length > 0) {
        // 滾動到#main
        $('html, body').animate({
            scrollTop: $('#main').offset().top - $('.navbar').height() - 20
        }, 500);
    }

});
