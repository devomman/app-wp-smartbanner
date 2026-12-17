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
	public $version = '1.0';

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

		// Define constants.
		$this->define( 'APP_WP_SMARTBANNER', true );
		$this->define( 'APP_WP_SMARTBANNER_PATH', plugin_dir_path( $plugin_file ) );
		$this->define( 'APP_WP_SMARTBANNER_BASENAME', plugin_basename( $plugin_file ) );
		$this->define( 'APP_WP_SMARTBANNER_VERSION', $this->version );

		// Define settings. The display name is translated on init, after translations can load.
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

		$suffix = $this->asset_suffix();
		wp_enqueue_style( 'smartbanner', $this->get_setting( 'url' ) . 'assets/css/smartbanner' . $suffix . '.css', array(), $this->get_setting( 'version' ) );
		wp_enqueue_script( 'smartbanner', $this->get_setting( 'url' ) . 'assets/js/smartbanner' . $suffix . '.js', array(), $this->get_setting( 'version' ), true );

		/*
		 * The bundled stylesheet pins the banner with `top: 0` and a fixed height.
		 * Adding `bottom` alone is over-constrained, so the opposite edge is cleared.
		 */
		wp_add_inline_style( 'smartbanner', $this->get_banner_position_css() );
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

		wp_enqueue_script(
			'smartbanner-admin',
			$this->get_setting( 'url' ) . 'assets/js/smartbanner-admin' . $this->asset_suffix() . '.js',
			array( 'jquery' ),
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

		if ( $this->is_platform_ready( 'show_on_ios', 'apple_app_store_url', 'apple_app_store_icon_url' ) ) {
			$platforms['ios'] = $this->ios_meta;
		}

		if ( $this->is_platform_ready( 'show_on_android', 'google_play_store_url', 'google_play_store_icon_url' ) ) {
			$platforms['android'] = $this->android_meta;
		}

		if ( empty( $platforms ) ) {
			return;
		}

		echo "<!-- Start SmartBanner configuration -->\n";
		$this->print_smartbanner_meta( 'smartbanner:disable-positioning', 'true' );

		foreach ( $this->general_meta as $name => $option ) {
			$this->print_smartbanner_meta( $name, $this->get_option( $option ) );
		}

		foreach ( $platforms as $metas ) {
			foreach ( $metas as $name => $option ) {
				$this->print_smartbanner_meta( $name, $this->get_option( $option ), $this->meta_context_for_option( $option ) );
			}
		}

		$this->print_smartbanner_meta( 'smartbanner:enabled-platforms', implode( ',', array_keys( $platforms ) ) );
		echo "<!-- End SmartBanner configuration -->\n";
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

		// Load textdomain file.
		$this->app_wp_smartbanner_load_textdomain();

		// Translated after init so WordPress 6.7+ does not load the text domain too early.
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
			'widget_display_position'        => 'bottom',
			'widget_display_position_offset' => '0px',
		);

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

		// Get locale.
		$locale = determine_locale();

		// Create .mo filename.
		$mofile = $domain . '-' . $locale . '.mo';

		// Try to load from the languages directory first.
		if ( load_textdomain( $domain, WP_LANG_DIR . '/plugins/' . $mofile ) ) {
			return true;
		}

		// Load from plugin lang folder.
		return load_textdomain( $domain, APP_WP_SMARTBANNER_PATH . 'languages/' . $mofile );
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
		if ( ! is_array( $this->options ) || ! isset( $this->options[ $name ] ) || '' === $this->options[ $name ] || null === $this->options[ $name ] ) {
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
	 * Use the unminified assets when SCRIPT_DEBUG is on.
	 *
	 * @since 1.0
	 *
	 * @return string
	 */
	private function asset_suffix() {
		if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
			return '';
		}
		return '.min';
	}

	/**
	 * Stored string option, or an empty string when it is missing.
	 *
	 * @since 1.0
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
	 * @since 1.0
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
	 * Icon URLs are placed in a CSS url(), so parentheses and quotes are rejected.
	 *
	 * @since 1.0
	 *
	 * @param string $option  Option key.
	 * @param bool   $css_url True for icon URLs.
	 * @return bool
	 */
	private function has_safe_url( $option, $css_url = false ) {
		$url = esc_url( $this->get_raw_option( $option ) );
		if ( '' === $url ) {
			return false;
		}
		if ( $css_url && preg_match( '/[()"\'\\\\]/', $url ) ) {
			return false;
		}
		return true;
	}

	/**
	 * Whether a platform has the store and icon URLs required to render.
	 *
	 * @since 1.0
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
	 * Whether at least one platform can render a banner.
	 *
	 * smartbanner.js throws when it is loaded with no configuration.
	 *
	 * @since 1.0
	 *
	 * @return bool
	 */
	private function is_banner_active() {
		return $this->is_platform_ready( 'show_on_ios', 'apple_app_store_url', 'apple_app_store_icon_url' )
			|| $this->is_platform_ready( 'show_on_android', 'google_play_store_url', 'google_play_store_icon_url' );
	}

	/**
	 * CSS that places the fixed banner on the selected screen edge.
	 *
	 * Position and offset are restricted to a safe subset. Anything else falls
	 * back to the bottom edge so a stored value cannot break out of the declaration.
	 *
	 * @since 1.0
	 *
	 * @return string
	 */
	private function get_banner_position_css() {
		$position = $this->get_option( 'widget_display_position' );
		if ( ! in_array( $position, array( 'top', 'bottom' ), true ) ) {
			$position = 'bottom';
		}

		$offset = $this->get_option( 'widget_display_position_offset' );
		if ( ! is_string( $offset ) || ! preg_match( '/^-?0$|^-?(?:(?:0|[1-9]\d{0,3})(?:\.\d+)?|\.\d+)(?:px|em|rem|%)$/', $offset ) ) {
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
	 * @since 1.0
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
	 * entities once, then copies the strings into markup with outerHTML. Text
	 * is entity-encoded for that second parse, then encoded again for the
	 * meta attribute, so quotes and tags cannot break out of the banner.
	 *
	 * @since 1.0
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
			$content = esc_attr( esc_html( $content ) );
		} else {
			$content = esc_url( $content );
			if ( 'css-url' === $context && preg_match( '/[()"\'\\\\]/', $content ) ) {
				return;
			}
		}

		if ( '' === $content ) {
			return;
		}

		printf(
			'<meta name="%1$s" content="%2$s">' . "\n",
			esc_attr( $name ),
			$content
		);
	}

}
