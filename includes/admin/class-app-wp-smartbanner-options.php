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
 * Class App_WP_Smartbanner_Options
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
		add_action( 'admin_enqueue_scripts', array( $this, 'smartbanner_admin_scripts' ) );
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
			_x( 'Show on iOS', 'backend', 'app-wp-smartbanner' ),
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
			 * Decode once before stripping tags so a normal save repairs that value.
			 */
			$text                    = html_entity_decode( (string) $input[ $key ], ENT_QUOTES, 'UTF-8' );
			$sanitary_values[ $key ] = sanitize_text_field( $text );
		}

		foreach ( $this->url_option_keys() as $key ) {
			if ( ! isset( $input[ $key ] ) || is_array( $input[ $key ] ) ) {
				continue;
			}
			$url                     = html_entity_decode( trim( (string) $input[ $key ] ), ENT_QUOTES, 'UTF-8' );
			$sanitary_values[ $key ] = esc_url_raw( $url );
		}

		if ( isset( $input['show_on_ios'] ) && 'show_on_ios' === $input['show_on_ios'] ) {
			$sanitary_values['show_on_ios'] = 'show_on_ios';
		}

		if ( isset( $input['show_on_android'] ) && 'show_on_android' === $input['show_on_android'] ) {
			$sanitary_values['show_on_android'] = 'show_on_android';
		}

		$position = isset( $input['widget_display_position'] ) ? (string) $input['widget_display_position'] : 'bottom';
		$sanitary_values['widget_display_position'] = in_array( $position, array( 'top', 'bottom' ), true )
			? $position
			: 'bottom';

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

		$this->require_platform_urls(
			$sanitary_values,
			'show_on_ios',
			'apple_app_store_url',
			'apple_app_store_icon_url',
			__( 'Enter an App Store URL and icon URL before enabling the iOS banner.', 'app-wp-smartbanner' )
		);
		$this->require_platform_urls(
			$sanitary_values,
			'show_on_android',
			'google_play_store_url',
			'google_play_store_icon_url',
			__( 'Enter a Play Store URL and icon URL before enabling the Android banner.', 'app-wp-smartbanner' )
		);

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
		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[app_name]" id="app_name" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'app_name' ) ),
			! empty( $this->smartbanner_options['app_name'] ) ? esc_attr( $this->smartbanner_options['app_name'] ) : ''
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
		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[author_name]" id="author_name" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'author_name' ) ),
			! empty( $this->smartbanner_options['author_name'] ) ? esc_attr( $this->smartbanner_options['author_name'] ) : ''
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
		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[price]" id="price" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'price' ) ),
			! empty( $this->smartbanner_options['price'] ) ? esc_attr( $this->smartbanner_options['price'] ) : ''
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
		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[view_label]" id="view_label" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'view_label' ) ),
			! empty( $this->smartbanner_options['view_label'] ) ? esc_attr( $this->smartbanner_options['view_label'] ) : ''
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
		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[close_label]" id="close_label" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'close_label' ) ),
			! empty( $this->smartbanner_options['close_label'] ) ? esc_attr( $this->smartbanner_options['close_label'] ) : ''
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
		printf(
			'<input class="large-text" type="url" name="app_wp_smartbanner_options_fields[apple_app_store_url]" id="apple_app_store_url" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'apple_app_store_url' ) ),
			! empty( $this->smartbanner_options['apple_app_store_url'] ) ? esc_attr( $this->smartbanner_options['apple_app_store_url'] ) : ''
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
		printf(
			'<input class="large-text" type="url" name="app_wp_smartbanner_options_fields[apple_app_store_icon_url]" id="apple_app_store_icon_url" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'apple_app_store_icon_url' ) ),
			! empty( $this->smartbanner_options['apple_app_store_icon_url'] ) ? esc_attr( $this->smartbanner_options['apple_app_store_icon_url'] ) : ''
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
		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[apple_app_store_tagline]" id="apple_app_store_tagline" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'apple_app_store_tagline' ) ),
			! empty( $this->smartbanner_options['apple_app_store_tagline'] ) ? esc_attr( $this->smartbanner_options['apple_app_store_tagline'] ) : ''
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
		printf(
			'<input class="large-text" type="url" name="app_wp_smartbanner_options_fields[google_play_store_url]" id="google_play_store_url" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'google_play_store_url' ) ),
			! empty( $this->smartbanner_options['google_play_store_url'] ) ? esc_attr( $this->smartbanner_options['google_play_store_url'] ) : ''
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
		printf(
			'<input class="large-text" type="url" name="app_wp_smartbanner_options_fields[google_play_store_icon_url]" id="google_play_store_icon_url" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'google_play_store_icon_url' ) ),
			! empty( $this->smartbanner_options['google_play_store_icon_url'] ) ? esc_attr( $this->smartbanner_options['google_play_store_icon_url'] ) : ''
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
		printf(
			'<input class="regular-text" type="text" name="app_wp_smartbanner_options_fields[google_play_store_tagline]" id="google_play_store_tagline" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'google_play_store_tagline' ) ),
			! empty( $this->smartbanner_options['google_play_store_tagline'] ) ? esc_attr( $this->smartbanner_options['google_play_store_tagline'] ) : ''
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
		$value = isset( $this->smartbanner_options['widget_display_position'] ) ? $this->smartbanner_options['widget_display_position'] : $this->get_default( 'widget_display_position' );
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
		printf(
			'<input class="small-text" type="text" name="app_wp_smartbanner_options_fields[widget_display_position_offset]" id="widget_display_position_offset" placeholder="%s" value="%s">',
			esc_attr( $this->get_default( 'widget_display_position_offset' ) ),
			! empty( $this->smartbanner_options['widget_display_position_offset'] ) ? esc_attr( $this->smartbanner_options['widget_display_position_offset'] ) : ''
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
		if ( ! empty( parent::$defaults[ $key ] ) ) {
			return parent::$defaults[ $key ];
		}
		return '';
	}


	/**
	 * Load the field-toggle script on the Smartbanner settings screen.
	 *
	 * The bootstrap class still checks an old admin hook, so this screen
	 * enqueues the script itself. WordPress ignores a second enqueue of the
	 * same handle.
	 *
	 * @param string $hook Current admin page hook.
	 * @return void
	 */
	public function smartbanner_admin_scripts( $hook ) {
		if ( 'toplevel_page_app-wp-smartbanner-settings' !== $hook ) {
			return;
		}

		$suffix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';
		wp_enqueue_script(
			'smartbanner-admin',
			plugin_dir_url( dirname( __DIR__, 2 ) . '/app-wp-smartbanner.php' ) . 'assets/js/smartbanner-admin' . $suffix . '.js',
			array( 'jquery' ),
			$this->version,
			true
		);
	}

	/**
	 * Whether an offset is a safe CSS length.
	 *
	 * Unitless zero is valid. Lengths may start with a decimal point, as in .5rem.
	 *
	 * @param string $offset Offset value.
	 * @return bool
	 */
	private function is_safe_css_offset( $offset ) {
		return 1 === preg_match( '/^-?0$|^-?(?:(?:0|[1-9]\d{0,3})(?:\.\d+)?|\.\d+)(?:px|em|rem|%)$/', $offset );
	}

	/**
	 * Plain-text option keys.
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
		);
	}

	/**
	 * URL option keys.
	 *
	 * @return string[]
	 */
	private function url_option_keys() {
		return array(
			'apple_app_store_url',
			'apple_app_store_icon_url',
			'google_play_store_url',
			'google_play_store_icon_url',
		);
	}

	/**
	 * Turn a platform off and report an error when its URLs are missing.
	 *
	 * @param array  $values   Sanitized values, passed by reference.
	 * @param string $flag     Platform checkbox key.
	 * @param string $url_key  Store URL key.
	 * @param string $icon_key Icon URL key.
	 * @param string $message  Admin notice.
	 * @return void
	 */
	private function require_platform_urls( &$values, $flag, $url_key, $icon_key, $message ) {
		if ( empty( $values[ $flag ] ) ) {
			return;
		}
		if ( ! empty( $values[ $url_key ] ) && ! empty( $values[ $icon_key ] ) ) {
			return;
		}
		unset( $values[ $flag ] );
		add_settings_error( 'app_wp_smartbanner_options_fields', $flag . '_incomplete', $message, 'error' );
	}

}
