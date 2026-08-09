<?php
/**
 * Template for static pages: page hero with breadcrumb, then the page content.
 *
 * @package pmp
 */

get_header();

while ( have_posts() ) :
	the_post();
	$pmp_parent_id = wp_get_post_parent_id( get_the_ID() );
	?>

	<section class="hero hero--page">
		<span class="vmark vmark--dark" aria-hidden="true">继承传统的美好</span>
		<div class="container">
			<div class="hero__inner">
				<nav class="crumbs reveal" aria-label="<?php esc_attr_e( 'Breadcrumb', 'pmp' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pmp' ); ?></a>
					<span aria-hidden="true">›</span>
					<?php if ( $pmp_parent_id ) : ?>
						<a href="<?php echo esc_url( get_permalink( $pmp_parent_id ) ); ?>"><?php echo esc_html( get_the_title( $pmp_parent_id ) ); ?></a>
						<span aria-hidden="true">›</span>
					<?php endif; ?>
					<span><?php the_title(); ?></span>
				</nav>
				<span class="eyebrow reveal" data-delay="60"><?php esc_html_e( 'Perpetual Memorial Park', 'pmp' ); ?> · 万富山庄</span>
				<h1 class="reveal" data-delay="120"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="hero__sub reveal" data-delay="180"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="page-prose" style="max-width:760px">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<p class="page-links">' . esc_html__( 'Pages:', 'pmp' ),
						'after'  => '</p>',
					)
				);
				?>
			</div>
		</div>
	</section>

	<?php
endwhile;

get_footer();
