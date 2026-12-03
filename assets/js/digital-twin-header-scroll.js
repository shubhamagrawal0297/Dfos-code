(function () {
    function headerCanScroll(header) {
        return header.scrollWidth > header.clientWidth + 1;
    }

    function bindHeaderScroll(header) {
        var dragStartX = 0;
        var dragStartLeft = 0;
        var dragging = false;
        var dragged = false;

        if (header.getAttribute('data-dt-scroll-bound') === '1') {
            return;
        }
        header.setAttribute('data-dt-scroll-bound', '1');

        header.addEventListener('wheel', function (event) {
            if (!headerCanScroll(header)) {
                return;
            }
            var delta = Math.abs(event.deltaX) > Math.abs(event.deltaY) ? event.deltaX : event.deltaY;
            if (delta === 0) {
                return;
            }
            var maxScroll = header.scrollWidth - header.clientWidth;
            var next = header.scrollLeft + delta;
            if (next < 0) {
                next = 0;
            } else if (next > maxScroll) {
                next = maxScroll;
            }
            if (next === header.scrollLeft) {
                return;
            }
            header.scrollLeft = next;
            event.preventDefault();
        }, { passive: false });

        header.addEventListener('pointerdown', function (event) {
            if (!headerCanScroll(header) || event.button !== 0) {
                return;
            }
            dragging = true;
            dragged = false;
            dragStartX = event.clientX;
            dragStartLeft = header.scrollLeft;
        });

        header.addEventListener('pointermove', function (event) {
            if (!dragging) {
                return;
            }
            var deltaX = event.clientX - dragStartX;
            if (Math.abs(deltaX) < 6) {
                return;
            }
            dragged = true;
            header.scrollLeft = dragStartLeft - deltaX;
        });

        function endDrag() {
            dragging = false;
        }

        header.addEventListener('pointerup', endDrag);
        header.addEventListener('pointercancel', endDrag);
        header.addEventListener('click', function (event) {
            if (!dragged) {
                return;
            }
            event.preventDefault();
            event.stopPropagation();
            dragged = false;
        }, true);
    }

    function bindAll() {
        var headers = document.querySelectorAll('.dt-twin-nav .btn-twin-header');
        var index = 0;
        for (index = 0; index < headers.length; index += 1) {
            bindHeaderScroll(headers[index]);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindAll);
    } else {
        bindAll();
    }
})();
