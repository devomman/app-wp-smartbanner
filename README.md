# App WP Smart Banner

Customisable WordPress app banner for iOS and Android. On a phone or tablet that matches an enabled platform, the site shows a fixed bar with the app icon, name, author, price, and a button that opens the App Store or Google Play.

The banner is rendered by [smartbanner.js](https://github.com/ain/smartbanner.js). This plugin writes the `smartbanner:*` meta tags from a settings screen and loads the library's CSS and JavaScript.

## Requirements

- WordPress 6.0 or newer
- PHP 7.3 or newer

## Installation

1. Copy the `app-wp-smartbanner` directory into `wp-content/plugins/`, or install the repository as a plugin from GitHub.
2. In **Plugins**, activate **App WP Smart Banner**.
3. Open **Smartbanner** in the admin menu (smartphone icon), or use the **Configuration** link on the Plugins screen.

Direct URL: `wp-admin/admin.php?page=app-wp-smartbanner-settings`

Only users who can `manage_options` can open or save the page.

## Configuration

Save **Smartbanner → Settings** after filling in the fields you need. Labels left blank fall back to the translated placeholders (Title, Author, Price, Open, Close, Tagline).

| Setting | Use |
| --- | --- |
| App name | Title line on the banner. |
| Author name | Author line. |
| Price label | Price line, for example `FREE` or `$1.99`. |
| View label | Button text. The placeholder is `Open`. |
| Close label | Accessible name for the close control. |
| Show on iOS | Show the banner on iPhone and iPad. |
| Apple App Store url | Store link opened by the iOS button. Required when iOS is enabled. |
| Apple App Store Icon url | Icon used on iOS. Required when iOS is enabled. |
| Apple App Store tagline | Short line shown after the price on iOS. |
| Show on Android | Show the banner on Android. |
| Google Play Store url | Store link opened by the Android button. Required when Android is enabled. |
| Google Play Store Icon url | Icon used on Android. Required when Android is enabled. |
| Google Play Store tagline | Short line shown after the price on Android. |
| Widget display position | `Top` or `Bottom` of the viewport. |
| Widget display position offset | Distance from that edge. Use a CSS length such as `0px`, `10px`, `1rem`, or `10%`. Leave it blank to use `0px`. |

Enable only the platforms you want to promote. A platform needs both its store URL and its icon URL. Fields marked with `*` in the admin are those URLs. Each of those fields is also marked required in the form. If the browser will not save a single-platform setup, fill in the other platform's URL and icon as well and leave that platform's checkbox off.

The position offset is the gap between the banner and the top or bottom edge, which is useful when a theme already has a fixed header or footer.

## Usage

After you save, open the site on a device for an enabled platform. The banner is fixed to the chosen edge and links to that store in a new tab.

- Desktop browsers are not treated as iOS or Android, so visitors there do not see the banner.
- Closing the banner sets a session cookie named `smartbanner_exited` on `/`. It stays hidden until the browser session ends.
- The plugin prints the configuration meta tags in the document head and enqueues `assets/css/smartbanner.min.css` and `assets/js/smartbanner.min.js`.

Example meta tags for an iOS-only banner:

```html
<meta name="smartbanner:title" content="Example App">
<meta name="smartbanner:author" content="Example Studio">
<meta name="smartbanner:price" content="FREE">
<meta name="smartbanner:button" content="Open">
<meta name="smartbanner:close-label" content="Close">
<meta name="smartbanner:button-url-apple" content="https://apps.apple.com/app/id123">
<meta name="smartbanner:icon-apple" content="https://example.com/icon.png">
<meta name="smartbanner:price-suffix-apple" content="On the App Store">
<meta name="smartbanner:enabled-platforms" content="ios">
<meta name="smartbanner:disable-positioning" content="true">
```

`smartbanner:disable-positioning` is always `true`. Placement comes from the position and offset settings instead of the library's default top margin.

Screenshots of the banner:

- iOS: `assets/img/screenshot-ios.png`
- Android: `assets/img/screenshot-android.png`

## Translations

The text domain is `app-wp-smartbanner` and translation files live in `languages/`. You can also type the visitor-facing strings directly into the settings fields. Loco Translate and WPML can supply the translations.

## Frequently asked questions

### Can I translate the plugin?

Yes. Replace the default labels on the settings screen, or translate the `app-wp-smartbanner` text domain.

### Can I show the banner for only iOS or only Android?

Yes. Enable the platform you want and leave the other one unchecked. Fill in the store URL and icon for the platform you enable.

## Development

From the plugin directory:

```bash
find . -name '*.php' -print0 | xargs -0 -n1 php -l
find assets/js -name '*.js' -print0 | xargs -0 -n1 node --check
```

## License

The plugin is licensed under the [GNU General Public License v2.0 or later](https://www.gnu.org/licenses/gpl-2.0.html).

The bundled smartbanner.js assets are [GPL-3.0](https://github.com/ain/smartbanner.js). When those files are distributed with this plugin, use the package under GPL-3.0 terms.

## Changelog

### 1.0

- Added positioning settings.
- Initial plugin setup.
