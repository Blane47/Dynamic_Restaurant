/**
 * Custom JavaScript / jQuery
 * Saveurs du Cameroun
 */

$(document).ready(function() {

    // =============================================
    // Back to Top Button
    // =============================================
    $(window).scroll(function() {
        if ($(this).scrollTop() > 300) {
            $('#backToTop').fadeIn();
        } else {
            $('#backToTop').fadeOut();
        }
    });

    $('#backToTop').click(function() {
        $('html, body').animate({ scrollTop: 0 }, 600);
        return false;
    });

    // =============================================
    // Fade-in Animation on Scroll
    // =============================================
    function checkFadeIn() {
        $('.fade-in').each(function() {
            var elementTop = $(this).offset().top;
            var viewportBottom = $(window).scrollTop() + $(window).height();

            if (elementTop < viewportBottom - 100) {
                $(this).addClass('visible');
            }
        });
    }

    // Check on page load
    checkFadeIn();

    // Check on scroll
    $(window).scroll(function() {
        checkFadeIn();
    });

    // =============================================
    // Smooth Scroll for Anchor Links
    // =============================================
    $('a[href^="#"]').on('click', function(e) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: target.offset().top - 80
            }, 800);
        }
    });

    // =============================================
    // Add to Cart Animation
    // =============================================
    $('.btn-add-cart').click(function(e) {
        var button = $(this);
        var originalText = button.html();

        // Animate button
        button.html('<i class="bi bi-check"></i> Added!');
        button.addClass('btn-success').removeClass('btn-warning');

        setTimeout(function() {
            button.html(originalText);
            button.removeClass('btn-success').addClass('btn-warning');
        }, 1500);
    });

    // =============================================
    // Quantity Input Controls
    // =============================================
    $('.quantity-minus').click(function() {
        var input = $(this).siblings('input');
        var value = parseInt(input.val());
        if (value > 1) {
            input.val(value - 1);
            input.trigger('change');
        }
    });

    $('.quantity-plus').click(function() {
        var input = $(this).siblings('input');
        var value = parseInt(input.val());
        input.val(value + 1);
        input.trigger('change');
    });

    // =============================================
    // Payment Method Selection
    // =============================================
    $('.payment-option').click(function() {
        $('.payment-option').removeClass('selected');
        $(this).addClass('selected');
        $(this).find('input[type="radio"]').prop('checked', true);
    });

    // =============================================
    // Form Validation Feedback
    // =============================================
    $('form.needs-validation').on('submit', function(e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        $(this).addClass('was-validated');
    });

    // =============================================
    // Navbar Background on Scroll (Optional)
    // =============================================
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('.navbar').addClass('shadow-lg');
        } else {
            $('.navbar').removeClass('shadow-lg');
        }
    });

    // =============================================
    // Image Lazy Loading Enhancement
    // =============================================
    $('img').on('error', function() {
        $(this).attr('src', '../assets/images/placeholder.jpg');
    });

    // =============================================
    // Meal Card Hover Effect (jQuery Animation)
    // =============================================
    $('.meal-card').hover(
        function() {
            $(this).find('.card-img-top').animate({
                opacity: 0.9
            }, 200);
        },
        function() {
            $(this).find('.card-img-top').animate({
                opacity: 1
            }, 200);
        }
    );

    // =============================================
    // Auto-hide Alerts after 5 seconds
    // =============================================
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // =============================================
    // Confirm Delete Actions
    // =============================================
    $('.btn-delete').click(function(e) {
        if (!confirm('Are you sure you want to remove this item?')) {
            e.preventDefault();
        }
    });

    // =============================================
    // Print Receipt
    // =============================================
    $('#printReceipt').click(function() {
        window.print();
    });

});
