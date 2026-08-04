<?php get_header(); ?>
<main>
	<section class="hero">
		<div class="hero-art" aria-hidden="true"><div class="sunburst"></div><div class="star-field"></div><div class="saw"></div></div>
		<div class="home-inner"><div class="hero-copy"><p class="eyebrow">A reflection app for iPhone</p><h1>Feel it. <span>See it.</span></h1><p class="lede">Track mood, energy, and the things that matter to you—then discover the patterns coloring your everyday life.</p><div class="hero-actions"><a class="store-button" href="<?php echo esc_url( mdh_app_store_url() ); ?>" target="_blank" rel="noopener">View on the App Store</a><a class="text-link" href="#inside">See inside the app ↓</a></div></div></div>
	</section>
	<section class="showcase" id="inside"><div class="home-inner">
		<div class="section-heading"><p class="eyebrow">The real app on iPhone 17 Pro</p><h2>Small check-ins. A much bigger picture.</h2></div>
		<div class="screenshot-gallery">
			<?php
			$shots = array(
				array( 'today.png', 'My Daily Hues Today screen showing the next check-in and mood chart', 'Start with today', 'See your rhythm and check in in about ten seconds.' ),
				array( 'check-in.png', 'My Daily Hues check-in screen for mood, energy, and focus', 'Capture the moment', 'Score the metrics that matter without overthinking it.' ),
				array( 'history.png', 'My Daily Hues History screen with recent check-ins', 'Remember your days', 'Look back across seven days, thirty days, or all time.' ),
				array( 'insights-detail.png', 'My Daily Hues Insights screen showing weekly rhythm and mood by time of day', 'Notice your patterns', 'See weekly rhythms and the times when you feel strongest.' ),
				array( 'insights.png', 'My Daily Hues Insights screen explaining available patterns', 'Insights that earn your trust', 'Patterns appear only after there is enough information.' ),
				array( 'settings.png', 'My Daily Hues Settings screen with reminders, appearance, and data controls', 'Make it yours', 'Choose metrics, reminders, appearance, and privacy controls.' ),
			);
			foreach ( $shots as $shot ) :
				?>
				<figure class="product-shot"><div class="iphone-frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/screenshots/' . $shot[0] ) ); ?>" alt="<?php echo esc_attr( $shot[1] ); ?>" loading="lazy" width="1206" height="2622"></div><figcaption><b><?php echo esc_html( $shot[2] ); ?></b><span><?php echo esc_html( $shot[3] ); ?></span></figcaption></figure>
			<?php endforeach; ?>
		</div>
	</div></section>
	<section class="info-strip"><div class="home-inner info-grid"><div><p class="eyebrow">Private by design</p><h2>Your reflections belong to you.</h2><p>Export your information, control optional analytics, or permanently delete your account whenever you choose.</p></div><div class="legal-links"><a href="<?php echo esc_url( mdh_page_url( 'privacy' ) ); ?>">Privacy Policy →</a><a href="<?php echo esc_url( mdh_page_url( 'terms' ) ); ?>">Terms of Use →</a><a href="<?php echo esc_url( mdh_page_url( 'mydata' ) ); ?>">Data Retention →</a><a href="<?php echo esc_url( mdh_page_url( 'support' ) ); ?>">Get Support →</a></div></div></section>
</main>
<?php get_footer(); ?>
