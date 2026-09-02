<?php
/**
 * Template Name: News & Events
 *
 * Page hero, the page content, then the latest News posts as the press card
 * grid used on the prototype news and events page.
 *
 * @package pmp
 */

get_header();
?>
<style>
  .event-meta { display: flex; flex-wrap: wrap; gap: 8px; margin: 0 0 16px; }
</style>
<?php
while ( have_posts() ) :
	the_post();
	$pmp_articles = pmp_render_article_cards( 'news', 4 );
	$pmp_content  = trim( get_the_content() );
	?>

  <section class="hero hero--page">
    <span class="vmark vmark--dark" aria-hidden="true">万富活动</span>
    <div class="container">
      <div class="hero__inner">
        <nav class="crumbs reveal" aria-label="<?php esc_attr_e( 'Breadcrumb', 'pmp' ); ?>">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pmp' ); ?></a>
          <span aria-hidden="true">&rsaquo;</span>
          <span><?php the_title(); ?></span>
        </nav>
        <span class="eyebrow reveal" data-delay="60"><?php esc_html_e( 'News & Events', 'pmp' ); ?> · 万富山庄</span>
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

  <?php if ( '' !== $pmp_articles ) : ?>
  <section class="section">
    <div class="container">
      <?php echo $pmp_articles; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in pmp_render_article_cards(). ?>
    </div>
  </section>
  <?php endif; ?>

	<?php
endwhile;

get_footer();
