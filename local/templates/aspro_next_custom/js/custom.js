/*
You can use this file with your scripts.
It will not be overwritten when you upgrade solution.
*/
(function ($) {
	if (!$) {
		return;
	}

	function enhancePseudoButtons(context) {
		var $context = context ? $(context) : $(document);

		$context.find('[data-event="jqm"], .scroll_btn, .button_toCalc').each(function () {
			if (!/^(a|button|input)$/i.test(this.tagName)) {
				$(this).attr({
					role: 'button',
					tabindex: '0'
				});
			}
		});
	}

	function setImportantStyle(element, property, value) {
		element.style.setProperty(property, value, 'important');
	}

	function getDocumentOffset(element) {
		var rect = element.getBoundingClientRect();

		return {
			left: rect.left + (window.pageXOffset || document.documentElement.scrollLeft || 0),
			top: rect.top + (window.pageYOffset || document.documentElement.scrollTop || 0)
		};
	}

	function getAbsoluteParent(element) {
		var parent = element.parentElement;

		while (parent && parent !== document.body) {
			if (window.getComputedStyle(parent).position !== 'static') {
				return parent;
			}

			parent = parent.parentElement;
		}

		return document.body;
	}

	function dockFloatingButtonsAboveFooter() {
		if (window.avroraFloatingButtonsDocked) {
			return;
		}

		var footer = document.getElementById('footer');
		var ticking = false;
		var footerGap = 18;
		var buttons = [
			{ selector: '.button_toCalc', bottom: 28, extraLift: 0 },
			{ selector: 'a.scroll-to-top', bottom: 102, extraLift: 74 }
		];

		if (!footer) {
			return;
		}

		window.avroraFloatingButtonsDocked = true;

		function update() {
			ticking = false;

			var scrollTop = window.pageYOffset || document.documentElement.scrollTop || 0;
			var viewportBottom = scrollTop + window.innerHeight;
			var footerTop = getDocumentOffset(footer).top;

			buttons.forEach(function (button) {
				var element = document.querySelector(button.selector);

				if (!element) {
					return;
				}

				var height = element.offsetHeight;
				var fixedTop = viewportBottom - button.bottom - height;
				var dockedTop = footerTop - footerGap - button.extraLift - height;
				var offsetParent = getAbsoluteParent(element);
				var parentTop = getDocumentOffset(offsetParent).top;

				if (fixedTop >= dockedTop) {
					setImportantStyle(element, 'position', 'absolute');
					setImportantStyle(element, 'top', (dockedTop - parentTop) + 'px');
					setImportantStyle(element, 'bottom', 'auto');
				} else {
					setImportantStyle(element, 'position', 'fixed');
					element.style.removeProperty('top');
					element.style.removeProperty('bottom');
				}
			});
		}

		function requestUpdate() {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(update);
			}
		}

		update();
		window.addEventListener('scroll', requestUpdate, { passive: true });
		window.addEventListener('resize', requestUpdate);

		if (window.BX && BX.addCustomEvent) {
			BX.addCustomEvent('onAjaxSuccess', requestUpdate);
		}
	}

	$(function () {
		enhancePseudoButtons(document);
		dockFloatingButtonsAboveFooter();
	});

	if (window.BX && BX.addCustomEvent) {
		BX.addCustomEvent('onAjaxSuccess', function () {
			enhancePseudoButtons(document);
		});
	}

	$(document).on('keydown', '[data-event="jqm"], .scroll_btn, .button_toCalc', function (event) {
		var key = event.key || event.which;

		if (key === 'Enter' || key === ' ' || key === 13 || key === 32) {
			event.preventDefault();
			$(this).trigger('click');
		}
	});

	$(document).on('click', '.scroll_btn', function (event) {
		var $target = $('#right_block_ajax');

		if (!$target.length) {
			return;
		}

		event.preventDefault();

		if (typeof window.scroll_block === 'function') {
			window.scroll_block($target);
		} else {
			$('html, body').animate({ scrollTop: $target.offset().top }, 400);
		}
	});

	$(document).on('click', 'a[href="#"], a[href=""]', function (event) {
		if (!$(this).is('[data-event="jqm"]')) {
			event.preventDefault();
		}
	});
})(window.jQuery);
