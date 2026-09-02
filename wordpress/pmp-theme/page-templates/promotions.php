<?php
/**
 * Template Name: Promotions
 *
 * Page hero, the page content, then the current promotions as the card grid
 * used on the prototype promotions page.
 *
 * @package pmp
 */

get_header();
?>
<style>
  .promo-card .card__body > p { margin-bottom: 0; }
  .promo-tnc {
    font-size: 13px; color: var(--pmp-ink-muted);
    margin: 16px 0 18px; padding-top: 14px;
    border-top: 1px dashed var(--pmp-line);
  }
  .promo-card .btn { margin-top: auto; align-self: flex-start; }
</style>
<?php
while ( have_posts() ) :
	the_post();
	$pmp_promos  = pmp_render_promo_cards();
	$pmp_content = trim( get_the_content() );
	?>

  <section class="hero hero--page">
    <span class="vmark vmark--dark" aria-hidden="true">万富优惠</span>
    <div class="container">
      <div class="hero__inner">
        <nav class="crumbs reveal" aria-label="<?php esc_attr_e( 'Breadcrumb', 'pmp' ); ?>">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pmp' ); ?></a>
          <span aria-hidden="true">&rsaquo;</span>
          <span><?php the_title(); ?></span>
        </nav>
        <span class="eyebrow reveal" data-delay="60"><?php esc_html_e( 'Current promotions', 'pmp' ); ?> · 优惠</span>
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

  <?php if ( '' !== $pmp_promos ) : ?>
  <section class="section section--paper">
    <div class="container">
      <?php echo $pmp_promos; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in pmp_render_promo_cards(). ?>
    </div>
  </section>
  <?php endif; ?>

	<?php
endwhile;

get_footer();
