/*
Plugin Name: TWB Woocommerce Reviews
*/
jQuery(function ($) {
	$('.twb-color-picker').wpColorPicker();

	// Show only the settings for the selected layout.
	var $layout = $('#twb_wcr_layout');

	function twbToggleLayoutFields() {
		var layout = $layout.val();

		$('.twb_slider').toggle(layout === 'Slider');
		$('.twb_list').toggle(layout === 'List');
		$('.twb_ms').toggle(layout === 'Masonry');
	}

	$layout.on('change', twbToggleLayoutFields);
	twbToggleLayoutFields();
});
