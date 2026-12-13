<?php
/**
 * Service catalogue (English / Spanish).
 *
 * Each service has a category ("coverage" = insurance we broker,
 * "care" = health services we provide), an icon key and the copy
 * for both languages. Edit the text here to change what the site says.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;

return array(

	/* ------------------------------------------------------------------
	 * COVERAGE (insurance brokerage)
	 * ---------------------------------------------------------------- */

	'health-insurance' => array(
		'category' => 'coverage',
		'icon'     => 'shield-heart',
		'en'       => array(
			'name'     => 'Individual & Family Health Insurance',
			'short'    => 'Marketplace (ACA) and private plans compared side by side, so you choose with confidence.',
			'headline' => 'Health coverage that fits your life and your budget',
			'intro'    => array(
				'Choosing a health plan should not feel like reading a contract in a foreign language. Premiums, deductibles, networks and prescriptions all interact, and the cheapest plan on paper is rarely the cheapest plan in real life.',
				'We sit on your side of the table. We compare Marketplace (ACA) and private options from multiple carriers, check that your doctors and medications are covered, and help you apply for every subsidy you qualify for.',
			),
			'why'      => array(
				'Stop guessing between dozens of plans with similar names.',
				'Find out if you qualify for premium tax credits or cost-sharing reductions.',
				'Keep the doctors, specialists and hospitals you already trust.',
				'Understand your real yearly cost, not just the monthly premium.',
				'Get help year-round, not only during Open Enrollment.',
			),
			'includes' => array(
				array( 'Needs review', 'A short conversation about your household, health needs, doctors and budget.' ),
				array( 'Plan comparison', 'Bronze, Silver, Gold and private options laid out in plain language.' ),
				array( 'Subsidy check', 'We estimate your tax credits and help you report income correctly.' ),
				array( 'Network & Rx check', 'We confirm your providers and prescriptions before you enroll.' ),
				array( 'Enrollment support', 'We complete the application with you and follow up until you are active.' ),
				array( 'Year-round service', 'Life changes, claims questions, ID cards and renewals: one call away.' ),
			),
			'faq'      => array(
				array( 'When can I enroll?', 'Open Enrollment runs every fall. Outside of it, you can enroll after a qualifying life event such as moving, losing other coverage, marriage or having a baby. Call us and we will check your options.' ),
				array( 'Does your help cost extra?', 'No. Our guidance is free for individuals and families; we are paid by the insurance companies, and the premium is the same as buying directly.' ),
				array( 'Can you help if I am self-employed?', 'Absolutely. Freelancers, contractors and small business owners are a big part of the families we serve.' ),
			),
		),
		'es'       => array(
			'name'     => 'Seguro médico individual y familiar',
			'short'    => 'Planes del Mercado (ACA) y privados comparados lado a lado, para que elija con seguridad.',
			'headline' => 'Una cobertura de salud a la medida de su vida y su presupuesto',
			'intro'    => array(
				'Elegir un plan de salud no debería sentirse como leer un contrato en otro idioma. Primas, deducibles, redes y medicamentos se combinan entre sí, y el plan más barato en papel rara vez es el más barato en la vida real.',
				'Nosotros nos sentamos de su lado de la mesa. Comparamos opciones del Mercado (ACA) y privadas de varias aseguradoras, verificamos que sus médicos y medicamentos estén cubiertos y le ayudamos a solicitar todos los subsidios a los que tenga derecho.',
			),
			'why'      => array(
				'Deje de adivinar entre decenas de planes con nombres parecidos.',
				'Sepa si califica para créditos fiscales o reducciones de costos compartidos.',
				'Conserve los médicos, especialistas y hospitales en los que ya confía.',
				'Conozca su costo real del año, no solo la prima mensual.',
				'Reciba ayuda todo el año, no solo durante la Inscripción Abierta.',
			),
			'includes' => array(
				array( 'Revisión de necesidades', 'Una conversación breve sobre su hogar, su salud, sus médicos y su presupuesto.' ),
				array( 'Comparación de planes', 'Opciones Bronce, Plata, Oro y privadas explicadas en lenguaje sencillo.' ),
				array( 'Cálculo de subsidios', 'Estimamos sus créditos fiscales y le ayudamos a declarar sus ingresos correctamente.' ),
				array( 'Red y medicamentos', 'Confirmamos sus proveedores y recetas antes de que se inscriba.' ),
				array( 'Apoyo en la inscripción', 'Completamos la solicitud con usted y damos seguimiento hasta que esté activo.' ),
				array( 'Servicio todo el año', 'Cambios de vida, reclamaciones, tarjetas y renovaciones: a una llamada.' ),
			),
			'faq'      => array(
				array( '¿Cuándo me puedo inscribir?', 'La Inscripción Abierta es cada otoño. Fuera de ese período puede inscribirse tras un evento de vida que califique, como mudarse, perder otra cobertura, casarse o tener un bebé. Llámenos y revisamos sus opciones.' ),
				array( '¿Su ayuda tiene un costo adicional?', 'No. Nuestra asesoría es gratuita para personas y familias; nos pagan las aseguradoras y la prima es la misma que si compra directamente.' ),
				array( '¿Pueden ayudarme si trabajo por cuenta propia?', 'Por supuesto. Trabajadores independientes, contratistas y dueños de pequeños negocios son una gran parte de las familias que atendemos.' ),
			),
		),
	),

	'medicare' => array(
		'category' => 'coverage',
		'icon'     => 'medicare',
		'en'       => array(
			'name'     => 'Medicare Plans',
			'short'    => 'Turning 65 or reviewing your plan? We explain Advantage, Supplement and Part D in plain words.',
			'headline' => 'Medicare, explained clearly and chosen wisely',
			'intro'    => array(
				'Medicare has parts, letters, deadlines and penalties, and the mail starts arriving months before your 65th birthday. It is easy to feel pressured into a decision you do not fully understand.',
				'We slow it down. We review how you use healthcare today, the doctors you want to keep and the medications you take, and then compare Medicare Advantage, Medicare Supplement (Medigap) and Part D options that fit.',
			),
			'why'      => array(
				'Avoid late-enrollment penalties that last a lifetime.',
				'Understand the real difference between Advantage and Supplement plans.',
				'Make sure your prescriptions are on the plan\'s formulary.',
				'Review your plan every year as benefits and costs change.',
				'Get help in English or Spanish, at home or by phone.',
			),
			'includes' => array(
				array( 'Medicare 101 session', 'Parts A, B, C and D explained with your own situation as the example.' ),
				array( 'Timeline check', 'Your enrollment windows and deadlines, written down for you.' ),
				array( 'Plan comparison', 'Advantage, Supplement and Part D options available in your area.' ),
				array( 'Doctor & Rx review', 'We check networks and drug costs before you decide.' ),
				array( 'Enrollment', 'We help you complete the application and confirm it was accepted.' ),
				array( 'Annual review', 'Each fall we look at your plan again during the Annual Enrollment Period.' ),
			),
			'faq'      => array(
				array( 'When should I start looking at Medicare?', 'About three months before the month you turn 65. Your Initial Enrollment Period lasts seven months around your birthday month.' ),
				array( 'I am still working at 65. Do I need Medicare?', 'It depends on the size of your employer and your current coverage. We will review it with you so you avoid penalties.' ),
				array( 'Can I change my plan later?', 'Yes, during specific enrollment periods each year. We will remind you when it is time to review.' ),
			),
		),
		'es'       => array(
			'name'     => 'Planes de Medicare',
			'short'    => '¿Cumple 65 o quiere revisar su plan? Le explicamos Advantage, Suplemento y Parte D con palabras simples.',
			'headline' => 'Medicare explicado con claridad y elegido con inteligencia',
			'intro'    => array(
				'Medicare tiene partes, letras, fechas límite y penalidades, y el correo empieza a llegar meses antes de cumplir 65 años. Es fácil sentirse presionado a tomar una decisión que no se entiende del todo.',
				'Nosotros vamos con calma. Revisamos cómo usa los servicios de salud hoy, los médicos que quiere conservar y los medicamentos que toma, y luego comparamos opciones de Medicare Advantage, Suplemento (Medigap) y Parte D que se ajusten a usted.',
			),
			'why'      => array(
				'Evite penalidades por inscripción tardía que duran toda la vida.',
				'Entienda la diferencia real entre planes Advantage y Suplemento.',
				'Asegúrese de que sus recetas estén en el formulario del plan.',
				'Revise su plan cada año, porque los beneficios y costos cambian.',
				'Reciba ayuda en español o en inglés, en persona o por teléfono.',
			),
			'includes' => array(
				array( 'Medicare paso a paso', 'Las Partes A, B, C y D explicadas con su propia situación como ejemplo.' ),
				array( 'Revisión de fechas', 'Sus períodos de inscripción y fechas límite, por escrito.' ),
				array( 'Comparación de planes', 'Opciones Advantage, Suplemento y Parte D disponibles en su zona.' ),
				array( 'Médicos y recetas', 'Verificamos redes y costos de medicamentos antes de decidir.' ),
				array( 'Inscripción', 'Le ayudamos a completar la solicitud y confirmamos que fue aceptada.' ),
				array( 'Revisión anual', 'Cada otoño revisamos su plan durante el Período Anual de Inscripción.' ),
			),
			'faq'      => array(
				array( '¿Cuándo debo empezar a ver Medicare?', 'Unos tres meses antes del mes en que cumple 65. Su Período de Inscripción Inicial dura siete meses alrededor del mes de su cumpleaños.' ),
				array( 'Sigo trabajando a los 65. ¿Necesito Medicare?', 'Depende del tamaño de su empleador y de su cobertura actual. Lo revisamos juntos para que evite penalidades.' ),
				array( '¿Puedo cambiar de plan después?', 'Sí, durante períodos específicos cada año. Le avisaremos cuando sea momento de revisarlo.' ),
			),
		),
	),

	'employer-benefits' => array(
		'category' => 'coverage',
		'icon'     => 'briefcase',
		'en'       => array(
			'name'     => 'Group Health & Employee Benefits',
			'short'    => 'Benefits packages that help small and mid-size businesses attract and keep great people.',
			'headline' => 'Benefits that work as hard as your team does',
			'intro'    => array(
				'For a growing business, benefits are one of the biggest expenses and one of the strongest reasons people choose to stay. Getting them right is both a financial and a people decision.',
				'We design group health, dental, vision and life programs around your budget and your workforce, handle the carrier quotes and renewals, and support your employees directly, in English and Spanish.',
			),
			'why'      => array(
				'Compete for talent with a professional benefits package.',
				'Control costs with the right mix of employer and employee contributions.',
				'Explore alternatives such as ICHRA and level-funded plans.',
				'Free your HR team from enrollment and claims questions.',
				'Stay compliant with notices and reporting requirements.',
			),
			'includes' => array(
				array( 'Benefits strategy', 'A plan built around your budget, industry and team.' ),
				array( 'Market quotes', 'Group options from several carriers compared clearly.' ),
				array( 'Employee enrollment', 'Bilingual meetings and one-on-one help for your staff.' ),
				array( 'Renewal management', 'We negotiate and review alternatives every year.' ),
				array( 'Ongoing support', 'A direct line for your employees\' coverage questions.' ),
				array( 'Compliance guidance', 'Reminders about required notices and filings.' ),
			),
			'faq'      => array(
				array( 'How many employees do I need for a group plan?', 'In many cases, group coverage is available starting with one or two employees besides the owner. Requirements vary by carrier and state.' ),
				array( 'Do I have to pay for all of it?', 'No. Most carriers require a minimum employer contribution; we help you find a split that works for both sides.' ),
				array( 'Can you take over our current plan?', 'Yes. We can be appointed as your broker of record and support your existing plan until the next renewal.' ),
			),
		),
		'es'       => array(
			'name'     => 'Seguro de salud grupal y beneficios para empleados',
			'short'    => 'Paquetes de beneficios que ayudan a pequeñas y medianas empresas a atraer y retener talento.',
			'headline' => 'Beneficios que trabajan tan duro como su equipo',
			'intro'    => array(
				'Para una empresa en crecimiento, los beneficios son uno de los gastos más grandes y una de las razones más fuertes por las que las personas deciden quedarse. Hacerlo bien es una decisión financiera y humana.',
				'Diseñamos programas grupales de salud, dental, visión y vida según su presupuesto y su personal, nos encargamos de las cotizaciones y renovaciones, y atendemos directamente a sus empleados, en español e inglés.',
			),
			'why'      => array(
				'Compita por talento con un paquete de beneficios profesional.',
				'Controle los costos con la combinación adecuada de aportes.',
				'Explore alternativas como ICHRA y planes de financiamiento nivelado.',
				'Libere a su equipo de Recursos Humanos de preguntas de inscripción y reclamaciones.',
				'Cumpla con los avisos y reportes requeridos.',
			),
			'includes' => array(
				array( 'Estrategia de beneficios', 'Un plan pensado para su presupuesto, su industria y su equipo.' ),
				array( 'Cotizaciones del mercado', 'Opciones grupales de varias aseguradoras comparadas con claridad.' ),
				array( 'Inscripción de empleados', 'Reuniones bilingües y ayuda individual para su personal.' ),
				array( 'Gestión de renovaciones', 'Negociamos y revisamos alternativas cada año.' ),
				array( 'Soporte continuo', 'Una línea directa para las dudas de cobertura de sus empleados.' ),
				array( 'Orientación de cumplimiento', 'Recordatorios de avisos y declaraciones obligatorias.' ),
			),
			'faq'      => array(
				array( '¿Cuántos empleados necesito para un plan grupal?', 'En muchos casos la cobertura grupal está disponible desde uno o dos empleados además del dueño. Los requisitos varían según la aseguradora y el estado.' ),
				array( '¿Tengo que pagarlo todo?', 'No. La mayoría de las aseguradoras piden un aporte mínimo del empleador; le ayudamos a encontrar una división que funcione para ambas partes.' ),
				array( '¿Pueden encargarse de nuestro plan actual?', 'Sí. Podemos ser nombrados su corredor oficial y atender su plan actual hasta la próxima renovación.' ),
			),
		),
	),

	'dental-vision' => array(
		'category' => 'coverage',
		'icon'     => 'smile',
		'en'       => array(
			'name'     => 'Dental & Vision',
			'short'    => 'Affordable plans for cleanings, fillings, eye exams and glasses for the whole family.',
			'headline' => 'Healthy smiles and clear vision, without surprise bills',
			'intro'    => array(
				'Most medical plans for adults do not include routine dental or vision care, and an unexpected crown or a new pair of glasses can strain any budget.',
				'We help you add stand-alone dental and vision coverage, or bundle it with your health or Medicare plan, so preventive care stays simple and affordable.',
			),
			'why'      => array(
				'Cover cleanings and exams, often at no extra cost.',
				'Reduce the cost of fillings, crowns and orthodontics.',
				'Get yearly eye exams plus allowances for glasses or contacts.',
				'Choose plans with large provider networks near you.',
				'Bundle coverage for the whole family.',
			),
			'includes' => array(
				array( 'Coverage review', 'We look at what your current plan already includes.' ),
				array( 'Dental options', 'PPO and HMO dental plans compared by network and benefits.' ),
				array( 'Vision options', 'Exams, frames and lenses: what each plan really covers.' ),
				array( 'Waiting periods', 'Clear answers on when major services start being covered.' ),
				array( 'Enrollment', 'Simple, fast enrollment with digital ID cards.' ),
				array( 'Ongoing help', 'Support finding providers and understanding bills.' ),
			),
			'faq'      => array(
				array( 'Can I buy dental and vision without a health plan?', 'Yes. Stand-alone dental and vision plans are available for individuals and families.' ),
				array( 'Are there waiting periods?', 'Some dental plans have waiting periods for major services. Preventive care is usually covered from the start. We will point out the differences.' ),
				array( 'Is orthodontics covered?', 'Some plans include orthodontic benefits, especially for children. We can filter for them.' ),
			),
		),
		'es'       => array(
			'name'     => 'Dental y visión',
			'short'    => 'Planes accesibles para limpiezas, empastes, exámenes de la vista y lentes para toda la familia.',
			'headline' => 'Sonrisas sanas y buena visión, sin facturas sorpresa',
			'intro'    => array(
				'La mayoría de los planes médicos para adultos no incluyen atención dental ni de la vista de rutina, y una corona inesperada o unos lentes nuevos pueden afectar cualquier presupuesto.',
				'Le ayudamos a agregar cobertura dental y de visión por separado, o a combinarla con su plan de salud o de Medicare, para que la prevención sea simple y accesible.',
			),
			'why'      => array(
				'Cubra limpiezas y exámenes, a menudo sin costo adicional.',
				'Reduzca el costo de empastes, coronas y ortodoncia.',
				'Reciba un examen de la vista anual y un monto para lentes o contactos.',
				'Elija planes con redes amplias de proveedores cerca de usted.',
				'Combine la cobertura para toda la familia.',
			),
			'includes' => array(
				array( 'Revisión de cobertura', 'Vemos qué incluye ya su plan actual.' ),
				array( 'Opciones dentales', 'Planes dentales PPO y HMO comparados por red y beneficios.' ),
				array( 'Opciones de visión', 'Exámenes, monturas y lentes: lo que cubre de verdad cada plan.' ),
				array( 'Períodos de espera', 'Respuestas claras sobre cuándo empiezan a cubrirse los servicios mayores.' ),
				array( 'Inscripción', 'Inscripción rápida y sencilla, con tarjetas digitales.' ),
				array( 'Ayuda continua', 'Apoyo para encontrar proveedores y entender las facturas.' ),
			),
			'faq'      => array(
				array( '¿Puedo comprar dental y visión sin un plan de salud?', 'Sí. Existen planes dentales y de visión independientes para personas y familias.' ),
				array( '¿Hay períodos de espera?', 'Algunos planes dentales tienen períodos de espera para servicios mayores. La prevención suele estar cubierta desde el inicio. Le señalaremos las diferencias.' ),
				array( '¿Cubren ortodoncia?', 'Algunos planes incluyen beneficios de ortodoncia, sobre todo para niños. Podemos filtrar por ellos.' ),
			),
		),
	),

	'life-insurance' => array(
		'category' => 'coverage',
		'icon'     => 'umbrella',
		'en'       => array(
			'name'     => 'Life Insurance',
			'short'    => 'Term and permanent coverage that protects the people who depend on you.',
			'headline' => 'Protect the people who count on you',
			'intro'    => array(
				'Life insurance is not really about you; it is about making sure your family can keep their home, pay for school and stay on their feet if something happens.',
				'We help you calculate how much coverage you actually need and compare term, whole and universal life options from trusted carriers, including policies with living benefits.',
			),
			'why'      => array(
				'Replace your income for the years your family needs it most.',
				'Pay off a mortgage or debts so they are not left behind.',
				'Fund your children\'s education.',
				'Cover final expenses with dignity.',
				'Lock in lower rates while you are young and healthy.',
			),
			'includes' => array(
				array( 'Needs calculation', 'A clear estimate of how much protection makes sense.' ),
				array( 'Term vs. permanent', 'Pros and cons explained with real numbers.' ),
				array( 'Carrier comparison', 'Quotes from several highly rated companies.' ),
				array( 'Living benefits', 'Options that pay out if you face a serious illness.' ),
				array( 'Application support', 'We guide you through underwriting step by step.' ),
				array( 'Periodic review', 'We revisit coverage after big life events.' ),
			),
			'faq'      => array(
				array( 'How much life insurance do I need?', 'A common starting point is several years of income plus debts and future goals such as college. We tailor the number to your family.' ),
				array( 'Do I need a medical exam?', 'Not always. Many policies offer simplified or accelerated underwriting with no exam.' ),
				array( 'Is the life insurance from my job enough?', 'Often it is not, and it usually ends when you leave the job. A personal policy stays with you.' ),
			),
		),
		'es'       => array(
			'name'     => 'Seguro de vida',
			'short'    => 'Cobertura temporal y permanente que protege a quienes dependen de usted.',
			'headline' => 'Proteja a quienes cuentan con usted',
			'intro'    => array(
				'El seguro de vida no se trata realmente de usted; se trata de asegurar que su familia pueda conservar su hogar, pagar los estudios y salir adelante si algo sucede.',
				'Le ayudamos a calcular cuánta cobertura necesita de verdad y a comparar opciones de vida temporal, entera y universal de aseguradoras confiables, incluidas pólizas con beneficios en vida.',
			),
			'why'      => array(
				'Reemplace sus ingresos durante los años en que su familia más los necesita.',
				'Pague una hipoteca o deudas para no dejarlas atrás.',
				'Financie la educación de sus hijos.',
				'Cubra los gastos finales con dignidad.',
				'Asegure tarifas más bajas mientras es joven y saludable.',
			),
			'includes' => array(
				array( 'Cálculo de necesidades', 'Una estimación clara de cuánta protección tiene sentido.' ),
				array( 'Temporal o permanente', 'Ventajas y desventajas explicadas con números reales.' ),
				array( 'Comparación de aseguradoras', 'Cotizaciones de varias compañías con alta calificación.' ),
				array( 'Beneficios en vida', 'Opciones que pagan si enfrenta una enfermedad grave.' ),
				array( 'Apoyo en la solicitud', 'Le acompañamos paso a paso en la evaluación.' ),
				array( 'Revisión periódica', 'Revisamos la cobertura después de cambios importantes.' ),
			),
			'faq'      => array(
				array( '¿Cuánto seguro de vida necesito?', 'Un punto de partida común es varios años de ingresos más deudas y metas futuras como la universidad. Ajustamos la cifra a su familia.' ),
				array( '¿Necesito un examen médico?', 'No siempre. Muchas pólizas ofrecen una evaluación simplificada o acelerada sin examen.' ),
				array( '¿Basta con el seguro de vida de mi trabajo?', 'Con frecuencia no, y suele terminar al dejar el empleo. Una póliza personal se queda con usted.' ),
			),
		),
	),

	/* ------------------------------------------------------------------
	 * CARE (health services provided directly)
	 * ---------------------------------------------------------------- */

	'primary-care' => array(
		'category' => 'care',
		'icon'     => 'stethoscope',
		'en'       => array(
			'name'     => 'Primary Care & Wellness Visits',
			'short'    => 'Check-ups, physicals and everyday care with a team that knows you by name.',
			'headline' => 'A care team that knows you, not just your chart',
			'intro'    => array(
				'Good health starts with a relationship: someone who knows your history, listens to your concerns and helps you stay ahead of problems instead of reacting to them.',
				'Our primary care services cover annual wellness visits, physicals, sick visits and follow-ups, and because we also understand insurance, we help you use your benefits so care stays affordable.',
			),
			'why'      => array(
				'Catch health issues early, when they are easier to treat.',
				'Have one trusted place for everyday medical needs.',
				'Get school, sports and work physicals done quickly.',
				'Receive care in English or Spanish.',
				'Know what your visit will cost before you come in.',
			),
			'includes' => array(
				array( 'Annual wellness visit', 'A full review of your health, history and goals.' ),
				array( 'Physicals', 'School, sports, employment and pre-operative exams.' ),
				array( 'Sick visits', 'Colds, infections, aches and other everyday concerns.' ),
				array( 'Medication management', 'Prescription reviews and refills.' ),
				array( 'Referrals', 'Coordination with specialists when you need them.' ),
				array( 'Benefits guidance', 'Help understanding what your plan covers.' ),
			),
			'faq'      => array(
				array( 'Do you accept my insurance?', 'We work with many plans and can also help you find coverage if you do not have it. Call us to verify before your visit.' ),
				array( 'Can I come in without insurance?', 'Yes. Ask us about our self-pay options, and we can review whether you qualify for affordable coverage.' ),
				array( 'How do I book an appointment?', 'Call, send a WhatsApp message or use the contact form and we will confirm a time with you.' ),
			),
		),
		'es'       => array(
			'name'     => 'Atención primaria y chequeos',
			'short'    => 'Chequeos, exámenes físicos y atención diaria con un equipo que le conoce por su nombre.',
			'headline' => 'Un equipo de salud que le conoce a usted, no solo su expediente',
			'intro'    => array(
				'La buena salud empieza con una relación: alguien que conoce su historia, escucha sus preocupaciones y le ayuda a anticiparse a los problemas en lugar de reaccionar ante ellos.',
				'Nuestros servicios de atención primaria incluyen chequeos anuales, exámenes físicos, consultas por enfermedad y seguimientos. Y como también entendemos los seguros, le ayudamos a aprovechar sus beneficios para que la atención siga siendo accesible.',
			),
			'why'      => array(
				'Detecte problemas de salud a tiempo, cuando son más fáciles de tratar.',
				'Tenga un lugar de confianza para sus necesidades médicas diarias.',
				'Obtenga exámenes físicos escolares, deportivos y laborales rápidamente.',
				'Reciba atención en español o en inglés.',
				'Sepa cuánto costará su visita antes de llegar.',
			),
			'includes' => array(
				array( 'Chequeo anual', 'Una revisión completa de su salud, historia y metas.' ),
				array( 'Exámenes físicos', 'Escolares, deportivos, laborales y preoperatorios.' ),
				array( 'Consultas por enfermedad', 'Resfriados, infecciones, dolores y otras molestias comunes.' ),
				array( 'Manejo de medicamentos', 'Revisión y renovación de recetas.' ),
				array( 'Referidos', 'Coordinación con especialistas cuando los necesite.' ),
				array( 'Orientación de beneficios', 'Ayuda para entender lo que cubre su plan.' ),
			),
			'faq'      => array(
				array( '¿Aceptan mi seguro?', 'Trabajamos con muchos planes y también podemos ayudarle a conseguir cobertura si no la tiene. Llámenos para verificarlo antes de su visita.' ),
				array( '¿Puedo ir sin seguro?', 'Sí. Pregúntenos por las opciones de pago directo, y revisamos si califica para una cobertura accesible.' ),
				array( '¿Cómo hago una cita?', 'Llame, escríbanos por WhatsApp o use el formulario de contacto y le confirmamos un horario.' ),
			),
		),
	),

	'telehealth' => array(
		'category' => 'care',
		'icon'     => 'video',
		'en'       => array(
			'name'     => 'Telehealth Consultations',
			'short'    => 'See a licensed provider from home by video for common conditions and follow-ups.',
			'headline' => 'Care from your couch, when you need it',
			'intro'    => array(
				'Not every health concern requires a trip to the clinic. Taking time off work, arranging childcare and sitting in a waiting room add up quickly.',
				'With telehealth you connect by secure video with a licensed provider for common conditions, prescription refills, follow-ups and lab result reviews, using your phone or computer.',
			),
			'why'      => array(
				'Skip the commute and the waiting room.',
				'Get answers quickly for everyday conditions.',
				'Follow up on treatment without missing work.',
				'Review lab results with a provider from home.',
				'Consult in English or Spanish.',
			),
			'includes' => array(
				array( 'Video visits', 'Secure, private consultations from any device.' ),
				array( 'Common conditions', 'Allergies, colds, minor infections, skin concerns and more.' ),
				array( 'Prescriptions', 'New prescriptions and refills when appropriate.' ),
				array( 'Follow-ups', 'Check-ins after an in-person visit or new treatment.' ),
				array( 'Results review', 'Lab and screening results explained clearly.' ),
				array( 'Next steps', 'In-person or specialist referral if you need it.' ),
			),
			'faq'      => array(
				array( 'What do I need for a video visit?', 'A smartphone, tablet or computer with a camera and a stable internet connection. We will send you a link.' ),
				array( 'Is telehealth covered by insurance?', 'Many plans cover telehealth visits. We will check your benefits before the consultation.' ),
				array( 'When is telehealth not the right choice?', 'For emergencies such as chest pain, difficulty breathing or serious injuries, call 911 or go to the nearest emergency room.' ),
			),
		),
		'es'       => array(
			'name'     => 'Consultas por telemedicina',
			'short'    => 'Consulte a un proveedor con licencia por video desde casa para condiciones comunes y seguimientos.',
			'headline' => 'Atención desde su sofá, cuando la necesita',
			'intro'    => array(
				'No toda preocupación de salud requiere ir a la clínica. Pedir permiso en el trabajo, buscar quién cuide a los niños y esperar en una sala se acumula rápido.',
				'Con la telemedicina se conecta por video seguro con un proveedor con licencia para condiciones comunes, renovación de recetas, seguimientos y revisión de resultados, desde su teléfono o computadora.',
			),
			'why'      => array(
				'Evite el traslado y la sala de espera.',
				'Obtenga respuestas rápidas para condiciones cotidianas.',
				'Dé seguimiento a su tratamiento sin faltar al trabajo.',
				'Revise sus resultados de laboratorio desde casa.',
				'Consulte en español o en inglés.',
			),
			'includes' => array(
				array( 'Consultas por video', 'Consultas seguras y privadas desde cualquier dispositivo.' ),
				array( 'Condiciones comunes', 'Alergias, resfriados, infecciones leves, problemas de la piel y más.' ),
				array( 'Recetas', 'Recetas nuevas y renovaciones cuando corresponda.' ),
				array( 'Seguimientos', 'Controles después de una visita presencial o un tratamiento nuevo.' ),
				array( 'Revisión de resultados', 'Resultados de laboratorio y pruebas explicados con claridad.' ),
				array( 'Siguientes pasos', 'Referido presencial o a especialista si lo necesita.' ),
			),
			'faq'      => array(
				array( '¿Qué necesito para una consulta por video?', 'Un teléfono inteligente, tableta o computadora con cámara y una conexión estable a internet. Le enviaremos un enlace.' ),
				array( '¿El seguro cubre la telemedicina?', 'Muchos planes la cubren. Revisaremos sus beneficios antes de la consulta.' ),
				array( '¿Cuándo no es adecuada la telemedicina?', 'Ante emergencias como dolor de pecho, dificultad para respirar o lesiones graves, llame al 911 o acuda a la sala de emergencias más cercana.' ),
			),
		),
	),

	'preventive-screenings' => array(
		'category' => 'care',
		'icon'     => 'clipboard',
		'en'       => array(
			'name'     => 'Preventive Screenings & Lab Work',
			'short'    => 'Blood work, screenings and health checks that keep you a step ahead.',
			'headline' => 'Know your numbers, protect your future',
			'intro'    => array(
				'Many serious conditions, from diabetes to high blood pressure, develop silently for years. Regular screenings turn unknowns into numbers you and your provider can act on.',
				'We coordinate the right preventive screenings and lab work for your age and risk factors, and we make sure you understand your results and what to do next.',
			),
			'why'      => array(
				'Detect conditions before symptoms appear.',
				'Track cholesterol, blood sugar and blood pressure over time.',
				'Use preventive benefits that many plans cover at no cost.',
				'Get results explained in plain language.',
				'Build a personal plan to stay healthy.',
			),
			'includes' => array(
				array( 'Routine blood work', 'Complete panels, cholesterol, glucose and more.' ),
				array( 'Blood pressure checks', 'Regular monitoring and guidance.' ),
				array( 'Age-based screenings', 'Recommendations based on national preventive guidelines.' ),
				array( 'Diabetes screening', 'A1C testing and follow-up when needed.' ),
				array( 'Results consultation', 'A provider reviews your results with you.' ),
				array( 'Wellness plan', 'Practical next steps for nutrition, activity and follow-up.' ),
			),
			'faq'      => array(
				array( 'Are preventive screenings free?', 'Most ACA-compliant plans cover recommended preventive services with no copay when you use an in-network provider. We will confirm your benefits.' ),
				array( 'Do I need to fast before blood work?', 'Some tests require fasting for 8 to 12 hours. We will tell you exactly how to prepare.' ),
				array( 'How often should I get screened?', 'It depends on your age, history and risk factors. Your provider will recommend a schedule.' ),
			),
		),
		'es'       => array(
			'name'     => 'Pruebas preventivas y laboratorio',
			'short'    => 'Análisis de sangre, pruebas y chequeos que le mantienen un paso adelante.',
			'headline' => 'Conozca sus números, proteja su futuro',
			'intro'    => array(
				'Muchas condiciones serias, desde la diabetes hasta la presión alta, avanzan en silencio durante años. Las pruebas regulares convierten lo desconocido en números sobre los que usted y su proveedor pueden actuar.',
				'Coordinamos las pruebas preventivas y de laboratorio adecuadas para su edad y sus factores de riesgo, y nos aseguramos de que entienda sus resultados y qué hacer después.',
			),
			'why'      => array(
				'Detecte condiciones antes de que aparezcan los síntomas.',
				'Lleve el control de su colesterol, azúcar y presión a lo largo del tiempo.',
				'Use beneficios preventivos que muchos planes cubren sin costo.',
				'Reciba sus resultados explicados en lenguaje sencillo.',
				'Arme un plan personal para mantenerse saludable.',
			),
			'includes' => array(
				array( 'Análisis de rutina', 'Paneles completos, colesterol, glucosa y más.' ),
				array( 'Control de presión', 'Monitoreo regular y orientación.' ),
				array( 'Pruebas según la edad', 'Recomendaciones basadas en guías nacionales de prevención.' ),
				array( 'Detección de diabetes', 'Prueba A1C y seguimiento cuando sea necesario.' ),
				array( 'Consulta de resultados', 'Un proveedor revisa sus resultados con usted.' ),
				array( 'Plan de bienestar', 'Pasos prácticos de nutrición, actividad y seguimiento.' ),
			),
			'faq'      => array(
				array( '¿Las pruebas preventivas son gratis?', 'La mayoría de los planes que cumplen con la ACA cubren los servicios preventivos recomendados sin copago dentro de la red. Confirmaremos sus beneficios.' ),
				array( '¿Debo ayunar antes de los análisis?', 'Algunas pruebas requieren ayuno de 8 a 12 horas. Le diremos exactamente cómo prepararse.' ),
				array( '¿Cada cuánto debo hacerme pruebas?', 'Depende de su edad, su historia y sus factores de riesgo. Su proveedor le recomendará un calendario.' ),
			),
		),
	),

);
