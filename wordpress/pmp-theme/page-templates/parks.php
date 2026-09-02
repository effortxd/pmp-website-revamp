<?php
/**
 * Template Name: Parks
 *
 * Page hero, the page content, then the published parks as the panorama
 * index used on the prototype home page.
 *
 * @package pmp
 */

get_header();

while ( have_posts() ) :
	the_post();
	$pmp_sections = pmp_render_park_sections();
	$pmp_content  = trim( get_the_content() );
	?>

  <section class="hero hero--page">
    <span class="vmark vmark--dark" aria-hidden="true">三园一心</span>
    <div class="container">
      <div class="hero__inner">
        <nav class="crumbs reveal" aria-label="<?php esc_attr_e( 'Breadcrumb', 'pmp' ); ?>">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pmp' ); ?></a>
          <span aria-hidden="true">&rsaquo;</span>
          <span><?php the_title(); ?></span>
        </nav>
        <span class="eyebrow reveal" data-delay="60"><?php esc_html_e( 'Our parks · Johor & Perak', 'pmp' ); ?></span>
        <h1 class="reveal" data-delay="120"><?php the_title(); ?></h1>
        <?php if ( has_excerpt() ) : ?>
        <p class="hero__sub reveal" data-delay="180"><?php echo esc_html( get_the_excerpt() ); ?></p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php if ( '' !== $pmp_content ) : ?>
  <section class="section section--paper">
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
  <?php endif; ?>

  <?php echo $pmp_sections; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in pmp_render_park_sections(); the helper emits its own <section> wrappers. ?>

	<?php
endwhile;

get_footer();
