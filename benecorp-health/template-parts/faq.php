<?php
/**
 * FAQ accordion.
 *
 * @package Benecorp
 * @var array $args { items: array<array{0:string,1:string}> }
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="faq">
	<?php foreach ( $args['items'] as $i => $qa ) : ?>
		<details class="faq__item reveal"<?php echo 0 === $i ? ' open' : ''; ?>>
			<summary class="faq__q"><span><?php echo esc_html( $qa[0] ); ?></span><span class="faq__icon" aria-hidden="true"><?php echo bc_icon( 'plus' ); // phpcs:ignore ?></span></summary>
			<div class="faq__a"><p><?php echo esc_html( $qa[1] ); ?></p></div>
		</details>
	<?php endforeach; ?>
</div>
