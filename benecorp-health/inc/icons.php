<?php
/**
 * Inline SVG icons (24×24, stroke based) and the Benecorp tower mark.
 *
 * @package Benecorp
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline icon markup.
 *
 * @param string $name  Icon key.
 * @param string $class Extra CSS class.
 */
function bc_icon( $name, $class = '' ) {
	$p = array(
		'shield-heart' => '<path d="M12 21s-7.5-3.2-7.5-9.6V5.2L12 2.5l7.5 2.7v6.2C19.5 17.8 12 21 12 21Z"/><path d="M12 15.5s-3.5-2.1-3.5-4.6a1.9 1.9 0 0 1 3.5-1 1.9 1.9 0 0 1 3.5 1c0 2.5-3.5 4.6-3.5 4.6Z"/>',
		'medicare'     => '<rect x="2.5" y="5" width="19" height="14" rx="2.5"/><circle cx="8" cy="11" r="2.2"/><path d="M4.8 16.2c.6-1.6 1.8-2.4 3.2-2.4s2.6.8 3.2 2.4M14 10h5M14 13.5h3.5"/>',
		'briefcase'    => '<rect x="2.5" y="7" width="19" height="13" rx="2.5"/><path d="M8.5 7V5.5a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2V7M2.5 12.5h19M12 11v3"/>',
		'smile'        => '<path d="M7.5 3.5c-2.4 0-4 1.9-4 4.6 0 2.3.9 3.6 1.5 5.4.7 2.2.9 7 2.8 7 1.6 0 1.4-4.6 4.2-4.6s2.6 4.6 4.2 4.6c1.9 0 2.1-4.8 2.8-7 .6-1.8 1.5-3.1 1.5-5.4 0-2.7-1.6-4.6-4-4.6-1.8 0-2.6 1-4.5 1s-2.7-1-4.5-1Z"/>',
		'umbrella'     => '<path d="M12 3a9 9 0 0 1 9 9H3a9 9 0 0 1 9-9ZM12 12v6.5a2.5 2.5 0 0 1-5 0M12 2v1"/>',
		'stethoscope'  => '<path d="M5 3H4a1 1 0 0 0-1 1v4a5 5 0 0 0 10 0V4a1 1 0 0 0-1-1h-1"/><path d="M8 13v1.5a5.5 5.5 0 0 0 11 0V12"/><circle cx="19" cy="10" r="2"/>',
		'video'        => '<rect x="2.5" y="6" width="13" height="12" rx="2.5"/><path d="m15.5 10.5 6-3.5v10l-6-3.5M9 9.5v5M6.5 12h5"/>',
		'clipboard'    => '<rect x="4.5" y="4" width="15" height="17.5" rx="2.5"/><path d="M9 4V3a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1M8.5 12.5l2.2 2.2 4.8-4.8M8.5 18h7"/>',
		'heart'        => '<path d="M12 20.5S3 15.2 3 9.1A4.6 4.6 0 0 1 12 7.3a4.6 4.6 0 0 1 9 1.8c0 6.1-9 11.4-9 11.4Z"/><path d="M7 12h2.5l1.5-2.5 2 5 1.5-2.5H17"/>',
		'scale'        => '<path d="M12 3v18M7 21h10M4 7h16M6.5 7 3.5 14a3 3 0 0 0 6 0l-3-7ZM17.5 7l-3 7a3 3 0 0 0 6 0l-3-7Z"/>',
		'chat'         => '<path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.6L3 20.5l1.5-5A8.5 8.5 0 1 1 21 11.5Z"/><path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01"/>',
		'calendar'     => '<rect x="3" y="4.5" width="18" height="16.5" rx="2.5"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4M8.5 15l2.2 2 4.3-4.5"/>',
		'phone'        => '<path d="M21 16.5v3a2 2 0 0 1-2.2 2A19 19 0 0 1 2.5 5.2 2 2 0 0 1 4.5 3h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8.5 11a16 16 0 0 0 4.5 4.5l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2Z"/>',
		'mail'         => '<rect x="2.5" y="4.5" width="19" height="15" rx="2.5"/><path d="m3 6.5 9 6.5 9-6.5"/>',
		'pin'          => '<path d="M12 21.5s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12Z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'clock'        => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
		'arrow-right'  => '<path d="M4 12h16M14 6l6 6-6 6"/>',
		'arrow-left'   => '<path d="M20 12H4M10 6l-6 6 6 6"/>',
		'check'        => '<path d="m4.5 12.5 5 5L20 7"/>',
		'plus'         => '<path d="M12 5v14M5 12h14"/>',
		'menu'         => '<path d="M3.5 7h17M3.5 12h17M3.5 17h17"/>',
		'x'            => '<path d="M6 6l12 12M18 6 6 18"/>',
		'globe'        => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3Z"/>',
		'sparkle'      => '<path d="M12 3c.6 4.2 2.8 6.4 7 7-4.2.6-6.4 2.8-7 7-.6-4.2-2.8-6.4-7-7 4.2-.6 6.4-2.8 7-7ZM19 16c.3 1.7 1 2.4 2.5 2.5-1.5.3-2.2 1-2.5 2.5-.3-1.5-1-2.2-2.5-2.5 1.5-.1 2.2-.8 2.5-2.5Z"/>',
		'lock'         => '<rect x="4" y="10.5" width="16" height="11" rx="2.5"/><path d="M8 10.5V7.5a4 4 0 0 1 8 0v3M12 15v2.5"/>',
		'quote'        => '<path d="M9.5 7C6.5 7.8 4.5 10.3 4.5 13.5V17h5v-5H7c0-1.8 1.1-3.2 3-3.8L9.5 7ZM19 7c-3 .8-5 3.3-5 6.5V17h5v-5h-2.5c0-1.8 1.1-3.2 3-3.8L19 7Z"/>',
	);

	$brand = array(
		'whatsapp'  => '<path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.1 5.1 0 0 0 1.1 2.7 11.7 11.7 0 0 0 4.5 4c1.7.7 2.3.8 3.1.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3Z"/>',
		'facebook'  => '<path fill="currentColor" d="M13.5 21.5v-8h2.7l.4-3.2h-3.1V8.3c0-.9.3-1.5 1.6-1.5h1.6V4a22 22 0 0 0-2.4-.1c-2.4 0-4 1.5-4 4.1v2.3H7.6v3.2h2.7v8h3.2Z"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.3" cy="6.7" r="1.2" fill="currentColor"/>',
		'linkedin'  => '<path fill="currentColor" d="M6.9 8.9H3.6V20h3.3V8.9ZM5.3 3.5a1.9 1.9 0 1 0 0 3.8 1.9 1.9 0 0 0 0-3.8ZM20.4 13.6c0-3-.7-5-4-5a3.5 3.5 0 0 0-3.2 1.7V8.9H10V20h3.3v-5.5c0-1.4.3-2.8 2-2.8s1.8 1.6 1.8 2.9V20h3.3v-6.4Z"/>',
		'youtube'   => '<path fill="currentColor" d="M21.6 7.2a2.6 2.6 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.6 2.6 0 0 0 2.4 7.2 27 27 0 0 0 2 12a27 27 0 0 0 .4 4.8 2.6 2.6 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.6 2.6 0 0 0 1.8-1.8A27 27 0 0 0 22 12a27 27 0 0 0-.4-4.8ZM10 15V9l5.2 3L10 15Z"/>',
	);

	$cls = trim( 'icon ' . $class );
	if ( isset( $brand[ $name ] ) ) {
		return '<svg class="' . esc_attr( $cls ) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $brand[ $name ] . '</svg>';
	}
	if ( ! isset( $p[ $name ] ) ) {
		return '';
	}
	return '<svg class="' . esc_attr( $cls ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p[ $name ] . '</svg>';
}

/**
 * The Benecorp tower mark.
 *
 * @param string $class CSS class.
 */
function bc_tower( $class = 'tower' ) {
	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 60 100" aria-hidden="true" focusable="false">'
		. '<path fill="currentColor" fill-rule="evenodd" d="M21 31H39V46H21ZM27 43V37A3 3 0 0 1 33 37V43ZM15 50H45V68H15ZM19.5 64.5V57.25A3.75 3.75 0 0 1 27 57.25V64.5ZM33 64.5V57.25A3.75 3.75 0 0 1 40.5 57.25V64.5ZM8 72H52V99H8ZM13 94V81.5A4.5 4.5 0 0 1 22 81.5V94ZM25 94V80A5 5 0 0 1 35 80V94ZM38 94V81.5A4.5 4.5 0 0 1 47 81.5V94Z"/>'
		. '<path fill="currentColor" d="M18.5 46H41.5V50H18.5ZM11.5 68H48.5V72H11.5ZM21 31C21 23.5 25 19 30 19C35 19 39 23.5 39 31Z"/>'
		. '<path class="tower-plus" d="M27.6 2.5h4.8v4.6h4.6v4.8h-4.6v4.6h-4.8v-4.6H23v-4.8h4.6Z"/>'
		. '</svg>';
}

/**
 * Full logo lockup (tower + wordmark + tagline) using the site fonts.
 *
 * @param string $variant "color" or "white".
 */
function bc_logo( $variant = 'color' ) {
	return '<span class="logo logo--' . esc_attr( $variant ) . '">' . bc_tower( 'logo__tower' )
		. '<span class="logo__text"><span class="logo__word"><b>bene</b>corp</span>'
		. '<span class="logo__tag">' . esc_html( bc_t( 'tagline' ) ) . '</span></span></span>';
}
