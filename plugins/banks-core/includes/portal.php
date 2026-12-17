<?php
/**
 * The client portal, first version: a client account and a project for every paid Christmas
 * deposit. The client logs in at /portal/ to follow their project, tick off what we need,
 * upload files and send notes. The team moves the project along from Dashboard > Projects.
 *
 * Accounts are ordinary WordPress users with the "banks_client" role, which can do nothing
 * but read: they are kept out of wp-admin and sent to /portal/ after logging in. Files are
 * stored in an unguessable folder and only ever handed out by banks_core_portal_file(),
 * after checking the visitor owns the project.
 *
 * @package Banks_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Where the client portal lives (the portal domain later, /portal/ on the main site for now). */
function banks_core_portal_url( $query = array() ) {
	$base = function_exists( 'banks_portal_url' ) ? banks_portal_url( '/' ) : home_url( '/portal/' );
	return $query ? add_query_arg( $query, $base ) : $base;
}

/** The steps a project moves through, in order. */
function banks_core_portal_stages() {
	return array(
		'paid'    => 'Deposit paid',
		'kickoff' => 'Kickoff',
		'design'  => 'Design',
		'build'   => 'Build',
		'review'  => 'Your review',
		'live'    => 'Live',
	);
}

/** What we ask a new client for, one per line. The team can change it per project. */
function banks_core_portal_default_needs() {
	return implode(
		"\n",
		array(
			'Your logo (PNG or SVG, or a clear photo of it)',
			'Your brand colours, if you have them',
			'The text for each page, or tell us to write it for you',
			'Photos of your work, products or team',
			'Your domain name, or tell us you need help buying one',
		)
	);
}

add_action(
	'init',
	function () {
		if ( ! get_role( 'banks_client' ) ) {
			add_role( 'banks_client', 'Client', array( 'read' => true ) );
		}
		register_post_type(
			'banks_project',
			array(
				'labels'          => array(
					'name'          => 'Projects',
					'singular_name' => 'Project',
					'edit_item'     => 'Project',
					'search_items'  => 'Search projects',
					'not_found'     => 'No client projects yet',
					'menu_name'     => 'Projects',
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_rest'    => false,
				'menu_position'   => 26,
				'menu_icon'       => 'dashicons-portfolio',
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
				'rewrite'         => false,
				'query_var'       => false,
			)
		);
	}
);

/** Reset links last three days, so a client who pays at night can set a password the next morning. */
add_filter(
	'password_reset_expiration',
	function () {
		return 3 * DAY_IN_SECONDS;
	}
);

/** True for a signed-in client account (not the team). */
function banks_core_is_client() {
	if ( ! is_user_logged_in() || current_user_can( 'edit_posts' ) ) {
		return false;
	}
	return in_array( 'banks_client', (array) wp_get_current_user()->roles, true );
}

add_filter(
	'login_redirect',
	function ( $to, $requested, $user ) {
		return ( $user instanceof WP_User && in_array( 'banks_client', (array) $user->roles, true ) ) ? banks_core_portal_url() : $to;
	},
	10,
	3
);

add_filter(
	'show_admin_bar',
	function ( $show ) {
		return banks_core_is_client() ? false : $show;
	}
);

add_action(
	'admin_init',
	function () {
		global $pagenow;
		if ( banks_core_is_client() && ! wp_doing_ajax() && 'admin-post.php' !== $pagenow ) {
			wp_safe_redirect( banks_core_portal_url() );
			exit;
		}
	}
);

/** Every project a user may open: their own, or all of them for the team. */
function banks_core_portal_projects( $user_id ) {
	$args = array(
		'post_type'   => 'banks_project',
		'post_status' => array( 'private', 'publish', 'draft' ),
		'numberposts' => 50,
		'orderby'     => 'date',
		'order'       => 'DESC',
	);
	if ( ! user_can( $user_id, 'edit_others_posts' ) ) {
		$args['meta_key']   = '_banks_client'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$args['meta_value'] = (int) $user_id; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	return get_posts( $args );
}

/** May the current user open this project? */
function banks_core_portal_can( $project_id ) {
	$post = get_post( $project_id );
	if ( ! $post || 'banks_project' !== $post->post_type || ! is_user_logged_in() ) {
		return false;
	}
	return current_user_can( 'edit_others_posts' ) || (int) get_post_meta( $project_id, '_banks_client', true ) === get_current_user_id();
}

/** A plain email from the studio. */
function banks_core_portal_mail( $to, $subject, $body ) {
	$studio = banks_core_brief_recipient();
	return wp_mail( $to, $subject, $body . "\n\nBanks Solutions\n" . home_url( '/' ), array( 'Reply-To: Banks Solutions <' . $studio . '>' ) );
}

/**
 * A deposit has been paid: make (or find) the client's account, open their project and email
 * them the way in.
 *
 * @param int   $claim_id Claim post ID.
 * @param array $pay      Payment record.
 */
function banks_core_portal_open( $claim_id, array $pay ) {
	if ( get_post_meta( $claim_id, '_banks_santa_project', true ) ) {
		return;
	}
	$claim = (array) get_post_meta( $claim_id, '_banks_santa', true );
	$ref   = (string) get_post_meta( $claim_id, '_banks_brief_ref', true );
	$email = sanitize_email( $claim['email'] ?? '' );
	if ( ! is_email( $email ) ) {
		return;
	}
	$name  = (string) ( $claim['name'] ?? '' );
	$first = (string) strtok( $name, ' ' );

	$user = get_user_by( 'email', $email );
	$new  = false;
	if ( ! $user ) {
		$login = sanitize_user( (string) strstr( $email, '@', true ), true );
		if ( '' === $login || username_exists( $login ) ) {
			$login = ( '' === $login ? 'client' : $login ) . wp_rand( 100, 9999 );
		}
		$uid = wp_insert_user(
			array(
				'user_login'   => $login,
				'user_email'   => $email,
				'user_pass'    => wp_generate_password( 32 ),
				'display_name' => $name,
				'first_name'   => $first,
				'role'         => 'banks_client',
			)
		);
		if ( is_wp_error( $uid ) ) {
			wp_mail( banks_core_brief_recipient(), 'Deposit paid but the portal account failed (' . $ref . ')', $uid->get_error_message() . "\nOpen: " . admin_url( 'post.php?post=' . $claim_id . '&action=edit' ) );
			return;
		}
		$user = get_userdata( $uid );
		$new  = true;
	} elseif ( ! user_can( $user, 'edit_posts' ) && ! in_array( 'banks_client', (array) $user->roles, true ) ) {
		// An existing customer account (never the team's): give it the client role.
		$user->add_role( 'banks_client' );
	}

	$project = wp_insert_post(
		array(
			'post_type'   => 'banks_project',
			'post_status' => 'private',
			'post_title'  => ( $claim['business'] ?? 'Project' ) . ' (' . $name . ')',
		),
		true
	);
	if ( is_wp_error( $project ) ) {
		wp_mail( banks_core_brief_recipient(), 'Deposit paid but the project failed (' . $ref . ')', $project->get_error_message() );
		return;
	}
	update_post_meta( $project, '_banks_client', $user->ID );
	update_post_meta( $project, '_banks_claim', $claim_id );
	update_post_meta( $project, '_banks_ref', $ref );
	update_post_meta( $project, '_banks_stage', 'paid' );
	update_post_meta( $project, '_banks_needs', banks_core_portal_default_needs() );
	update_post_meta( $project, '_banks_files', array() );
	update_post_meta( $project, '_banks_notes', array() );
	update_post_meta( $claim_id, '_banks_santa_project', $project );

	$offer = banks_core_santa_offer();
	$slot  = (int) ( $claim['slot'] ?? 0 );
	$lines = array(
		'Hi ' . $first . ',',
		'',
		'We have received your ' . banks_core_naira( $pay['amount'] ) . ' deposit. Thank you. Your Christmas slot' . ( $slot ? ' (' . $slot . ' of ' . $offer['slots'] . ')' : '' ) . ' is locked in.',
		'Receipt: ' . $pay['reference'] . ' (Paystack). Your reference with us is ' . $ref . '.',
		'',
		'Your client portal is ready. It is where you follow your project, upload your logo, photos and text, and send us notes at any time.',
		'',
		'Open your portal: ' . banks_core_portal_url(),
	);
	if ( $new ) {
		$key = get_password_reset_key( $user );
		if ( ! is_wp_error( $key ) ) {
			$lines[] = 'Your login is your email address: ' . $email;
			$lines[] = 'First, choose your password here (the link works for 3 days): ' . network_site_url( 'wp-login.php?action=rp&key=' . $key . '&login=' . rawurlencode( $user->user_login ), 'login' );
		}
	} else {
		$lines[] = 'Log in with the account you already have (' . $email . '). If you forgot the password: ' . wp_lostpassword_url( banks_core_portal_url() );
	}
	array_push(
		$lines,
		'',
		'What happens next:',
		'1. Add what we need in the portal. The checklist is on the first screen.',
		'2. Within 24 hours we reply with your confirmed price, what we will build and when.',
		'3. We build it and show you the progress in the portal. You pay the balance only when you are happy.'
	);
	banks_core_portal_mail( $email, 'Payment received. Your Banks Solutions portal is ready (' . $ref . ')', implode( "\n", $lines ) );
	banks_core_portal_mail( banks_core_brief_recipient(), 'Deposit paid: ' . ( $claim['business'] ?? '' ) . ' (' . $ref . ')', ( $claim['name'] ?? '' ) . ' paid ' . banks_core_naira( $pay['amount'] ) . ' (Paystack ' . $pay['reference'] . "). Their portal is open.\nProject: " . admin_url( 'post.php?post=' . $project . '&action=edit' ) );
}
add_action( 'banks_core_santa_paid', 'banks_core_portal_open', 10, 2 );

/* ------------------------------------------------------------------ Client actions */

/** Where to send the client after an action. */
function banks_core_portal_back( $project_id, array $args, $anchor = '' ) {
	wp_safe_redirect( banks_core_portal_url( $args + array( 'project' => $project_id ) ) . $anchor, 303 );
	exit;
}

/** Upload files to a project. */
function banks_core_portal_upload() {
	check_admin_referer( 'banks_portal_upload' );
	$pid = isset( $_POST['project'] ) ? absint( $_POST['project'] ) : 0;
	if ( ! banks_core_portal_can( $pid ) ) {
		wp_die( 'That project is not yours.', 'Not allowed', array( 'response' => 403 ) );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';

	$key = get_post_meta( $pid, '_banks_dirkey', true );
	if ( ! $key ) {
		$key = bin2hex( random_bytes( 10 ) );
		update_post_meta( $pid, '_banks_dirkey', $key );
	}
	$sub    = '/banks-portal/' . $pid . '-' . $key;
	$dirs   = function ( $u ) use ( $sub ) {
		$u['subdir'] = $sub;
		$u['path']   = $u['basedir'] . $sub;
		$u['url']    = $u['baseurl'] . $sub;
		return $u;
	};
	$mimes  = function () {
		return array(
			'jpg|jpeg|jpe' => 'image/jpeg',
			'png'          => 'image/png',
			'gif'          => 'image/gif',
			'webp'         => 'image/webp',
			'pdf'          => 'application/pdf',
			'doc'          => 'application/msword',
			'docx'         => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
			'xls'          => 'application/vnd.ms-excel',
			'xlsx'         => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'ppt'          => 'application/vnd.ms-powerpoint',
			'pptx'         => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
			'txt'          => 'text/plain',
			'csv'          => 'text/csv',
			'zip'          => 'application/zip',
		);
	};
	add_filter( 'upload_dir', $dirs );
	add_filter( 'upload_mimes', $mimes );

	$files = get_post_meta( $pid, '_banks_files', true );
	$files = is_array( $files ) ? $files : array();
	$saved = 0;
	$skip  = 0;
	$in    = isset( $_FILES['files'] ) && is_array( $_FILES['files']['name'] ) ? $_FILES['files'] : array();
	$count = isset( $in['name'] ) ? count( $in['name'] ) : 0;
	for ( $i = 0; $i < min( $count, 10 ); $i++ ) {
		if ( UPLOAD_ERR_OK !== (int) $in['error'][ $i ] || (int) $in['size'][ $i ] > 25 * MB_IN_BYTES ) {
			if ( '' !== $in['name'][ $i ] ) {
				$skip++;
			}
			continue;
		}
		$one = array(
			'name'     => $in['name'][ $i ],
			'type'     => $in['type'][ $i ],
			'tmp_name' => $in['tmp_name'][ $i ],
			'error'    => 0,
			'size'     => $in['size'][ $i ],
		);
		$res = wp_handle_upload( $one, array( 'test_form' => false ) );
		if ( isset( $res['error'] ) ) {
			$skip++;
			continue;
		}
		$files[] = array(
			'name' => sanitize_file_name( $one['name'] ),
			'rel'  => ltrim( $sub, '/' ) . '/' . basename( $res['file'] ),
			'size' => (int) $one['size'],
			'time' => time(),
			'by'   => get_current_user_id(),
		);
		$saved++;
	}
	remove_filter( 'upload_dir', $dirs );
	remove_filter( 'upload_mimes', $mimes );

	if ( $saved ) {
		update_post_meta( $pid, '_banks_files', $files );
		$dir = trailingslashit( wp_upload_dir()['basedir'] ) . ltrim( $sub, '/' );
		if ( is_dir( $dir ) && ! file_exists( $dir . '/index.html' ) ) {
			file_put_contents( $dir . '/index.html', '' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		}
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			banks_core_portal_mail( banks_core_brief_recipient(), $saved . ' new file(s) from ' . get_the_title( $pid ), wp_get_current_user()->display_name . " uploaded files to their project.\n" . admin_url( 'post.php?post=' . $pid . '&action=edit' ) );
		}
	}
	banks_core_portal_back( $pid, array( 'uploaded' => $saved, 'skipped' => $skip ), '#files' );
}
add_action( 'admin_post_banks_portal_upload', 'banks_core_portal_upload' );

/** A note from the client to the team. */
function banks_core_portal_note() {
	check_admin_referer( 'banks_portal_note' );
	$pid = isset( $_POST['project'] ) ? absint( $_POST['project'] ) : 0;
	if ( ! banks_core_portal_can( $pid ) ) {
		wp_die( 'That project is not yours.', 'Not allowed', array( 'response' => 403 ) );
	}
	$text = isset( $_POST['message'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['message'] ) ), 0, 2000 ) : '';
	if ( '' !== $text ) {
		$user    = wp_get_current_user();
		$notes   = (array) get_post_meta( $pid, '_banks_notes', true );
		$notes[] = array(
			'by'   => current_user_can( 'edit_others_posts' ) ? 'team' : 'client',
			'text' => $text,
			'time' => time(),
		);
		update_post_meta( $pid, '_banks_notes', $notes );
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			wp_mail( banks_core_brief_recipient(), 'Note from ' . $user->display_name . ': ' . get_the_title( $pid ), $text . "\n\nOpen: " . admin_url( 'post.php?post=' . $pid . '&action=edit' ), array( 'Reply-To: ' . $user->display_name . ' <' . $user->user_email . '>' ) );
		}
	}
	banks_core_portal_back( $pid, array( 'noted' => '' === $text ? 0 : 1 ), '#notes' );
}
add_action( 'admin_post_banks_portal_note', 'banks_core_portal_note' );

/** Hand a file to its owner (or the team). The folder name alone is never enough. */
function banks_core_portal_file() {
	$pid   = isset( $_GET['project'] ) ? absint( $_GET['project'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- ownership is checked below.
	$index = isset( $_GET['i'] ) ? absint( $_GET['i'] ) : -1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! banks_core_portal_can( $pid ) ) {
		wp_die( 'Please log in to your portal to download files.', 'Not allowed', array( 'response' => 403 ) );
	}
	$files = (array) get_post_meta( $pid, '_banks_files', true );
	if ( ! isset( $files[ $index ] ) ) {
		wp_die( 'File not found.', 'Not found', array( 'response' => 404 ) );
	}
	$base = realpath( trailingslashit( wp_upload_dir()['basedir'] ) . 'banks-portal' );
	$path = realpath( trailingslashit( wp_upload_dir()['basedir'] ) . $files[ $index ]['rel'] );
	if ( ! $base || ! $path || 0 !== strpos( $path, $base . DIRECTORY_SEPARATOR ) || ! is_file( $path ) ) {
		wp_die( 'File not found.', 'Not found', array( 'response' => 404 ) );
	}
	$type = wp_check_filetype( $files[ $index ]['name'] );
	nocache_headers();
	header( 'Content-Type: ' . ( $type['type'] ? $type['type'] : 'application/octet-stream' ) );
	header( 'Content-Disposition: attachment; filename="' . str_replace( '"', '', $files[ $index ]['name'] ) . '"' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Content-Length: ' . filesize( $path ) );
	readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}
add_action( 'admin_post_banks_portal_file', 'banks_core_portal_file' );

/* ------------------------------------------------------------------ The team's side */

add_filter(
	'manage_banks_project_posts_columns',
	function () {
		return array(
			'cb'          => '<input type="checkbox">',
			'title'       => 'Project',
			'banks_ref'   => 'Reference',
			'banks_stage' => 'Stage',
			'banks_files' => 'Files',
			'date'        => 'Opened',
		);
	}
);

add_action(
	'manage_banks_project_posts_custom_column',
	function ( $column, $id ) {
		if ( 'banks_ref' === $column ) {
			echo esc_html( get_post_meta( $id, '_banks_ref', true ) );
		} elseif ( 'banks_stage' === $column ) {
			echo esc_html( banks_core_portal_stages()[ get_post_meta( $id, '_banks_stage', true ) ] ?? '' );
		} elseif ( 'banks_files' === $column ) {
			echo esc_html( (string) count( (array) get_post_meta( $id, '_banks_files', true ) ) );
		}
	},
	10,
	2
);

add_action(
	'add_meta_boxes_banks_project',
	function () {
		add_meta_box( 'banks_project_run', 'Run this project', 'banks_core_project_box', 'banks_project', 'normal', 'high' );
		add_meta_box( 'banks_project_talk', 'Files and notes from the client', 'banks_core_project_talk_box', 'banks_project', 'normal', 'default' );
	}
);

/** Stage, the checklist the client sees, and a reply. */
function banks_core_project_box( $post ) {
	wp_nonce_field( 'banks_project_run', 'banks_project_nonce' );
	$stage = get_post_meta( $post->ID, '_banks_stage', true );
	$user  = get_userdata( (int) get_post_meta( $post->ID, '_banks_client', true ) );
	echo '<p><strong>' . esc_html( get_post_meta( $post->ID, '_banks_ref', true ) ) . '</strong>' . ( $user ? ' · ' . esc_html( $user->display_name ) . ' · <a href="mailto:' . esc_attr( $user->user_email ) . '">' . esc_html( $user->user_email ) . '</a>' : '' ) . '</p>';
	$claim = (int) get_post_meta( $post->ID, '_banks_claim', true );
	if ( $claim ) {
		echo '<p><a href="' . esc_url( admin_url( 'post.php?post=' . $claim . '&action=edit' ) ) . '">Open the original claim and quote</a></p>';
	}
	echo '<p><label for="banks_stage"><strong>Stage</strong></label><br><select id="banks_stage" name="banks_stage">';
	foreach ( banks_core_portal_stages() as $k => $label ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( $stage, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="banks_needs"><strong>What we need from the client</strong> (one per line; start a line with [x] when it is done)</label><br><textarea id="banks_needs" name="banks_needs" rows="6" class="large-text">' . esc_textarea( (string) get_post_meta( $post->ID, '_banks_needs', true ) ) . '</textarea></p>';
	echo '<p><label for="banks_reply"><strong>Write to the client</strong> (shows in their portal)</label><br><textarea id="banks_reply" name="banks_reply" rows="3" class="large-text"></textarea></p>';
	echo '<p><label><input type="checkbox" name="banks_notify" value="1" checked> Email the client about a new stage or message</label></p>';
}

/** Read-only: files with download links, and the conversation. */
function banks_core_project_talk_box( $post ) {
	$files = (array) get_post_meta( $post->ID, '_banks_files', true );
	echo '<h4>Files</h4>';
	if ( ! $files ) {
		echo '<p>Nothing uploaded yet.</p>';
	}
	foreach ( $files as $i => $f ) {
		$url = add_query_arg( array( 'action' => 'banks_portal_file', 'project' => $post->ID, 'i' => $i ), admin_url( 'admin-post.php' ) );
		echo '<p><a href="' . esc_url( $url ) . '">' . esc_html( $f['name'] ) . '</a> · ' . esc_html( size_format( $f['size'] ) ) . ' · ' . esc_html( wp_date( 'j M, g:i a', $f['time'] ) ) . '</p>';
	}
	echo '<h4>Notes</h4>';
	$notes = (array) get_post_meta( $post->ID, '_banks_notes', true );
	if ( ! array_filter( $notes ) ) {
		echo '<p>No notes yet.</p>';
	}
	foreach ( array_reverse( array_filter( $notes ) ) as $n ) {
		echo '<p><strong>' . ( 'team' === $n['by'] ? 'Banks Solutions' : 'Client' ) . '</strong> · ' . esc_html( wp_date( 'j M, g:i a', $n['time'] ) ) . '<br>' . nl2br( esc_html( $n['text'] ) ) . '</p>';
	}
}

add_action(
	'save_post_banks_project',
	function ( $id ) {
		if ( ! isset( $_POST['banks_project_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['banks_project_nonce'] ) ), 'banks_project_run' ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		$was    = get_post_meta( $id, '_banks_stage', true );
		$stage  = isset( $_POST['banks_stage'] ) ? sanitize_key( wp_unslash( $_POST['banks_stage'] ) ) : $was;
		$stages = banks_core_portal_stages();
		if ( isset( $stages[ $stage ] ) ) {
			update_post_meta( $id, '_banks_stage', $stage );
		}
		if ( isset( $_POST['banks_needs'] ) ) {
			update_post_meta( $id, '_banks_needs', sanitize_textarea_field( wp_unslash( $_POST['banks_needs'] ) ) );
		}
		$reply = isset( $_POST['banks_reply'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['banks_reply'] ) ), 0, 2000 ) : '';
		if ( '' !== $reply ) {
			$notes   = (array) get_post_meta( $id, '_banks_notes', true );
			$notes[] = array(
				'by'   => 'team',
				'text' => $reply,
				'time' => time(),
			);
			update_post_meta( $id, '_banks_notes', $notes );
		}
		$user = get_userdata( (int) get_post_meta( $id, '_banks_client', true ) );
		if ( $user && ! empty( $_POST['banks_notify'] ) && ( ( $stage !== $was && isset( $stages[ $stage ] ) ) || '' !== $reply ) ) {
			$lines = array( 'Hi ' . strtok( $user->display_name, ' ' ) . ',', '' );
			if ( $stage !== $was && isset( $stages[ $stage ] ) ) {
				$lines[] = 'Your project is now at: ' . $stages[ $stage ] . '.';
			}
			if ( '' !== $reply ) {
				$lines[] = "A message from us:\n" . $reply;
			}
			$lines[] = '';
			$lines[] = 'Follow it in your portal: ' . banks_core_portal_url();
			banks_core_portal_mail( $user->user_email, 'An update on your project (' . get_post_meta( $id, '_banks_ref', true ) . ')', implode( "\n", $lines ) );
		}
	}
);

/** Saving a project must not publish it; it stays private. */
add_filter(
	'wp_insert_post_data',
	function ( $data ) {
		if ( 'banks_project' === $data['post_type'] && 'trash' !== $data['post_status'] && 'auto-draft' !== $data['post_status'] ) {
			$data['post_status'] = 'private';
		}
		return $data;
	}
);
