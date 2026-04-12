<?php
/**
 * Encode phone numbers, similar to antispambot for email.
 *
 * @package TailPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * This function encodes phone numbers.
 *
 * @param string $phone The phone number.
 */
function encode_phone( $phone ) {
	$encoded = '';
	$length  = strlen( $phone );
	for ( $i = 0; $i < $length; $i++ ) {
		$encoded .= '&#' . ord( $phone[ $i ] ) . ';';
	}
	return $encoded;
}
