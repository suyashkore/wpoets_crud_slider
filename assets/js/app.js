(function($){
    "use strict";

    function absUrl(path){
        if (!path) return "";
        if (/^(https?:)?\/\//i.test(path) || /^data:/i.test(path)) return path;
        var base = (window.APP_BASE_URL || "").replace(/\/$/, "");
        if (!base) return path;
        if (path.charAt(0) !== "/") path = "/" + path;
        return base + path;
    }

    function buildDesktopSlides(tabId){
        var slides = (window.APP_DATA && window.APP_DATA.slidesByTab && window.APP_DATA.slidesByTab[tabId]) || [];
        var $slider = $("#desktopSlider");
        $slider.off("afterChange");
        $slider.empty();

        if (!slides.length){
            $slider.append('<div class="p-3 text-muted">No slides in this tab. Add slides from Admin.</div>');
            $("#linkedImage").attr("src", absUrl("/assets/img/placeholder-1.svg"));
            $("#slideCounter").text("");
            if ($slider.hasClass("slick-initialized")) {
                $slider.slick("unslick");
            }
            return;
        }

        slides.forEach(function(s){
            var html = '' +
                '<div>' +
                  '<div class="slide-card">' +
                    '<div class="slide-title">' + escapeHtml(s.title || "") + '</div>' +
                    (s.subtitle ? '<div class="slide-subtitle">' + escapeHtml(s.subtitle) + '</div>' : '') +
                    (s.body ? '<div class="slide-body">' + escapeHtml(s.body) + '</div>' : '') +
                  '</div>' +
                '</div>';
            $slider.append(html);
        });

        if ($slider.hasClass("slick-initialized")) {
            $slider.slick("unslick");
        }

        $slider.slick({
            arrows: true,
            dots: false,
            adaptiveHeight: true
        });

        setLinkedImage(slides[0]);
        updateCounter(1, slides.length);

        $slider.on("afterChange", function(event, slick, currentSlide){
            var idx = currentSlide || 0;
            setLinkedImage(slides[idx]);
            updateCounter(idx + 1, slides.length);
        });
    }

    function setLinkedImage(slide){
        var img = (slide && slide.image_path) ? slide.image_path : "/assets/img/placeholder-1.svg";
        $("#linkedImage").attr("src", absUrl(img));
    }

    function updateCounter(cur, total){
        $("#slideCounter").text(total ? (cur + " / " + total) : "");
    }

    function activateTabButton(tabId){
        $("#tabList .nav-link").removeClass("active");
        $("#tabList .nav-link[data-tab-id='" + tabId + "']").addClass("active");
    }

    function initMobileSliders(){
        $(".mobile-slider").each(function(){
            var tabId = parseInt($(this).data("tab-id"), 10);
            var slides = (window.APP_DATA && window.APP_DATA.slidesByTab && window.APP_DATA.slidesByTab[tabId]) || [];
            var $el = $(this);
            $el.empty();

            if (!slides.length){
                $el.append('<div class="text-muted">No slides in this tab.</div>');
                if ($el.hasClass("slick-initialized")) {
                    $el.slick("unslick");
                }
                return;
            }

            slides.forEach(function(s){
                var bg = absUrl((s && s.image_path) ? s.image_path : "/assets/img/placeholder-1.svg");
                var html = '' +
                    '<div>' +
                      '<div class="mobile-slide" style="background-image:url(\'' + cssEscape(bg) + '\')">' +
                        '<div class="mobile-slide-content">' +
                          '<p class="title">' + escapeHtml(s.title || "") + '</p>' +
                          (s.subtitle ? '<p class="desc">' + escapeHtml(s.subtitle) + '</p>' : '') +
                        '</div>' +
                      '</div>' +
                    '</div>';
                $el.append(html);
            });

            if ($el.hasClass("slick-initialized")) {
                $el.slick("unslick");
            }

            $el.slick({
                arrows: true,
                dots: true,
                adaptiveHeight: false
            });
        });
    }

    function escapeHtml(str){
        return String(str)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function cssEscape(str){
        return String(str).replace(/'/g, "\\'");
    }

    $(function(){
        if (!window.APP_DATA) return;

        var defaultTabId = window.APP_DATA.defaultTabId || 0;

        if (defaultTabId){
            activateTabButton(defaultTabId);
            buildDesktopSlides(defaultTabId);
        } else {
            $("#linkedImage").attr("src", absUrl("/assets/img/placeholder-1.svg"));
        }

        $("#tabList").on("click", ".nav-link", function(){
            var tabId = parseInt($(this).data("tab-id"), 10);
            if (!tabId) return;
            activateTabButton(tabId);
            buildDesktopSlides(tabId);
        });

        initMobileSliders();

        document.addEventListener('shown.bs.collapse', function (event) {
            var $target = $(event.target);
            var $slider = $target.find('.mobile-slider');
            if ($slider.length && $slider.hasClass('slick-initialized')) {
                $slider.slick('setPosition');
            }
        });
    });

})(jQuery);
