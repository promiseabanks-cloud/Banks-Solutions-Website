<?php
/*
 * Thank-you page after a Christmas deposit is paid (/order-confirmed/). Paystack sends the client
 * here with ?ref=<claim ref>&k=<signed key>; Banks Core (includes/pay.php) asks Paystack for the
 * truth and tells us the state. Without a valid key the page says nothing about anyone.
 */

$b_view  = function_exists( 'banks_core_santa_order_view' ) ? banks_core_santa_order_view() : array( 'state' => 'unknown' );
$b_state = $b_view['state'];
$b_first = '';
$b_mask  = '';
if ( 'unknown' !== $b_state ) {
	$b_first = (string) strtok( $b_view['name'], ' ' );
	$b_parts = explode( '@', $b_view['email'] );
	$b_mask  = count( $b_parts ) === 2 ? mb_substr( $b_parts[0], 0, 2 ) . '***@' . $b_parts[1] : '';
}
$b_portal = function_exists( 'banks_core_portal_url' ) ? banks_core_portal_url() : home_url( '/client/' );
$b_mail   = banks_detail( 'email' );

add_action(
	'wp_enqueue_scripts',
	function () {
		$uri = get_template_directory_uri() . '/assets/';
		$dir = get_template_directory() . '/assets/';
		wp_dequeue_style( 'banks-article' );
		wp_enqueue_style( 'banks-scenes', $uri . 'scenes.css', array( 'banks-motion' ), BANKS_VERSION );
		wp_enqueue_style( 'banks-santa', $uri . 'santa.css', array( 'banks-scenes' ), (string) filemtime( $dir . 'santa.css' ) );
	},
	20
);
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'sx-page';
		return $classes;
	}
);
add_filter( 'wp_robots', 'wp_robots_no_robots' );
if ( 'pending' === $b_state ) {
	add_action(
		'wp_head',
		function () {
			echo '<meta http-equiv="refresh" content="8">' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	);
}

get_header();
?>
<section class="sx-thanks">
	<div class="b-wrap">
		<?php if ( 'paid' === $b_state ) : ?>
			<div class="sx-thanks__card">
				<p class="sx-kicker"><span>Order confirmed</span></p>
				<h1 class="sx-thanks__title">Thank you<?php echo $b_first ? ', ' . esc_html( $b_first ) : ''; ?>! Your order is confirmed<span class="s-dot">.</span></h1>
				<p class="sx-thanks__lede">Your Christmas place is locked in, and we are already getting ready to start.</p>
				<dl class="sx-thanks__facts">
					<div><dt>Transaction number</dt><dd><?php echo esc_html( $b_view['reference'] ); ?></dd></div>
					<div><dt>Our reference</dt><dd><?php echo esc_html( $b_view['ref'] ); ?></dd></div>
					<div><dt>Deposit paid</dt><dd>₦<?php echo esc_html( number_format( (float) $b_view['amount'] ) ); ?></dd></div>
				</dl>
				<p class="sx-thanks__mail">An email has been sent to <strong><?php echo esc_html( $b_mask ); ?></strong> with your receipt and the way into your client portal. If you cannot see it in a minute or two, check your spam folder.</p>
				<ol class="sx-thanks__steps">
					<li><strong>Open the email</strong> from Banks Solutions and set your password.</li>
					<li><strong>Sign in to your client portal</strong> and sign your agreement.</li>
					<li><strong>Upload your logo, photos and text</strong> there, and follow your project as it moves.</li>
				</ol>
				<p><a class="b-btn b-btn--signal b-btn--lg sx-btn" href="<?php echo esc_url( $b_portal ); ?>">Go to my client portal</a></p>
				<p class="sx-thanks__help">Questions? Reply to the email, or write to <a href="mailto:<?php echo esc_attr( $b_mail ); ?>"><?php echo esc_html( $b_mail ); ?></a>.</p>
			</div>
		<?php elseif ( 'pending' === $b_state ) : ?>
			<div class="sx-thanks__card">
				<p class="sx-kicker"><span>Almost there</span></p>
				<h1 class="sx-thanks__title">We are confirming your payment<span class="s-dot">.</span></h1>
				<p class="sx-thanks__lede">This takes a few seconds. This page refreshes by itself, so please keep it open. Your reference is <strong><?php echo esc_html( $b_view['ref'] ); ?></strong>.</p>
				<p class="sx-thanks__help">If it has not changed after a few minutes, your bank may still be confirming. Nothing is lost: write to <a href="mailto:<?php echo esc_attr( $b_mail ); ?>"><?php echo esc_html( $b_mail ); ?></a> with that reference and we will sort it out.</p>
			</div>
		<?php else : ?>
			<div class="sx-thanks__card">
				<p class="sx-kicker"><span>Order</span></p>
				<h1 class="sx-thanks__title">We could not find that order<span class="s-dot">.</span></h1>
				<p class="sx-thanks__lede">Use the link in your confirmation email to come back to this page. If you have paid and cannot find it, write to <a href="mailto:<?php echo esc_attr( $b_mail ); ?>"><?php echo esc_html( $b_mail ); ?></a> and we will help straight away.</p>
				<p><a class="b-btn b-btn--lagoon b-btn--lg" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to the home page</a></p>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
