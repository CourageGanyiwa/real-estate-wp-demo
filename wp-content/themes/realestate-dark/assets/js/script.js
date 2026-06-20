(function ($) {
	'use strict';

	$(document).ready(function () {
		var header = $('#masthead');
		var headerHeight = header.outerHeight();

		$('#page').css('padding-top', headerHeight + 'px');

		$(window).on('scroll', function () {
			if ($(this).scrollTop() > 100) {
				header.addClass('header-scrolled');
			} else {
				header.removeClass('header-scrolled');
			}
		});

		$('a[href*="#"]:not([href="#"])').on('click', function () {
			if (
				location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') &&
				location.hostname === this.hostname
			) {
				var target = $(this.hash);
				target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
				if (target.length) {
					$('html, body').animate(
						{
							scrollTop: target.offset().top - headerHeight,
						},
						800
					);
					return false;
				}
			}
		});

		var contactForm = $('.contact-form');
		if (contactForm.length) {
			contactForm.on('submit', function (e) {
				e.preventDefault();
				var submitBtn = $(this).find('button[type="submit"]');
				var originalText = submitBtn.text();
				submitBtn.text('Sending...').prop('disabled', true);

				$.ajax({
					url: premiumEstates.ajaxUrl || ajaxurl,
					type: 'POST',
					data: {
						action: 'premium_estates_send_contact',
						name: $(this).find('input[name="name"]').val(),
						email: $(this).find('input[name="email"]').val(),
						subject: $(this).find('input[name="subject"]').val(),
						message: $(this).find('textarea[name="message"]').val(),
					},
					success: function (response) {
						if (response.success) {
							alert(response.data);
							contactForm[0].reset();
						} else {
							alert(response.data || 'Sorry, there was an error.');
						}
					},
					error: function () {
						alert('Sorry, there was an error. Please try again.');
					},
					complete: function () {
						submitBtn.text(originalText).prop('disabled', false);
					},
				});
			});
		}

		$('.feature-card, .service-card, .team-card').each(function (i) {
			$(this).css('animation-delay', i * 0.1 + 's');
		});
	});
})(jQuery);
