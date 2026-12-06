<?php
/**
 * Sección: tarjetas de público ("¿A quiénes va dirigido este reto?", El método).
 *
 * Título centrado y grilla "bento" de tarjetas arena (2 a 6). Cada tarjeta
 * elige su ancho: pequeña / mediana / grande ocupan un porcentaje fijo del
 * contenedor (300 / 350 / 450 de 1110 en el Figma) y "resto" toma lo que
 * queda de su fila. Las filas se arman solas (ver audience.css).
 *
 * No lee ACF: la plantilla le pasa los datos por $args.
 *
 * Args:
 * - id            (string) id de la sección (ancla). Opcional.
 * - title         (string) Título (obligatorio). *asteriscos* = negrita.
 * - heading_level (int)    2–4. Las tarjetas van un nivel más abajo.
 * - items         (array)  array{title, text, width, figure} (ver components/audience-card.php).
 * - class         (string) Clases extra de la sección.
 *
 * @package oikos
 */

defined( 'ABSPATH' ) || exit;

$oikos_args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'id'            => '',
		'title'         => '',
		'heading_level' => 2,
		'items'         => array(),
		'class'         => '',
	)
);

$oikos_title = trim( (string) $oikos_args['title'] );

$oikos_items = array_values(
	array_filter(
		(array) $oikos_args['items'],
		static fn( $item ) => is_array( $item ) && '' !== trim( (string) ( $item['title'] ?? '' ) )
	)
);

if ( '' === $oikos_title || count( $oikos_items ) < 2 ) {
	return;
}

$oikos_level    = min( 4, max( 2, (int) $oikos_args['heading_level'] ) );
$oikos_title_id = wp_unique_id( 'oikos-audience-' );
?>
<section
	<?php echo '' !== $oikos_args['id'] ? 'id="' . esc_attr( $oikos_args['id'] ) . '"' : ''; ?>
	class="<?php echo esc_attr( trim( 'oikos-section oikos-audience ' . $oikos_args['class'] ) ); ?>"
	aria-labelledby="<?php echo esc_attr( $oikos_title_id ); ?>"
>
	<div class="oikos-container oikos-audience__inner">
		<?php
		printf(
			'<h%1$d id="%2$s" class="oikos-audience__heading oikos-text-heading">%3$s</h%1$d>',
			(int) $oikos_level,
			esc_attr( $oikos_title_id ),
			oikos_highlight_html( $oikos_title ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapa dentro del helper.
		);
		?>

		<div class="oikos-audience__cards">
			<ul class="oikos-audience__grid">
				<?php
				foreach ( $oikos_items as $oikos_item ) {
					get_template_part(
						'template-parts/components/audience-card',
						null,
						array(
							'title'         => (string) ( $oikos_item['title'] ?? '' ),
							'text'          => (string) ( $oikos_item['text'] ?? '' ),
							'width'         => (string) ( $oikos_item['width'] ?? 'fill' ),
							'figure'        => (int) ( $oikos_item['figure'] ?? 0 ),
							'heading_level' => $oikos_level + 1,
						)
					);
				}
				?>
			</ul>
		</div>
	</div>
</section>
