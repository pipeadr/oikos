<?php
/**
 * Sección: texto + formulario CF7 en dos columnas ("Vive El Método en
 * primicia"; reutilizable en Contacto).
 *
 * Título (Heading, saltos manuales visibles desde 768, *asteriscos* =
 * negrita) y texto a la izquierda; formulario a la derecha. Si el formulario
 * no existe (o CF7 no está activo), la sección no se imprime.
 *
 * No lee ACF: la plantilla le pasa los datos por $args.
 *
 * Args:
 * - id            (string) id de la sección (ancla; El método: 'formulario',
 *                          destino del botón del hero).
 * - title         (string) Título (obligatorio).
 * - text          (string) Texto bajo el título. Opcional.
 * - heading_level (int)    2–4.
 * - form_id       (int)    ID del formulario de Contact Form 7.
 * - form_class    (string) Clases extra del <form> (además de .oikos-form
 *                          .oikos-form--stacked).
 * - background    (string) 'cream' | 'topics' (radial arena abajo a la derecha).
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
		'text'          => '',
		'heading_level' => 2,
		'form_id'       => 0,
		'form_class'    => '',
		'background'    => 'cream',
		'class'         => '',
	)
);

$oikos_title   = trim( (string) $oikos_args['title'] );
$oikos_form_id = (int) $oikos_args['form_id'];

if (
	'' === $oikos_title
	|| $oikos_form_id <= 0
	|| ! shortcode_exists( 'contact-form-7' )
	|| 'wpcf7_contact_form' !== get_post_type( $oikos_form_id )
	|| 'publish' !== get_post_status( $oikos_form_id )
) {
	return;
}

$oikos_level    = min( 4, max( 2, (int) $oikos_args['heading_level'] ) );
$oikos_title_id = wp_unique_id( 'oikos-form-split-' );
$oikos_bg       = in_array( $oikos_args['background'], array( 'cream', 'topics' ), true ) ? $oikos_args['background'] : 'cream';
$oikos_text     = trim( (string) $oikos_args['text'] );

$oikos_form = do_shortcode(
	sprintf(
		'[contact-form-7 id="%1$d" html_class="%2$s" html_title="%3$s"]',
		$oikos_form_id,
		esc_attr( trim( 'oikos-form oikos-form--stacked ' . $oikos_args['form_class'] ) ),
		esc_attr( trim( (string) preg_replace( '/\s+/', ' ', wp_strip_all_tags( str_replace( '*', '', $oikos_title ) ) ) ) )
	)
);

if ( '' === trim( $oikos_form ) ) {
	return;
}

$oikos_classes = trim( 'oikos-section oikos-form-split oikos-form-split--bg-' . $oikos_bg . ' ' . $oikos_args['class'] );
?>
<section
	<?php echo '' !== $oikos_args['id'] ? 'id="' . esc_attr( $oikos_args['id'] ) . '"' : ''; ?>
	class="<?php echo esc_attr( $oikos_classes ); ?>"
	aria-labelledby="<?php echo esc_attr( $oikos_title_id ); ?>"
>
	<div class="oikos-container oikos-form-split__inner">
		<div class="oikos-form-split__intro">
			<?php
			printf(
				'<h%1$d id="%2$s" class="oikos-form-split__heading oikos-text-heading">%3$s</h%1$d>',
				(int) $oikos_level,
				esc_attr( $oikos_title_id ),
				oikos_title_lines_html( $oikos_title, 'oikos-form-split__break' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapa línea por línea.
			);
			?>

			<?php if ( '' !== $oikos_text ) : ?>
				<p class="oikos-form-split__text oikos-text-body oikos-text-secondary"><?php echo esc_html( $oikos_text ); ?></p>
			<?php endif; ?>
		</div>

		<div class="oikos-form-split__form">
			<?php echo $oikos_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML de Contact Form 7. ?>
		</div>
	</div>
</section>
