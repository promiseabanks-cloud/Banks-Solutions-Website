<?php
/*
 * Client portal (/portal/): log in, then follow your project, see what we need from you, upload
 * files and send notes. Banks Core (includes/portal.php) owns the accounts, projects and files;
 * this template only draws them. Plain forms and no motion script, so it is fast on any phone.
 */

$b_ready  = function_exists( 'banks_core_portal_projects' );
$b_url    = $b_ready ? banks_core_portal_url() : home_url( '/portal/' );
$b_in     = is_user_logged_in();
$b_all    = $b_ready && $b_in ? banks_core_portal_projects( get_current_user_id() ) : array();
$b_team   = $b_in && current_user_can( 'edit_others_posts' );
$b_pick   = isset( $_GET['project'] ) ? absint( $_GET['project'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only; access is checked below.
$b_open   = null;
foreach ( $b_all as $b_p ) {
	if ( $b_pick === $b_p->ID ) {
		$b_open = $b_p;
	}
}
if ( ! $b_open && $b_all && ( ! $b_team || 1 === count( $b_all ) ) ) {
	$b_open = $b_all[0];
}

if ( ! defined( 'DONOTCACHEPAGE' ) ) {
	define( 'DONOTCACHEPAGE', true );
}
nocache_headers();

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_dequeue_style( 'banks-article' );
		$file = get_template_directory() . '/assets/portal.css';
		wp_enqueue_style( 'banks-portal', get_template_directory_uri() . '/assets/portal.css', array( 'banks' ), (string) filemtime( $file ) );
	},
	20
);
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'pt-page';
		return $classes;
	}
);

get_header();

$b_naira = function ( $n ) {
	return '₦' . number_format( (float) $n );
};
?>
<main id="main" class="pt">
	<div class="b-wrap">
<?php if ( ! $b_in ) : ?>
		<section class="pt-login">
			<p class="b-eyebrow">Client portal</p>
			<h1>Log in to follow your project</h1>
			<p class="pt-lede">Use the email you gave us and the password you chose. Your login details were emailed to you when your deposit was confirmed.</p>
			<div class="pt-card">
				<?php
				wp_login_form(
					array(
						'redirect'       => $b_url,
						'label_username' => 'Email or username',
						'label_log_in'   => 'Log in',
						'remember'       => true,
					)
				);
				?>
				<p class="pt-small"><a href="<?php echo esc_url( wp_lostpassword_url( $b_url ) ); ?>">Forgot your password?</a></p>
			</div>
			<p class="pt-small">No portal yet? It opens for you as soon as your deposit is confirmed. Questions? Email <a href="mailto:<?php echo esc_attr( banks_detail( 'email' ) ); ?>"><?php echo esc_html( banks_detail( 'email' ) ); ?></a>.</p>
		</section>

<?php elseif ( ! $b_open ) : ?>
		<section class="pt-login">
			<p class="b-eyebrow">Client portal</p>
			<h1><?php echo $b_team ? 'Client projects' : 'No project here yet'; ?></h1>
			<?php if ( $b_team && $b_all ) : ?>
				<ul class="pt-list">
					<?php foreach ( $b_all as $b_p ) : ?>
						<li><a href="<?php echo esc_url( add_query_arg( 'project', $b_p->ID, $b_url ) ); ?>"><?php echo esc_html( $b_p->post_title ); ?></a> <span><?php echo esc_html( banks_core_portal_stages()[ get_post_meta( $b_p->ID, '_banks_stage', true ) ] ?? '' ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<p class="pt-lede">You are logged in, but there is no project on this account yet. Your project opens as soon as your deposit is confirmed. If you have paid and still see this, email <a href="mailto:<?php echo esc_attr( banks_detail( 'email' ) ); ?>"><?php echo esc_html( banks_detail( 'email' ) ); ?></a> with your reference.</p>
			<?php endif; ?>
			<p class="pt-small"><a href="<?php echo esc_url( wp_logout_url( $b_url ) ); ?>">Log out</a></p>
		</section>

<?php
else :
	$b_id     = $b_open->ID;
	$b_stages = banks_core_portal_stages();
	$b_stage  = get_post_meta( $b_id, '_banks_stage', true );
	$b_keys   = array_keys( $b_stages );
	$b_at     = max( 0, (int) array_search( $b_stage, $b_keys, true ) );
	$b_claim  = (int) get_post_meta( $b_id, '_banks_claim', true );
	$b_pay    = $b_claim ? banks_core_santa_pay_state( $b_claim ) : array();
	$b_need   = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $b_id, '_banks_needs', true ) ) ) );
	$b_files  = (array) get_post_meta( $b_id, '_banks_files', true );
	$b_notes  = array_filter( (array) get_post_meta( $b_id, '_banks_notes', true ) );
	$b_user   = wp_get_current_user();
	$b_flash  = '';
	if ( isset( $_GET['uploaded'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
		$b_up     = absint( $_GET['uploaded'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$b_sk     = isset( $_GET['skipped'] ) ? absint( $_GET['skipped'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$b_flash  = $b_up ? $b_up . ( 1 === $b_up ? ' file' : ' files' ) . ' uploaded. Thank you.' : 'No file was uploaded.';
		$b_flash .= $b_sk ? ' ' . $b_sk . ' could not be added (files must be under 25 MB, and be images, PDFs, Office files, text, CSV or ZIP).' : '';
	} elseif ( isset( $_GET['noted'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$b_flash = absint( $_GET['noted'] ) ? 'Message sent. We will reply here and by email.' : 'Write a message first.';
	}
	?>
		<header class="pt-head">
			<div>
				<p class="b-eyebrow">Client portal · <?php echo esc_html( get_post_meta( $b_id, '_banks_ref', true ) ); ?></p>
				<h1><?php echo esc_html( $b_team || ! $b_user->first_name ? $b_open->post_title : 'Hi ' . $b_user->first_name . ', here is your project' ); ?></h1>
			</div>
			<p class="pt-small"><?php echo $b_team && count( $b_all ) > 1 ? '<a href="' . esc_url( $b_url ) . '">All projects</a> · ' : ''; ?><a href="<?php echo esc_url( wp_logout_url( $b_url ) ); ?>">Log out</a></p>
		</header>

		<?php if ( $b_flash ) : ?>
			<p class="pt-flash" role="status"><?php echo esc_html( $b_flash ); ?></p>
		<?php endif; ?>

		<ol class="pt-steps" aria-label="Project progress">
			<?php foreach ( $b_stages as $b_k => $b_label ) : ?>
				<?php $b_i = array_search( $b_k, $b_keys, true ); ?>
				<li class="<?php echo esc_attr( $b_i < $b_at ? 'is-done' : ( $b_i === $b_at ? 'is-now' : '' ) ); ?>"<?php echo $b_i === $b_at ? ' aria-current="step"' : ''; ?>><span><?php echo $b_i < $b_at ? '✓' : esc_html( (string) ( $b_i + 1 ) ); ?></span><?php echo esc_html( $b_label ); ?></li>
			<?php endforeach; ?>
		</ol>

		<div class="pt-grid">
			<div class="pt-main">
				<section class="pt-card" id="needs">
					<h2>What we need from you</h2>
					<?php if ( $b_need ) : ?>
						<ul class="pt-checks">
							<?php foreach ( $b_need as $b_line ) : ?>
								<?php $b_done = (bool) preg_match( '/^\[x\]\s*/i', $b_line ); ?>
								<li class="<?php echo $b_done ? 'is-done' : ''; ?>"><span aria-hidden="true"><?php echo $b_done ? '✓' : ''; ?></span><?php echo esc_html( preg_replace( '/^\[x\]\s*/i', '', $b_line ) ); ?><?php echo $b_done ? '<em class="screen-reader-text"> (done)</em>' : ''; ?></li>
							<?php endforeach; ?>
						</ul>
						<p class="pt-small">Add each one below as a file, or write it in a note. We tick it off here when we have it.</p>
					<?php else : ?>
						<p>Nothing is needed right now.</p>
					<?php endif; ?>
				</section>

				<section class="pt-card" id="files">
					<h2>Your files</h2>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" class="pt-form">
						<input type="hidden" name="action" value="banks_portal_upload">
						<input type="hidden" name="project" value="<?php echo esc_attr( $b_id ); ?>">
						<?php wp_nonce_field( 'banks_portal_upload' ); ?>
						<label for="pt-files">Choose files (up to 10 at a time, 25 MB each)</label>
						<input id="pt-files" type="file" name="files[]" multiple required accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.zip">
						<button class="b-btn b-btn--lagoon" type="submit">Upload</button>
					</form>
					<?php if ( $b_files ) : ?>
						<ul class="pt-files">
							<?php foreach ( $b_files as $b_i => $b_f ) : ?>
								<li><a href="<?php echo esc_url( add_query_arg( array( 'action' => 'banks_portal_file', 'project' => $b_id, 'i' => $b_i ), admin_url( 'admin-post.php' ) ) ); ?>"><?php echo esc_html( $b_f['name'] ); ?></a> <span><?php echo esc_html( size_format( $b_f['size'] ) . ' · ' . wp_date( 'j M Y', $b_f['time'] ) ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<p class="pt-small">Nothing uploaded yet.</p>
					<?php endif; ?>
				</section>

				<section class="pt-card" id="notes">
					<h2>Notes and updates</h2>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="pt-form">
						<input type="hidden" name="action" value="banks_portal_note">
						<input type="hidden" name="project" value="<?php echo esc_attr( $b_id ); ?>">
						<?php wp_nonce_field( 'banks_portal_note' ); ?>
						<label for="pt-note">Write to us</label>
						<textarea id="pt-note" name="message" rows="4" maxlength="2000" required></textarea>
						<button class="b-btn b-btn--lagoon" type="submit">Send</button>
					</form>
					<?php foreach ( array_reverse( $b_notes ) as $b_n ) : ?>
						<div class="pt-note pt-note--<?php echo esc_attr( $b_n['by'] ); ?>">
							<p class="pt-small"><strong><?php echo 'team' === $b_n['by'] ? 'Banks Solutions' : 'You'; ?></strong> · <?php echo esc_html( wp_date( 'j M Y, g:i a', $b_n['time'] ) ); ?></p>
							<p><?php echo nl2br( esc_html( $b_n['text'] ) ); ?></p>
						</div>
					<?php endforeach; ?>
				</section>
			</div>

			<aside class="pt-side">
				<section class="pt-card">
					<h2>Your deposit</h2>
					<?php if ( 'paid' === ( $b_pay['status'] ?? '' ) ) : ?>
						<p class="pt-big"><?php echo esc_html( $b_naira( $b_pay['amount'] ) ); ?> <span>paid</span></p>
						<p class="pt-small">Received <?php echo esc_html( wp_date( 'j M Y', $b_pay['paid_at'] ) ); ?>. Receipt <?php echo esc_html( $b_pay['reference'] ); ?>.</p>
					<?php else : ?>
						<p class="pt-small">Not paid yet.</p>
					<?php endif; ?>
					<p class="pt-small">The balance is paid when you are happy with the work, before it goes live. We confirm your final price in writing.</p>
				</section>
				<section class="pt-card">
					<h2>Need us?</h2>
					<p class="pt-small">Send a note here, or email <a href="mailto:<?php echo esc_attr( banks_detail( 'email' ) ); ?>"><?php echo esc_html( banks_detail( 'email' ) ); ?></a>. We reply within 24 hours.</p>
				</section>
			</aside>
		</div>
<?php endif; ?>
	</div>
</main>
<?php
get_footer();
