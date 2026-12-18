/* globals jQuery */
/* App WP Smartbanner – Color Picker Admin Script v2.2 */
(function ($) {
	'use strict';
	$(document).ready(function () {
		$('.smartbanner-color-picker').wpColorPicker({
			change: function () {
				// Live preview update placeholder (can be extended).
			},
			clear: function () {
				// On clear, reset to data-default-color.
			},
		});
	});
})(jQuery);
