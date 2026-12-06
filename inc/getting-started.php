<?php
/**
 * The way from the theme to the setup assistant of Leitvia Studio: one notice on the dashboard, the themes and the
 * plugins screen, and the page Getting started under Appearance. The theme only recommends the plugin; every
 * install or activation is a click on a core URL with its nonce, and the notice hides for good per person.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

const STUDIO_PLUGIN = 'leitvia-studio/leitvia-studio.php';

const GETTING_STARTED_PAGE = 'leitvia-getting-started';

/**
 * User meta that hides the notice for good.
 */
const NOTICE_HIDDEN = 'leitvia_getting_started_hidden';

/**
 * The next step towards the assistant for the current person, as label and URL, or null when the assistant is done or
 * the person may not take the step: install Studio, activate it (Studio then opens the assistant once by itself) or
 * open the assistant.
 *
 * @return array{label: string, url: string}|null
 */
function studio_step(): ?array {
	if ( ! file_exists( WP_PLUGIN_DIR . '/' . STUDIO_PLUGIN ) ) {
		return current_user_can( 'install_plugins' ) ? array(
			'label' => __( 'Install Studio and start setup', 'leitvia' ),
			'url'   => wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=leitvia-studio' ), 'install-plugin_leitvia-studio' ),
		) : null;
	}
	if ( ! is_plugin_active( STUDIO_PLUGIN ) ) {
		return current_user_can( 'activate_plugins' ) ? array(
			'label' => __( 'Activate Studio and start setup', 'leitvia' ),
			'url'   => wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( STUDIO_PLUGIN ) ), 'activate-plugin_' . STUDIO_PLUGIN ),
		) : null;
	}
	if ( 'done' === get_option( 'leitvia_studio_setup', '' ) || ! current_user_can( 'manage_options' ) ) {
		return null;
	}
	return array(
		'label' => __( 'Open setup assistant', 'leitvia' ),
		'url'   => admin_url( 'admin.php?page=leitvia-setup' ),
	);
}

/**
 * The notice on the dashboard, the themes and the plugins screen, until the assistant is done or the person hides it.
 */
function getting_started_notice(): void {
	$screen = get_current_screen();
	$step   = studio_step();
	if ( ! $step || ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes', 'plugins' ), true ) || get_user_meta( get_current_user_id(), NOTICE_HIDDEN, true ) ) {
		return;
	}
	$hide = wp_nonce_url( add_query_arg( 'leitvia-hide-notice', '1' ), 'leitvia-hide-notice' );
	?>
	<div class="notice notice-info is-dismissible leitvia-getting-started">
		<p><strong><?php esc_html_e( 'Set up your site in five steps, with a live preview.', 'leitvia' ); ?></strong>
		<?php esc_html_e( 'Pick a starting point, colors, fonts and your logo. You see every change on the real theme, and nothing is saved until you finish. The setup assistant comes with the free Leitvia Studio plugin.', 'leitvia' ); ?></p>
		<p><a class="button button-primary" href="<?php echo esc_url( $step['url'] ); ?>"><?php echo esc_html( $step['label'] ); ?></a>
		<a class="leitvia-hide-notice" href="<?php echo esc_url( $hide ); ?>"><?php esc_html_e( 'Hide this notice', 'leitvia' ); ?></a></p>
	</div>
	<?php
	// The close button of core (common.js) only hides the notice on this screen; it calls the link above in the
	// background, so the notice stays hidden for good like after the link.
	wp_print_inline_script_tag( "document.addEventListener('click',function(e){var b=e.target.closest('.leitvia-getting-started .notice-dismiss');if(b){fetch(b.closest('.notice').querySelector('.leitvia-hide-notice').href,{credentials:'same-origin',redirect:'manual',keepalive:true}).catch(function(){});}});" );
}
add_action( 'admin_notices', __NAMESPACE__ . '\getting_started_notice' );

/**
 * Hides the notice for the current person after the link in the notice, then returns to the screen without the
 * query arguments.
 */
function hide_getting_started_notice(): void {
	if ( ! isset( $_GET['leitvia-hide-notice'] ) ) {
		return;
	}
	check_admin_referer( 'leitvia-hide-notice' );
	update_user_meta( get_current_user_id(), NOTICE_HIDDEN, 1 );
	wp_safe_redirect( remove_query_arg( array( 'leitvia-hide-notice', '_wpnonce' ) ) );
	exit;
}
add_action( 'admin_init', __NAMESPACE__ . '\hide_getting_started_notice' );

/**
 * The page Getting started under Appearance.
 */
function add_getting_started_page(): void {
	add_theme_page( __( 'Getting started', 'leitvia' ), __( 'Getting started', 'leitvia' ), 'edit_theme_options', GETTING_STARTED_PAGE, __NAMESPACE__ . '\render_getting_started_page' );
}
add_action( 'admin_menu', __NAMESPACE__ . '\add_getting_started_page' );

/**
 * The page Getting started, the funnel from theme to Studio to Pro: the starting points of the assistant with an
 * image and the step towards it, the second way with an AI agent, links to the Site Editor and the guide, and one link
 * to Leitvia Pro.
 */
function render_getting_started_page(): void {
	$step   = studio_step();
	$german = str_starts_with( get_user_locale(), 'de' );
	$site   = brand()['product_url'];
	?>
	<div class="wrap" style="max-width:860px">
		<h1><?php esc_html_e( 'Start from a finished website', 'leitvia' ); ?></h1>
		<p><?php esc_html_e( 'Choose one of five starting points: company, blog, shop, documentation or magazine. Leitvia Studio builds the pages from the theme\'s patterns, with your name, colors and contact details. Then you replace the sample texts in the editor.', 'leitvia' ); ?></p>
		<?php if ( $step ) : ?>
			<p><a class="button button-primary button-hero" href="<?php echo esc_url( $step['url'] ); ?>"><?php echo esc_html( $step['label'] ); ?></a></p>
		<?php endif; ?>
		<p><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/setup-preview.webp' ) ); ?>" width="1200" height="750" style="max-width:100%;height:auto;border:1px solid #dcdcde" alt="<?php esc_attr_e( 'The setup assistant: questions on the left, a live preview of the site on the right.', 'leitvia' ); ?>"></p>
		<h2><?php esc_html_e( 'Or let your AI agent build it', 'leitvia' ); ?></h2>
		<p><?php esc_html_e( 'Leitvia Studio connects Claude Code, Codex or another AI tool to your site. The AI agent runs the same starting points and builds from the theme\'s patterns, so its pages keep your colors and fonts. Changes it may not publish on its own wait for your approval.', 'leitvia' ); ?>
		<a href="<?php echo esc_url( $site . ( $german ? 'de/doku/ki-agenten/agent-verbinden/' : 'docs/agents/connect/' ) ); ?>"><?php esc_html_e( 'Connect an AI agent', 'leitvia' ); ?></a></p>
		<h2><?php esc_html_e( 'Shape it yourself', 'leitvia' ); ?></h2>
		<ul>
			<li><a href="<?php echo esc_url( admin_url( 'site-editor.php' ) ); ?>"><?php esc_html_e( 'Open the Site Editor', 'leitvia' ); ?></a></li>
			<li><a href="<?php echo esc_url( admin_url( 'site-editor.php?p=%2Fstyles' ) ); ?>"><?php esc_html_e( 'Choose a style variation', 'leitvia' ); ?></a></li>
			<li><a href="<?php echo esc_url( $site . ( $german ? 'de/doku/erste-schritte/' : 'docs/getting-started/' ) ); ?>"><?php esc_html_e( 'Read the getting started guide', 'leitvia' ); ?></a></li>
		</ul>
		<p><a href="<?php echo esc_url( $site . ( $german ? 'de/preise/' : 'pricing/' ) ); ?>"><?php esc_html_e( 'See Leitvia Pro', 'leitvia' ); ?></a></p>
	</div>
	<?php
}
