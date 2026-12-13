<?php
/**
 * Local area pages (/areas/{slug}/). Original copy, English / Spanish.
 * Add or remove cities here; services listed on each page come from
 * content-services.php.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;

return array(
	'miami'      => array(
		'name'  => 'Miami',
		'hoods' => array( 'Little Havana', 'Flagami', 'Westchester', 'Allapattah', 'Brickell', 'Coral Way' ),
		'focus' => array( 'health-insurance', 'medicare', 'primary-care', 'employer-benefits' ),
		'en'    => 'From Little Havana to Westchester, we help Miami families find coverage that fits their budget and get the care they need, close to home.',
		'es'    => 'De la Pequeña Habana a Westchester, ayudamos a las familias de Miami a encontrar cobertura a su medida y a recibir la atención que necesitan, cerca de casa.',
	),
	'hialeah'    => array(
		'name'  => 'Hialeah',
		'hoods' => array( 'Hialeah Gardens', 'Palm Springs North', 'Country Club', 'Miami Lakes', 'Westland' ),
		'focus' => array( 'health-insurance', 'medicare', 'dental-vision', 'preventive-screenings' ),
		'en'    => 'Hialeah is one of the most Spanish-speaking cities in the country. We serve its families and seniors in their language, with patience and clear answers.',
		'es'    => 'Hialeah es una de las ciudades donde más se habla español en el país. Atendemos a sus familias y adultos mayores en su idioma, con paciencia y respuestas claras.',
	),
	'doral'      => array(
		'name'  => 'Doral',
		'hoods' => array( 'Downtown Doral', 'Doral Isles', 'Fontainebleau', 'Sweetwater', 'Medley' ),
		'focus' => array( 'employer-benefits', 'health-insurance', 'life-insurance', 'telehealth' ),
		'en'    => 'Doral is home to thousands of small businesses and growing families. We design employee benefits and individual plans that keep up with you.',
		'es'    => 'Doral es hogar de miles de pequeñas empresas y familias en crecimiento. Diseñamos beneficios para empleados y planes individuales que van a su ritmo.',
	),
	'kendall'    => array(
		'name'  => 'Kendall',
		'hoods' => array( 'The Crossings', 'Kendale Lakes', 'Three Lakes', 'Pinecrest', 'Olympia Heights' ),
		'focus' => array( 'health-insurance', 'medicare', 'primary-care', 'life-insurance' ),
		'en'    => 'Busy Kendall households need simple answers. We compare plans for you and coordinate care so you can focus on what matters.',
		'es'    => 'Los hogares de Kendall tienen el tiempo contado. Comparamos los planes por usted y coordinamos su atención para que se enfoque en lo importante.',
	),
	'homestead'  => array(
		'name'  => 'Homestead',
		'hoods' => array( 'Florida City', 'Redland', 'Naranja', 'Leisure City', 'Princeton' ),
		'focus' => array( 'health-insurance', 'telehealth', 'medicare', 'preventive-screenings' ),
		'en'    => 'In South Dade, distance should not stand between you and good care. Meet us by phone or video and see a provider without the long drive.',
		'es'    => 'En el sur de Miami-Dade, la distancia no debe separarle de una buena atención. Hablemos por teléfono o video y vea a un proveedor sin manejar tanto.',
	),
	'miami-gardens' => array(
		'name'  => 'Miami Gardens',
		'hoods' => array( 'Carol City', 'Norland', 'Opa-locka', 'North Miami Beach', 'Golden Glades' ),
		'focus' => array( 'health-insurance', 'medicare', 'primary-care', 'dental-vision' ),
		'en'    => 'We help Miami Gardens families understand their options, use their benefits and stay on top of preventive care, all year long.',
		'es'    => 'Ayudamos a las familias de Miami Gardens a entender sus opciones, aprovechar sus beneficios y mantenerse al día con su cuidado preventivo, todo el año.',
	),
);
