=== App WP Smart Banner ===
Contributors: devomman
Tags: smart banner, ios, android, appgallery, woocommerce
Requires at least: 6.4
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 2.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Customisable app banner for iOS, Android, and Huawei AppGallery. Supports custom colors, WPML, RTL, and WooCommerce HPOS.

== Description ==

App WP Smart Banner promotes a mobile app with a fixed bar. On a matching phone or tablet it shows the app icon, name, author, price, and a button that opens the store.

The banner is rendered by smartbanner.js. This plugin writes the `smartbanner:*` meta tags from a settings screen and loads the library CSS and JavaScript only when a platform is enabled and has a store URL plus an icon URL.

= Platforms =

* iOS, linking to the Apple App Store.
* Android, linking to Google Play.
* Huawei and Honor, linking to AppGallery. Those devices are detected from the user agent and use their own store URL, icon, tagline, and colors. The banner still uses the Android layout, with a `smartbanner-is-huawei` body class for the color overrides.

= Custom colors =

Each platform has its own color pickers: banner background, text, title, button, and close control. iOS, Google Play, and AppGallery are configured separately.

= WPML =

Visitor-facing strings (app name, author, price, button labels, and the three taglines) are registered with WPML String Translation. `wpml-config.xml` documents those string names. You can also type translated text straight into the settings fields.

= RTL =

When the site is RTL, the plugin adds inline CSS that flips the banner icon, text, button, and close control.

= WooCommerce HPOS =

The plugin does not read orders. It declares compatibility with WooCommerce High-Performance Order Storage (custom order tables) on `before_woocommerce_init`.

= Placement =

Choose Top or Bottom, plus a CSS length offset such as `0px`, `1rem`, or `10%`. The inline rule sets the chosen edge and clears the opposite edge (`bottom: auto` when the banner is at the top, `top: auto` when it is at the bottom), so the stylesheet's `top: 0` does not pin a bottom banner to the top of the screen.

Closing the banner sets a session cookie named `smartbanner_exited`. It stays hidden until the browser session ends.

== Installation ==

1. Upload `app-wp-smartbanner` to `/wp-content/plugins/`, or install the plugin zip from the Plugins screen.
2. Activate App WP Smart Banner through the Plugins menu.
3. Open Smartbanner in the admin menu, or use the Configuration link on the Plugins screen.

Direct URL: `wp-admin/admin.php?page=app-wp-smartbanner-settings`

Only users who can `manage_options` can open or save the page.

== Frequently Asked Questions ==

= Can I translate the plugin? =

Yes. Replace the labels on the settings screen, translate the `app-wp-smartbanner` text domain, or use WPML String Translation. Loco Translate works with the text domain as well.

= Can I show the banner for only one platform? =

Yes. Enable iOS, Android, or Huawei and leave the others unchecked. Store URL fields are not marked required in the HTML, so saving a single platform does not demand URLs for the platforms you left off. A platform is shown only when it is enabled and both its store URL and icon URL are saved. `javascript:` and `data:` URLs are rejected.

= Does the price "0" get saved? =

Yes. A price of `0` is stored and shown. It is not treated as an empty field.

= What happens on uninstall? =

`uninstall.php` deletes the `app_wp_smartbanner_options_fields` option, including on each site of a multisite network.

== Screenshots ==

1. The app banner on iOS.
2. The app banner on Android.

== Changelog ==

= 2.3 =
* Load the banner script, stylesheet, and inline styles only when iOS, Android, or Huawei is enabled and has a store URL and icon URL.
* Clear the opposite screen edge so top and bottom placement both work.
* Escape banner text for the smartbanner.js `outerHTML` output, and block `javascript:` and `data:` store and icon URLs.
* Sanitize text with `sanitize_text_field()` and URLs with `esc_url_raw()`, including Huawei fields, and keep a saved price of `0`.
* Validate the display position and CSS offset.
* Remove always-on `required` attributes from store and icon URL inputs.
* Require `manage_options` on the settings page, field callbacks, and save handler.
* Load the text domain on `init` for WordPress 6.7+.
* Delete plugin options on uninstall.

= 2.2 =
* Per-platform color pickers for iOS, Android, and Huawei AppGallery.
* RTL layout adjustments.
* WooCommerce HPOS compatibility declaration.

= 2.1 =
* Huawei AppGallery support.

= 2.0 =
* WPML string registration.

= 1.0 =
* Initial release with positioning settings.

== Upgrade Notice ==

= 2.3 =
Security and reliability update. Banner assets no longer load when no platform is configured. Review store URLs after upgrading if they were saved with encoded ampersands; the next save stores the plain URL.
