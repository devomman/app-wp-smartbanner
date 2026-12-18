<?php
/**
 * Settings page for the smart banner.
 *
 * @package App_WP_Smartbanner
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class App_WP_Smartbanner
 */
class App_WP_Smartbanner_Options extends App_WP_Smartbanner {

	/**
	 * The smartbanner options.
	 *
	 * @var array
	 */
	private $smartbanner_options = array();

	/**
	 * Constructor for the App_WP_Smartbanner_Options class.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return  void
	 */
	public function __construct() {
		$stored                    = get_option( 'app_wp_smartbanner_options_fields', array() );
		$this->smartbanner_options = is_array( $stored ) ? $stored : array();
		add_action( 'admin_menu', array( $this, 'smartbanner_add_plugin_page' ) );
		add_action( 'admin_init', array( $this, 'smartbanner_page_init' ) );
	}

	/**
	 * Function to add the plugin page.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return  void
	 */
	public function smartbanner_add_plugin_page() {
		add_menu_page(
			_x( 'Smartbanner', 'backend', 'app-wp-smartbanner' ), // title.
			_x( 'Smartbanner', 'backend', 'app-wp-smartbanner' ), // menu_title.
			'manage_options', // capability.
			'app-wp-smartbanner-settings', // menu_slug.
			array( $this, 'smartbanner_create_admin_page' ), // function.
			'dashicons-smartphone', // icon_url.
			100 // position.
		);
	}

	/**
	 * Function to create the admin page.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return  void
	 */
	public function smartbanner_create_admin_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to manage these settings.', 'app-wp-smartbanner' ) );
		}
		?>
		<div class="wrap">
			<h2><?php echo esc_html( _x( 'Smartbanner', 'backend', 'app-wp-smartbanner' ) ); ?></h2>
			<p><?php echo esc_html( _x( 'Customize the smartbanner settings.', 'backend', 'app-wp-smartbanner' ) ); ?></p>
			<?php settings_errors(); ?>
			<form method="post" action="options.php">
				<?php
					settings_fields( 'smartbanner_option_group' );
					do_settings_sections( 'smartbanner-admin' );
					submit_button( _x( 'Save', 'backend', 'app-wp-smartbanner' ) );
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * Function to register and add settings fields.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return  void
	 */
	public function smartbanner_page_init() {

		register_setting(
			'smartbanner_option_group',
			'app_wp_smartbanner_options_fields',
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'smartbanner_sanitize' ),
				'default'           => array(),
				'show_in_rest'      => false,
				'capability'        => 'manage_options',
			)
		);

		add_settings_section(
			'smartbanner_setting_section',
			_x( 'Settings', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'smartbanner_section_info' ),
			'smartbanner-admin'
		);

		add_settings_field(
			'app_name',
			_x( 'App name', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'app_name_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'author_name',
			_x( 'Author name', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'author_name_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'price',
			_x( 'Price label', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'price_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'view_label',
			_x( 'View label', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'view_label_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'close_label',
			_x( 'Close label', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'close_label_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'show_on_ios',
			_x( 'Show on iOs', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'show_on_ios_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'apple_app_store_url',
			sprintf( '%s *', _x( 'Apple App Store url', 'backend', 'app-wp-smartbanner' ) ),
			array( $this, 'apple_app_store_url_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'apple_app_store_icon_url',
			sprintf( '%s *', _x( 'Apple App Store Icon url', 'backend', 'app-wp-smartbanner' ) ),
			array( $this, 'apple_app_store_icon_url_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'apple_app_store_tagline',
			_x( 'Apple App Store tagline', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'apple_app_store_tagline_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'show_on_android',
			_x( 'Show on Android', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'show_on_android_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'google_play_store_url',
			sprintf( '%s *', _x( 'Google Play Store url', 'backend', 'app-wp-smartbanner' ) ),
			array( $this, 'google_play_store_url_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'google_play_store_icon_url',
			sprintf( '%s *', _x( 'Google Play Store Icon url', 'backend', 'app-wp-smartbanner' ) ),
			array( $this, 'google_play_store_icon_url_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'google_play_store_tagline',
			_x( 'Google Play Store tagline', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'google_play_store_tagline_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'show_on_huawei',
			_x( 'Show on Huawei', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'show_on_huawei_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'huawei_app_gallery_url',
			sprintf( '%s *', _x( 'Huawei AppGallery URL', 'backend', 'app-wp-smartbanner' ) ),
			array( $this, 'huawei_app_gallery_url_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'huawei_app_gallery_icon_url',
			sprintf( '%s *', _x( 'Huawei AppGallery Icon URL', 'backend', 'app-wp-smartbanner' ) ),
			array( $this, 'huawei_app_gallery_icon_url_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'huawei_app_gallery_tagline',
			_x( 'Huawei AppGallery tagline', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'huawei_app_gallery_tagline_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'widget_display_position',
			_x( 'Widget display position', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'widget_display_position_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		add_settings_field(
			'widget_display_position_offset',
			_x( 'Widget display position offset', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'widget_display_position_offset_callback' ),
			'smartbanner-admin',
			'smartbanner_setting_section'
		);

		// ----------------------------------------------------------------
		// iOS Color Section.
		// ----------------------------------------------------------------
		add_settings_section(
			'smartbanner_ios_colors_section',
			_x( 'iOS Banner Colors', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'smartbanner_ios_colors_section_info' ),
			'smartbanner-admin'
		);

		$ios_color_fields = array(
			'color_ios_bg'          => array( _x( 'Banner Background', 'backend', 'app-wp-smartbanner' ), '#f3f3f3' ),
			'color_ios_text'        => array( _x( 'Info Text Color', 'backend', 'app-wp-smartbanner' ), '#000000' ),
			'color_ios_button_bg'   => array( _x( 'Button Background', 'backend', 'app-wp-smartbanner' ), '#f3f3f3' ),
			'color_ios_button_text' => array( _x( 'Button Text Color', 'backend', 'app-wp-smartbanner' ), '#1474fc' ),
			'color_ios_close'       => array( _x( 'Close Button Color', 'backend', 'app-wp-smartbanner' ), '#716F6F' ),
		);
		foreach ( $ios_color_fields as $field_key => $field_cfg ) {
			add_settings_field(
				$field_key,
				$field_cfg[0],
				function () use ( $field_key, $field_cfg ) {
					$this->color_field_callback( $field_key, $field_cfg[1] );
				},
				'smartbanner-admin',
				'smartbanner_ios_colors_section'
			);
		}

		// ----------------------------------------------------------------
		// Android / Google Play Color Section.
		// ----------------------------------------------------------------
		add_settings_section(
			'smartbanner_android_colors_section',
			_x( 'Android / Google Play Colors', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'smartbanner_android_colors_section_info' ),
			'smartbanner-admin'
		);

		$android_color_fields = array(
			'color_android_bg'              => array( _x( 'Banner Background', 'backend', 'app-wp-smartbanner' ), '#3d3d3d' ),
			'color_android_accent'          => array( _x( 'Top Accent Stripe', 'backend', 'app-wp-smartbanner' ), '#88b131' ),
			'color_android_text'            => array( _x( 'Info Text Color', 'backend', 'app-wp-smartbanner' ), '#cccccc' ),
			'color_android_title'           => array( _x( 'Title Color', 'backend', 'app-wp-smartbanner' ), '#ffffff' ),
			'color_android_btn_grad_top'    => array( _x( 'Button Gradient Top', 'backend', 'app-wp-smartbanner' ), '#42b6c9' ),
			'color_android_btn_grad_bottom' => array( _x( 'Button Gradient Bottom', 'backend', 'app-wp-smartbanner' ), '#39a9bb' ),
			'color_android_btn_text'        => array( _x( 'Button Text Color', 'backend', 'app-wp-smartbanner' ), '#d1d1d1' ),
			'color_android_close_bg'        => array( _x( 'Close Button Background', 'backend', 'app-wp-smartbanner' ), '#1c1e21' ),
			'color_android_close_icon'      => array( _x( 'Close Button Icon Color', 'backend', 'app-wp-smartbanner' ), '#b1b1b3' ),
		);
		foreach ( $android_color_fields as $field_key => $field_cfg ) {
			add_settings_field(
				$field_key,
				$field_cfg[0],
				function () use ( $field_key, $field_cfg ) {
					$this->color_field_callback( $field_key, $field_cfg[1] );
				},
				'smartbanner-admin',
				'smartbanner_android_colors_section'
			);
		}

		// ----------------------------------------------------------------
		// Huawei AppGallery Color Section.
		// ----------------------------------------------------------------
		add_settings_section(
			'smartbanner_huawei_colors_section',
			_x( 'Huawei AppGallery Colors', 'backend', 'app-wp-smartbanner' ),
			array( $this, 'smartbanner_huawei_colors_section_info' ),
			'smartbanner-admin'
		);

		$huawei_color_fields = array(
			'color_huawei_bg'              => array( _x( 'Banner Background', 'backend', 'app-wp-smartbanner' ), '#1a1a2e' ),
			'color_huawei_accent'          => array( _x( 'Top Accent Stripe', 'backend', 'app-wp-smartbanner' ), '#cf0a2c' ),
			'color_huawei_text'            => array( _x( 'Info Text Color', 'backend', 'app-wp-smartbanner' ), '#cccccc' ),
			'color_huawei_title'           => array( _x( 'Title Color', 'backend', 'app-wp-smartbanner' ), '#ffffff' ),
			'color_huawei_btn_grad_top'    => array( _x( 'Button Gradient Top', 'backend', 'app-wp-smartbanner' ), '#cf0a2c' ),
			'color_huawei_btn_grad_bottom' => array( _x( 'Button Gradient Bottom', 'backend', 'app-wp-smartbanner' ), '#a00821' ),
			'color_huawei_btn_text'        => array( _x( 'Button Text Color', 'backend', 'app-wp-smartbanner' ), '#ffffff' ),
			'color_huawei_close_bg'        => array( _x( 'Close Button Background', 'backend', 'app-wp-smartbanner' ), '#1c1e21' ),
			'color_huawei_close_icon'      => array( _x( 'Close Button Icon Color', 'backend', 'app-wp-smartbanner' ), '#cccccc' ),
		);
		foreach ( $huawei_color_fields as $field_key => $field_cfg ) {
			add_settings_field(
				$field_key,
				$field_cfg[0],
				function () use ( $field_key, $field_cfg ) {
					$this->color_field_callback( $field_key, $field_cfg[1] );
				},
				'smartbanner-admin',
				'smartbanner_huawei_colors_section'
			);
		}

	}

	/**
	 * Function sanitize input.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @param array $input The submitted values.
	 * @return array $sanitary_values The sanitized values.
	 */
	public function smartbanner_sanitize( $input ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			$stored = get_option( 'app_wp_smartbanner_options_fields', array() );
			return is_array( $stored ) ? $stored : array();
		}

		if ( ! is_array( $input ) ) {
			return array();
		}

		$sanitary_values = array();

		foreach ( $this->text_option_keys() as $key ) {
			if ( ! isset( $input[ $key ] ) || is_array( $input[ $key ] ) ) {
				continue;
			}

			/*
			 * Earlier versions stored esc_html() output, so "&" was saved as "&amp;".
			 * Decode once before sanitize_text_field() so a normal save repairs that value.
			 * "0" is a real price and must be kept.
			 */
			$text                    = html_entity_decode( (string) $input[ $key ], ENT_QUOTES, 'UTF-8' );
			$sanitary_values[ $key ] = sanitize_text_field( $text );
		}

		foreach ( $this->url_option_keys() as $key ) {
			if ( ! isset( $input[ $key ] ) || is_array( $input[ $key ] ) ) {
				continue;
			}

			$sanitary_values[ $key ] = $this->sanitize_url_option( $input[ $key ] );
		}

		foreach ( array( 'show_on_ios', 'show_on_android', 'show_on_huawei' ) as $flag ) {
			if ( isset( $input[ $flag ] ) && $flag === $input[ $flag ] ) {
				$sanitary_values[ $flag ] = $flag;
			}
		}

		$position = isset( $input['widget_display_position'] ) ? (string) $input['widget_display_position'] : 'bottom';
		$sanitary_values['widget_display_position'] = in_array( $position, array( 'top', 'bottom' ), true ) ? $position : 'bottom';

		$offset = isset( $input['widget_display_position_offset'] ) ? trim( (string) $input['widget_display_position_offset'] ) : '';

		if ( '' === $offset ) {
			$sanitary_values['widget_display_position_offset'] = '0px';
		} elseif ( $this->is_safe_css_offset( $offset ) ) {
			$sanitary_values['widget_display_position_offset'] = $offset;
		} else {
			$sanitary_values['widget_display_position_offset'] = '0px';
			add_settings_error(
				'app_wp_smartbanner_options_fields',
				'invalid_offset',
				__( 'Display offset must be a CSS length such as 0px, 1rem, or 10%. The offset was reset to 0px.', 'app-wp-smartbanner' ),
				'error'
			);
		}

		// Color fields — sanitize as hex color values.
		$color_keys = array(
			'color_ios_bg',
			'color_ios_text',
			'color_ios_button_bg',
			'color_ios_button_text',
			'color_ios_close',
			'color_android_bg',
			'color_android_accent',
			'color_android_text',
			'color_android_title',
			'color_android_btn_grad_top',
			'color_android_btn_grad_bottom',
			'color_android_btn_text',
			'color_android_close_bg',
			'color_android_close_icon',
			'color_huawei_bg',
			'color_huawei_accent',
			'color_huawei_text',
			'color_huawei_title',
			'color_huawei_btn_grad_top',
			'color_huawei_btn_grad_bottom',
			'color_huawei_btn_text',
			'color_huawei_close_bg',
			'color_huawei_close_icon',
		);
		foreach ( $color_keys as $color_key ) {
			if ( isset( $input[ $color_key ] ) ) {
				$sanitized = sanitize_hex_color( $input[ $color_key ] );
				if ( ! empty( $sanitized ) ) {
					$sanitary_values[ $color_key ] = $sanitized;
				}
			}
		}

		return $sanitary_values;
	}

	/**
	 * Function section info.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return string
	 */
	public function smartbanner_section_info() {
		return '';
	}

	/**
	 * Function app_name_callback.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function app_name_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[app_name]" id="app_name" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'app_name' ) ),
			esc_attr( $this->stored_text( 'app_name' ) )
		);
	}

	/**
	 * Function author_name_callback.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function author_name_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[author_name]" id="author_name" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'author_name' ) ),
			esc_attr( $this->stored_text( 'author_name' ) )
		);
	}

	/**
	 * Function price_callback.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function price_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[price]" id="price" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'price' ) ),
			esc_attr( $this->stored_text( 'price' ) )
		);
	}

	/**
	 * Function view_label_callback.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function view_label_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[view_label]" id="view_label" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'view_label' ) ),
			esc_attr( $this->stored_text( 'view_label' ) )
		);
	}

	/**
	 * Function close_label_callback.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function close_label_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[close_label]" id="close_label" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'close_label' ) ),
			esc_attr( $this->stored_text( 'close_label' ) )
		);
	}

	/**
	 * Function show_on_ios_callback.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function show_on_ios_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		$enabled = isset( $this->smartbanner_options['show_on_ios'] ) && 'show_on_ios' === $this->smartbanner_options['show_on_ios'];
		printf(
			'<input type="checkbox" name="app_wp_smartbanner_options_fields[show_on_ios]" id="show_on_ios" value="show_on_ios"%1$s> <label for="show_on_ios">%2$s</label>',
			checked( $enabled, true, false ),
			esc_html( _x( 'Show the smartbanner on iOS devices?', 'backend', 'app-wp-smartbanner' ) )
		);
	}

	/**
	 * Function apple_app_store_url_callback.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function apple_app_store_url_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="large-text" type="url" name="app_wp_smartbanner_options_fields[apple_app_store_url]" id="apple_app_store_url" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'apple_app_store_url' ) ),
			esc_attr( $this->stored_text( 'apple_app_store_url' ) )
		);
	}

	/**
	 * Function apple_app_store_icon_url_callback.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function apple_app_store_icon_url_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="large-text" type="url" name="app_wp_smartbanner_options_fields[apple_app_store_icon_url]" id="apple_app_store_icon_url" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'apple_app_store_icon_url' ) ),
			esc_attr( $this->stored_text( 'apple_app_store_icon_url' ) )
		);
	}

	/**
	 * Function apple_app_store_tagline_callback.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function apple_app_store_tagline_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[apple_app_store_tagline]" id="apple_app_store_tagline" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'apple_app_store_tagline' ) ),
			esc_attr( $this->stored_text( 'apple_app_store_tagline' ) )
		);
	}

	/**
	 * Function show_on_android_callback.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function show_on_android_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		$enabled = isset( $this->smartbanner_options['show_on_android'] ) && 'show_on_android' === $this->smartbanner_options['show_on_android'];
		printf(
			'<input type="checkbox" name="app_wp_smartbanner_options_fields[show_on_android]" id="show_on_android" value="show_on_android"%1$s> <label for="show_on_android">%2$s</label>',
			checked( $enabled, true, false ),
			esc_html( _x( 'Show the smartbanner on Android devices?', 'backend', 'app-wp-smartbanner' ) )
		);
	}

	/**
	 * Function google_play_store_url_callback.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function google_play_store_url_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="large-text" type="url" name="app_wp_smartbanner_options_fields[google_play_store_url]" id="google_play_store_url" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'google_play_store_url' ) ),
			esc_attr( $this->stored_text( 'google_play_store_url' ) )
		);
	}

	/**
	 * Function google_play_store_icon_url_callback.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function google_play_store_icon_url_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="large-text" type="url" name="app_wp_smartbanner_options_fields[google_play_store_icon_url]" id="google_play_store_icon_url" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'google_play_store_icon_url' ) ),
			esc_attr( $this->stored_text( 'google_play_store_icon_url' ) )
		);
	}

	/**
	 * Function google_play_store_tagline_callback.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function google_play_store_tagline_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[google_play_store_tagline]" id="google_play_store_tagline" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'google_play_store_tagline' ) ),
			esc_attr( $this->stored_text( 'google_play_store_tagline' ) )
		);
	}

	/**
	 * Function widget_display_position_callback.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function widget_display_position_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		$value = $this->stored_text( 'widget_display_position' );
		if ( ! in_array( $value, array( 'top', 'bottom' ), true ) ) {
			$value = $this->get_default( 'widget_display_position' );
		}
		printf(
			'<select name="app_wp_smartbanner_options_fields[widget_display_position]" id="widget_display_position">
                <option value="top" %s>%s</option>
                <option value="bottom" %s>%s</option>
            </select>',
			selected( $value, 'top', false ),
			esc_html( _x( 'Top', 'backend', 'app-wp-smartbanner' ) ),
			selected( $value, 'bottom', false ),
			esc_html( _x( 'Bottom', 'backend', 'app-wp-smartbanner' ) )
		);
	}

	/**
	 * Function widget_display_position_offset.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return void
	 */
	public function widget_display_position_offset_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="small-text" type="text" name="app_wp_smartbanner_options_fields[widget_display_position_offset]" id="widget_display_position_offset" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'widget_display_position_offset' ) ),
			esc_attr( $this->stored_text( 'widget_display_position_offset' ) )
		);
	}

	/**
	 * Generic color field renderer used by all 23 color settings.
	 * Renders a text input initialized by wp-color-picker.
	 *
	 * @since   2.2
	 *
	 * @param string $key           Option key.
	 * @param string $default_color Default hex color.
	 * @return void
	 */
	public function color_field_callback( $key, $default_color ) {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		$raw       = isset( $this->smartbanner_options[ $key ] ) ? $this->smartbanner_options[ $key ] : '';
		$sanitized = sanitize_hex_color( $raw );
		$value     = ! empty( $sanitized ) ? $sanitized : $default_color;
		printf(
			'<input type="text" class="regular-text smartbanner-color-picker" name="app_wp_smartbanner_options_fields[%s]" id="%s" value="%s" data-default-color="%s" />',
			esc_attr( $key ),
			esc_attr( $key ),
			esc_attr( $value ),
			esc_attr( $default_color )
		);
	}

	/**
	 * iOS colors section description.
	 *
	 * @return void
	 */
	public function smartbanner_ios_colors_section_info() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		echo '<p>' . esc_html( _x( 'Customize the banner colors shown to iOS visitors.', 'backend', 'app-wp-smartbanner' ) ) . '</p>';
	}

	/**
	 * Android colors section description.
	 *
	 * @return void
	 */
	public function smartbanner_android_colors_section_info() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		echo '<p>' . esc_html( _x( 'Customize the banner colors shown to Android (Google Play) visitors.', 'backend', 'app-wp-smartbanner' ) ) . '</p>';
	}

	/**
	 * Huawei colors section description.
	 *
	 * @return void
	 */
	public function smartbanner_huawei_colors_section_info() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		echo '<p>' . esc_html( _x( 'Customize the banner colors shown to Huawei / Honor visitors (AppGallery).', 'backend', 'app-wp-smartbanner' ) ) . '</p>';
	}

	/**
	 * Huawei: show_on_huawei checkbox callback.
	 *
	 * @return void
	 */
	public function show_on_huawei_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		$enabled = isset( $this->smartbanner_options['show_on_huawei'] ) && 'show_on_huawei' === $this->smartbanner_options['show_on_huawei'];
		printf(
			'<input type="checkbox" name="app_wp_smartbanner_options_fields[show_on_huawei]" id="show_on_huawei" value="show_on_huawei"%1$s> <label for="show_on_huawei">%2$s</label>',
			checked( $enabled, true, false ),
			esc_html( _x( 'Show the smartbanner on Huawei devices? (Links to AppGallery)', 'backend', 'app-wp-smartbanner' ) )
		);
	}

	/**
	 * Huawei AppGallery URL callback.
	 *
	 * @return void
	 */
	public function huawei_app_gallery_url_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="large-text" type="url" name="app_wp_smartbanner_options_fields[huawei_app_gallery_url]" id="huawei_app_gallery_url" placeholder="https://appgallery.huawei.com/app/..." value="%s">',
			esc_attr( $this->stored_text( 'huawei_app_gallery_url' ) )
		);
	}

	/**
	 * Huawei AppGallery Icon URL callback.
	 *
	 * @return void
	 */
	public function huawei_app_gallery_icon_url_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="large-text" type="url" name="app_wp_smartbanner_options_fields[huawei_app_gallery_icon_url]" id="huawei_app_gallery_icon_url" placeholder="https://..." value="%s">',
			esc_attr( $this->stored_text( 'huawei_app_gallery_icon_url' ) )
		);
	}

	/**
	 * Huawei AppGallery tagline callback.
	 *
	 * @return void
	 */
	public function huawei_app_gallery_tagline_callback() {
		if ( ! $this->user_can_manage_settings() ) {
			return;
		}

		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[huawei_app_gallery_tagline]" id="huawei_app_gallery_tagline" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'huawei_app_gallery_tagline' ) ),
			esc_attr( $this->stored_text( 'huawei_app_gallery_tagline' ) )
		);
	}

	/**
	 * Function get_default.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @param string $key The key to look for.
	 * @return string
	 */
	public function get_default( $key ) {
		if ( isset( parent::$defaults[ $key ] ) && null !== parent::$defaults[ $key ] && '' !== parent::$defaults[ $key ] ) {
			return parent::$defaults[ $key ];
		}
		return '';
	}

	/**
	 * Whether the current user may view or save these settings.
	 *
	 * @return bool
	 */
	private function user_can_manage_settings() {
		return current_user_can( 'manage_options' );
	}

	/**
	 * Stored scalar option, preserving "0".
	 *
	 * @param string $key Option key.
	 * @return string
	 */
	private function stored_text( $key ) {
		if ( ! is_array( $this->smartbanner_options ) || ! array_key_exists( $key, $this->smartbanner_options ) ) {
			return '';
		}

		$value = $this->smartbanner_options[ $key ];

		if ( is_array( $value ) || null === $value ) {
			return '';
		}

		return (string) $value;
	}

	/**
	 * Plain-text option keys, including Huawei tagline.
	 *
	 * @return string[]
	 */
	private function text_option_keys() {
		return array(
			'app_name',
			'author_name',
			'price',
			'view_label',
			'close_label',
			'apple_app_store_tagline',
			'google_play_store_tagline',
			'huawei_app_gallery_tagline',
		);
	}

	/**
	 * Store and icon URL option keys for iOS, Android, and Huawei.
	 *
	 * @return string[]
	 */
	private function url_option_keys() {
		return array(
			'apple_app_store_url',
			'apple_app_store_icon_url',
			'google_play_store_url',
			'google_play_store_icon_url',
			'huawei_app_gallery_url',
			'huawei_app_gallery_icon_url',
		);
	}

	/**
	 * Sanitize a store or icon URL and reject javascript: and data: schemes.
	 *
	 * Legacy values may contain &amp; from esc_html(). Decode that once first.
	 *
	 * @param mixed $url Posted URL.
	 * @return string
	 */
	private function sanitize_url_option( $url ) {
		if ( is_array( $url ) ) {
			return '';
		}

		$url = html_entity_decode( trim( (string) $url ), ENT_QUOTES, 'UTF-8' );

		if ( '' === $url || preg_match( '#^(?:\s|%20)*(?:javascript|data)\s*:#i', $url ) ) {
			return '';
		}

		$clean = esc_url_raw( $url );

		if ( ! is_string( $clean ) || '' === $clean ) {
			return '';
		}

		$scheme = wp_parse_url( $clean, PHP_URL_SCHEME );

		if ( is_string( $scheme ) && in_array( strtolower( $scheme ), array( 'javascript', 'data' ), true ) ) {
			return '';
		}

		return $clean;
	}

}
