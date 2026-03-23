jQuery(document).ready(function ($) {
    const $navToggle = $('.js-nav-toggle');
    const $headerNavigation = $('.header__navigation');

    $navToggle.on('click', function () {
        setHeaderMenuHeight();

        const $currentElement = $(this);

        $currentElement.toggleClass('active');
        $currentElement.siblings('ul').slideToggle();
        $headerNavigation.toggleClass('active');
        $('body, html').toggleClass('lock-scroll');
    });

    $(window).on('resize', function () {
        setHeaderMenuHeight();

        $navToggle.removeClass('active');
        $headerNavigation.removeClass('active');
        $('.menu-chevron').removeClass('active');
        $('.sub-menu').attr('style', '');
        $navToggle.siblings('ul').attr('style', '');
        $('body, html').removeClass('lock-scroll');
    });

    $('.menu-chevron').on('click', function (e) {
        e.preventDefault();

        const $currentElement = $(this);
        const $subMenu = $currentElement.closest('li').children('.sub-menu');

        if ($(window).width() < 992) {
            $currentElement.toggleClass('active');
            $subMenu.slideToggle();
        }
    });

    function setHeaderMenuHeight() {
        const $menu = $('#menu-header');

        if ($(window).width() >= 992) {
            $menu.css({
                height: 'auto',
                top: '0'
            });
        } else {
            const headerSize = $('#header').innerHeight();
            const menuSize = $(window).innerHeight() - headerSize;

            $menu.css({
                height: menuSize + 'px',
                top: headerSize + 'px'
            });
        }
    }
});