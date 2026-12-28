<?php
/**
 * Plugin Name:       Offline Mode
 * Plugin URI:        https://github.com/Michele64/wp-offline-mode
 * Update URI:        https://github.com/Michele64/wp-offline-mode
 * Description:       Takes the website offline: notice in the admin bar, selectable background image and free text with an obfuscated email link.
 * Version:           1.3.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Michele Chesi
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wp-offline-mode
 * Domain Path:       /languages
 */

defined( 'ABSPATH' ) || exit;

define( 'OFFLINE_MODE_VERSION', '1.3.0' );
define( 'OFFLINE_MODE_FILE', __FILE__ );
define( 'OFFLINE_MODE_DIR', plugin_dir_path( __FILE__ ) );
define( 'OFFLINE_MODE_URL', plugin_dir_url( __FILE__ ) );

/**
 * Automatic updates via GitHub releases (Plugin Update Checker).
 * Only loaded in the backend and on cron, so front-end requests are not slowed
 * down. Optional: constant OFFLINE_MODE_GITHUB_TOKEN in wp-config.php
 * (fine-grained PAT, Contents: read-only) for a private repository or against
 * API rate limits. The "View details" popup uses readme-<locale>.txt if present.
 */
function offline_mode_init_updater() {
	if ( ! is_admin() && ! wp_doing_cron() ) {
		return;
	}
	$loader = OFFLINE_MODE_DIR . 'lib/plugin-update-checker/plugin-update-checker.php';
	if ( ! is_readable( $loader ) ) {
		return;
	}
	require_once $loader;

	$checker = \YahnisElsts\PluginUpdateChecker\v6\PucFactory::buildUpdateChecker(
		'https://github.com/Michele64/wp-offline-mode/',
		OFFLINE_MODE_FILE,
		'wp-offline-mode'
	);
	$checker->setBranch( 'main' );
	$checker->getVcsApi()->enableReleaseAssets();
	if ( defined( 'OFFLINE_MODE_GITHUB_TOKEN' ) && OFFLINE_MODE_GITHUB_TOKEN ) {
		$checker->setAuthentication( OFFLINE_MODE_GITHUB_TOKEN );
	}
	$checker->addResultFilter( 'offline_mode_localize_plugin_info' );
}
add_action( 'init', 'offline_mode_init_updater', 20 );

/**
 * Escapes a readme line and turns [text](https://url) into links.
 *
 * @param string $text Raw line.
 * @return string
 */
function offline_mode_readme_inline( $text ) {
	return preg_replace_callback(
		'/\[([^\]]+)\]\((https:\/\/[^)\s]+)\)/',
		function ( $m ) {
			return '<a href="' . esc_url( $m[2] ) . '">' . esc_html( $m[1] ) . '</a>';
		},
		esc_html( $text )
	);
}

/**
 * Replaces the sections of the "View details" popup with the localized
 * readme-<locale>.txt (e.g. readme-de_DE.txt) when one exists. Falls back to
 * another file of the same language (e.g. de_AT -> readme-de_DE.txt).
 *
 * @param object|null $info     Plugin info object of the update checker.
 * @param mixed       $response Raw API response (unused).
 * @return object|null
 */
function offline_mode_localize_plugin_info( $info, $response = null ) {
	if ( ! is_object( $info ) || ! isset( $info->sections ) ) {
		return $info;
	}
	$locale = determine_locale();
	$file   = OFFLINE_MODE_DIR . 'readme-' . $locale . '.txt';
	if ( ! is_readable( $file ) ) {
		$same = glob( OFFLINE_MODE_DIR . 'readme-' . substr( $locale, 0, 2 ) . '_*.txt' );
		if ( empty( $same ) ) {
			return $info;
		}
		$file = $same[0];
	}
	$names = array(
		'description'    => 'description',
		'installation'   => 'installation',
		'changelog'      => 'changelog',
		'upgrade notice' => 'upgrade_notice',
	);
	$key   = '';
	$buf   = array();
	$out   = array();
	foreach ( preg_split( '/\R/', (string) file_get_contents( $file ) ) as $line ) {
		if ( preg_match( '/^==\s*(.+?)\s*==$/', $line, $m ) ) {
			$name = strtolower( $m[1] );
			$key  = isset( $names[ $name ] ) ? $names[ $name ] : '';
			if ( $key ) {
				$buf[ $key ] = array();
			}
			continue;
		}
		if ( $key ) {
			$buf[ $key ][] = $line;
		}
	}
	foreach ( $buf as $k => $lines ) {
		$html = '';
		$list = false;
		foreach ( $lines as $l ) {
			$l = trim( $l );
			if ( preg_match( '/^(?:\*|\d+\.)\s+(.*)$/', $l, $m ) ) {
				if ( ! $list ) {
					$html .= '<ul>';
					$list  = true;
				}
				$html .= '<li>' . offline_mode_readme_inline( $m[1] ) . '</li>';
				continue;
			}
			if ( $list ) {
				$html .= '</ul>';
				$list  = false;
			}
			if ( preg_match( '/^=\s*(.+?)\s*=$/', $l, $m ) ) {
				$html .= '<h4>' . esc_html( $m[1] ) . '</h4>';
			} elseif ( '' !== $l ) {
				$html .= '<p>' . offline_mode_readme_inline( $l ) . '</p>';
			}
		}
		if ( $list ) {
			$html .= '</ul>';
		}
		$out[ $k ] = $html;
	}
	$info->sections = array_merge( (array) $info->sections, $out );
	return $info;
}

/**
 * Main plugin class.
 */
final class Offline_Mode {

	const OPTION = 'offline_mode_settings';

	/** Cookie that grants the "codeword" bypass (value is a hash, never the code itself). */
	const BYPASS_COOKIE = 'offline_mode_bypass';

	/** @var Offline_Mode|null */
	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'init', array( $this, 'load_textdomain' ) );
		add_action( 'template_redirect', array( $this, 'maybe_show_offline_page' ), 0 );

		// Admin bar notice (front end and back end).
		add_action( 'admin_bar_menu', array( $this, 'admin_bar_node' ), 100 );
		add_action( 'wp_enqueue_scripts', array( $this, 'admin_bar_style' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_bar_style' ) );

		// Settings.
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_action( 'admin_post_offline_mode_disable', array( $this, 'handle_disable' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( OFFLINE_MODE_FILE ), array( $this, 'action_links' ) );
	}

	public function load_textdomain() {
		load_plugin_textdomain( 'wp-offline-mode', false, dirname( plugin_basename( OFFLINE_MODE_FILE ) ) . '/languages' );
	}

	/* ------------------------------------------------------------------
	 * Settings helpers
	 * ---------------------------------------------------------------- */

	public static function defaults() {
		return array(
			'enabled'  => 0,
			'headline' => __( 'We\'ll be right back', 'wp-offline-mode' ),
			'text'     => __( 'This website is temporarily unavailable. Please try again later.', 'wp-offline-mode' ),
			'image_id' => 0,
			'box_width'  => 0,
			'box_height' => 0,
			'honeypot' => 1,
			'honeypot_email' => '',
			'bypass_code' => '',
			'bypass_days' => 7,
		);
	}

	/**
	 * Address of the hidden decoy link (honeypot for email harvesters).
	 *
	 * @return string Empty string if the honeypot is disabled.
	 */
	public static function honeypot_address() {
		$s = self::get_settings();
		if ( empty( $s['honeypot'] ) ) {
			return '';
		}
		$email = sanitize_email( (string) $s['honeypot_email'] );
		if ( is_email( $email ) ) {
			return $email;
		}
		$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
		$host = preg_replace( '/^www\./i', '', $host );
		$email = sanitize_email( 'spam-trap@' . $host );
		return is_email( $email ) ? $email : '';
	}

	public static function get_settings() {
		$saved = get_option( self::OPTION, array() );
		return wp_parse_args( is_array( $saved ) ? $saved : array(), self::defaults() );
	}

	private function is_active() {
		$settings = self::get_settings();
		return ! empty( $settings['enabled'] );
	}

	/**
	 * Users who may see the normal site while offline mode is active.
	 */
	private function user_can_bypass() {
		$bypass = current_user_can( 'manage_options' ) || $this->bypass_cookie_is_valid();

		return (bool) apply_filters( 'offline_mode_user_can_bypass', $bypass );
	}

	/**
	 * Cookie value for a code word: a hash, so the cookie never contains the code.
	 *
	 * @param string $code Code word from the settings.
	 * @return string Hash.
	 */
	private function bypass_cookie_value( $code ) {
		return wp_hash( 'offline-mode-bypass|' . $code );
	}

	/**
	 * Whether the current visitor carries a valid bypass cookie.
	 *
	 * @return bool
	 */
	private function bypass_cookie_is_valid() {
		$settings = self::get_settings();
		$code     = (string) $settings['bypass_code'];

		if ( '' === $code || ! isset( $_COOKIE[ self::BYPASS_COOKIE ] ) ) {
			return false;
		}

		// Compared as a whole with hash_equals(); no sanitizing needed for a hash.
		$cookie = (string) $_COOKIE[ self::BYPASS_COOKIE ]; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

		return hash_equals( $this->bypass_cookie_value( $code ), $cookie );
	}

	/**
	 * Turns a visit with ?offline-mode-key=<code> into a bypass cookie and redirects
	 * to the same URL without the key, so the code does not stay in the address bar.
	 */
	private function maybe_grant_bypass() {
		if ( ! isset( $_GET['offline-mode-key'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}

		$settings = self::get_settings();
		$code     = (string) $settings['bypass_code'];
		$given    = sanitize_text_field( wp_unslash( $_GET['offline-mode-key'] ) ); // phpcs:ignore WordPress.Security.NonceVerification

		if ( '' === $code || '' === $given || ! hash_equals( $code, $given ) ) {
			return;
		}

		$days = (int) $settings['bypass_days'];

		setcookie(
			self::BYPASS_COOKIE,
			$this->bypass_cookie_value( $code ),
			array(
				'expires'  => $days > 0 ? time() + $days * DAY_IN_SECONDS : 0,
				'path'     => ( defined( 'COOKIEPATH' ) && COOKIEPATH ) ? COOKIEPATH : '/',
				'domain'   => ( defined( 'COOKIE_DOMAIN' ) && COOKIE_DOMAIN ) ? COOKIE_DOMAIN : '',
				'secure'   => is_ssl(),
				'httponly' => true,
				'samesite' => 'Lax',
			)
		);

		nocache_headers();
		wp_safe_redirect( remove_query_arg( 'offline-mode-key' ) );
		exit;
	}

	/* ------------------------------------------------------------------
	 * Front end: offline page
	 * ---------------------------------------------------------------- */

	public function maybe_show_offline_page() {
		$this->maybe_grant_bypass();

		$preview = isset( $_GET['offline-mode-preview'] ) && $this->user_can_bypass(); // phpcs:ignore WordPress.Security.NonceVerification

		if ( ! $preview ) {
			if ( ! $this->is_active() || $this->user_can_bypass() ) {
				return;
			}
		}

		if ( ! $preview ) {
			status_header( 503 );
			header( 'Retry-After: 3600' );
			nocache_headers();
		}
		header( 'Content-Type: text/html; charset=' . get_bloginfo( 'charset' ) );
		header( 'X-Robots-Tag: noindex, nofollow' );

		$this->render_page();
		exit;
	}

	private function render_page() {
		$settings = self::get_settings();
		$image    = $settings['image_id'] ? wp_get_attachment_image_url( (int) $settings['image_id'], 'full' ) : '';
		$headline = trim( (string) $settings['headline'] );
		$title    = $headline !== '' ? $headline . ' – ' . get_bloginfo( 'name' ) : get_bloginfo( 'name' );

		// Optional size of the text box (0 = automatic).
		$box_style = '';
		if ( ! empty( $settings['box_width'] ) ) {
			$box_style .= 'max-width:' . (int) $settings['box_width'] . 'px;';
		}
		if ( ! empty( $settings['box_height'] ) ) {
			$box_style .= 'min-height:' . (int) $settings['box_height'] . 'px;';
		}
		?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html( $title ); ?></title>
<style>
	*{box-sizing:border-box}
	html,body{margin:0}
	html{height:100%}
	body{min-height:100%;display:flex;align-items:center;justify-content:center;padding:24px;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;line-height:1.6;color:#1d2327;background:#2c3338 center/cover no-repeat fixed}
	/* At least 620 px, wider only when the heading needs more room for one line. */
	.om-card{width:fit-content;min-width:min(620px,100%);max-width:100%;padding:40px 36px;background:rgba(255,255,255,.92);border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,.35);text-align:center;display:flex;flex-direction:column;justify-content:center}
	.om-card h1{margin:0 0 16px;font-size:2rem;line-height:1.2}
	.om-card p{margin:0 0 1em}
	.om-card p:last-child{margin-bottom:0}
	.om-card a{color:#2271b1}
	/* Reading measure: the text never makes the box wider than the heading. */
	.om-text{max-width:60ch;margin:0 auto}
	.om-hp{position:absolute!important;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden}
</style>
<?php if ( $image ) : ?>
<style>body{background-image:url("<?php echo esc_url( $image ); ?>")}</style>
<?php endif; ?>
</head>
<body>
	<main class="om-card"<?php echo $box_style ? ' style="' . esc_attr( $box_style ) . '"' : ''; ?>>
		<?php if ( $headline !== '' ) : ?>
			<h1><?php echo esc_html( $headline ); ?></h1>
		<?php endif; ?>
		<div class="om-text">
			<?php echo self::render_text( $settings['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in render_text(). ?>
		</div>
		<?php $trap = self::honeypot_address(); ?>
		<?php if ( '' !== $trap ) : ?>
			<?php /* Honeypot: hidden decoy link, only email harvesters read it. */ ?>
			<div class="om-hp" aria-hidden="true"><a href="mailto:<?php echo esc_attr( $trap ); ?>" tabindex="-1" rel="nofollow"><?php echo esc_html( $trap ); ?></a></div>
		<?php endif; ?>
	</main>
</body>
</html>
		<?php
	}

	/**
	 * Turns the free text into safe HTML and obfuscates email links.
	 *
	 * Syntax: [email]name@example.com[/email]  or  [email=name@example.com]Link text[/email]
	 *
	 * @param string $text Raw text from the settings.
	 * @return string HTML.
	 */
	public static function render_text( $text ) {
		$html = wpautop( wp_kses_post( (string) $text ) );

		return preg_replace_callback(
			'/\[email(?:=([^\]\s]+))?\](.*?)\[\/email\]/is',
			array( __CLASS__, 'email_callback' ),
			$html
		);
	}

	private static function email_callback( $m ) {
		$inner = trim( wp_strip_all_tags( $m[2] ) );
		$email = sanitize_email( $m[1] !== '' ? $m[1] : $inner );

		if ( ! is_email( $email ) ) {
			return esc_html( $inner );
		}

		// antispambot() converts characters to random HTML entities.
		$obfuscated = antispambot( $email );
		$label      = ( $m[1] !== '' && $inner !== '' ) ? esc_html( $inner ) : $obfuscated;

		return '<a href="' . 'mailto:' . $obfuscated . '">' . $label . '</a>';
	}

	/* ------------------------------------------------------------------
	 * Admin bar
	 * ---------------------------------------------------------------- */

	public function admin_bar_node( $wp_admin_bar ) {
		if ( ! $this->is_active() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$wp_admin_bar->add_node(
			array(
				'id'    => 'offline-mode',
				'title' => '<span class="ab-icon dashicons dashicons-hidden" style="font-family:dashicons;margin-top:2px"></span> ' . esc_html__( 'Offline mode active', 'wp-offline-mode' ),
				'href'  => admin_url( 'options-general.php?page=offline-mode' ),
			)
		);
		$wp_admin_bar->add_node(
			array(
				'parent' => 'offline-mode',
				'id'     => 'offline-mode-settings',
				'title'  => esc_html__( 'Settings', 'wp-offline-mode' ),
				'href'   => admin_url( 'options-general.php?page=offline-mode' ),
			)
		);
		$wp_admin_bar->add_node(
			array(
				'parent' => 'offline-mode',
				'id'     => 'offline-mode-disable',
				'title'  => esc_html__( 'Turn off offline mode', 'wp-offline-mode' ),
				'href'   => wp_nonce_url( admin_url( 'admin-post.php?action=offline_mode_disable' ), 'offline_mode_disable' ),
			)
		);
	}

	public function admin_bar_style() {
		if ( ! $this->is_active() || ! is_admin_bar_showing() || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		wp_add_inline_style(
			'admin-bar',
			'#wpadminbar #wp-admin-bar-offline-mode > .ab-item{background:#d63638;color:#fff;font-weight:600}'
			. '#wpadminbar #wp-admin-bar-offline-mode:hover > .ab-item,#wpadminbar #wp-admin-bar-offline-mode.hover > .ab-item{background:#b32d2e;color:#fff}'
		);
	}

	public function handle_disable() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'wp-offline-mode' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'offline_mode_disable' );

		$settings            = self::get_settings();
		$settings['enabled'] = 0;
		update_option( self::OPTION, $settings );

		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'options-general.php?page=offline-mode' ) );
		exit;
	}

	/* ------------------------------------------------------------------
	 * Settings page
	 * ---------------------------------------------------------------- */

	public function add_settings_page() {
		add_options_page(
			__( 'Offline Mode', 'wp-offline-mode' ),
			__( 'Offline Mode', 'wp-offline-mode' ),
			'manage_options',
			'offline-mode',
			array( $this, 'render_settings_page' )
		);
	}

	public function action_links( $links ) {
		array_unshift(
			$links,
			'<a href="' . esc_url( admin_url( 'options-general.php?page=offline-mode' ) ) . '">' . esc_html__( 'Settings', 'wp-offline-mode' ) . '</a>'
		);
		return $links;
	}

	public function register_settings() {
		register_setting(
			'offline_mode',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
				'default'           => self::defaults(),
			)
		);
	}

	public function sanitize_settings( $input ) {
		$input = is_array( $input ) ? $input : array();

		return array(
			'enabled'  => empty( $input['enabled'] ) ? 0 : 1,
			'headline' => sanitize_text_field( $input['headline'] ?? '' ),
			'text'     => wp_kses_post( $input['text'] ?? '' ),
			'image_id' => absint( $input['image_id'] ?? 0 ),
			'box_width'  => absint( $input['box_width'] ?? 0 ),
			'box_height' => absint( $input['box_height'] ?? 0 ),
			'honeypot' => empty( $input['honeypot'] ) ? 0 : 1,
			'honeypot_email' => is_email( sanitize_email( $input['honeypot_email'] ?? '' ) ) ? sanitize_email( $input['honeypot_email'] ) : '',
			// URL-safe only, so the code can be pasted into the bypass link as is.
			'bypass_code' => preg_replace( '/[^A-Za-z0-9._~-]/', '', sanitize_text_field( $input['bypass_code'] ?? '' ) ),
			'bypass_days' => min( 365, absint( $input['bypass_days'] ?? 0 ) ),
		);
	}

	public function enqueue_admin_assets( $hook ) {
		if ( 'settings_page_offline-mode' !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'offline-mode-admin', OFFLINE_MODE_URL . 'assets/admin.js', array( 'jquery' ), OFFLINE_MODE_VERSION, true );
		wp_enqueue_script( 'offline-mode-editor-email', OFFLINE_MODE_URL . 'assets/editor-email.js', array( 'offline-mode-admin', 'quicktags', 'wp-tinymce' ), OFFLINE_MODE_VERSION, true );
		wp_localize_script(
			'offline-mode-admin',
			'offlineModeL10n',
			array(
				'frameTitle'  => __( 'Choose background image', 'wp-offline-mode' ),
				'frameButton' => __( 'Use image', 'wp-offline-mode' ),
				'emailTitle'    => __( 'Insert obfuscated email link', 'wp-offline-mode' ),
				'emailAddress'  => __( 'Email address', 'wp-offline-mode' ),
				'emailLinkText' => __( 'Link text (optional, otherwise the address is shown)', 'wp-offline-mode' ),
				'emailInvalid'  => __( 'Please enter a valid email address.', 'wp-offline-mode' ),
				'homeUrl'       => home_url( '/' ),
			)
		);
	}

	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$s       = self::get_settings();
		$img_url = $s['image_id'] ? wp_get_attachment_image_url( (int) $s['image_id'], 'medium' ) : '';
		$bypass_link = ( '' !== (string) $s['bypass_code'] )
			? home_url( '/?offline-mode-key=' . rawurlencode( $s['bypass_code'] ) )
			: '';
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Offline Mode', 'wp-offline-mode' ); ?></h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'offline_mode' ); ?>
				<style>
					/* Align every label with the top of its control. */
					.om-table th,.om-table td{vertical-align:top;padding:15px 10px 15px 0}
					.om-table th{line-height:30px;padding-top:15px}
					.om-table th.om-top{line-height:1.4;padding-top:15px}
					.om-table td label{display:inline-block;line-height:30px}
					.om-table td input[type=checkbox]{margin-top:0;vertical-align:middle}
					.om-table td .description{margin-top:4px}
					.om-table td .om-size{display:inline-block;margin-right:16px}
					.om-table td .om-size input{margin-left:6px}
					.om-table td #om-image-preview{margin-top:0}
				</style>
				<table class="form-table om-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Enable offline mode', 'wp-offline-mode' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>[enabled]" value="1" <?php checked( $s['enabled'], 1 ); ?>>
								<?php esc_html_e( 'Enable offline mode', 'wp-offline-mode' ); ?>
							</label>
							<p class="description"><?php esc_html_e( 'Visitors see the offline page (HTTP 503). Administrators still see the website as usual.', 'wp-offline-mode' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="om-headline"><?php esc_html_e( 'Heading', 'wp-offline-mode' ); ?></label></th>
						<td><input type="text" class="regular-text" id="om-headline" name="<?php echo esc_attr( self::OPTION ); ?>[headline]" value="<?php echo esc_attr( $s['headline'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Text', 'wp-offline-mode' ); ?></th>
						<td>
							<?php
							wp_editor(
								$s['text'],
								'offline_mode_text',
								array(
									'textarea_name' => self::OPTION . '[text]',
									'textarea_rows' => 8,
									'media_buttons' => false,
									'teeny'         => true,
								)
							);
							?>
							<p class="description"><?php esc_html_e( 'Obfuscate an email address: [email]name@example.com[/email] or [email=name@example.com]Link text[/email]', 'wp-offline-mode' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Text box', 'wp-offline-mode' ); ?></th>
						<td>
							<span class="om-size">
								<label for="om-box-width"><?php esc_html_e( 'Width (px)', 'wp-offline-mode' ); ?></label>
								<input type="number" min="0" step="1" class="small-text" id="om-box-width" name="<?php echo esc_attr( self::OPTION ); ?>[box_width]" value="<?php echo esc_attr( $s['box_width'] ? (int) $s['box_width'] : '' ); ?>">
							</span>
							<span class="om-size">
								<label for="om-box-height"><?php esc_html_e( 'Height (px)', 'wp-offline-mode' ); ?></label>
								<input type="number" min="0" step="1" class="small-text" id="om-box-height" name="<?php echo esc_attr( self::OPTION ); ?>[box_height]" value="<?php echo esc_attr( $s['box_height'] ? (int) $s['box_height'] : '' ); ?>">
							</span>
							<p class="description"><?php esc_html_e( 'Width of the box in pixels; empty = standard (620 px, as wide as the heading).', 'wp-offline-mode' ); ?></p>
							<p class="description"><?php esc_html_e( 'Height of the box in pixels; empty = as tall as the text.', 'wp-offline-mode' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Honeypot', 'wp-offline-mode' ); ?></th>
						<td>
							<label><input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>[honeypot]" value="1" <?php checked( ! empty( $s['honeypot'] ) ); ?>> <?php esc_html_e( 'Add hidden decoy email links that only spam bots can see', 'wp-offline-mode' ); ?></label><br>
							<input type="email" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[honeypot_email]" value="<?php echo esc_attr( $s['honeypot_email'] ); ?>" placeholder="spam-trap@example.com">
							<p class="description"><?php esc_html_e( 'Decoy address (optional, default: spam-trap@your-domain)', 'wp-offline-mode' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Bypass link', 'wp-offline-mode' ); ?></th>
						<td>
							<span class="om-size">
								<label for="om-bypass-code"><?php esc_html_e( 'Code word', 'wp-offline-mode' ); ?></label>
								<input type="text" class="regular-text" id="om-bypass-code" name="<?php echo esc_attr( self::OPTION ); ?>[bypass_code]" value="<?php echo esc_attr( $s['bypass_code'] ); ?>">
							</span>
							<button type="button" class="button" id="om-bypass-generate"><?php esc_html_e( 'Generate', 'wp-offline-mode' ); ?></button>
							<p class="description"><?php esc_html_e( 'Opening the link once lets this browser see the site without logging in.', 'wp-offline-mode' ); ?></p>
							<p>
								<label for="om-bypass-days"><?php esc_html_e( 'Valid for (days)', 'wp-offline-mode' ); ?></label>
								<input type="number" min="0" max="365" step="1" class="small-text" id="om-bypass-days" name="<?php echo esc_attr( self::OPTION ); ?>[bypass_days]" value="<?php echo esc_attr( (int) $s['bypass_days'] ); ?>">
								<span class="description"><?php esc_html_e( '0 = only until the browser is closed.', 'wp-offline-mode' ); ?></span>
							</p>
							<p id="om-bypass-link-wrap"<?php echo '' !== (string) $s['bypass_code'] ? '' : ' style="display:none"'; ?>>
								<label for="om-bypass-link"><?php esc_html_e( 'Link to share:', 'wp-offline-mode' ); ?></label>
								<input type="text" readonly class="regular-text code" id="om-bypass-link" value="<?php echo esc_attr( $bypass_link ); ?>">
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row" class="om-top"><?php esc_html_e( 'Background image', 'wp-offline-mode' ); ?></th>
						<td>
							<input type="hidden" id="om-image-id" name="<?php echo esc_attr( self::OPTION ); ?>[image_id]" value="<?php echo esc_attr( (int) $s['image_id'] ); ?>">
							<div id="om-image-preview" style="margin-bottom:10px;<?php echo $img_url ? '' : 'display:none;'; ?>">
								<img src="<?php echo esc_url( $img_url ); ?>" alt="" style="max-width:300px;height:auto;border:1px solid #c3c4c7">
							</div>
							<button type="button" class="button" id="om-image-select"><?php esc_html_e( 'Select image', 'wp-offline-mode' ); ?></button>
							<button type="button" class="button" id="om-image-remove" <?php echo $s['image_id'] ? '' : 'style="display:none"'; ?>><?php esc_html_e( 'Remove image', 'wp-offline-mode' ); ?></button>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
				<p><a class="button" href="<?php echo esc_url( home_url( '/?offline-mode-preview=1' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open preview', 'wp-offline-mode' ); ?></a></p>
			</form>
			<p class="description">v<?php echo esc_html( OFFLINE_MODE_VERSION ); ?></p>
		</div>
		<?php
	}
}

Offline_Mode::instance();
