<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Register the frontend CSS/JS (registering loads nothing by itself).
 * Safe to call more than once.
 */
function twb_wcr_register_assets() {
	if ( wp_style_is( 'twb_wc_reviews_styles', 'registered' ) ) {
		return;
	}
	wp_register_style( 'twb_wc_reviews_styles', TWB_WC_REVIEWS_URL . 'inc/css/twb_wc_reviews_main.css', array(), TWB_WC_REVIEWS_VERSION, 'all' );
	wp_register_style( 'twb_wc_reviews_slick_css', TWB_WC_REVIEWS_URL . 'inc/css/slick.css', array(), TWB_WC_REVIEWS_VERSION, 'all' );
	wp_register_script( 'twb_wc_reviews_slick_js', TWB_WC_REVIEWS_URL . 'inc/js/slick.min.js', array( 'jquery' ), TWB_WC_REVIEWS_VERSION, true );
	wp_register_script( 'twb_wc_ms_external_lib', TWB_WC_REVIEWS_URL . 'inc/js/masonry_pkg.min.js', array( 'imagesloaded' ), '4.2.2', true );
}

/**
 * Load the frontend CSS/JS for the selected layout, with the inline settings CSS/JS attached.
 *
 * Called when the shortcode renders (and earlier, from twb_wc_reviews_scripts(), when the
 * shortcode is found in the page content), so nothing loads on pages without reviews.
 * Runs once per page, however many shortcodes the page has.
 */
function twb_wcr_enqueue_assets() {
	static $done = false;
	if ( $done ) {
		return;
	}
	$done = true;

	// Block themes render the shortcode before wp_enqueue_scripts runs, so make sure
	// the handles exist first (inline CSS/JS is only attached to registered handles).
	twb_wcr_register_assets();

	$options = get_option( 'twb_wc_reviews_option' );
	$options = is_array( $options ) ? $options : array();
	$layout  = isset( $options['twb_wcr_layout'] ) ? $options['twb_wcr_layout'] : 'Slider';

	wp_enqueue_style( 'twb_wc_reviews_styles' );
	wp_add_inline_style( 'twb_wc_reviews_styles', twb_wcr_inline_css( $options ) );

	if ( 'Masonry' === $layout ) {
		$masonry_lib = isset( $options['twb_wcr_ms_external_lib'] ) ? 'twb_wc_ms_external_lib' : 'masonry';

		// Handle without a file: only carries the init script and pulls in its dependencies.
		wp_register_script( 'twb_wcr_masonry_init', false, array( 'jquery', 'imagesloaded', $masonry_lib ), TWB_WC_REVIEWS_VERSION, true );
		wp_enqueue_script( 'twb_wcr_masonry_init' );
		wp_add_inline_script( 'twb_wcr_masonry_init', twb_wcr_masonry_js( $options ) );

	} elseif ( 'List' !== $layout ) {
		wp_enqueue_style( 'twb_wc_reviews_slick_css' );
		wp_enqueue_script( 'twb_wc_reviews_slick_js' );
		wp_add_inline_script( 'twb_wc_reviews_slick_js', twb_wcr_slider_js( $options ) );
	}
}

// Inline CSS from the settings (colors, list/masonry box styles, legacy custom CSS).
function twb_wcr_inline_css( $options ) {
	$layout = isset( $options['twb_wcr_layout'] ) ? $options['twb_wcr_layout'] : '';
	$text   = isset( $options['twb_wcr_txtcolor'] ) ? sanitize_hex_color( $options['twb_wcr_txtcolor'] ) : '';
	$bg     = isset( $options['twb_wcr_bgcolor'] ) ? sanitize_hex_color( $options['twb_wcr_bgcolor'] ) : '';
	$css    = '';

	if ( $text ) {
		$css .= '.twb_wc_reviews .twb_wc_reviews_ct p,
.twb_wc_reviews .twb_wc_reviews_ct p:hover,
.twb_wc_reviews .twb_wc_reviews_ct p:focus,
.twb_wc_reviews .twb_wc_reviews_ratings_wrap .star-rating:before,
.twb_wcr_author, .twb_wcr_date { color: ' . $text . ' !important; }
';
	}

	if ( '' === $layout ) {
		// Settings never saved: default slider background.
		$css .= '.twb_wc_reviews_slide_wrap { background-color: ' . ( $bg ? $bg : '#a6946e' ) . ' !important; }
';
	} elseif ( 'Slider' === $layout ) {
		if ( $bg ) {
			$css .= '.twb_wc_reviews_slide_wrap { background-color: ' . $bg . ' !important; }
';
		}
	} elseif ( 'List' === $layout || 'Masonry' === $layout ) {
		if ( $bg ) {
			$css .= '.twb_wc_reviews { background-color: ' . $bg . ' !important; }
';
		}
		$css .= '.twb_wc_reviews_wrapper .twb_wc_reviews { margin-bottom: 15px; }
.twb_wc_reviews { box-shadow: inset 0px 0px 8px rgba(0, 0, 0, 0.16); }
@media screen and (max-width:767px) {
	.twb_wc_reviews { width: 100% !important; margin-right: 0 !important; clear: both !important; }
}
';
	}

	if ( ! empty( $options['twb_wcr_custom_css'] ) ) {
		$css .= wp_strip_all_tags( $options['twb_wcr_custom_css'] );
	}

	return $css;
}

// Shortcode messages (no reviews, WooCommerce missing): shown only to users who can edit content,
// so visitors just see nothing.
function twb_wcr_editor_notice( $message ) {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	printf(
		'<p class="twb_wcr_editor_notice">%s <em>%s</em></p>',
		esc_html( $message ),
		esc_html__( '(Only visible to logged-in editors.)', 'twb-woocommerce-reviews' )
	);
}

// Slider init script.
function twb_wcr_slider_js( $options ) {
	$fade  = ( isset( $options['twb_wcr_slider_effect'] ) && 'Fade' === $options['twb_wcr_slider_effect'] ) ? 'true' : 'false';
	$speed = isset( $options['twb_wcr_slider_speed'] ) ? absint( $options['twb_wcr_slider_speed'] ) : 300;

	return "jQuery(function($){
	$('.twb_wc_reviews_slide').slick({
		adaptiveHeight: true,
		autoplay: true,
		dots: false,
		infinite: true,
		fade: {$fade},
		cssEase: 'linear',
		speed: {$speed},
		prevArrow: '<div class=\"twb_wcr_prev_arrow\"></div>',
		nextArrow: '<div class=\"twb_wcr_next_arrow\"></div>'
	});
});";
}

// Masonry init script.
function twb_wcr_masonry_js( $options ) {
	$gutter = isset( $options['twb_wcr_ms_gutter'] ) ? absint( $options['twb_wcr_ms_gutter'] ) : 20;

	return "jQuery(function($){
	var \$container = $('.twb_wc_reviews_slide_wrap');
	\$container.imagesLoaded(function(){
		\$container.masonry({
			itemSelector: '.twb_wc_reviews',
			columnWidth: '.twb_wc_reviews_msnry_selector',
			percentPosition: true,
			fitWidth: false,
			gutter: {$gutter}
		});
	});
});";
}
