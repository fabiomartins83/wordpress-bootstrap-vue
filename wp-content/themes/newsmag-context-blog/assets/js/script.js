/*
  Version: 1.0.0
  Author: postmagtemes.com
  global window, document, define, jQuery, setInterval, clearInterval etc.
 
*/

jQuery(document).ready(
    function () {
        // ratio img makeover
        function newsmag_context_blog_img_height_match(centernewsmainClass) {
            var section_length1 = jQuery(centernewsmainClass).length;
            var img_width_array1 = [];
            img_width_array1.length = 0;
            for (let i = 0; i < section_length1; i++) {
                img_width_array1.push(jQuery(centernewsmainClass + ':eq(' + i + ')').outerWidth());
            }
            var img_max_width1 = Math.max.apply(Math, img_width_array1) / 1.618;
            jQuery(centernewsmainClass).css('height', img_max_width1 + 'px');
        }

        function newsmag_context_blog_frontmatchHeight(mainClass) {
            var section_length1 = jQuery(mainClass).length;

            //Assign variable to push all height of columns 
            var column_height_array1 = [];

            // reset the value
            column_height_array1.length = 0;

            //Loop for push height of each column
            for (var i = 0; i < section_length1; i++) {
                column_height_array1.push(jQuery(mainClass + ':eq(' + i + ')').outerHeight());
            }
            //Get maximum height of the column
            var column_max_height1 = Math.max.apply(Math, column_height_array1);

            jQuery(mainClass).css('min-height', column_max_height1 + 'px');
        }

        jQuery(window).on('load', function () {
            newsmag_context_blog_frontmatchHeight('#main-news .col-lg-3 .slick-slide .blog-snippet');
            newsmag_context_blog_img_height_match('.wrapper_centernews');
        });

        jQuery(window).on('resize', function () {
            let resizeTimeout;
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(function () {
                newsmag_context_blog_frontmatchHeight('#main-news .col-lg-3 .slick-slide .blog-snippet');
                newsmag_context_blog_img_height_match('.wrapper_centernews');
            }, 500); // Adjust delay as needed
        });


        function newsmag_context_blog_matchHeight(mainClass, changeclass) {
            // function change the css of targeted changeclass that depends on maincalss properties.

            var section_length1 = jQuery(mainClass).length;
            //Assign variable to push all height of columns 

            var column_height_array1 = [];

            // reset the value
            column_height_array1.length = 0;

            //Loop for push height of each column
            for (var i = 0; i < section_length1; i++) {
                column_height_array1.push(jQuery(mainClass + ':eq(' + i + ')').outerHeight());
            }

            //Get maximum height of the column
            var column_max_height1 = Math.max.apply(Math, column_height_array1);

            jQuery(changeclass).css('min-height', column_max_height1 + 'px');
            jQuery(changeclass).css('display', 'block');

        }

        if (jQuery('.full-width .slick-slide .blog-snippet a').hasClass('img-holder')) {
            // In case, there are posts with image and without image in full-width sidebar slider.
            // Maintaine equal height of all that posts which do not have image as equal to standard one that has image. Here the elongated post title is shown trimed so that structure of image post is maintained.
            newsmag_context_blog_matchHeight('.full-width .slick-slide .blog-snippet img', '.full-width .slick-slide .blog-snippet');

        } else {
            // In case ,there are only posts without image in full-width sidebar slider.
            // Maintaine equal height of all that posts as equal to same height to each other. Here the elongated post title is also shown without trim.
            newsmag_context_blog_matchHeight('.full-width .slick-slide .blog-content', '.full-width .slick-slide .blog-snippet');
        }
        newsmag_context_blog_matchHeight('.grid-column-block .blog-snippet', '.grid-column-block .blog-snippet');
        newsmag_context_blog_matchHeight('.mix-grid-column-block .post-right .upper-right .blog-snippet', '.mix-grid-column-block .post-right .upper-right .blog-snippet');
        newsmag_context_blog_matchHeight('.mix-grid-column-block .post-right .lower-right .blog-snippet', '.mix-grid-column-block .post-right .lower-right .blog-snippet');
        newsmag_context_blog_matchHeight('#scroll-news .slick-slide div', '#scroll-news .slick-slide div');


        jQuery(window).on('resize', function () {
            let resizeTimeout;
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(function () {
                if (jQuery('.full-width .slick-slide .blog-snippet a').hasClass('img-holder')) {
                    // In case, there are posts with image and without image in full-width sidebar slider.
                    // Maintaine equal height of all that posts which do not have image as equal to standard one that has image. Here the elongated post title is shown trimed so that structure of image post is maintained.
                    newsmag_context_blog_matchHeight('.full-width .slick-slide .blog-snippet img', '.full-width .slick-slide .blog-snippet');

                } else {
                    // In case ,there are only posts without image in full-width sidebar slider.
                    // Maintaine equal height of all that posts as equal to same height to each other. Here the elongated post title is also shown without trim.
                    newsmag_context_blog_matchHeight('.full-width .slick-slide .blog-content', '.full-width .slick-slide .blog-snippet');
                }

                newsmag_context_blog_matchHeight('.grid-column-block .blog-snippet', '.grid-column-block .blog-snippet');
                newsmag_context_blog_matchHeight('.mix-grid-column-block .post-right .upper-right .blog-snippet', '.mix-grid-column-block .post-right .upper-right .blog-snippet');
                newsmag_context_blog_matchHeight('.mix-grid-column-block .post-right .lower-right .blog-snippet', '.mix-grid-column-block .post-right .lower-right .blog-snippet');
                newsmag_context_blog_matchHeight('#scroll-news .slick-slide div', '#scroll-news .slick-slide div');

            }, 500); // Adjust delay as needed
        });
        function newsmag_context_blog_handleTabPress(e) {
            const toggleButton = document.querySelector('.navbar-toggler');
            toggleButton.setAttribute('tabindex', -1);
            toggleButton.focus()
            toggleButton.setAttribute('tabindex', 0);
            e.preventDefault();
        }

        function newsmag_context_blog_setupResponsiveMenu(e) {
            if (window.innerWidth < 992) {
                document.querySelector("#main-menu > li:last-of-type").addEventListener("keydown", newsmag_context_blog_handleTabPress);

            } else {
                if (document.querySelector("#main-menu > li:last-of-type") != null) {
                    document.querySelector("#main-menu > li:last-of-type").removeEventListener("keydown", newsmag_context_blog_handleTabPress);
                }
            }
        }

        window.addEventListener('resize', newsmag_context_blog_setupResponsiveMenu);
        newsmag_context_blog_setupResponsiveMenu();

        if (newsmag_context_blog_localizedvalue.newsmag_context_blog_sidemenu == 1) {

            jQuery('.header .navbar-toggler.hamburger-mainmenu').click(
                function () {
                    jQuery('.header .navbar-toggler #nav-icon').toggleClass('open');
                }
            );
        }

        /*===============================
            main news Slider
        =================================*/

        jQuery('.news-slider-block').slick({
            arrows: true,
            vertical: true,
            verticalSwiping: true,
            autoplay: true,
            autoplayHoverPause: true,
            dots: false,
            infinite: true,
            autoplaySpeed: 2500,
            speed: 2500,
            slidesToShow: 3,
            slidesToScroll: 1,
            prevArrow: '<button aria-label="leftnews-left-arrow" type="button" class="PrevArrow slick-next fas fa-angle-down"></button>',
            nextArrow: '<button aria-label="leftnews-right-arrow" type="button" class="NextArrow slick-prev fas fa-angle-up"></button>',
            dots: false,
            responsive: [
                {
                    breakpoint: 991,
                    settings: {
                        slidesToShow: 1,
                        speed: 3000,
                        autoplaySpeed: 3000,
                    }
                },


            ]

        });

        jQuery('.center-news-slider-block').slick({
            infinite: true,
            arrows: true,
            speed: 300,
            slidesToShow: 1,
            autoplay: false,
            slidesToScroll: 1,
            fade: false,
            swipeToSlide: true,
            dots: false,

        });

        jQuery('.blog-slider-main').slick(
            {
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: false,
                autoplay: true,
                swipeToSlide: true,
                asNavFor: '.blog-slider-thmb',
                responsive: [
                    {
                        breakpoint: 768,
                        settings: {
                            arrows: true
                        }
                    }
                ]
            }
        );

        jQuery('.blog-slider-thmb').slick(
            {
                slidesToShow: 3,
                slidesToScroll: 1,
                asNavFor: '.blog-slider-main',
                centerMode: false,
                focusOnSelect: true,
                vertical: true,
                autoplay: true,
                swipeToSlide: true,
                responsive: [
                    {
                        breakpoint: 992,
                        settings: {
                            vertical: false
                        },
                    }
                ]
            }
        );

        /*===============================
            scroll news Slider
        =================================*/
        jQuery('.scroll-news-slider').slick({
            speed: 10000,
            autoplay: true,
            autoplaySpeed: 0,
            centerMode: true,
            cssEase: 'linear',
            variableWidth: true,
            infinite: true,
            initialSlide: 1,
            arrows: false,
            buttons: false
        });

        if (newsmag_context_blog_localizedvalue.newsmag_context_blog_sidebar_fullwidth_enable_value == 1) {

            jQuery('.sidebar-slider-content').slick(
                {
                    infinite: true,
                    arrows: false,
                    speed: 500,
                    slidesToShow: 1,
                    autoplay: true,
                    slidesToScroll: 1,
                    swipeToSlide: true
                }
            );
        };
        jQuery('.related-post').slick(
            {
                dots: false,
                infinite: true,
                arrows: true,
                speed: 500,
                slidesToShow: 2,
                autoplay: true,
                slidesToScroll: 1,
                fade: false,
                swipeToSlide: true,
                responsive: [
                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            }
        );

        var newsmag_context_blog_headingArray = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
        newsmag_context_blog_headingArray.forEach(
            function (value, index, array) {

                jQuery(".sidebar-block.sidebar-block-title " + value).wrap('<div class="sidebar-title"></div>');
                jQuery(".sidebar-block.widget_block " + value).wrap('<div class="sidebar-title"></div>');

            }
        );


        /*====================================
            Scrool Up
        ======================================*/
        jQuery.scrollUp({
            scrollName: 'scrollUp',      // Element ID
            scrollDistance: 1000,         // Distance from top/bottom before showing element (px)
            scrollFrom: 'top',           // 'top' or 'bottom'
            scrollSpeed: 300,            // Speed back to top (ms)
            animationSpeed: 200,         // Animation speed (ms)
            scrollTrigger: false,        // Set a custom triggering element. Can be an HTML string or jQuery object
            scrollTarget: false,         // Set a custom target element for scrolling to. Can be element or number
            scrollText: ["<i class='fa fa-angle-double-up'></i>"], // Text for element, can contain HTML
            scrollTitle: false,          // Set a custom <a> title if required.
            scrollImg: false,            // Set true to use image
            activeOverlay: false,        // Set CSS color to display scrollUp active point, e.g '#00FFFF'
            zIndex: 2147483647           // Z-Index for the overlay
        });

        // Function to check if the target div is in the viewport
        function newsmag_context_blog_isElementInViewport(el) {
            var elementTop = el.offset().top;
            var elementBottom = elementTop + el.outerHeight();
            var viewportTop = jQuery(window).scrollTop();
            var viewportBottom = viewportTop + jQuery(window).height();
            return elementBottom > viewportTop && elementTop < viewportBottom;
        }
        function newsmag_context_blog_onScroll() {
            var targetclass1 = jQuery('.top-header');
            var targetclass2 = jQuery('.banner-author-info .site-title');
            var targetclass3 = jQuery('.home-section');

            if (targetclass1.length > 0) {
                if (newsmag_context_blog_isElementInViewport(targetclass1)) {
                    const scrollPosition1 = window.scrollY;
                    jQuery(".top-header").css({ "opacity": 1 - scrollPosition1 * 0.005, "transform": 'translateY(' + -scrollPosition1 * 0.05 + 'px)' });
                    jQuery(".t-header-holder, .top-header .advertise").css({ "transform": 'translateY(' + -scrollPosition1 * 0.5 + 'px)' });
                }
            }

            if (targetclass2.length > 0) {
                if (newsmag_context_blog_isElementInViewport(targetclass2)) {

                    const scrollPosition2 = window.scrollY;
                    jQuery(".banner-author-info ").css({ "transform": 'scale(' + (1 - (scrollPosition2 * 0.0009)) + ',' + (1 - (scrollPosition2 * 0.0009)) + ') translateY(-35%)' });

                }
            }
            if (targetclass3.length > 0) {
                if (newsmag_context_blog_isElementInViewport(targetclass3)) {
                    const scrollPosition3 = window.scrollY;
                    jQuery(".custom-header").css({ "transform": 'scale(' + (1 + (scrollPosition3 * 0.0009)) + ',' + (1 + (scrollPosition3 * 0.0009)) + ')' });

                }
            }

        }

        // Attach the scroll event listener
        jQuery(window).on('scroll', newsmag_context_blog_onScroll);

        // Check on page load
        newsmag_context_blog_onScroll();
        // End 
        // change color

        // hover on insta-video-hover
        jQuery('.insta-video-hover').hover(function newsmag_context_blog_toggleControls() {
            if (this.hasAttribute("controls")) {
                this.removeAttribute("controls")
            } else {
                this.setAttribute("controls", "controls")
            }
        })
        jQuery(function ($) {
            // AJAX pagination to load blog to its position after click on next page button, it is not for load more
            jQuery('body').on('click', '.pagination a', function (e) {
                e.preventDefault();
                var newsmag_context_blog_link = $(this).attr('href');
                $.ajax({
                    type: 'GET',
                    url: newsmag_context_blog_link,
                    success: function (data) {
                        var $data = $(data);
                        var postWrapper = $data.find('.main-blog-body').html();

                        jQuery('.main-blog-body').html(postWrapper);
                        history.pushState(null, null, newsmag_context_blog_link);
                    }
                });
                setTimeout(function () {
                    jQuery('html, body').animate({
                        scrollTop: jQuery('.main-blog-holder').offset().top
                    });
                }, 300);

            });
        });
        jQuery('ul.sub-menu a').removeClass('nav-link');

        // this prevent foucs on hyperlink after hover
        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function () {
                this.blur();
            });
        });
    }
);


// below fix for tab and shift tab toggle inside sidepanel menu

window.lastTabbable = '';
var newsmag_context_blog_findInsiders = function (newsmag_context_blog_elem) {

    var tabbable = newsmag_context_blog_elem.find('input, button, a').filter(':visible');

    var firstTabbable = tabbable.first();

    if (tabbable.last().next().children().length == 0) {
        lastTabbable = tabbable.last();
    }
    else {
        tabbable.last().focus(function () {
            jQuery(this).addClass('show');
            tabbable.last().next().addClass('show');
        })

        tabbable.last().next().children().last().focusout(function () {
            tabbable.last().removeClass('show');
            tabbable.last().next().removeClass('show');
        });
        lastTabbable = tabbable.last().next().children().last();
    }


    /*set focus on first input*/
    firstTabbable.focus();

    /*redirect last tab to first input*/
    lastTabbable.on('keydown', function (e) {
        if ((e.which === 9 && !e.shiftKey)) {
            e.preventDefault();
            firstTabbable.focus();
        }
    });

    /*redirect first shift+tab to last input*/
    firstTabbable.on('keydown', function (e) {
        if ((e.which === 9 && e.shiftKey)) {
            e.preventDefault();
            lastTabbable.focus();
        }
    });

};

function openNav() {
    jQuery("#sidepanel").css({ "width": "auto", "display": "block", "min-width": "250px" });
    newsmag_context_blog_findInsiders(jQuery('#sidepanel'));
}

function closeNav() {
    jQuery("#sidepanel").css({ "width": "0", "display": "none" });
    jQuery(".sidepanel-button-1").focus();
}

// added for smooth scroll effect
document.addEventListener('DOMContentLoaded', function () {
    // Initialize Lenis
    const lenis = new Lenis({
        smooth: true,
        lerp: 0.05, // Moderate lerp intensity
    });

    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }

    requestAnimationFrame(raf);

});
// end

//show category dropdown in mixgrid section
document.addEventListener('DOMContentLoaded', function () {
    const dropdown = document.getElementById('catDropdown');
    if (!dropdown) return;

    dropdown.addEventListener('change', function () {
        const url = this.value;
        if (url) {
            window.open(url, '_blank');
        }
    });
});

// auto play youtube video
jQuery(function ($) {
    var $window1 = $(window);
    var iframeLength1 = $('.autoplay iframe').length
    // var videoHeight1 = $video1.outerHeight();
    $window1.on('load', function () {
        for (var i = 0; i < iframeLength1; i++) {
            $(".autoplay iframe")[i].src += '&autoplay=1&end=30&mute=1';
        }

    });
});

/* auto run own video autoplay in homepage */
jQuery(function ($) {
    var $window1 = $(window);
    $window1.on('load', function () {
        var vid = document.querySelector(".autoplay video");
        if (!vid) return;

        // Ensure browser allows autoplay
        vid.muted = true;
        vid.playsInline = true;
        vid.setAttribute('muted', '');
        vid.setAttribute('playsinline', '');
        vid.setAttribute('autoplay', '');

        // try to play and fallback to user interaction if blocked
        var playPromise = vid.play();
        if (playPromise !== undefined) {
            playPromise.catch(function () {
                var startOnInteraction = function () {
                    vid.muted = true;
                    vid.play().catch(function () { });
                    document.removeEventListener('click', startOnInteraction);
                    document.removeEventListener('touchstart', startOnInteraction);
                };
                document.addEventListener('click', startOnInteraction, { once: true });
                document.addEventListener('touchstart', startOnInteraction, { once: true });
            });
        }

        // loop behavior: reset when >= 15s
        vid.addEventListener('timeupdate', function () {
            if (vid.currentTime >= 15) {
                vid.currentTime = 0;
                vid.play().catch(function () { });
            }
        });

        // ensure it's playing
        if (vid.paused) {
            vid.play().catch(function () { });
        }
    });
});