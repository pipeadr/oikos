<?php
/**
 * Componente: tarjeta de público ("¿A quiénes va dirigido…?").
 *
 * Tarjeta arena con título arriba, descripción abajo e ilustración de líneas
 * pegada al borde derecho, detrás del texto (decorativa, aria-hidden).
 *
 * Args:
 * - title         (string) Título (obligatorio).
 * - text          (string) Descripción.
 * - width         (string) 'sm' | 'md' | 'lg' | 'fill' (ancho en la grilla bento).
 * - figure        (int)    0 = sin ilustración; 1–5 = assets/img/metodo/figura-N.svg.
 * - heading_level (int)    3–5.
 *
 * @package oikos
 */

defined( 'ABSPATH' ) || exit;

$oikos_args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'title'         => '',
		'text'          => '',
		'width'         => 'fill',
		'figure'        => 0,
		'heading_level' => 3,
	)
);

$oikos_title = trim( (string) $oikos_args['title'] );

if ( '' === $oikos_title ) {
	return;
}

$oikos_text   = trim( (string) $oikos_args['text'] );
$oikos_width  = in_array( $oikos_args['width'], array( 'sm', 'md', 'lg', 'fill' ), true ) ? $oikos_args['width'] : 'fill';
$oikos_figure = min( 5, max( 0, (int) $oikos_args['figure'] ) );
$oikos_level  = min( 5, max( 3, (int) $oikos_args['heading_level'] ) );
?>
<li class="<?php echo esc_attr( 'oikos-audience-card oikos-audience-card--w-' . $oikos_width ); ?>">
	<?php
	if ( $oikos_figure ) {
		oikos_the_decor( 'metodo/figura-' . $oikos_figure, 'oikos-audience-card__figure' );
	}

	printf(
		'<h%1$d class="oikos-audience-card__title">%2$s</h%1$d>',
		(int) $oikos_level,
		esc_html( $oikos_title )
	);
	?>

	<?php if ( '' !== $oikos_text ) : ?>
		<p class="oikos-audience-card__text"><?php echo esc_html( $oikos_text ); ?></p>
	<?php endif; ?>
</li>
