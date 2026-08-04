<?php get_header(); ?>
<main class="page"><p class="eyebrow">We’re here to help</p><h1>Support</h1><p class="lede">Send us a message and we’ll respond at the email address you provide.</p>
<?php $form_shortcode = mdh_contact_form_shortcode(); ?>
<?php if ( $form_shortcode ) : ?>
	<div class="mdh-contact-form"><?php echo do_shortcode( $form_shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
<?php else : ?>
	<form id="support-form"><label for="name">Name</label><input id="name" name="name" type="text" autocomplete="name" required><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" required><label for="message">How can we help?</label><textarea id="message" name="message" required></textarea><button type="submit">Send message</button><p class="form-help">This opens your email app with a message addressed to <?php echo esc_html( mdh_support_email() ); ?>. Install Contact Form 7 and create a form titled “Support” to send directly from the site.</p></form>
<?php endif; ?>
</main>
<?php get_footer(); ?>
