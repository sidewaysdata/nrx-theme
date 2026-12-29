/* NorCal RallyCross: mobile menu toggle and dropdown handling */
(function () {
    'use strict';

    var header = document.querySelector('.site-header');
    var toggle = document.querySelector('.menu-toggle');
    if (!header || !toggle) {
        return;
    }

    toggle.addEventListener('click', function () {
        var open = header.classList.toggle('is-menu-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.classList.toggle('no-scroll', open);
    });

    // Parent items whose link is "#" (the Events folder) open their submenu instead of navigating.
    var parents = header.querySelectorAll('.menu-item-has-children > a');
    parents.forEach(function (link) {
        link.setAttribute('aria-haspopup', 'true');
        link.setAttribute('aria-expanded', 'false');
        link.addEventListener('click', function (e) {
            var href = link.getAttribute('href');
            if (!href || href === '#') {
                e.preventDefault();
                var item = link.parentElement;
                var open = item.classList.toggle('is-open');
                link.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
        });
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.menu-item-has-children')) {
            header.querySelectorAll('.menu-item-has-children.is-open').forEach(function (item) {
                item.classList.remove('is-open');
                var a = item.querySelector(':scope > a');
                if (a) {
                    a.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && header.classList.contains('is-menu-open')) {
            toggle.click();
            toggle.focus();
        }
    });
})();
