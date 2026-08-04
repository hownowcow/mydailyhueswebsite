<?php
$slug = get_post_field( 'post_name', get_queried_object_id() );
$templates = array( 'privacy', 'terms', 'mydata', 'support' );
if ( in_array( $slug, $templates, true ) ) {
	get_template_part( 'template-parts/page', $slug );
	return;
}
get_header();
?>
<main class="page">
	<?php while ( have_posts() ) : the_post(); ?>
		<p class="eyebrow">My Daily Hues</p><h1><?php the_title(); ?></h1><?php the_content(); ?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
