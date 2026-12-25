
jQuery(document).ready(function ($) {

    var reviewSlider = wcrr_frontend_obj.active_template_slider;

    if (reviewSlider !== 'yes') {
        return;
    }

    var $reviewList = $('.woocommerce-Reviews .commentlist');

    if (!$reviewList.length) {
        return;
    }

    var $reviews = $reviewList.children('li.review');

    var visibleReviews = 3;
    var currentIndex = 0;
    var totalReviews = $reviews.length;

    if (totalReviews <= visibleReviews) {
        return;
    }

    // Hide all existing reviews initially
    $reviews.hide();

    // Slider wrapper
    $reviewList.addClass('wcrr-review-slider');

    // Navigation buttons
    var $navigation = $('<div class="wcrr-slider-navigation"></div>');

    var $prev = $('<button type="button" class="wcrr-prev">Previous</button>');
    var $next = $('<button type="button" class="wcrr-next">Next</button>');

    $navigation.append($prev, $next);

    $reviewList.after($navigation);

    function showReviews() {

        $reviews.hide();

        for (var i = 0; i < visibleReviews; i++) {
            var index = (currentIndex + i) % totalReviews;

            $reviews.eq(index).show();
        }

        // Button states
        $prev.prop('disabled', currentIndex === 0);
        $next.prop('disabled', currentIndex >= totalReviews - visibleReviews);

    }

    // Next button
    $next.on('click', function () {

        if (currentIndex < totalReviews - visibleReviews) {
            currentIndex++;
            showReviews();
        }

    });

    // Previous button
    $prev.on('click', function () {

        if (currentIndex > 0) {
            currentIndex--;
            showReviews();
        }

    });

    // Initial display
    showReviews();

});
