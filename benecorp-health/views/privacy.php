<?php
/**
 * Privacy policy.
 *
 * Starting text only: have it reviewed by your compliance advisor before launch.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;
get_header();
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'  => bc_t( 'privacy_title' ),
		'crumbs' => array( array( bc_t( 'privacy_title' ) ) ),
	)
);

$sections = array(
	'en' => array(
		array( 'Information we collect', 'When you contact us through this website we collect only the information you choose to give us: your name, phone number, email, preferred language, the service you are interested in and any message you write. We ask you not to send medical information through the website.' ),
		array( 'How we use it', 'We use your information to answer your request, schedule consultations, compare insurance options for you and provide the services you ask for. We do not sell your personal information.' ),
		array( 'Health information', 'Any health information you share with us during a consultation or as a patient is handled according to applicable federal and state privacy laws, including HIPAA where it applies, and is only used to provide your care or coverage.' ),
		array( 'Sharing', 'With your permission, we share the information needed to request quotes or enroll you with insurance carriers or government programs. We may also share information when required by law.' ),
		array( 'Cookies', 'This website uses a small cookie to remember your preferred language. If analytics tools are added in the future, this policy will be updated.' ),
		array( 'Your choices', 'You may ask us at any time to access, correct or delete the personal information you sent through this website, or to stop contacting you, by calling or emailing us.' ),
	),
	'es' => array(
		array( 'Información que recopilamos', 'Cuando nos contacta a través de este sitio recopilamos solo la información que usted decide darnos: su nombre, teléfono, correo, idioma preferido, el servicio que le interesa y cualquier mensaje que escriba. Le pedimos no enviar información médica a través del sitio.' ),
		array( 'Cómo la usamos', 'Usamos su información para responder su solicitud, agendar consultas, comparar opciones de seguro para usted y brindar los servicios que pida. No vendemos su información personal.' ),
		array( 'Información de salud', 'Cualquier información de salud que comparta con nosotros en una consulta o como paciente se maneja de acuerdo con las leyes federales y estatales de privacidad aplicables, incluida HIPAA cuando corresponda, y solo se usa para brindarle atención o cobertura.' ),
		array( 'Con quién la compartimos', 'Con su permiso, compartimos la información necesaria para solicitar cotizaciones o inscribirle con aseguradoras o programas del gobierno. También podemos compartirla cuando la ley lo exija.' ),
		array( 'Cookies', 'Este sitio usa una pequeña cookie para recordar su idioma preferido. Si en el futuro se agregan herramientas de analítica, actualizaremos esta política.' ),
		array( 'Sus opciones', 'Puede pedirnos en cualquier momento acceder, corregir o eliminar la información personal que nos envió por este sitio, o que dejemos de contactarle, llamándonos o escribiéndonos.' ),
	),
);
?>
<section class="section">
	<div class="container prose">
		<?php foreach ( $sections[ bc_lang() ] as $s ) : ?>
			<h2><?php echo esc_html( $s[0] ); ?></h2>
			<p><?php echo esc_html( $s[1] ); ?></p>
		<?php endforeach; ?>
		<h2><?php bc_e( 'nav_contact' ); ?></h2>
		<p><a href="<?php echo esc_url( bc_tel() ); ?>"><?php echo esc_html( bc_opt( 'phone' ) ); ?></a><?php echo bc_opt( 'email' ) ? ' · <a href="mailto:' . esc_attr( bc_opt( 'email' ) ) . '">' . esc_html( bc_opt( 'email' ) ) . '</a>' : ''; ?></p>
	</div>
</section>
<?php
get_footer();
