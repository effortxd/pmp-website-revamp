<?php
/**
 * Home page Customizer panel.
 *
 * Moves the editable copy of the front page — hero, editorial opening and the
 * four stat cards — into Customizer settings. Layout, classes and markup stay
 * locked to the corporate identity; only the words are editable.
 *
 * Every setting ships with the approved prototype copy as its default, so a
 * fresh install renders the front page exactly as designed.
 *
 * @package pmp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field definitions for the Home page panel.
 *
 * Each entry carries the section it belongs to, its control label and type,
 * whether inline HTML is permitted, and the shipped default copy.
 *
 * @return array<string,array<string,mixed>>
 */
function pmp_home_fields() {
	static $fields = null;

	if ( null !== $fields ) {
		return $fields;
	}

	$fields = array(

		/* ---------- Hero ---------- */

		'pmp_home_hero_eyebrow'  => array(
			'section' => 'pmp_home_hero',
			'label'   => __( 'Eyebrow line', 'pmp' ),
			'type'    => 'text',
			'rich'    => false,
			'default' => 'Kulai · Ulu Choh · Ipoh — since 1994',
		),
		'pmp_home_hero_headline' => array(
			'section'     => 'pmp_home_hero',
			'label'       => __( 'Headline — line 1', 'pmp' ),
			'description' => __( 'The words before the italic accent. Use &lt;br&gt; for the line break.', 'pmp' ),
			'type'        => 'textarea',
			'rich'        => true,
			'default'     => 'Where memory<br>is',
		),
		'pmp_home_hero_accent'   => array(
			'section'     => 'pmp_home_hero',
			'label'       => __( 'Headline — italic accent', 'pmp' ),
			'description' => __( 'Set in italics at the end of the headline.', 'pmp' ),
			'type'        => 'text',
			'rich'        => false,
			'default'     => 'kept beautifully',
		),
		'pmp_home_hero_zh'       => array(
			'section' => 'pmp_home_hero',
			'label'   => __( 'Chinese line under the headline', 'pmp' ),
			'type'    => 'text',
			'rich'    => false,
			'default' => '让每一份传承，被永久铭记',
		),
		'pmp_home_hero_sub'      => array(
			'section' => 'pmp_home_hero',
			'label'   => __( 'Sub-paragraph', 'pmp' ),
			'type'    => 'textarea',
			'rich'    => true,
			'default' => 'For over thirty years, Malaysian families have entrusted us with their most enduring tribute — three garden parks tended for generations, anchored by our 100-acre freehold flagship in Kulai.',
		),
		'pmp_home_hero_cta'      => array(
			'section'     => 'pmp_home_hero',
			'label'       => __( 'Primary button label', 'pmp' ),
			'description' => __( 'The button opens WhatsApp using the number in Contact Details.', 'pmp' ),
			'type'        => 'text',
			'rich'        => false,
			'default'     => 'Chat with a care consultant',
		),

		/* ---------- Opening ---------- */

		'pmp_home_open_chapter'  => array(
			'section'     => 'pmp_home_opening',
			'label'       => __( 'Chapter label', 'pmp' ),
			'description' => __( 'The Chinese label beside the chapter number 01.', 'pmp' ),
			'type'        => 'text',
			'rich'        => false,
			'default'     => '始于孝心',
		),
		'pmp_home_open_heading'  => array(
			'section'     => 'pmp_home_opening',
			'label'       => __( 'Heading', 'pmp' ),
			'description' => __( 'Use &lt;br&gt; for the line break.', 'pmp' ),
			'type'        => 'textarea',
			'rich'        => true,
			'default'     => 'It begins with<br>filial love',
		),
		'pmp_home_open_p1'       => array(
			'section'     => 'pmp_home_opening',
			'label'       => __( 'First paragraph', 'pmp' ),
			'description' => __( 'Opens with a drop cap.', 'pmp' ),
			'type'        => 'textarea',
			'rich'        => true,
			'default'     => 'Planning a resting place is one of the quietest acts of love a family can perform — for a parent, for a partner, or thoughtfully, for oneself. Since 1994 we have walked beside families at both moments: the unhurried years of planning ahead, and the tender days when a farewell comes suddenly.',
		),
		'pmp_home_open_p2'       => array(
			'section' => 'pmp_home_opening',
			'label'   => __( 'Second paragraph', 'pmp' ),
			'type'    => 'textarea',
			'rich'    => true,
			'default' => 'However you arrive at our gate, you will find the same thing: gardens kept beautiful, traditions kept alive, and people who understand.',
		),

		/* ---------- Stat cards ---------- */

		'pmp_home_stat1_num'     => array(
			'section' => 'pmp_home_stats',
			'label'   => __( 'Card 1 — number', 'pmp' ),
			'type'    => 'text',
			'rich'    => false,
			'default' => '1994',
		),
		'pmp_home_stat1_unit'    => array(
			'section'     => 'pmp_home_stats',
			'label'       => __( 'Card 1 — unit', 'pmp' ),
			'description' => __( 'Small text after the number. Leave empty for none.', 'pmp' ),
			'type'        => 'text',
			'rich'        => false,
			'default'     => '',
		),
		'pmp_home_stat1_text'    => array(
			'section' => 'pmp_home_stats',
			'label'   => __( 'Card 1 — caption', 'pmp' ),
			'type'    => 'textarea',
			'rich'    => false,
			'default' => 'Our flagship Kulai park opens — the first memorial park in Malaysia\'s south.',
		),
		'pmp_home_stat2_num'     => array(
			'section' => 'pmp_home_stats',
			'label'   => __( 'Card 2 — number', 'pmp' ),
			'type'    => 'text',
			'rich'    => false,
			'default' => '160',
		),
		'pmp_home_stat2_unit'    => array(
			'section'     => 'pmp_home_stats',
			'label'       => __( 'Card 2 — unit', 'pmp' ),
			'description' => __( 'Small text after the number. Leave empty for none.', 'pmp' ),
			'type'        => 'text',
			'rich'        => false,
			'default'     => 'acres',
		),
		'pmp_home_stat2_text'    => array(
			'section' => 'pmp_home_stats',
			'label'   => __( 'Card 2 — caption', 'pmp' ),
			'type'    => 'textarea',
			'rich'    => false,
			'default' => 'Of landscaped parkland across Kulai, Ulu Choh and Ipoh.',
		),
		'pmp_home_stat3_num'     => array(
			'section' => 'pmp_home_stats',
			'label'   => __( 'Card 3 — number', 'pmp' ),
			'type'    => 'text',
			'rich'    => false,
			'default' => '60,000',
		),
		'pmp_home_stat3_unit'    => array(
			'section'     => 'pmp_home_stats',
			'label'       => __( 'Card 3 — unit', 'pmp' ),
			'description' => __( 'Small text after the number. Leave empty for none.', 'pmp' ),
			'type'        => 'text',
			'rich'        => false,
			'default'     => '+',
		),
		'pmp_home_stat3_text'    => array(
			'section' => 'pmp_home_stats',
			'label'   => __( 'Card 3 — caption', 'pmp' ),
			'type'    => 'textarea',
			'rich'    => false,
			'default' => 'Niches and burial plots of capacity across our three memorial parks.',
		),
		'pmp_home_stat4_num'     => array(
			'section' => 'pmp_home_stats',
			'label'   => __( 'Card 4 — number', 'pmp' ),
			'type'    => 'text',
			'rich'    => false,
			'default' => 'Freehold',
		),
		'pmp_home_stat4_unit'    => array(
			'section'     => 'pmp_home_stats',
			'label'       => __( 'Card 4 — unit', 'pmp' ),
			'description' => __( 'Small text after the number. Leave empty for none.', 'pmp' ),
			'type'        => 'text',
			'rich'        => false,
			'default'     => '',
		),
		'pmp_home_stat4_text'    => array(
			'section' => 'pmp_home_stats',
			'label'   => __( 'Card 4 — caption', 'pmp' ),
			'type'    => 'textarea',
			'rich'    => false,
			'default' => 'Our flagship Kulai park rests on 100 freehold acres — foundations that last.',
		),
	);

	return $fields;
}

/**
 * Read a Home page setting, falling back to the shipped default.
 *
 * @param string $key Setting id.
 * @return string Raw stored value; escape before output.
 */
function pmp_home_text( $key ) {
	$fields  = pmp_home_fields();
	$default = isset( $fields[ $key ]['default'] ) ? $fields[ $key ]['default'] : '';

	return (string) get_theme_mod( $key, $default );
}

/**
 * Read a Home page setting that allows inline markup, ready for output.
 *
 * Runs the value through wp_kses_post and restores HTML5 void elements so the
 * rendered markup matches the approved templates byte for byte.
 *
 * @param string $key Setting id.
 * @return string Sanitised HTML.
 */
function pmp_home_html( $key ) {
	$value = wp_kses_post( pmp_home_text( $key ) );

	return str_replace( array( '<br />', '<br/>', '<hr />' ), array( '<br>', '<br>', '<hr>' ), $value );
}

/**
 * Register the Home page panel, its sections and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function pmp_home_customize_register( $wp_customize ) {

	$wp_customize->add_panel(
		'pmp_home',
		array(
			'title'       => __( 'Home page', 'pmp' ),
			'description' => __( 'Copy for the front page. The layout is fixed by the corporate identity — only the wording changes here.', 'pmp' ),
			'priority'    => 25,
		)
	);

	$sections = array(
		'pmp_home_hero'    => array(
			'title'       => __( 'Hero', 'pmp' ),
			'description' => __( 'The opening banner over the garden photograph.', 'pmp' ),
			'priority'    => 10,
		),
		'pmp_home_opening' => array(
			'title'       => __( 'Opening', 'pmp' ),
			'description' => __( 'Chapter 01 — the editorial introduction.', 'pmp' ),
			'priority'    => 20,
		),
		'pmp_home_stats'   => array(
			'title'       => __( 'Stat cards', 'pmp' ),
			'description' => __( 'The four figures below the opening.', 'pmp' ),
			'priority'    => 30,
		),
	);

	foreach ( $sections as $section_id => $section_args ) {
		$wp_customize->add_section(
			$section_id,
			array(
				'title'       => $section_args['title'],
				'description' => $section_args['description'],
				'panel'       => 'pmp_home',
				'priority'    => $section_args['priority'],
			)
		);
	}

	foreach ( pmp_home_fields() as $setting_id => $field ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => ! empty( $field['rich'] ) ? 'wp_kses_post' : 'sanitize_text_field',
				'capability'        => 'edit_theme_options',
				'transport'         => 'refresh',
			)
		);

		$control = array(
			'section' => $field['section'],
			'label'   => $field['label'],
			'type'    => $field['type'],
		);

		if ( isset( $field['description'] ) ) {
			$control['description'] = $field['description'];
		}

		$wp_customize->add_control( $setting_id, $control );
	}
}
add_action( 'customize_register', 'pmp_home_customize_register' );
