<?php
/**
 * Contact form: emails the message to the store address (Customize → Gulnum → Email).
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function gl_contact_handle() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'gl_sent', $back );
	if ( ! isset( $_POST['gl_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gl_contact_nonce'] ) ), 'gl_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'gl_sent', 'error', $back ) . '#gl-contact-form' );
		exit;
	}
	// Honeypot: real people leave this empty.
	if ( ! empty( $_POST['gl_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'gl_sent', '1', $back ) . '#gl-contact-form' );
		exit;
	}
	$name    = sanitize_text_field( wp_unslash( $_POST['gl_name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['gl_email'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['gl_phone'] ?? '' ) );
	$subject = sanitize_text_field( wp_unslash( $_POST['gl_subject'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['gl_message'] ?? '' ) );
	if ( '' === $name || '' === $message || ( '' === $email && '' === $phone ) ) {
		wp_safe_redirect( add_query_arg( 'gl_sent', 'missing', $back ) . '#gl-contact-form' );
		exit;
	}
	$body  = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nSubject: {$subject}\n\n{$message}\n\n— Sent from the contact page on " . home_url( '/' );
	$heads = array();
	if ( $email ) {
		$heads[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	}
	$ok = wp_mail( gl( 'email' ), ( $subject ? $subject . ' — ' : '' ) . sprintf( 'Message from %s (gulnum.com)', $name ), $body, $heads );
	wp_safe_redirect( add_query_arg( 'gl_sent', $ok ? '1' : 'error', $back ) . '#gl-contact-form' );
	exit;
}
add_action( 'admin_post_nopriv_gl_contact', 'gl_contact_handle' );
add_action( 'admin_post_gl_contact', 'gl_contact_handle' );

function gl_contact_form() {
	$state = isset( $_GET['gl_sent'] ) ? sanitize_key( wp_unslash( $_GET['gl_sent'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
	<form id="gl-contact-form" class="gl-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php if ( '1' === $state ) : ?>
			<p class="gl-form-note is-ok" role="status"><?php esc_html_e( 'Message sent. We will reply soon. For a faster answer, message us on WhatsApp.', 'gulnum-luxe' ); ?></p>
		<?php elseif ( 'missing' === $state ) : ?>
			<p class="gl-form-note is-err" role="alert"><?php esc_html_e( 'Add your name, your message, and an email or phone number so we can reply.', 'gulnum-luxe' ); ?></p>
		<?php elseif ( 'error' === $state ) : ?>
			<p class="gl-form-note is-err" role="alert"><?php esc_html_e( 'The message could not be sent. Please message us on WhatsApp instead.', 'gulnum-luxe' ); ?></p>
		<?php endif; ?>
		<input type="hidden" name="action" value="gl_contact">
		<?php wp_nonce_field( 'gl_contact', 'gl_contact_nonce' ); ?>
		<p class="gl-hp" aria-hidden="true"><label>Website <input type="text" name="gl_website" tabindex="-1" autocomplete="off"></label></p>
		<div class="gl-form-grid">
			<p><label for="gl_name"><?php esc_html_e( 'Your name', 'gulnum-luxe' ); ?> *</label><input id="gl_name" name="gl_name" type="text" required autocomplete="name"></p>
			<p><label for="gl_email"><?php esc_html_e( 'Your email', 'gulnum-luxe' ); ?> *</label><input id="gl_email" name="gl_email" type="email" required autocomplete="email"></p>
			<p><label for="gl_phone"><?php esc_html_e( 'Phone', 'gulnum-luxe' ); ?></label><input id="gl_phone" name="gl_phone" type="tel" autocomplete="tel" placeholder="03xx xxxxxxx"></p>
			<p><label for="gl_subject"><?php esc_html_e( 'Subject', 'gulnum-luxe' ); ?></label><input id="gl_subject" name="gl_subject" type="text" placeholder="<?php esc_attr_e( 'Order, size, exchange…', 'gulnum-luxe' ); ?>"></p>
			<p class="gl-span"><label for="gl_message"><?php esc_html_e( 'Your message', 'gulnum-luxe' ); ?> *</label><textarea id="gl_message" name="gl_message" rows="6" required></textarea></p>
		</div>
		<button class="gl-btn" type="submit"><?php esc_html_e( 'Send message', 'gulnum-luxe' ); ?></button>
	</form>
	<?php
}
