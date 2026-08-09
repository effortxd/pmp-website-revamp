<?php
/**
 * Fallback template for post listings, archives and search results.
 *
 * @package pmp
 */

if ( ! function_exists( 'pmp_posts_nav_link_attributes' ) ) {
	/**
	 * Button styling for the older/newer post navigation links.
	 *
	 * @return string
	 */
	function pmp_posts_nav_link_attributes() {
		return 'class="btn btn--secondary btn--small"';
	}
}

get_header();

if ( is_home() && ! is_front_page() ) {
	$pmp_index_title = single_post_title( '', false );
} elseif ( is_archive() ) {
	$pmp_index_title = get_the_archive_title();
} elseif ( is_search() ) {
	/* translators: %s: search query. */
	$pmp_index_title = sprintf( __( 'Search results for &ldquo;%s&rdquo;', 'pmp' ), esc_html( get_search_query() ) );
} else {
	$pmp_index_title = __( 'News &amp; stories', 'pmp' );
}
?>

<section class="hero hero--page">
	<span class="vmark vmark--dark" aria-hidden="true">万富山庄</span>
	<div class="container">
		<div class="hero__inner">
			<nav class="crumbs reveal" aria-label="<?php esc_attr_e( 'Breadcrumb', 'pmp' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pmp' ); ?></a>
				<span aria-hidden="true">›</span>
				<span><?php echo wp_kses_post( $pmp_index_title ); ?></span>
			</nav>
			<span class="eyebrow reveal" data-delay="60"><?php esc_html_e( 'Perpetual Memorial Park', 'pmp' ); ?> · 万富山庄</span>
			<h1 class="reveal" data-delay="120"><?php echo wp_kses_post( $pmp_index_title ); ?></h1>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>

			<div class="grid grid--3">
				<?php
				$pmp_card_index = 0;
				while ( have_posts() ) :
					the_post();
					$pmp_card_delay = ( $pmp_card_index % 3 ) * 60;
					?>
					<a class="panel card card--photo reveal"<?php echo $pmp_card_delay ? ' data-delay="' . esc_attr( $pmp_card_delay ) . '"' : ''; ?> href="<?php the_permalink(); ?>">
						<figure>
							<?php
							if ( has_post_thumbnail() ) {
								the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) );
							}
							?>
						</figure>
						<div class="card__body">
							<h3><?php the_title(); ?></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
							<span class="card__link"><?php esc_html_e( 'Read more', 'pmp' ); ?></span>
						</div>
					</a>
					<?php
					$pmp_card_index++;
				endwhile;
				?>
			</div>

			<?php
			add_filter( 'next_posts_link_attributes', 'pmp_posts_nav_link_attributes' );
			add_filter( 'previous_posts_link_attributes', 'pmp_posts_nav_link_attributes' );

			$pmp_newer_link = get_previous_posts_link( esc_html__( 'Newer entries', 'pmp' ) );
			$pmp_older_link = get_next_posts_link( esc_html__( 'Older entries', 'pmp' ) );

			if ( $pmp_newer_link || $pmp_older_link ) :
				?>
				<nav class="hero__actions" style="margin-top:48px" aria-label="<?php esc_attr_e( 'Posts navigation', 'pmp' ); ?>">
					<?php echo wp_kses_post( $pmp_newer_link . $pmp_older_link ); ?>
				</nav>
			<?php endif; ?>

		<?php else : ?>

			<div class="section-head">
				<h2><?php esc_html_e( 'Nothing here just yet', 'pmp' ); ?></h2>
				<p><?php esc_html_e( 'New stories from around our parks are on their way. In the meantime, we are always happy to talk.', 'pmp' ); ?></p>
			</div>
			<div class="hero__actions">
				<a class="btn btn--primary" href="<?php echo esc_url( pmp_wa_link( __( 'Hello! I would like to learn more about Perpetual Memorial Park.', 'pmp' ) ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Chat with a care consultant', 'pmp' ); ?></a>
				<a class="btn btn--secondary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'pmp' ); ?></a>
			</div>

		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
