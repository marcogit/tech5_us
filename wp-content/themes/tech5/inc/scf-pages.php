<?php
/**
 * Secure Custom Fields (SCF) local field group for interior pages + URL helper.
 *
 * @package Tech5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve a page permalink by slug safely (works with both Plain and Pretty permalinks).
 *
 * @param string $slug     Page slug (e.g. 'law-enforcement', 't5-capture').
 * @param string $fallback Fallback URL/anchor if page is not found.
 * @return string
 */
function tech5_page_url( $slug, $fallback = '#' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return $fallback;
}

/**
 * Register SCF field group for all interior TECH5 pages.
 */
function tech5_register_interior_scf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_tech5_interior_page',
			'title'    => 'Página Interior · Contenido Editable (SCF)',
			'fields'   => array(
				array(
					'key'   => 'field_page_tab_hero',
					'label' => 'Hero',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_page_hero_overline',
					'label' => 'Overline (opcional)',
					'name'  => 'page_hero_overline',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_page_hero_title',
					'label' => 'Título Hero (H1)',
					'name'  => 'page_hero_title',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_page_hero_subtitle',
					'label' => 'Subtítulo Hero',
					'name'  => 'page_hero_subtitle',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'   => 'field_page_hero_cta_label',
					'label' => 'Botón Principal (texto)',
					'name'  => 'page_hero_cta_label',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_page_hero_cta_url',
					'label' => 'Botón Principal (URL)',
					'name'  => 'page_hero_cta_url',
					'type'  => 'url',
				),
				array(
					'key'   => 'field_page_tab_intro',
					'label' => 'Introducción',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_page_intro_title',
					'label' => 'Título Introducción',
					'name'  => 'page_intro_title',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_page_intro_body',
					'label' => 'Texto Introducción',
					'name'  => 'page_intro_body',
					'type'  => 'textarea',
					'rows'  => 4,
				),
				array(
					'key'   => 'field_page_tab_cta',
					'label' => 'Banner CTA Final',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_page_cta_title',
					'label' => 'CTA · Título',
					'name'  => 'page_cta_title',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_page_cta_subtitle',
					'label' => 'CTA · Subtítulo (opcional)',
					'name'  => 'page_cta_subtitle',
					'type'  => 'textarea',
					'rows'  => 2,
				),
				array(
					'key'   => 'field_page_cta_btn_label',
					'label' => 'CTA · Texto Botón',
					'name'  => 'page_cta_btn_label',
					'type'  => 'text',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'page',
					),
					array(
						'param'    => 'page_type',
						'operator' => '!=',
						'value'    => 'front_page',
					),
				),
			),
			'position' => 'normal',
			'style'    => 'default',
			'active'   => true,
		)
	);
}
add_action( 'acf/init', 'tech5_register_interior_scf_fields' );
