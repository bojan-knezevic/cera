(function() {
    "use strict";
    let pathAdjustment = '';

    $(document).ready(function () {
        let loc = window.location.pathname;
        let dir = loc.substring(0, loc.lastIndexOf('/'));
        let arr = dir.split('/');

        for (let i = 0; i < arr.length - 1; i++)
            pathAdjustment += '../';
        //$.getScript(pathAdjustment + 'assets/javascript/password-strength.js');

        // Sync icon state on load
        const savedTheme = localStorage.getItem('cera_theme') || 'dark';
        $('html').attr('data-theme', savedTheme);
        const $themeIcon = $('#themeIcon');
        if (savedTheme === 'light') {
            $themeIcon.removeClass('bi-moon-fill bi-moon').addClass('bi-sun-fill');
        } else {
            $themeIcon.removeClass('bi-sun-fill bi-sun').addClass('bi-moon-fill');
        }

        // Automatically open #notificationModal when present on the page
        if (document.getElementById('notificationModal')) {
            notificationModal(2000);
        }
    });

    // Toggle theme on <html> instead of <body>
    $(document).on('click', '#themeToggleBtn', function (e) {
        e.preventDefault();
        const $html = $('html');
        const $themeIcon = $('#themeIcon');

        if ($html.attr('data-theme') === 'dark') {
            $html.attr('data-theme', 'light');
            localStorage.setItem('cera_theme', 'light');
            $themeIcon.removeClass('bi-moon-fill bi-moon').addClass('bi-sun-fill');
        } else {
            $html.attr('data-theme', 'dark');
            localStorage.setItem('cera_theme', 'dark');
            $themeIcon.removeClass('bi-sun-fill bi-sun').addClass('bi-moon-fill');
        }
    });

    $(document).on('click', '.scroll-top', function () {
        $('html, body').animate({ scrollTop: 0 }, 'smooth');
    });

    let scrollPosition = 0;
    window.scrollCarousel = function(direction) {
        const $track = $('#carouselTrack');
        const $card = $track.find('.collection-card').first();
        const cardWidth = $card.outerWidth(true);

        scrollPosition += direction * cardWidth;

        const maxScroll = $track[0].scrollWidth - $track.parent().width();
        if (scrollPosition < 0) scrollPosition = 0;
        if (scrollPosition > maxScroll) scrollPosition = maxScroll;

        $track.css('transform', `translateX(-${scrollPosition}px)`);
    };


    // Notification Modal
    function notificationModal(timeout = 10000) {
        const modalEl = document.getElementById('notificationModal');
        if (!modalEl) return;

        if (window.bootstrap && window.bootstrap.Modal) {
            const instance = bootstrap.Modal.getOrCreateInstance(modalEl);
            instance.show();
            setTimeout(() => {
                instance.hide();
            }, timeout);
        } else if (typeof $(modalEl).modal === 'function') {
            $(modalEl).modal('show');
            setTimeout(() => {
                $(modalEl).modal('hide');
            }, timeout);
        } else {
            console.warn('Modal is not loaded.');
        }
    }
    window.notificationModal = notificationModal;

    const $sidebar = $("#adminSidebar");
    const $toggleBtn = $("#toggleSidebarBtn");

    // Collapse or expand the entire left sidebar
    $toggleBtn.on("click", function () {
        const isCollapsed = $sidebar.toggleClass("is-collapsed").hasClass("is-collapsed");
        $(this).attr("aria-expanded", String(!isCollapsed));
    });

    // Expand or collapse individual sidebar sections
    $("[data-group-toggle]").on("click", function () {
        const $btn = $(this);
        const targetId = $btn.attr("data-group-toggle");
        const $sublist = $("#" + targetId);

        if (!$sublist.length) {
            return;
        }

        // If sidebar was collapsed to icon rail, expand it first
        if ($sidebar.hasClass("is-collapsed")) {
            $sidebar.removeClass("is-collapsed");
            $toggleBtn.attr("aria-expanded", "true");
            $sublist.stop(true, true).slideDown(180);
            $btn.attr("aria-expanded", "true");
            return;
        }

        const isCurrentlyExpanded = $btn.attr("aria-expanded") === "true";
        $sublist.stop(true, true).slideToggle(180);
        $btn.attr("aria-expanded", String(!isCurrentlyExpanded));
    });

    // Highlight active sidebar link on click
    $(".nav-sublist a").on("click", function () {
        $(".nav-sublist a").removeClass("is-active");
        $(this).addClass("is-active");
    });
})();