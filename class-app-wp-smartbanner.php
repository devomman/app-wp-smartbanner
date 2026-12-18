<?php
/**
 * Front-end smart banner bootstrap.
 *
 * @package App_WP_Smartbanner
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class App_WP_Smartbanner
 *
 * @package App_WP_Smartbanner
 */
class App_WP_Smartbanner {

	/**
	 * The plugin version number.
	 *
	 * @var string
	 */
	public $version = '2.3';

	/**
	 * The plugin settings array.
	 *
	 * @var array
	 */
	public $settings = array();

	/**
	 * The plugin options array.
	 *
	 * @var array
	 */
	public $options = array();

	/**
	 * Storage for class instances.
	 *
	 * @var array
	 */
	public $instances = array();

	/**
	 * Storage for general meta fields.
	 *
	 * @var array
	 */
	public $general_meta = array(
		'smartbanner:title'       => 'app_name',
		'smartbanner:author'      => 'author_name',
		'smartbanner:price'       => 'price',
		'smartbanner:button'      => 'view_label',
		'smartbanner:close-label' => 'close_label',
	);

	/**
	 * Storage for ios meta fields.
	 *
	 * @var array
	 */
	public $ios_meta = array(
		'smartbanner:button-url-apple'   => 'apple_app_store_url',
		'smartbanner:icon-apple'         => 'apple_app_store_icon_url',
		'smartbanner:price-suffix-apple' => 'apple_app_store_tagline',
	);

	/**
	 * Storage for android meta fields.
	 *
	 * @var array
	 */
	public $android_meta = array(
		'smartbanner:button-url-google'   => 'google_play_store_url',
		'smartbanner:icon-google'         => 'google_play_store_icon_url',
		'smartbanner:price-suffix-google' => 'google_play_store_tagline',
	);

	/**
	 * Storage for Huawei AppGallery meta fields.
	 * Uses the same smartbanner meta keys as Android (since Huawei runs AOSP Android).
	 *
	 * @var array
	 */
	public $huawei_meta = array(
		'smartbanner:button-url-google'   => 'huawei_app_gallery_url',
		'smartbanner:icon-google'         => 'huawei_app_gallery_icon_url',
		'smartbanner:price-suffix-google' => 'huawei_app_gallery_tagline',
	);

	/**
	 * Storage for default meta values.
	 *
	 * @var array
	 */
	public static $defaults = array();

	/**
	 * A dummy constructor to ensure App_WP_Smartbanner is only setup once.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return  void
	 */
	public function __construct() {
		// Do nothing.
	}

	/**
	 * Initialize
	 *
	 * Sets up the App_WP_Smartbanner plugin.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return  void
	 */
	public function initialize() {

		$plugin_file = __DIR__ . '/app-wp-smartbanner.php';

		// Define constants from the main plugin file, not this class file.
		$this->define( 'APP_WP_SMARTBANNER', true );
		$this->define( 'APP_WP_SMARTBANNER_PATH', plugin_dir_path( $plugin_file ) );
		$this->define( 'APP_WP_SMARTBANNER_BASENAME', plugin_basename( $plugin_file ) );
		$this->define( 'APP_WP_SMARTBANNER_VERSION', $this->version );

		// The display name is translated on init, after translations can load.
		$this->settings = array(
			'name'     => 'WP Smartbanner',
			'slug'     => dirname( APP_WP_SMARTBANNER_BASENAME ),
			'version'  => APP_WP_SMARTBANNER_VERSION,
			'basename' => APP_WP_SMARTBANNER_BASENAME,
			'path'     => APP_WP_SMARTBANNER_PATH,
			'file'     => $plugin_file,
			'url'      => plugin_dir_url( $plugin_file ),
		);

		// Include admin.
		if ( is_admin() ) {
			require_once __DIR__ . '/includes/admin/class-app-wp-smartbanner-options.php';
			new App_WP_Smartbanner_Options();
		}

		// Add actions.
		add_action( 'init', array( $this, 'init' ), 10 );
		add_action( 'wp_head', array( $this, 'wp_head_meta' ), 99 );
		add_action( 'wp_enqueue_scripts', array( $this, 'smartbanner_scripts' ), 10 );
		add_action( 'admin_enqueue_scripts', array( $this, 'smartbanner_admin_scripts' ), 10 );

		// Filters.
		add_filter( 'plugin_action_links_' . APP_WP_SMARTBANNER_BASENAME, array( $this, 'add_plugin_page_settings_link' ), 10, 1 );

		// WPML: register translatable strings once plugins are loaded.
		add_action( 'plugins_loaded', array( $this, 'wpml_register_strings' ), 20 );

		// Add Huawei body class for CSS color targeting.
		add_filter( 'body_class', array( $this, 'add_huawei_body_class' ) );
	}

	/**
	 * Add the plugin settings link on the plugins overview.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @param array $links The plugin links object.
	 * @return array $links
	 */
	public function add_plugin_page_settings_link( $links ) {
		$links[] = sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( admin_url( 'admin.php?page=app-wp-smartbanner-settings' ) ),
			esc_html( _x( 'Configuration', 'backend', 'app-wp-smartbanner' ) )
		);
		return $links;
	}

	/**
	 * Load the public facing scripts and styles.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return  void
	 */
	public function smartbanner_scripts() {
		if ( ! $this->has_setting( 'url' ) || ! $this->is_banner_active() ) {
			return;
		}

		wp_enqueue_style( 'smartbanner', $this->get_setting( 'url' ) . 'assets/css/smartbanner.min.css', array(), $this->get_setting( 'version' ) );
		wp_enqueue_script( 'smartbanner', $this->get_setting( 'url' ) . 'assets/js/smartbanner.min.js', array(), $this->get_setting( 'version' ), true );

		/*
		 * The bundled stylesheet pins the banner with top: 0 and a fixed height.
		 * Clear the opposite edge so a bottom offset is not ignored.
		 */
		wp_add_inline_style( 'smartbanner', $this->get_banner_position_css() );

		// RTL support: flip left/right positions for smartbanner layout.
		if ( is_rtl() ) {
				$rtl_css = '
					.smartbanner__exit {
						left: auto;
						right: 9px;
					}
					.smartbanner.smartbanner--android .smartbanner__exit {
						left: auto;
						right: 6px;
						margin-right: 0;
						margin-left: 7px;
					}
					.smartbanner.smartbanner--android .smartbanner__exit::before,
					.smartbanner.smartbanner--android .smartbanner__exit::after {
						left: auto;
						right: 8px;
					}
					.smartbanner__icon {
						left: auto;
						right: 30px;
					}
					.smartbanner__info {
						left: auto;
						right: 104px;
						text-align: right;
					}
					.smartbanner__button {
						right: auto;
						left: 10px;
					}
					.smartbanner.smartbanner--android .smartbanner__button {
						right: auto;
						left: 20px;
					}
				';
			wp_add_inline_style( 'smartbanner', $rtl_css );
		}

		// Dynamic color CSS from admin settings.
		$color_css = $this->smartbanner_color_css();
		if ( ! empty( $color_css ) ) {
			wp_add_inline_style( 'smartbanner', $color_css );
		}
	}

	/**
	 * Load the admin facing script.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @param string $hook The hook contains the current request page.
	 * @return  void
	 */
	public function smartbanner_admin_scripts( $hook ) {
		if ( 'toplevel_page_app-wp-smartbanner-settings' !== $hook || ! $this->has_setting( 'url' ) ) {
			return;
		}

		wp_enqueue_script( 'smartbanner-admin', $this->get_setting( 'url' ) . 'assets/js/smartbanner-admin.min.js', array( 'jquery' ), $this->get_setting( 'version' ), true );
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script(
			'smartbanner-colors-admin',
			$this->get_setting( 'url' ) . 'assets/js/smartbanner-colors-admin.js',
			array( 'wp-color-picker', 'jquery' ),
			$this->get_setting( 'version' ),
			true
		);
	}

	/**
	 * Add the meta data to the head tag.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return  void
	 */
	public function wp_head_meta() {

		$platforms = array();
		$is_huawei = $this->is_huawei_device();

		if ( $this->is_platform_ready( 'show_on_ios', 'apple_app_store_url', 'apple_app_store_icon_url' ) ) {
			$platforms['ios'] = $this->ios_meta;
		}

		// Huawei devices use AppGallery meta. Other Android devices use Google Play.
		if ( $is_huawei && $this->is_platform_ready( 'show_on_huawei', 'huawei_app_gallery_url', 'huawei_app_gallery_icon_url' ) ) {
			$platforms['android'] = $this->huawei_meta;
		} elseif ( ! $is_huawei && $this->is_platform_ready( 'show_on_android', 'google_play_store_url', 'google_play_store_icon_url' ) ) {
			$platforms['android'] = $this->android_meta;
		}

		if ( empty( $platforms ) ) {
			return;
		}

		echo "<!-- Start SmartBanner configuration -->\n";
		$this->print_smartbanner_meta( 'smartbanner:disable-positioning', 'true' );

		foreach ( $this->general_meta as $name => $option ) {
			$this->print_smartbanner_meta( $name, $this->wpml_translate( $option ) );
		}

		foreach ( $platforms as $metas ) {
			foreach ( $metas as $name => $option ) {
				$this->print_smartbanner_meta( $name, $this->wpml_translate( $option ), $this->meta_context_for_option( $option ) );
			}
		}

		$this->print_smartbanner_meta( 'smartbanner:enabled-platforms', implode( ',', array_keys( $platforms ) ) );
		echo "<!-- End SmartBanner configuration -->\n";
	}

	/**
	 * Detects if the current visitor is using a Huawei device.
	 * Checks for HUAWEI/HMSCore/Honor in the user agent string.
	 *
	 * @since   2.1
	 *
	 * @return bool
	 */
	public function is_huawei_device() {
		if ( ! isset( $_SERVER['HTTP_USER_AGENT'] ) ) {
			return false;
		}
		$ua = sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) );
		return (
			stripos( $ua, 'HUAWEI' ) !== false ||
			stripos( $ua, 'HMSCore' ) !== false ||
			stripos( $ua, 'Honor' ) !== false
		);
	}

	/**
	 * Adds `smartbanner-is-huawei` body class when visitor uses a Huawei device.
	 * Used as a CSS targeting hook for Huawei-specific color overrides.
	 *
	 * @since   2.2
	 *
	 * @param array $classes Existing body classes.
	 * @return array
	 */
	public function add_huawei_body_class( $classes ) {
		if ( $this->is_huawei_device() && $this->has_option( 'show_on_huawei' ) ) {
			$classes[] = 'smartbanner-is-huawei';
		}
		return $classes;
	}

	/**
	 * Generates dynamic CSS from admin color settings.
	 * Covers iOS, Android (Google Play), and Huawei (AppGallery) banners.
	 * RTL/LTR layout positions are handled separately; this method handles colors only.
	 *
	 * @since   2.2
	 *
	 * @return string CSS string.
	 */
	public function smartbanner_color_css() {
		// Helper: get sanitized color option with fallback default.
		$c = function ( $key, $default ) {
			$raw       = $this->get_option( $key );
			$sanitized = sanitize_hex_color( $raw );
			return ! empty( $sanitized ) ? $sanitized : $default;
		};

		// ----------------------------------------------------------------
		// iOS colors — base .smartbanner (smartbanner.js adds .smartbanner--ios).
		// ----------------------------------------------------------------
		$ios_bg         = $c( 'color_ios_bg', '#f3f3f3' );
		$ios_text       = $c( 'color_ios_text', '#000000' );
		$ios_btn_bg     = $c( 'color_ios_button_bg', '#f3f3f3' );
		$ios_btn_text   = $c( 'color_ios_button_text', '#1474fc' );
		$ios_close      = $c( 'color_ios_close', '#716F6F' );

		$css  = ".smartbanner{background:{$ios_bg} !important;}";
		$css .= ".smartbanner .smartbanner__exit::before,.smartbanner .smartbanner__exit::after{background:{$ios_close} !important;}";
		$css .= ".smartbanner .smartbanner__info{color:{$ios_text} !important;}";
		$css .= ".smartbanner .smartbanner__button{background:{$ios_btn_bg} !important;color:{$ios_btn_text} !important;}";

		// ----------------------------------------------------------------
		// Android / Google Play colors — .smartbanner.smartbanner--android
		// ----------------------------------------------------------------
		$android_bg           = $c( 'color_android_bg', '#3d3d3d' );
		$android_accent       = $c( 'color_android_accent', '#88b131' );
		$android_text         = $c( 'color_android_text', '#cccccc' );
		$android_title        = $c( 'color_android_title', '#ffffff' );
		$android_grad_top     = $c( 'color_android_btn_grad_top', '#42b6c9' );
		$android_grad_bottom  = $c( 'color_android_btn_grad_bottom', '#39a9bb' );
		$android_btn_text     = $c( 'color_android_btn_text', '#d1d1d1' );
		$android_close_bg     = $c( 'color_android_close_bg', '#1c1e21' );
		$android_close_icon   = $c( 'color_android_close_icon', '#b1b1b3' );

		$a = '.smartbanner.smartbanner--android';
		$css .= "{$a}{background:{$android_bg} !important;box-shadow:inset 0 4px 0 {$android_accent} !important;}";
		$css .= "{$a} .smartbanner__exit{background:{$android_close_bg} !important;color:{$android_close_icon} !important;}";
		$css .= "{$a} .smartbanner__exit::before,{$a} .smartbanner__exit::after{background:{$android_close_icon} !important;}";
		$css .= "{$a} .smartbanner__info{color:{$android_text} !important;text-shadow:none !important;}";
		$css .= "{$a} .smartbanner__info__title{color:{$android_title} !important;}";
		$css .= "{$a} .smartbanner__button{color:{$android_btn_text} !important;}";
		$css .= "{$a} .smartbanner__button__label{background:linear-gradient(to bottom,{$android_grad_top},{$android_grad_bottom}) !important;}";
		$css .= "{$a} .smartbanner__button__label:hover,{$a} .smartbanner__button__label:active{background:{$android_grad_top} !important;}";

		// ----------------------------------------------------------------
		// Huawei AppGallery colors — body.smartbanner-is-huawei overrides Android.
		// ----------------------------------------------------------------
		$huawei_bg          = $c( 'color_huawei_bg', '#1a1a2e' );
		$huawei_accent      = $c( 'color_huawei_accent', '#cf0a2c' );
		$huawei_text        = $c( 'color_huawei_text', '#cccccc' );
		$huawei_title       = $c( 'color_huawei_title', '#ffffff' );
		$huawei_grad_top    = $c( 'color_huawei_btn_grad_top', '#cf0a2c' );
		$huawei_grad_bottom = $c( 'color_huawei_btn_grad_bottom', '#a00821' );
		$huawei_btn_text    = $c( 'color_huawei_btn_text', '#ffffff' );
		$huawei_close_bg    = $c( 'color_huawei_close_bg', '#1c1e21' );
		$huawei_close_icon  = $c( 'color_huawei_close_icon', '#cccccc' );

		$h = '.smartbanner-is-huawei .smartbanner.smartbanner--android';
		$css .= "{$h}{background:{$huawei_bg} !important;box-shadow:inset 0 4px 0 {$huawei_accent} !important;}";
		$css .= "{$h} .smartbanner__exit{background:{$huawei_close_bg} !important;color:{$huawei_close_icon} !important;}";
		$css .= "{$h} .smartbanner__exit::before,{$h} .smartbanner__exit::after{background:{$huawei_close_icon} !important;}";
		$css .= "{$h} .smartbanner__info{color:{$huawei_text} !important;text-shadow:none !important;}";
		$css .= "{$h} .smartbanner__info__title{color:{$huawei_title} !important;}";
		$css .= "{$h} .smartbanner__button{color:{$huawei_btn_text} !important;}";
		$css .= "{$h} .smartbanner__button__label{background:linear-gradient(to bottom,{$huawei_grad_top},{$huawei_grad_bottom}) !important;}";
		$css .= "{$h} .smartbanner__button__label:hover,{$h} .smartbanner__button__label:active{background:{$huawei_grad_top} !important;}";

		return $css;
	}

	/**
	 * Returns WPML-translated value for an option, falling back to stored value.
	 *
	 * @since   2.0
	 *
	 * @param   string $name The option name.
	 * @return  string
	 */
	public function wpml_translate( $name ) {
		$value = $this->get_option( $name );
		if ( ! is_string( $value ) || '' === $value ) {
			return $value;
		}
		if ( function_exists( 'apply_filters' ) ) {
			$value = apply_filters( 'wpml_translate_single_string', $value, 'app-wp-smartbanner', 'smartbanner_' . $name );
		}
		return $value;
	}

	/**
	 * Register all translatable option strings with WPML.
	 * Hooked on plugins_loaded so WPML is ready.
	 *
	 * @since   2.0
	 *
	 * @return  void
	 */
	public function wpml_register_strings() {
		if ( ! function_exists( 'do_action' ) ) {
			return;
		}
		$translatable = array(
			'app_name',
			'author_name',
			'price',
			'view_label',
			'close_label',
			'apple_app_store_tagline',
			'google_play_store_tagline',
			'huawei_app_gallery_tagline',
		);
		foreach ( $translatable as $key ) {
			$value = $this->get_option( $key );
			if ( is_string( $value ) && '' !== $value ) {
				do_action( 'wpml_register_single_string', 'app-wp-smartbanner', 'smartbanner_' . $key, $value );
			}
		}
	}

	/**
	 * Completes the setup process on "init" of earlier.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @return  void
	 */
	public function init() {

		// Bail early if called directly from functions.php or plugin file.
		if ( ! did_action( 'plugins_loaded' ) ) {
			return;
		}

		// Load translations on init. WordPress 6.7+ warns if a text domain loads earlier.
		$this->app_wp_smartbanner_load_textdomain();
		$this->settings['name'] = _x( 'WP Smartbanner', 'backend', 'app-wp-smartbanner' );

		// Define options. get_option() is false until the setting has been saved.
		$stored_options = get_option( 'app_wp_smartbanner_options_fields', array() );
		$this->options  = is_array( $stored_options ) ? $stored_options : array();

		// Set translations for default values.
		self::$defaults = array(
			'app_name'                       => _x( 'Title', 'widget', 'app-wp-smartbanner' ),
			'author_name'                    => _x( 'Author', 'widget', 'app-wp-smartbanner' ),
			'price'                          => _x( 'Price', 'widget', 'app-wp-smartbanner' ),
			'view_label'                     => _x( 'Open', 'widget', 'app-wp-smartbanner' ),
			'close_label'                    => _x( 'Close', 'widget', 'app-wp-smartbanner' ),
			'apple_app_store_tagline'        => _x( 'Tagline', 'widget', 'app-wp-smartbanner' ),
			'google_play_store_tagline'      => _x( 'Tagline', 'widget', 'app-wp-smartbanner' ),
			'huawei_app_gallery_tagline'     => _x( 'Tagline', 'widget', 'app-wp-smartbanner' ),
			'widget_display_position'        => 'bottom',
			'widget_display_position_offset' => '0px',
		);

		// Re-register WPML strings whenever options are saved (picks up new values).
		add_action( 'updated_option', array( $this, 'wpml_on_option_updated' ), 10, 3 );

	}

	/**
	 * Re-registers WPML strings when the plugin options are saved in wp-admin.
	 *
	 * @since   2.0
	 *
	 * @param string $option_name  The option name that was updated.
	 * @param mixed  $old_value    The previous value.
	 * @param mixed  $new_value    The new value.
	 * @return void
	 */
	public function wpml_on_option_updated( $option_name, $old_value, $new_value ) {
		if ( 'app_wp_smartbanner_options_fields' !== $option_name ) {
			return;
		}
		// Reload options and re-register strings.
		$this->options = is_array( $new_value ) ? $new_value : array();
		$this->wpml_register_strings();
	}

	/**
	 * Loads the plugin's translated strings similar to load_plugin_textdomain().
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @param   string $domain The plugin's current text domain.
	 * @return  bool
	 */
	public function app_wp_smartbanner_load_textdomain( $domain = 'app-wp-smartbanner' ) {
		if ( ! defined( 'APP_WP_SMARTBANNER_BASENAME' ) ) {
			return false;
		}

		return load_plugin_textdomain(
			$domain,
			false,
			dirname( APP_WP_SMARTBANNER_BASENAME ) . '/languages'
		);
	}

	/**
	 * Defines a constant if doesnt already exist.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @param   string $name The constant name.
	 * @param   mixed  $value The constant value.
	 * @return  void
	 */
	public function define( $name, $value = true ) {
		if ( ! defined( $name ) ) {
			define( $name, $value );
		}
	}

	/**
	 * Returns true if a setting exists for this name.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @param   string $name The setting name.
	 * @return  boolean
	 */
	public function has_setting( $name ) {
		return isset( $this->settings[ $name ] );
	}

	/**
	 * Returns a setting or null if doesn't exist.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @param   string $name The setting name.
	 * @return  mixed
	 */
	public function get_setting( $name ) {
		return isset( $this->settings[ $name ] ) ? $this->settings[ $name ] : null;
	}

	/**
	 * Updates a setting for the given name and value.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @param   string $name The setting name.
	 * @param   mixed  $value The setting value.
	 * @return  true
	 */
	public function update_setting( $name, $value ) {
		$this->settings[ $name ] = $value;
		return true;
	}

	/**
	 * Returns true if an option exists for this name.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @param   string $name The option name.
	 * @return  boolean
	 */
	public function has_option( $name ) {
		return is_array( $this->options ) && isset( $this->options[ $name ] );
	}

	/**
	 * Returns option or null if doesn't exist.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @param   string $name The option name.
	 * @return  mixed
	 */
	public function get_option( $name ) {
		if ( ! is_array( $this->options ) || ! array_key_exists( $name, $this->options ) || null === $this->options[ $name ] || '' === $this->options[ $name ] ) {
			return isset( self::$defaults[ $name ] ) ? self::$defaults[ $name ] : null;
		}

		return $this->options[ $name ];
	}

	/**
	 * Sets option for the given name and value.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @param   string $name The option name.
	 * @param   mixed  $value The option value.
	 * @return  void
	 */
	public function set_option( $name, $value ) {
		$this->options[ $name ] = $value;
	}

	/**
	 * Returns an instance or null if doesn't exist.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @param   string $class The instance class name.
	 * @return  object
	 */
	public function get_instance( $class ) {
		$name = strtolower( $class );
		return isset( $this->instances[ $name ] ) ? $this->instances[ $name ] : null;
	}

	/**
	 * Creates and stores an instance of the given class.
	 *
	 * @date    08/12/2023
	 * @since   1.0
	 *
	 * @param   string $class The instance class name.
	 * @return  object
	 */
	public function new_instance( $class ) {
		$instance                 = new $class();
		$name                     = strtolower( $class );
		$this->instances[ $name ] = $instance;
		return $instance;
	}

	/**
	 * Stored string option, or an empty string when it is missing.
	 *
	 * @param string $name Option key.
	 * @return string
	 */
	private function get_raw_option( $name ) {
		if ( ! $this->has_option( $name ) || ! is_string( $this->options[ $name ] ) ) {
			return '';
		}

		return $this->options[ $name ];
	}

	/**
	 * Whether a platform checkbox is checked.
	 *
	 * The checkbox value is the same string as its option key.
	 *
	 * @param string $flag Option key.
	 * @return bool
	 */
	private function is_platform_enabled( $flag ) {
		return $this->get_raw_option( $flag ) === $flag;
	}

	/**
	 * Whether a stored URL can be published.
	 *
	 * javascript: and data: URLs are rejected. Icon URLs are placed in a CSS url(),
	 * so parentheses and quotes are rejected too.
	 *
	 * @param string $option  Option key.
	 * @param bool   $css_url True for icon URLs.
	 * @return bool
	 */
	private function has_safe_url( $option, $css_url = false ) {
		$raw = $this->get_raw_option( $option );

		if ( '' === $raw || $this->is_blocked_url_scheme( $raw ) ) {
			return false;
		}

		$url = esc_url( $raw );

		if ( '' === $url || $this->is_blocked_url_scheme( $url ) ) {
			return false;
		}

		if ( $css_url && preg_match( '/[()"\'\\\\]/', $url ) ) {
			return false;
		}

		return true;
	}

	/**
	 * Whether a URL uses a scheme the banner must not publish.
	 *
	 * @param string $url URL.
	 * @return bool
	 */
	private function is_blocked_url_scheme( $url ) {
		return (bool) preg_match( '#^(?:\s|%20)*(?:javascript|data)\s*:#i', (string) $url );
	}

	/**
	 * Whether a platform has the store and icon URLs required to render.
	 *
	 * @param string $flag     Platform checkbox key.
	 * @param string $url_key  Store URL option key.
	 * @param string $icon_key Icon URL option key.
	 * @return bool
	 */
	private function is_platform_ready( $flag, $url_key, $icon_key ) {
		return $this->is_platform_enabled( $flag )
			&& $this->has_safe_url( $url_key )
			&& $this->has_safe_url( $icon_key, true );
	}

	/**
	 * Whether at least one of iOS, Android, or Huawei can render a banner.
	 *
	 * The front-end library and its inline styles stay unloaded until a platform
	 * is enabled and has a store URL plus an icon URL.
	 *
	 * @return bool
	 */
	private function is_banner_active() {
		return $this->is_platform_ready( 'show_on_ios', 'apple_app_store_url', 'apple_app_store_icon_url' )
			|| $this->is_platform_ready( 'show_on_android', 'google_play_store_url', 'google_play_store_icon_url' )
			|| $this->is_platform_ready( 'show_on_huawei', 'huawei_app_gallery_url', 'huawei_app_gallery_icon_url' );
	}

	/**
	 * Whether an offset is a safe CSS length.
	 *
	 * Unitless zero is valid. Lengths may start with a decimal point, as in .5rem.
	 *
	 * @param string $offset Offset value.
	 * @return bool
	 */
	protected function is_safe_css_offset( $offset ) {
		return 1 === preg_match( '/^-?0$|^-?(?:(?:0|[1-9]\d{0,3})(?:\.\d+)?|\.\d+)(?:px|em|rem|%)$/', $offset );
	}

	/**
	 * CSS that places the fixed banner on the selected screen edge.
	 *
	 * @return string
	 */
	private function get_banner_position_css() {
		$position = $this->get_option( 'widget_display_position' );

		if ( ! in_array( $position, array( 'top', 'bottom' ), true ) ) {
			$position = 'bottom';
		}

		$offset = $this->get_option( 'widget_display_position_offset' );

		if ( ! is_string( $offset ) || ! $this->is_safe_css_offset( $offset ) ) {
			$offset = '0px';
		}

		$opposite = ( 'top' === $position ) ? 'bottom' : 'top';

		return sprintf(
			'.smartbanner{%1$s:%2$s !important;%3$s:auto !important;}',
			$position,
			$offset,
			$opposite
		);
	}

	/**
	 * Context used when escaping a meta value.
	 *
	 * @param string $option Option key.
	 * @return string text, url, or css-url.
	 */
	private function meta_context_for_option( $option ) {
		if ( false !== strpos( $option, 'icon_url' ) ) {
			return 'css-url';
		}

		if ( false !== strpos( $option, '_url' ) ) {
			return 'url';
		}

		return 'text';
	}

	/**
	 * Print one smartbanner meta tag when the value is safe to publish.
	 *
	 * smartbanner.js reads these attributes with getAttribute(), which decodes
	 * entities once, then copies the strings into markup with outerHTML.
	 * esc_html() and esc_attr() do not re-encode existing entities, so the
	 * value is encoded for that second parse and then encoded again with
	 * htmlspecialchars(). Store and icon URLs reject javascript: and data: schemes.
	 *
	 * @param string $name    Meta name.
	 * @param mixed  $content Meta content.
	 * @param string $context text, url, or css-url.
	 * @return void
	 */
	private function print_smartbanner_meta( $name, $content, $context = 'text' ) {
		if ( ! is_scalar( $content ) ) {
			return;
		}

		$content = trim( (string) $content );

		if ( '' === $content ) {
			return;
		}

		if ( 'text' === $context ) {
			$content = html_entity_decode( $content, ENT_QUOTES, 'UTF-8' );
			$content = trim( wp_strip_all_tags( $content ) );

			if ( '' === $content ) {
				return;
			}

			$content = esc_html( $content );
		} else {
			if ( $this->is_blocked_url_scheme( $content ) ) {
				return;
			}

			$content = esc_url( $content );

			if ( '' === $content || $this->is_blocked_url_scheme( $content ) ) {
				return;
			}

			if ( 'css-url' === $context && preg_match( '/[()"\'\\\\]/', $content ) ) {
				return;
			}
		}

		$content = $this->encode_smartbanner_meta_content( $content );

		if ( '' === $content ) {
			return;
		}

		printf(
			'<meta name="%1$s" content="%2$s">' . "\n",
			esc_attr( $name ),
			$content
		);
	}

	/**
	 * Encode a meta value so getAttribute() still returns escaped text.
	 *
	 * WordPress escaping leaves existing entities alone. This pass always
	 * re-encodes &, <, >, and quotes before they are printed.
	 *
	 * @param string $content Once-escaped meta content.
	 * @return string
	 */
	private function encode_smartbanner_meta_content( $content ) {
		return htmlspecialchars( (string) $content, ENT_QUOTES, 'UTF-8', true );
	}

}
