<?php
/**
 * Template Name: El método
 *
 * Landing del curso para parejas "El método" (/el-metodo/). Secciones
 * administrables desde el grupo ACF "El método"
 * (acf-json/group_oikos_metodo.json), una pestaña por sección.
 *
 * Orden: hero → público ("¿A quiénes va dirigido?") → logros ("¿Qué vas a
 * lograr en tres meses?") → formulario (#formulario, destino del botón del
 * hero) → FAQ + WhatsApp. Cada sección se oculta si su título (o el
 * formulario) está vacío.
 *
 * Hero a sangre: el header flota sobre la foto (oikos_has_hero).
 *
 * @package oikos
 */

defined( 'ABSPATH' ) || exit;

$oikos_page_id = get_queried_object_id();

// Hero a sangre: el header flota encima y el <main> no lleva padding superior.
add_filter( 'oikos_has_hero', '__return_true' );

// Preguntas frecuentes + bloque WhatsApp: se renderizan antes del <head> para
// que el schema FAQPage dependa de la sección real. Se imprimen al final.
// Sin botón si el campo está vacío; padding de 64 como el Figma.
oikos_prepare_faq_section(
	'faq-metodo',
	$oikos_page_id,
	array(
		'cta_fallback' => false,
		'class'        => 'oikos-faq--compact',
	)
);

get_header();

// Hero: foto B/N de fondo con título, subtítulo, texto y botón. Título vacío →
// título de la página; botón vacío → formulario de esta página (#formulario).
$oikos_hero_link = oikos_field( 'oikos_metodo_hero_boton', $oikos_page_id, array() );
if ( empty( $oikos_hero_link['url'] ) || empty( $oikos_hero_link['title'] ) ) {
	$oikos_hero_link = array(
		'url'    => '#formulario',
		'title'  => __( 'Recibe información del curso', 'oikos' ),
		'target' => '',
	);
}

get_template_part(
	'template-parts/sections/hero-backdrop',
	null,
	array(
		'image_id'       => (int) oikos_field( 'oikos_metodo_hero_imagen', $oikos_page_id, 0 ),
		'focus_x'        => (int) oikos_field( 'oikos_metodo_hero_foco_x', $oikos_page_id, 50 ),
		'focus_y'        => (int) oikos_field( 'oikos_metodo_hero_foco_y', $oikos_page_id, 50 ),
		'title'          => (string) oikos_field( 'oikos_metodo_hero_titulo', $oikos_page_id, get_the_title( $oikos_page_id ) ),
		'subtitle'       => (string) oikos_field( 'oikos_metodo_hero_subtitulo', $oikos_page_id ),
		'text'           => (string) oikos_field( 'oikos_metodo_hero_texto', $oikos_page_id ),
		'link'           => $oikos_hero_link,
		'track'          => 'metodo-info',
		'track_location' => 'metodo-hero',
	)
);

// ¿A quiénes va dirigido? Tarjetas bento (ancho y figura por tarjeta).
$oikos_audience_items = array();
foreach ( (array) oikos_field( 'oikos_metodo_publico_tarjetas', $oikos_page_id, array() ) as $oikos_row ) {
	$oikos_audience_items[] = array(
		'title'  => (string) ( $oikos_row['titulo'] ?? '' ),
		'text'   => (string) ( $oikos_row['descripcion'] ?? '' ),
		'width'  => (string) ( $oikos_row['ancho'] ?? 'fill' ),
		'figure' => (int) ( $oikos_row['figura'] ?? 0 ),
	);
}

get_template_part(
	'template-parts/sections/audience',
	null,
	array(
		'id'    => 'publico',
		'title' => (string) oikos_field( 'oikos_metodo_publico_titulo', $oikos_page_id ),
		'items' => $oikos_audience_items,
	)
);

// ¿Qué vas a lograr? Pasos en columnas, normalmente sin título por paso.
$oikos_goals = array();
foreach ( (array) oikos_field( 'oikos_metodo_logros_lista', $oikos_page_id, array() ) as $oikos_row ) {
	$oikos_goals[] = array(
		'title' => (string) ( $oikos_row['titulo'] ?? '' ),
		'text'  => (string) ( $oikos_row['texto'] ?? '' ),
	);
}

get_template_part(
	'template-parts/sections/steps',
	null,
	array(
		'layout'     => 'columns',
		'background' => 'cream',
		'title'      => (string) oikos_field( 'oikos_metodo_logros_titulo', $oikos_page_id ),
		'steps'      => $oikos_goals,
		'class'      => 'oikos-metodo-goals',
	)
);

// Formulario "Vive El Método en primicia" (ancla del botón del hero).
get_template_part(
	'template-parts/sections/form-split',
	null,
	array(
		'id'         => 'formulario',
		'title'      => (string) oikos_field( 'oikos_metodo_formulario_titulo', $oikos_page_id ),
		'text'       => (string) oikos_field( 'oikos_metodo_formulario_texto', $oikos_page_id ),
		'form_id'    => (int) oikos_field( 'oikos_metodo_formulario_formulario', $oikos_page_id, 0 ),
		'background' => 'topics',
	)
);

// Preguntas frecuentes + bloque WhatsApp (preparadas antes de get_header()).
oikos_the_faq_section();

get_footer();
