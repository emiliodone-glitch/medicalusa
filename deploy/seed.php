<?php
/**
 * Runs once on Railway (wp eval-file): sample blog posts and a placeholder
 * office email so the review site looks complete. Safe to re-run.
 */
if ( get_option( 'bc_seeded' ) ) {
	return;
}
$posts = array(
	array(
		'Bronze, Silver or Gold? How to choose a Marketplace plan',
		'Metal levels describe how you and your plan share costs, not the quality of care.',
		"<p>Every Marketplace plan is labeled Bronze, Silver, Gold or Platinum. The level tells you how costs are shared between you and the plan, not the quality of the doctors or hospitals.</p><h2>A simple rule of thumb</h2><ul><li><strong>Bronze:</strong> lowest monthly premium, highest costs when you use care. Good if you rarely see a doctor.</li><li><strong>Silver:</strong> a balance between premium and out-of-pocket costs. If your income qualifies, Silver plans can come with extra savings that lower your deductible.</li><li><strong>Gold:</strong> higher premium, lower costs when you need care. Often a good fit if you take regular medications or see specialists.</li></ul><h2>Look beyond the premium</h2><p>Before choosing, check that your doctors are in the network, that your prescriptions are covered and what the deductible and out-of-pocket maximum are. We compare these details for you, plan by plan.</p>",
	),
	array(
		'Turning 65? Your Medicare checklist',
		'Seven months, four parts and a few important deadlines. Here is where to start.',
		"<p>Your Initial Enrollment Period lasts seven months: it starts three months before the month you turn 65 and ends three months after it. Enrolling on time helps you avoid late penalties.</p><h2>The four parts, in one line each</h2><ul><li><strong>Part A:</strong> hospital insurance.</li><li><strong>Part B:</strong> doctor visits and outpatient care.</li><li><strong>Part C (Medicare Advantage):</strong> private plans that combine A and B, often with extras.</li><li><strong>Part D:</strong> prescription drug coverage.</li></ul><h2>Your checklist</h2><ol><li>Write down your doctors and medications.</li><li>Find out if you have coverage through work and how it works with Medicare.</li><li>Compare Medicare Advantage and Supplement options in your ZIP code.</li><li>Mark your enrollment window on the calendar.</li></ol><p>Use our Medicare calculator to see your exact dates, or book a free review with us.</p>",
	),
	array(
		'Why preventive screenings matter',
		'Many conditions develop silently. Regular checks help you act early.',
		"<p>High blood pressure, diabetes and some cancers can develop for years without symptoms. Preventive screenings help find them early, when they are easier to treat.</p><h2>Often covered at no cost</h2><p>Most health plans cover many preventive services, such as blood pressure checks, cholesterol tests and certain cancer screenings, without a copay when you use an in-network provider.</p><h2>Make it a habit</h2><p>Schedule a yearly wellness visit, ask your provider which screenings fit your age and history, and keep your results in one place. If you are not sure what your plan covers, we can review it with you.</p>",
	),
);
foreach ( $posts as $i => $p ) {
	wp_insert_post(
		array(
			'post_title'   => $p[0],
			'post_excerpt' => $p[1],
			'post_content' => $p[2],
			'post_status'  => 'publish',
			'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( '-' . ( 3 + $i * 9 ) . ' days' ) ),
		)
	);
}
if ( ! get_theme_mod( 'bc_email' ) || 'admin@example.com' === get_option( 'admin_email' ) ) {
	set_theme_mod( 'bc_email', 'info@benecorpinsurance.com' );
}
update_option( 'bc_seeded', 1 );
