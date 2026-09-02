<?php
/**
 * Front-end renderers for the theme's post types.
 *
 * Every function returns the same markup the prototype pages use, with post
 * data in place of the literal content, and an empty string when nothing has
 * been published yet.
 *
 * @package pmp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Chinese numerals used for the panorama chapter marks.
 *
 * @return array
 */
function pmp_render_numerals() {
	return array( '壹', '贰', '叁', '肆', '伍', '陆', '柒', '捌', '玖', '拾' );
}

/**
 * Park label including the state, as printed on the prototype pills.
 *
 * @param string $slug Park slug.
 * @return string Empty when the slug is unknown.
 */
function pmp_render_park_state_label( $slug ) {
	$labels = array(
		'kulai'    => __( 'Kulai, Johor', 'pmp' ),
		'ulu-choh' => __( 'Ulu Choh, Johor', 'pmp' ),
		'ipoh'     => __( 'Ipoh, Perak', 'pmp' ),
	);

	return isset( $labels[ $slug ] ) ? $labels[ $slug ] : '';
}

/**
 * The reveal delay attribute for a card at a given position in a grid.
 *
 * @param int $index Zero-based card index.
 * @param int $cycle Number of cards before the delay restarts.
 * @return string Attribute markup, empty for the first card of a row.
 */
function pmp_render_delay_attr( $index, $cycle ) {
	$cycle = max( 1, (int) $cycle );
	$delay = ( (int) $index % $cycle ) * 60;

	return $delay ? ' data-delay="' . esc_attr( (string) $delay ) . '"' : '';
}

/**
 * Trimmed excerpt for a card, empty when the post has nothing to show.
 *
 * @param WP_Post $post  Post object.
 * @param int     $words Word limit.
 * @return string
 */
function pmp_render_summary( $post, $words = 28 ) {
	$excerpt = get_the_excerpt( $post );

	if ( ! is_string( $excerpt ) || '' === trim( $excerpt ) ) {
		return '';
	}

	return wp_trim_words( $excerpt, $words );
}

/**
 * The WhatsApp glyph used on the prototype buttons.
 *
 * @return string
 */
function pmp_render_icon_whatsapp() {
	return '<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07a8.2 8.2 0 0 1-2.4-1.49 9 9 0 0 1-1.66-2.07c-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.89 1.22 3.09.15.2 2.1 3.2 5.1 4.49.71.3 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35Z"/><path d="M12.04 2a9.9 9.9 0 0 0-8.55 14.9L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01A9.94 9.94 0 0 0 22 11.92 9.9 9.9 0 0 0 12.04 2Zm5.82 15.74a8.25 8.25 0 0 1-5.82 2.42 8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.23 8.23 0 1 1 12.8 1.44Z"/></svg>';
}

/**
 * The arrow glyph used inside card links.
 *
 * @return string
 */
function pmp_render_icon_arrow() {
	return '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>';
}

/**
 * The plus glyph used on accordion questions.
 *
 * @return string
 */
function pmp_render_icon_plus() {
	return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>';
}

/**
 * The check glyph used by the park checklists.
 *
 * @return string Inline SVG markup.
 */
function pmp_render_icon_check() {
	return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
}

/**
 * The pin glyph used beside a park address.
 *
 * @return string Inline SVG markup.
 */
function pmp_render_icon_pin() {
	return '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>';
}

/**
 * The clock glyph used beside park opening hours.
 *
 * @return string Inline SVG markup.
 */
function pmp_render_icon_clock() {
	return '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>';
}

/**
 * Turn the plain bullet list an editor writes into the prototype checklist.
 *
 * The editor writes an ordinary list in the block editor; the check glyph and
 * the .checklist wrapper are the theme's business, not the editor's.
 *
 * @param string $content Raw post content.
 * @return string Checklist markup, or an empty string when there is no list.
 */
function pmp_render_checklist( $content ) {
	if ( ! is_string( $content ) || false === strpos( $content, '<li' ) ) {
		return '';
	}

	if ( ! preg_match_all( '#<li\b[^>]*>(.*?)</li>#is', $content, $matches ) ) {
		return '';
	}

	$allowed = array(
		'strong' => array(),
		'b'      => array(),
		'em'     => array(),
		'i'      => array(),
		'span'   => array(
			'class' => array(),
			'lang'  => array(),
		),
		'a'      => array(
			'href'   => array(),
			'target' => array(),
			'rel'    => array(),
		),
	);

	$items = '';

	foreach ( $matches[1] as $item ) {
		$item = trim( wp_kses( $item, $allowed ) );

		if ( '' === $item ) {
			continue;
		}

		$items .= '<li>' . pmp_render_icon_check() . '<span>' . $item . '</span></li>';
	}

	return '' === $items ? '' : '<ul class="checklist">' . $items . '</ul>';
}

/**
 * A park's YouTube id, whether the field holds an id or a whole link.
 *
 * @param string $value Raw field value.
 * @return string The eleven-character id, or an empty string.
 */
function pmp_render_video_id( $value ) {
	$value = trim( (string) $value );

	if ( '' === $value ) {
		return '';
	}

	if ( preg_match( '#(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})#', $value, $match ) ) {
		return $match[1];
	}

	return preg_match( '#^[A-Za-z0-9_-]{11}$#', $value ) ? $value : '';
}

/**
 * Where a park is read about: the parks page, at that park's anchor.
 *
 * Parks have no page of their own — the prototype presents all three on one
 * page and links between them by anchor, so that is what the index does too.
 *
 * @param WP_Post $park Park record.
 * @return string URL.
 */
function pmp_render_park_url( $park ) {
	$page = get_page_by_path( 'locations' );
	$base = $page ? get_permalink( $page ) : home_url( '/locations/' );

	return $base . '#' . $park->post_name;
}

/**
 * The state a park sits in, read off the tail of its address.
 *
 * Saves the editor a field that would only ever repeat what the address
 * already says.
 *
 * @param string $address Full postal address.
 * @return string State name, or an empty string.
 */
function pmp_render_park_state( $address ) {
	$parts = array_filter( array_map( 'trim', explode( ',', (string) $address ) ) );

	return empty( $parts ) ? '' : (string) end( $parts );
}

/**
 * Every published park as the full alternating sections of the parks page.
 *
 * This is the parks page counterpart to pmp_render_park_panorama(), which is
 * the compact index the home page carries.
 *
 * @return string Markup, or an empty string when no park is published.
 */
function pmp_render_park_sections() {
	$parks = get_posts(
		array(
			'post_type'        => 'pmp_park',
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'orderby'          => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'suppress_filters' => false,
		)
	);

	if ( empty( $parks ) ) {
		return '';
	}

	ob_start();

	foreach ( $parks as $index => $park ) {
		$title      = get_the_title( $park );
		$name_zh    = get_post_meta( $park->ID, '_pmp_name_zh', true );
		$note       = get_post_meta( $park->ID, '_pmp_note', true );
		$est_year   = get_post_meta( $park->ID, '_pmp_est_year', true );
		$acreage    = get_post_meta( $park->ID, '_pmp_acreage', true );
		$tenure     = get_post_meta( $park->ID, '_pmp_tenure', true );
		$address    = get_post_meta( $park->ID, '_pmp_address', true );
		$hours      = get_post_meta( $park->ID, '_pmp_hours', true );
		$maps_url   = get_post_meta( $park->ID, '_pmp_maps_url', true );
		$waze_url   = get_post_meta( $park->ID, '_pmp_waze_url', true );
		$short_name = get_post_meta( $park->ID, '_pmp_short_name', true );
		$video      = pmp_render_video_id( get_post_meta( $park->ID, '_pmp_video', true ) );
		$summary    = pmp_render_summary( $park, 60 );
		$checklist  = pmp_render_checklist( $park->post_content );

		$eyebrow = array_filter(
			array(
				$note,
				/* translators: %s: year the park was established. */
				'' !== $est_year ? sprintf( __( 'Est. %s', 'pmp' ), $est_year ) : '',
				$acreage,
				$tenure,
			)
		);

		/* translators: %s: park name. */
		$wa_message = sprintf( __( 'Hello! I would like to plan a visit to %s.', 'pmp' ), $title );
		/* translators: %s: short park name, e.g. Kulai. */
		$wa_label = sprintf( __( 'Plan a %s visit', 'pmp' ), '' !== $short_name ? $short_name : $title );
		?>
  <section class="section<?php echo 1 === $index % 2 ? ' section--paper' : ''; ?>" id="<?php echo esc_attr( $park->post_name ); ?>">
    <div class="container">
      <div class="split">
        <div class="split__media reveal" style="aspect-ratio:16/9;background:#efe9e3">
		<?php if ( '' !== $video ) : ?>
          <iframe src="<?php echo esc_url( 'https://www.youtube-nocookie.com/embed/' . $video ); ?>" title="<?php /* translators: %s: park name. */ echo esc_attr( sprintf( __( 'Aerial tour of %s', 'pmp' ), $title ) ); ?>" loading="lazy" style="width:100%;height:100%;border:0" allow="accelerometer; encrypted-media; picture-in-picture" allowfullscreen></iframe>
		<?php elseif ( has_post_thumbnail( $park->ID ) ) : ?>
			<?php echo get_the_post_thumbnail( $park->ID, 'large', array( 'loading' => 'lazy' ) ); // Core-generated image markup. ?>
		<?php endif; ?>
        </div>
        <div class="reveal" data-delay="80">
		<?php if ( ! empty( $eyebrow ) ) : ?>
          <span class="eyebrow"><?php echo esc_html( implode( ' &middot; ', $eyebrow ) ); ?></span>
		<?php endif; ?>
          <h2><?php echo esc_html( $title ); ?><?php if ( '' !== $name_zh ) : ?> <span class="zh"><?php echo esc_html( $name_zh ); ?></span><?php endif; ?></h2>
		<?php if ( '' !== $summary ) : ?>
          <p><?php echo esc_html( $summary ); ?></p>
		<?php endif; ?>
		<?php echo $checklist; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built and escaped in pmp_render_checklist(). ?>
		<?php if ( '' !== $address || '' !== $hours ) : ?>
          <ul class="loc-meta">
			<?php if ( '' !== $address ) : ?>
            <li><?php echo pmp_render_icon_pin(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $address ); ?></span></li>
			<?php endif; ?>
			<?php if ( '' !== $hours ) : ?>
            <li><?php echo pmp_render_icon_clock(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $hours ); ?></span></li>
			<?php endif; ?>
          </ul>
		<?php endif; ?>
          <div class="hero__actions">
			<?php if ( '' !== $maps_url ) : ?>
            <a class="btn btn--secondary" href="<?php echo esc_url( $maps_url ); ?>" target="_blank" rel="noopener"><?php echo pmp_render_icon_pin(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Google Maps', 'pmp' ); ?></a>
			<?php endif; ?>
			<?php if ( '' !== $waze_url ) : ?>
            <a class="btn btn--secondary" href="<?php echo esc_url( $waze_url ); ?>" target="_blank" rel="noopener"><?php echo pmp_render_icon_pin(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Waze', 'pmp' ); ?></a>
			<?php endif; ?>
            <a class="btn btn--primary" href="<?php echo esc_url( pmp_wa_link( $wa_message ) ); ?>" target="_blank" rel="noopener"><?php echo pmp_render_icon_whatsapp(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $wa_label ); ?></a>
          </div>
        </div>
      </div>
    </div>
  </section>
		<?php
	}

	return (string) ob_get_clean();
}

/**
 * The published parks as the panorama index used on the prototype home page.
 *
 * Needs no page-level CSS — every .panorama rule lives in the theme stylesheet.
 *
 * @return string Markup, or an empty string when no park is published.
 */
function pmp_render_park_panorama() {
	$parks = get_posts(
		array(
			'post_type'        => 'pmp_park',
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'orderby'          => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'suppress_filters' => false,
		)
	);

	if ( empty( $parks ) ) {
		return '';
	}

	$numerals = pmp_render_numerals();

	ob_start();
	?>
      <div class="panorama">
	<?php foreach ( $parks as $index => $park ) : ?>
		<?php
		$name_zh    = get_post_meta( $park->ID, '_pmp_name_zh', true );
		$est_year   = get_post_meta( $park->ID, '_pmp_est_year', true );
		$acreage    = get_post_meta( $park->ID, '_pmp_acreage', true );
		$meta_parts = array();

		if ( '' !== $est_year ) {
			/* translators: %s: year the park was established. */
			$meta_parts[] = sprintf( __( 'Est. %s', 'pmp' ), $est_year );
		}

		if ( '' !== $acreage ) {
			$meta_parts[] = $acreage;
		}

		$state = pmp_render_park_state( get_post_meta( $park->ID, '_pmp_address', true ) );

		if ( '' !== $state ) {
			$meta_parts[] = $state;
		}

		$summary = pmp_render_summary( $park );
		?>
        <a class="panorama__item reveal" href="<?php echo esc_url( pmp_render_park_url( $park ) ); ?>">
			<?php if ( isset( $numerals[ $index ] ) ) : ?>
          <span class="panorama__num" aria-hidden="true"><?php echo esc_html( $numerals[ $index ] ); ?></span>
			<?php endif; ?>
          <div class="panorama__media"><?php echo get_the_post_thumbnail( $park->ID, 'large', array( 'loading' => 'lazy' ) ); // Core-generated image markup. ?></div>
          <div class="panorama__body">
			<?php if ( ! empty( $meta_parts ) ) : ?>
            <span class="panorama__meta"><?php echo esc_html( implode( ' · ', $meta_parts ) ); ?></span>
			<?php endif; ?>
            <h3><?php echo esc_html( get_the_title( $park ) ); ?><?php if ( '' !== $name_zh ) : ?> <span class="zh" style="font-family:var(--font-zh);font-size:.7em;color:var(--pmp-brand-deep)"><?php echo esc_html( $name_zh ); ?></span><?php endif; ?></h3>
			<?php if ( '' !== $summary ) : ?>
            <p><?php echo esc_html( $summary ); ?></p>
			<?php endif; ?>
          </div>
        </a>
	<?php endforeach; ?>
      </div>
	<?php
	return (string) ob_get_clean();
}

/**
 * The columbarium halls of one park as the prototype card grid.
 *
 * A hall without a park image falls back to the .hall-zi plate carrying its
 * Chinese name, exactly as the prototype does — so a template calling this
 * helper must carry the two page-level rules from urn-compartments.html:
 *
 *   .hall-zi { display: grid; place-items: center; }
 *   .hall-zi span { font-family: var(--font-display); font-weight: 500;
 *     font-size: clamp(32px, 4vw, 44px); color: rgba(246, 241, 232, 0.38);
 *     letter-spacing: 0.12em; }
 *
 * The "from" price is not part of the card in the prototype — it is printed
 * once per park as the section-head pill, which the calling template owns.
 *
 * @param string $park_slug Park slug: kulai, ulu-choh or ipoh.
 * @return string Markup, or an empty string when the park has no halls.
 */
function pmp_render_hall_grid( $park_slug ) {
	$park_slug = sanitize_key( $park_slug );

	if ( '' === $park_slug ) {
		return '';
	}

	$halls = get_posts(
		array(
			'post_type'        => 'pmp_hall',
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'orderby'          => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'meta_key'         => '_pmp_park', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'       => $park_slug,  // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'suppress_filters' => false,
		)
	);

	if ( empty( $halls ) ) {
		return '';
	}

	// Three across for the larger halls lists, two across for a short one.
	$wide  = count( $halls ) > 4;
	$grid  = $wide ? 'grid grid--3' : 'grid grid--2';
	$cycle = $wide ? 3 : 4;

	ob_start();
	?>
      <div class="<?php echo esc_attr( $grid ); ?>">
	<?php foreach ( $halls as $index => $hall ) : ?>
		<?php
		$name_zh = get_post_meta( $hall->ID, '_pmp_name_zh', true );
		$note    = get_post_meta( $hall->ID, '_pmp_note', true );
		$heading = trim( get_the_title( $hall ) . ' ' . $name_zh );
		$summary = pmp_render_summary( $hall );
		?>
        <article class="panel card card--photo reveal"<?php echo pmp_render_delay_attr( $index, $cycle ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( has_post_thumbnail( $hall->ID ) ) : ?>
          <figure><?php echo get_the_post_thumbnail( $hall->ID, 'large', array( 'loading' => 'lazy' ) ); // Core-generated image markup. ?></figure>
			<?php elseif ( '' !== $name_zh ) : ?>
          <figure class="hall-zi" aria-hidden="true"><span lang="zh"><?php echo esc_html( $name_zh ); ?></span></figure>
			<?php endif; ?>
          <div class="card__body">
			<?php if ( '' !== $note ) : ?>
            <div><span class="pill" style="margin-bottom:12px"><?php echo esc_html( $note ); ?></span></div>
			<?php endif; ?>
            <h3><?php echo esc_html( $heading ); ?></h3>
			<?php if ( '' !== $summary ) : ?>
            <p><?php echo esc_html( $summary ); ?></p>
			<?php endif; ?>
          </div>
        </article>
	<?php endforeach; ?>
      </div>
	<?php
	return (string) ob_get_clean();
}

/**
 * The FAQ groups, each as a prototype section with its own accordion.
 *
 * Groups are printed in the order of the FAQ page: getting started, visiting,
 * pricing, then services. A group with no published questions is skipped.
 *
 * @return string Markup, or an empty string when no FAQ is published.
 */
function pmp_render_faq_accordion() {
	$groups = array(
		'getting-started' => array(
			'class'  => 'section section--paper',
			'number' => '01',
			'zh'     => '从何谈起',
			'title'  => __( 'First conversations', 'pmp' ),
			'intro'  => __( 'New to planning a resting place? These are the questions most families begin with.', 'pmp' ),
			'prefix' => 'faq-gs',
		),
		'visiting'        => array(
			'class'  => 'section',
			'number' => '02',
			'zh'     => '到访须知',
			'title'  => __( 'Coming to see us', 'pmp' ),
			'intro'  => __( 'Our parks are open every day of the year, and you are always welcome to walk the grounds first.', 'pmp' ),
			'prefix' => 'faq-vs',
		),
		'pricing'         => array(
			'class'  => 'section section--paper',
			'number' => '03',
			'zh'     => '价格方案',
			'title'  => __( 'Prices, plans and peace of mind', 'pmp' ),
			'intro'  => __( 'Clear figures, gentle payment plans, and room to change your mind.', 'pmp' ),
			'prefix' => 'faq-pp',
		),
		'services'        => array(
			'class'  => 'section',
			'number' => '04',
			'zh'     => '慎终追远',
			'title'  => __( 'Care, customs and ceremonies', 'pmp' ),
			'intro'  => __( 'From funeral arrangements to annual rites, we are beside you at every step.', 'pmp' ),
			'prefix' => 'faq-sc',
		),
	);

	$faqs = get_posts(
		array(
			'post_type'        => 'pmp_faq',
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'orderby'          => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
			'suppress_filters' => false,
		)
	);

	if ( empty( $faqs ) ) {
		return '';
	}

	$grouped = array();

	foreach ( $faqs as $faq ) {
		$group_slug = get_post_meta( $faq->ID, '_pmp_faq_group', true );

		if ( ! isset( $groups[ $group_slug ] ) ) {
			continue;
		}

		$grouped[ $group_slug ][] = $faq;
	}

	if ( empty( $grouped ) ) {
		return '';
	}

	global $post;
	$original_post = $post;

	ob_start();

	foreach ( $groups as $slug => $group ) :
		if ( empty( $grouped[ $slug ] ) ) {
			continue;
		}
		?>
  <section class="<?php echo esc_attr( $group['class'] ); ?>">
    <div class="container">
      <div class="chapter reveal"><b><?php echo esc_html( $group['number'] ); ?></b><span><?php echo esc_html( $group['zh'] ); ?></span></div>
      <div class="section-head reveal">
        <h2><?php echo esc_html( $group['title'] ); ?></h2>
        <p><?php echo esc_html( $group['intro'] ); ?></p>
      </div>
      <div class="accordion reveal" data-delay="60">
		<?php foreach ( $grouped[ $slug ] as $index => $faq ) : ?>
			<?php
			$answer_id = $group['prefix'] . '-' . ( $index + 1 );

			$post = $faq; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			setup_postdata( $post );
			?>
        <div class="accordion__item">
          <button class="accordion__q" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $answer_id ); ?>">
            <?php echo esc_html( get_the_title( $faq ) ); ?>
            <?php echo pmp_render_icon_plus(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </button>
          <div class="accordion__a" id="<?php echo esc_attr( $answer_id ); ?>">
            <?php echo apply_filters( 'the_content', get_the_content( null, false, $faq ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </div>
        </div>
		<?php endforeach; ?>
      </div>
    </div>
  </section>
		<?php
	endforeach;

	$post = $original_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	wp_reset_postdata();

	return (string) ob_get_clean();
}

/**
 * The current promotions as the prototype promo card grid.
 *
 * A template calling this helper carries the page-level rules from
 * promotions.html: .promo-card .card__body > p, .promo-tnc and .promo-card .btn.
 *
 * @return string Markup, or an empty string when no promotion is published.
 */
function pmp_render_promo_cards() {
	$promotions = get_posts(
		array(
			'post_type'        => 'pmp_promotion',
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'orderby'          => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'suppress_filters' => false,
		)
	);

	if ( empty( $promotions ) ) {
		return '';
	}

	ob_start();
	?>
      <div class="grid grid--3">
	<?php foreach ( $promotions as $index => $promotion ) : ?>
		<?php
		$title   = get_the_title( $promotion );
		$park    = get_post_meta( $promotion->ID, '_pmp_park', true );
		$pill    = pmp_render_park_state_label( $park );
		$summary = pmp_render_summary( $promotion );

		if ( '' !== $pill ) {
			/* translators: 1: promotion title, 2: park name. */
			$message = sprintf( __( 'Hello! I would like to ask about the %1$s promotion at the %2$s park.', 'pmp' ), $title, $pill );
		} else {
			/* translators: %s: promotion title. */
			$message = sprintf( __( 'Hello! I would like to ask about the %s promotion.', 'pmp' ), $title );
		}

		$wa_url = pmp_wa_link( $message );
		?>
        <article class="panel card card--photo promo-card reveal"<?php echo pmp_render_delay_attr( $index, 3 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( has_post_thumbnail( $promotion->ID ) ) : ?>
          <figure><?php echo get_the_post_thumbnail( $promotion->ID, 'large', array( 'loading' => 'lazy' ) ); // Core-generated image markup. ?></figure>
			<?php endif; ?>
          <div class="card__body">
			<?php if ( '' !== $pill ) : ?>
            <div><span class="pill" style="margin-bottom:12px"><?php echo esc_html( $pill ); ?></span></div>
			<?php endif; ?>
            <h3><?php echo esc_html( $title ); ?></h3>
			<?php if ( '' !== $summary ) : ?>
            <p><?php echo esc_html( $summary ); ?></p>
			<?php endif; ?>
            <p class="promo-tnc"><?php esc_html_e( 'T&Cs apply — chat with a consultant for current terms.', 'pmp' ); ?></p>
            <a class="btn btn--secondary btn--small" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener">
              <?php echo pmp_render_icon_whatsapp(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
              <?php esc_html_e( 'Ask about this promotion', 'pmp' ); ?>
            </a>
          </div>
        </article>
	<?php endforeach; ?>
      </div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Posts of one category as the prototype press card grid.
 *
 * The pill above each headline carries the post's first tag, falling back to
 * its category — the label the prototype prints there. A template calling this
 * helper carries the .event-meta rule from news-events.html.
 *
 * @param string $category Category slug, empty for the latest posts of any category.
 * @param int    $limit    Maximum number of cards.
 * @return string Markup, or an empty string when no post matches.
 */
function pmp_render_article_cards( $category = '', $limit = 4 ) {
	$limit = (int) $limit;

	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $limit > 0 ? $limit : 4,
		'ignore_sticky_posts' => true,
		'suppress_filters'    => false,
	);

	$category = sanitize_title( $category );

	if ( '' !== $category ) {
		$args['category_name'] = $category;
	}

	$articles = get_posts( $args );

	if ( empty( $articles ) ) {
		return '';
	}

	ob_start();
	?>
      <div class="grid grid--2">
	<?php foreach ( $articles as $index => $article ) : ?>
		<?php
		$label = '';
		$tags  = get_the_tags( $article->ID );

		if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
			$label = $tags[0]->name;
		} else {
			$terms = get_the_category( $article->ID );

			if ( ! empty( $terms ) ) {
				$label = $terms[0]->name;
			}
		}

		$summary = pmp_render_summary( $article );
		?>
        <a class="panel card card--photo reveal"<?php echo pmp_render_delay_attr( $index, 4 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> href="<?php echo esc_url( get_permalink( $article ) ); ?>">
			<?php if ( has_post_thumbnail( $article->ID ) ) : ?>
          <figure><?php echo get_the_post_thumbnail( $article->ID, 'large', array( 'loading' => 'lazy' ) ); // Core-generated image markup. ?></figure>
			<?php endif; ?>
          <div class="card__body">
			<?php if ( '' !== $label ) : ?>
            <div class="event-meta"><span class="pill"><?php echo esc_html( $label ); ?></span></div>
			<?php endif; ?>
            <h3><?php echo esc_html( get_the_title( $article ) ); ?></h3>
			<?php if ( '' !== $summary ) : ?>
            <p><?php echo esc_html( $summary ); ?></p>
			<?php endif; ?>
            <span class="card__link"><?php esc_html_e( 'Read the story', 'pmp' ); ?>
              <?php echo pmp_render_icon_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </span>
          </div>
        </a>
	<?php endforeach; ?>
      </div>
	<?php
	return (string) ob_get_clean();
}
