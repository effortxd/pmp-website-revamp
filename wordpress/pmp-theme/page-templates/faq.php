<?php
/**
 * Template Name: FAQ
 *
 * Page hero, the page content, then the published questions grouped into the
 * accordions used on the prototype FAQ page.
 *
 * @package pmp
 */

get_header();
?>
<style>
  .accordion { max-width: 840px; }
  .accordion__a ul { margin: 0 0 1em; padding-left: 20px; }
  .accordion__a li { margin-bottom: 10px; }
  .accordion__a li:last-child { margin-bottom: 0; }
  .faq-note { font-size: 13px; color: var(--pmp-ink-muted); margin: 10px 0 0; }
</style>
<?php
while ( have_posts() ) :
	the_post();
	$pmp_accordion = pmp_render_faq_accordion();
	$pmp_content   = trim( get_the_content() );
	?>

  <section class="hero hero--page">
    <span class="vmark vmark--dark" aria-hidden="true">解疑释惑</span>
    <div class="container">
      <div class="hero__inner">
        <nav class="crumbs reveal" aria-label="<?php esc_attr_e( 'Breadcrumb', 'pmp' ); ?>">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pmp' ); ?></a>
          <span aria-hidden="true">&rsaquo;</span>
          <span><?php the_title(); ?></span>
        </nav>
        <span class="eyebrow reveal" data-delay="60"><?php esc_html_e( 'Frequently asked questions', 'pmp' ); ?></span>
        <h1 class="reveal" data-delay="120"><?php the_title(); ?></h1>
        <?php if ( has_excerpt() ) : ?>
        <p class="hero__sub reveal" data-delay="180"><?php echo esc_html( get_the_excerpt() ); ?></p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php if ( '' !== $pmp_content ) : ?>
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
  <?php endif; ?>

<?php echo $pmp_accordion; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in pmp_render_faq_accordion(). ?>

	<?php
endwhile;

get_footer();
