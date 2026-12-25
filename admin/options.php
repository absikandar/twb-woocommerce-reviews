<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;
// Add sub page to the Settings Menu
add_action('admin_menu', 'twb_settings');
add_action('admin_init', 'twb_settings_register' );
add_action('admin_init', 'twb_wcr_handle_reset' );

// Reset settings to defaults. Runs before the page renders, then redirects back.
function twb_wcr_handle_reset() {
	if ( ! isset( $_POST['twb_wcr_reset'] ) ) {
		return;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to reset these settings.', 'twb-woocommerce-reviews' ) );
	}

	check_admin_referer( 'twb_wcr_nonce_act', 'twb_wcr_nonce' );

	delete_option( 'twb_wc_reviews_option' );

	wp_safe_redirect( add_query_arg( 'twb_wcr_reset', '1', admin_url( 'options-general.php?page=twb-woocommerce-reviews' ) ) );
	exit;
}

// Strip ?twb_wcr_reset=1 from the address bar so the notice doesn't repeat on reload.
add_filter( 'removable_query_args', function ( $args ) {
	$args[] = 'twb_wcr_reset';
	return $args;
} );

function twb_settings() {
	add_options_page( __('TWB Woocommerce Reviews Option Page', 'twb-woocommerce-reviews'), __('TWB Woocommerce Reviews', 'twb-woocommerce-reviews'), 'manage_options', 'twb-woocommerce-reviews', 'twb_wcr');
}
// Register our settings. Add the settings section, and settings fields
function twb_settings_register(){
	register_setting( 'twb_wc_reviews_settings', 'twb_wc_reviews_option', [ 'sanitize_callback' => 'twb_wc_reviews_sanitize'] );
		add_settings_section( 'twb_section', __( 'Display', 'twb-woocommerce-reviews' ), 'twb_section_fn', __FILE__ );
		add_settings_section( 'twb_section_layout', __( 'Layout', 'twb-woocommerce-reviews' ), 'twb_section_fn', __FILE__ );
		add_settings_section( 'twb_section_style', __( 'Colors & CSS', 'twb-woocommerce-reviews' ), 'twb_section_fn', __FILE__ );
		add_settings_field( 'twb_hide_pimg',  __('Hide Product Image?', 'twb-woocommerce-reviews'),  'twb_hide_pimg_fn',  __FILE__,  'twb_section' );
		add_settings_field( 'twb_hide_pname',  __('Hide Product Name?', 'twb-woocommerce-reviews'),  'twb_hide_pname_fn',  __FILE__,  'twb_section' );
		add_settings_field( 'twb_remove_p_link',  __('Remove Product link from title and image?', 'twb-woocommerce-reviews'),  'twb_remove_p_link_fn',  __FILE__,  'twb_section' );
		add_settings_field('twb_hide_star', __('Hide Star Ratings?', 'twb-woocommerce-reviews'), 'twb_hide_star_fn', __FILE__, 'twb_section');
		add_settings_field( 'twb_remove_review_link',  __('Remove link from review text?', 'twb-woocommerce-reviews'),  'twb_remove_review_link_fn',  __FILE__,  'twb_section' );
		add_settings_field( 'twb_limit_review_txt',  __('Limit review text? (Number of words to show in each review)', 'twb-woocommerce-reviews'),  'twb_limit_review_txt_fn',  __FILE__,  'twb_section' );
		add_settings_field( 'twb_hide_avatar',  __('Hide Review Author Avatar?', 'twb-woocommerce-reviews'),  'twb_hide_vatar_fn',  __FILE__,  'twb_section' );
		add_settings_field('twb_hide_author', __('Hide Review Author Name?', 'twb-woocommerce-reviews'), 'twb_hide_author_fn', __FILE__, 'twb_section');
		add_settings_field('twb_show_date', __('Display Review Date?', 'twb-woocommerce-reviews'), 'twb_show_date_fn', __FILE__, 'twb_section');
		add_settings_field('twb_random_order', __('Randomize Comments Display?', 'twb-woocommerce-reviews'), 'twb_random_order_fn', __FILE__, 'twb_section');
		add_settings_field('twb_wcr_layout', __('Select Layout', 'twb-woocommerce-reviews'), 'twb_layout_select_fn', __FILE__, 'twb_section_layout');
		add_settings_field('twb_wcr_slider_effect', __('Slider Effect', 'twb-woocommerce-reviews'), 'twb_layout_slider_effect_fn', __FILE__, 'twb_section_layout', array( 'class' => 'twb_slider' ));
		add_settings_field('twb_wcr_slider_speed', __('Slider/Fade Effect Speed (in milliseconds)', 'twb-woocommerce-reviews'), 'twb_layout_slider_speed_fn', __FILE__, 'twb_section_layout', array( 'class' => 'twb_slider' ));
		add_settings_field('twb_wcr_layout_col', __('Select Columns', 'twb-woocommerce-reviews'), 'twb_layout_col_fn', __FILE__, 'twb_section_layout', array( 'class' => 'twb_list' ));
		add_settings_field('twb_wcr_layout_ms_col', __('Masonry Columns', 'twb-woocommerce-reviews'), 'twb_layout_ms_col_fn', __FILE__, 'twb_section_layout', array( 'class' => 'twb_ms' ) );
		add_settings_field('twb_wcr_ms_gutter', __('Masonry Gutter Size', 'twb-woocommerce-reviews'), 'twb_layout_ms_gutter_fn', __FILE__, 'twb_section_layout', array( 'class' => 'twb_ms' ));
		add_settings_field('twb_wcr_ms_external_lib', __('Load External Masonry Library (leave unchecked if not sure)', 'twb-woocommerce-reviews'), 'twb_wcr_ms_external_lib_fn', __FILE__, 'twb_section_layout', array( 'class' => 'twb_ms' ));
		add_settings_field('twb_wcr_bgcolor', __('Background Color', 'twb-woocommerce-reviews'), 'twb_bgcolor_fn', __FILE__, 'twb_section_style');
		add_settings_field('twb_wcr_txtcolor', __('Text Color', 'twb-woocommerce-reviews'), 'twb_txtcolor_fn', __FILE__, 'twb_section_style');	
		add_settings_field('twb_wcr_custom_css', __('Custom CSS', 'twb-woocommerce-reviews'), 'twb_custom_css_fn', __FILE__, 'twb_section_style');
}

function twb_section_fn() {
	echo'';	
}

// Help text shown under a settings field.
function twb_wcr_field_desc( $text ) {
	printf( '<p class="description">%s</p>', esc_html( $text ) );
}

function twb_hide_pimg_fn() {	
	
	$options = (array) get_option( 'twb_wc_reviews_option' ) ;

	if ( !isset( $options['twb_hide_pimg'] ) )

	$options['twb_hide_pimg'] = 0;

	echo'<input type="checkbox" id="'.esc_attr('twb_hide_pimg').'" name="'.esc_attr('twb_wc_reviews_option[twb_hide_pimg]').'" value="1" ' . checked(1, $options['twb_hide_pimg'], false) . '/>';
}

function twb_hide_pname_fn() {	
	
	$options = (array) get_option( 'twb_wc_reviews_option' ) ;

	if (!isset( $options['twb_hide_pname'] ) )
	$options['twb_hide_pname'] = 0;
 
	echo'<input type="checkbox" id="'.esc_attr('twb_hide_pname').'" name="'.esc_attr('twb_wc_reviews_option[twb_hide_pname]').'" value="1" ' . checked(1, $options['twb_hide_pname'], false) . '/>';
}

function twb_remove_p_link_fn() {	
	
	$options =  (array) get_option( 'twb_wc_reviews_option' ) ;
	
	if (!isset( $options['twb_remove_p_link'] )) 
  	$options['twb_remove_p_link'] = 0;
	
	echo'<input type="checkbox" id="'.esc_attr('twb_remove_p_link').'" name="'.esc_attr('twb_wc_reviews_option[twb_remove_p_link]').'" value="1" ' . checked(1, $options['twb_remove_p_link'], false) . '/>';
}

function twb_hide_vatar_fn() {	
	
	$options = (array) get_option( 'twb_wc_reviews_option' ) ;
	
	if (!isset( $options['twb_hide_avatar'] )) 
  	$options['twb_hide_avatar'] = 0;
	
	echo'<input type="checkbox" id="'.esc_attr('twb_hide_avatar').'" name="'.esc_attr('twb_wc_reviews_option[twb_hide_avatar]').'" value="1" ' . checked(1, $options['twb_hide_avatar'], false) . '/>';

}

function twb_hide_star_fn() {
	
	$options =   (array) get_option( 'twb_wc_reviews_option' ) ;

	if (!isset( $options['twb_hide_star'] )) 
  	$options['twb_hide_star'] = 0;
	
	echo'<input type="checkbox" id="'.esc_attr('twb_hide_star').'" name="'.esc_attr('twb_wc_reviews_option[twb_hide_star]').'" value="1" ' . checked(1, $options['twb_hide_star'], false) . '/>';

}

function twb_remove_review_link_fn() {	
	
	$options =   (array) get_option( 'twb_wc_reviews_option' ) ;
	
	if (!isset( $options['twb_remove_review_link'] )) 
  	$options['twb_remove_review_link'] = 0;
	
	echo'<input type="checkbox" id="'.esc_attr('twb_remove_review_link').'" name="'.esc_attr('twb_wc_reviews_option[twb_remove_review_link]').'" value="1" ' . checked(1, $options['twb_remove_review_link'], false) . '/>';
}

function twb_limit_review_txt_fn() {	
	
	$options =   (array) get_option( 'twb_wc_reviews_option' ) ;
	
	if (!isset( $options['twb_limit_review_txt'] )) 
  	$options['twb_limit_review_txt'] = "";
	
	$limit = absint( $options['twb_limit_review_txt'] );

	echo '<input type="number" min="0" id="twb_limit_review_txt" name="twb_wc_reviews_option[twb_limit_review_txt]" value="' . ( $limit ? esc_attr( $limit ) : '' ) . '" /> ';
	twb_wcr_field_desc( __( 'Number Only - Leave Empty to display full review text.', 'twb-woocommerce-reviews' ) );

}

function twb_hide_author_fn() {
	
	$options =   (array) get_option( 'twb_wc_reviews_option' ) ;

	if (!isset( $options['twb_hide_author'] )) 
  	$options['twb_hide_author'] = 0;
	
	echo'<input type="checkbox" id="'.esc_attr('twb_hide_author').'" name="'.esc_attr('twb_wc_reviews_option[twb_hide_author]').'" value="1" ' . checked(1, $options['twb_hide_author'], false) . '/>';

}

function twb_show_date_fn() {
	
	$options =   (array) get_option( 'twb_wc_reviews_option' ) ;

	if (!isset( $options['twb_show_date'] )) 
  	$options['twb_show_date'] = 0;
	
	echo'<input type="checkbox" id="'.esc_attr('twb_show_date').'" name="'.esc_attr('twb_wc_reviews_option[twb_show_date]').'" value="1" ' . checked(1, $options['twb_show_date'], false) . '/>';

}

function twb_random_order_fn() {
	
	$options =   (array) get_option( 'twb_wc_reviews_option' ) ;

	if (!isset( $options['twb_random_order'] )) 
  	$options['twb_random_order'] = 0;
	
	echo'<input type="checkbox" id="'.esc_attr('twb_random_order').'" name="'.esc_attr('twb_wc_reviews_option[twb_random_order]').'" value="1" ' . checked(1, $options['twb_random_order'], false) . '/> ';
	twb_wcr_field_desc( __( 'Select this checkbox if you want to display comments in random order.', 'twb-woocommerce-reviews' ) );

}

function twb_layout_select_fn() {
	
	$options =   (array) get_option( 'twb_wc_reviews_option' ) ;
	
	$items = array("Slider", "List", "Masonry" );
	
	if (!isset( $options['twb_wcr_layout'] )) 
  	$options['twb_wcr_layout'] = esc_attr('Slider');

	echo "<select id='".esc_attr('twb_wcr_layout')."' name='".esc_attr('twb_wc_reviews_option[twb_wcr_layout]')."'>";
	foreach($items as $item) {
		$selected = ($options['twb_wcr_layout']==$item) ? 'selected="selected"' : '';
		echo "<option id='".esc_attr($item)."' value='".esc_attr($item)."' $selected>".esc_html($item)."</option>";// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo "</select>";
}

function twb_layout_slider_effect_fn() {
	
	$options =  (array) get_option( 'twb_wc_reviews_option' ) ;
	
	$items = array("Slide", "Fade" );
	
	if (!isset( $options['twb_wcr_slider_effect'] )) 
  	$options['twb_wcr_slider_effect'] = esc_attr('Slide');
	
	echo "<select id='".esc_attr('twb_wcr_slider_effect')."' class='' name='".esc_attr('twb_wc_reviews_option[twb_wcr_slider_effect]')."'>";
	foreach($items as $item) {
		$selected = ($options['twb_wcr_slider_effect']==$item) ? 'selected="selected"' : '';
		echo "<option id='".esc_attr($item)."' value='".esc_attr($item)."' $selected>".esc_html($item)."</option>";// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo "</select>";
	
	twb_wcr_field_desc( __( '(Only applicable if slider layout is selected)', 'twb-woocommerce-reviews' ) );

}

function twb_layout_slider_speed_fn() {
	
	$options =   (array) get_option( 'twb_wc_reviews_option' ) ;
	
	if (!isset( $options['twb_wcr_slider_speed'] )) 
  	$options['twb_wcr_slider_speed'] = esc_attr('300');
	
	echo'<input type="number" id="'.esc_attr('twb_wcr_slider_speed').'" class="" name="'.esc_attr('twb_wc_reviews_option[twb_wcr_slider_speed]').'" value="'.intval( $options['twb_wcr_slider_speed'] ).'" />';
	
	twb_wcr_field_desc( __( 'Default = 300 (Only applicable if slider layout is selected)', 'twb-woocommerce-reviews' ) );
	
}

function twb_layout_col_fn() {
	
	$options =   (array) get_option( 'twb_wc_reviews_option' ) ;
	
	$items = array("One", "Two", "Three" );
	
	if (!isset( $options['twb_wcr_layout_col'] )) 
  	$options['twb_wcr_layout_col'] = esc_attr( 'One' );

	echo"<select id='".esc_attr('twb_wcr_layout_col')."' class='' name='".esc_attr('twb_wc_reviews_option[twb_wcr_layout_col]')."'>";
	foreach($items as $item) {
		$selected = ($options['twb_wcr_layout_col']==$item) ? 'selected="selected"' : '';
		echo "<option value='".esc_attr($item)."' $selected>".esc_html($item)."</option>";// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo "</select>";
	twb_wcr_field_desc( __( '(Only applicable if List layout is selected)', 'twb-woocommerce-reviews' ) );

}

function twb_layout_ms_col_fn() {
	
	$options =   (array) get_option( 'twb_wc_reviews_option' ) ;
	
	$items = array( "3", "2" );
	
	if (!isset( $options['twb_wcr_layout_ms_col'] )) 
  	$options['twb_wcr_layout_ms_col'] = esc_attr('3');

	echo"<select id='".esc_attr('twb_wcr_layout_ms_col')."' class='' name='".esc_attr('twb_wc_reviews_option[twb_wcr_layout_ms_col]')."'>";
	foreach($items as $item) {
		$selected = ($options['twb_wcr_layout_ms_col']==$item) ? 'selected="selected"' : '';
		echo "<option id='".esc_attr($item)."' value='".esc_attr($item)."' $selected>".esc_html($item)."</option>";// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo "</select>";
	twb_wcr_field_desc( __( '(Only applicable if Masonry layout is selected)', 'twb-woocommerce-reviews' ) );

}

function twb_layout_ms_gutter_fn() {
	
	$options =   (array) get_option( 'twb_wc_reviews_option' ) ;
	
	if (!isset( $options['twb_wcr_ms_gutter'] )) 
  	$options['twb_wcr_ms_gutter'] = esc_attr('20');
	
	echo'<input type="number" id="'.esc_attr('twb_wcr_ms_gutter').'" class="" name="'.esc_attr('twb_wc_reviews_option[twb_wcr_ms_gutter]').'" value="'.intval( $options['twb_wcr_ms_gutter'] ). '" />';
	
	twb_wcr_field_desc( __( 'Default = 20 (Only change if necessary.)', 'twb-woocommerce-reviews' ) );

}

function twb_wcr_ms_external_lib_fn() {	
	
	$options =   (array) get_option( 'twb_wc_reviews_option' ) ;
	
	if (!isset( $options['twb_wcr_ms_external_lib'] )) 
  	$options['twb_wcr_ms_external_lib'] = 0;
	
	echo'<input type="checkbox" id="'.esc_attr('twb_wcr_ms_external_lib').'" name="'.esc_attr('twb_wc_reviews_option[twb_wcr_ms_external_lib]').'" value="1" ' . checked(1, $options['twb_wcr_ms_external_lib'], false) . '/>';
	
	twb_wcr_field_desc( __( 'Default is Disabled (Only check this box if wordpress masonry library not working.)', 'twb-woocommerce-reviews' ) );
}

function twb_bgcolor_fn() {
	
	$options =   (array) get_option( 'twb_wc_reviews_option' ) ;
	
	if (!isset( $options['twb_wcr_bgcolor'] )) 
  	$options['twb_wcr_bgcolor'] = esc_attr( '#a6946e' );
	
	echo'<input type="text" id="'.esc_attr('twb_wcr_bgcolor').'" class="twb-color-picker" name="'.esc_attr('twb_wc_reviews_option[twb_wcr_bgcolor]').'" data-default-color="'.esc_attr('#a6946e').'" value="'.esc_attr($options['twb_wcr_bgcolor']).'" />';
}

function twb_txtcolor_fn() {
	
	$options =   (array) get_option( 'twb_wc_reviews_option' ) ;
	
	if (!isset( $options['twb_wcr_txtcolor'] )) 
  	$options['twb_wcr_txtcolor'] = esc_attr('#fff');

	echo'<input type="text" id="'.esc_attr('twb_wcr_txtcolor').'" class="twb-color-picker" name="'.esc_attr('twb_wc_reviews_option[twb_wcr_txtcolor]').'" data-default-color="'.esc_attr('#fff').'" value="'.esc_attr($options['twb_wcr_txtcolor']).'" />';
}

function twb_custom_css_fn() {
	
	$options =  (array) get_option( 'twb_wc_reviews_option' );
	
	if ( !isset( $options['twb_wcr_custom_css'] ) ) {
		$options['twb_wcr_custom_css'] = "";
	} else {
		echo '<pre class="twb-wcr-legacy-css">' . esc_html( wp_strip_all_tags( $options['twb_wcr_custom_css'] ) ) . '</pre>';
	}

	printf(
		'<p class="description twb-wcr-legacy-note">%s</p>',
		wp_kses(
			sprintf(
				/* translators: %s: URL of the Customizer */
				__( 'This field is no longer supported and will be removed in a future update. Please add your CSS under <a href="%s">Appearance &gt; Customize &gt; Additional CSS</a>.', 'twb-woocommerce-reviews' ),
				esc_url( admin_url( 'customize.php' ) )
			),
			array( 'a' => array( 'href' => array() ) )
		)
	);
}

// Return $input[ $key ] if it is one of $allowed, otherwise $default.
function twb_wcr_allowed_value( $input, $key, $allowed, $default ) {
	$value = isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ? (string) $input[ $key ] : '';
	return in_array( $value, $allowed, true ) ? $value : $default;
}

//sanitization
function twb_wc_reviews_sanitize( $input ) {

    $output = [];
    $checkboxes = [
        'twb_hide_pimg',
        'twb_hide_pname',
        'twb_remove_p_link',
        'twb_hide_avatar',
        'twb_hide_star',
        'twb_remove_review_link',
        'twb_hide_author',
        'twb_show_date',
        'twb_random_order',
        'twb_wcr_ms_external_lib',
    ];

    foreach ( $checkboxes as $field ) {
    	if ( ! empty( $input[ $field ] ) ) {
        	$output[ $field ] = 1;
    	}
    }

    // Select fields: only the listed values are allowed, anything else falls back to the default.
    $output['twb_wcr_layout']        = twb_wcr_allowed_value( $input, 'twb_wcr_layout', array( 'Slider', 'List', 'Masonry' ), 'Slider' );
    $output['twb_wcr_slider_effect'] = twb_wcr_allowed_value( $input, 'twb_wcr_slider_effect', array( 'Slide', 'Fade' ), 'Slide' );
    $output['twb_wcr_layout_col']    = twb_wcr_allowed_value( $input, 'twb_wcr_layout_col', array( 'One', 'Two', 'Three' ), 'One' );
    $output['twb_wcr_layout_ms_col'] = twb_wcr_allowed_value( $input, 'twb_wcr_layout_ms_col', array( '2', '3' ), '3' );

    // Empty or 0 = no limit (full review text).
    $output['twb_limit_review_txt'] = ! empty( $input['twb_limit_review_txt'] )
        ? absint( $input['twb_limit_review_txt'] )
        : '';

    $output['twb_wcr_slider_speed'] = isset($input['twb_wcr_slider_speed'])
        ? absint($input['twb_wcr_slider_speed'])
        : 300;

    $output['twb_wcr_ms_gutter'] = isset($input['twb_wcr_ms_gutter'])
        ? absint($input['twb_wcr_ms_gutter'])
        : 20;
    $output['twb_wcr_bgcolor'] = sanitize_hex_color(
        $input['twb_wcr_bgcolor'] ?? '#a6946e'
    );

    $output['twb_wcr_txtcolor'] = sanitize_hex_color(
        $input['twb_wcr_txtcolor'] ?? '#fff'
    );

    // Legacy Custom CSS has no input any more (read-only since 1.7.6).
    // Keep the saved value so it isn't silently deleted when settings are saved.
    $saved = get_option( 'twb_wc_reviews_option' );
    if ( is_array( $saved ) && ! empty( $saved['twb_wcr_custom_css'] ) ) {
        $output['twb_wcr_custom_css'] = wp_strip_all_tags( $saved['twb_wcr_custom_css'] );
    }

    return $output;
}

// Render each settings section in its own box.
function twb_wcr_render_sections( $page ) {
	global $wp_settings_sections;

	if ( empty( $wp_settings_sections[ $page ] ) ) {
		return;
	}

	foreach ( (array) $wp_settings_sections[ $page ] as $section ) {
		echo '<div class="postbox twb-wcr-section" id="' . esc_attr( $section['id'] ) . '">';
		if ( $section['title'] ) {
			echo '<h2 class="twb-wcr-box-title">' . esc_html( $section['title'] ) . '</h2>';
		}
		echo '<div class="inside"><table class="form-table" role="presentation">';
		do_settings_fields( $page, $section['id'] );
		echo '</table></div></div>';
	}
}

// Display the admin options page
function twb_wcr() {
	?>
	<div class="wrap twb-wcr-wrap">

		<div class="twb-wcr-header">
			<div class="twb-wcr-header__left">
				<h1 class="twb-wcr-header__title">
					<?php esc_html_e( 'TWB Woocommerce Reviews', 'twb-woocommerce-reviews' ); ?>
					<span class="twb-wcr-header__version"><?php echo esc_html( 'v' . TWB_WC_REVIEWS_VERSION ); ?></span>
				</h1>
				<p class="twb-wcr-header__desc"><?php esc_html_e( 'Show your WooCommerce product reviews anywhere with a shortcode, in a slider, list or masonry layout.', 'twb-woocommerce-reviews' ); ?></p>
			</div>
			<a href="<?php echo esc_url( 'https://wppatch.com/contact/?utm_source=twb_wcr_header_feature' ); ?>" class="button button-primary" target="_blank" rel="noopener"><?php esc_html_e( 'Request a Custom Feature', 'twb-woocommerce-reviews' ); ?></a>
		</div>
		<hr class="wp-header-end">

		<?php
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display flag only, set by our own redirect.
		if ( isset( $_GET['twb_wcr_reset'] ) ) {
			printf( '<div class="notice notice-success is-dismissible"><p>%s</p></div>', esc_html__( 'Plugin settings have been reset to defaults.', 'twb-woocommerce-reviews' ) );
		}
		?>

		<div id="poststuff">
			<div id="post-body" class="metabox-holder columns-2">

				<div id="post-body-content">
					<form action="options.php" method="post" id="twb_form">
						<?php
						settings_fields( 'twb_wc_reviews_settings' );
						twb_wcr_render_sections( __FILE__ );
						submit_button();
						?>
					</form>

					<div class="postbox twb-wcr-reset">
						<h2 class="twb-wcr-box-title"><?php esc_html_e( 'Reset Defaults', 'twb-woocommerce-reviews' ); ?></h2>
						<div class="inside">
							<form method="post" action="">
								<p><?php esc_html_e( 'Click the button below to restore the default settings.', 'twb-woocommerce-reviews' ); ?></p>
								<?php wp_nonce_field( 'twb_wcr_nonce_act', 'twb_wcr_nonce' ); ?>
								<input name="twb_wcr_reset" class="button button-secondary" type="submit" value="<?php esc_attr_e( 'Reset to default settings', 'twb-woocommerce-reviews' ); ?>" />
							</form>
						</div>
					</div>
				</div>

				<div id="postbox-container-1" class="postbox-container">

					<div class="postbox">
						<h2 class="twb-wcr-box-title"><?php esc_html_e( 'Shortcode', 'twb-woocommerce-reviews' ); ?></h2>
						<div class="inside">
							<p><?php esc_html_e( 'Add this shortcode to any page or post to show your product reviews:', 'twb-woocommerce-reviews' ); ?></p>
							<code class="twb-wcr-code">[twb_wc_reviews]</code>
							<p><strong><?php esc_html_e( 'Optional attributes:', 'twb-woocommerce-reviews' ); ?></strong></p>
							<ul class="twb-wcr-attrs">
								<li><code>product_id</code> &ndash; <?php esc_html_e( 'only show reviews from these product IDs', 'twb-woocommerce-reviews' ); ?></li>
								<li><code>number</code> &ndash; <?php esc_html_e( 'maximum number of reviews to show', 'twb-woocommerce-reviews' ); ?></li>
								<li><code>exclude</code> &ndash; <?php esc_html_e( 'hide these review IDs', 'twb-woocommerce-reviews' ); ?></li>
								<li><code>exclude_product</code> &ndash; <?php esc_html_e( 'hide reviews from these product IDs', 'twb-woocommerce-reviews' ); ?></li>
							</ul>
							<p><?php esc_html_e( 'Example:', 'twb-woocommerce-reviews' ); ?></p>
							<code class="twb-wcr-code">[twb_wc_reviews product_id="57,61" number="5"]</code>
						</div>
					</div>

					<div class="postbox">
						<div class="twb-wcr-help">
							<span class="twb-wcr-help__title"><?php esc_html_e( 'Need a custom feature?', 'twb-woocommerce-reviews' ); ?></span>
							<p class="twb-wcr-help__text"><?php esc_html_e( "I'm Abu Bakar, the author of TWB WooCommerce Reviews. I build custom features and can also help with:", 'twb-woocommerce-reviews' ); ?></p>
							<ul class="twb-wcr-help__list">
								<li><?php esc_html_e( 'WooCommerce store setup and customization', 'twb-woocommerce-reviews' ); ?></li>
								<li><?php esc_html_e( 'WooCommerce Subscriptions and memberships', 'twb-woocommerce-reviews' ); ?></li>
								<li><?php esc_html_e( 'Payment gateways and checkout', 'twb-woocommerce-reviews' ); ?></li>
								<li><?php esc_html_e( 'WordPress customization', 'twb-woocommerce-reviews' ); ?></li>
								<li><?php esc_html_e( 'GoHighLevel and CRM setup', 'twb-woocommerce-reviews' ); ?></li>
								<li><?php esc_html_e( 'Cloudflare DNS and email deliverability setup', 'twb-woocommerce-reviews' ); ?></li>
								<li><?php esc_html_e( 'Maintenance and malware removal', 'twb-woocommerce-reviews' ); ?></li>
							</ul>
							<p class="twb-wcr-help__text"><?php esc_html_e( '$40/hour · Quick replies, always within a day.', 'twb-woocommerce-reviews' ); ?></p>
							<a class="twb-wcr-help__btn" href="<?php echo esc_url( 'https://wppatch.com/contact/?utm_source=twb_wcr_sidebar_feature' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get in Touch', 'twb-woocommerce-reviews' ); ?> &rarr;</a>
						</div>
					</div>

					<div class="postbox">
						<h2 class="twb-wcr-box-title"><?php esc_html_e( 'Important Links', 'twb-woocommerce-reviews' ); ?></h2>
						<div class="inside">
							<ul class="twb-wcr-links">
								<li><a href="<?php echo esc_url( 'https://wordpress.org/support/plugin/twb-woocommerce-reviews/reviews/#new-post' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Rate this plugin', 'twb-woocommerce-reviews' ); ?></a></li>
								<li><a href="<?php echo esc_url( 'https://wordpress.org/plugins/twb-woocommerce-reviews/' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Documentation', 'twb-woocommerce-reviews' ); ?></a></li>
								<li><a href="<?php echo esc_url( 'https://wordpress.org/support/plugin/twb-woocommerce-reviews/' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Support forum', 'twb-woocommerce-reviews' ); ?></a></li>
							</ul>
							<p><?php esc_html_e( 'Enjoying the plugin?', 'twb-woocommerce-reviews' ); ?> <a href="<?php echo esc_url( 'https://buy.wppatch.com/l/twb-woocommerce-reviews?layout=profile&utm_source=twb_wcr_plugins_sidebar' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Buy me a coffee', 'twb-woocommerce-reviews' ); ?></a></p>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
	<?php
}
