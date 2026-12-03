(function ($) {
	'use strict';

	var initWidget = function ($scope) {
		if (!$scope.find('.starter-portfolio-hero').length) {
			return;
		}
	};

	$(window).on('elementor/frontend/init', function () {
		if (window.elementorFrontend && window.elementorFrontend.hooks) {
			window.elementorFrontend.hooks.addAction(
				'frontend/element_ready/starter-portfolio-hero.default',
				initWidget
			);
		}
	});
})(jQuery);
