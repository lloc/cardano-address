<?php

declare(strict_types=1);

namespace lloc\CardanoAddress\Tests\Unit;

use lloc\CardanoAddress\Bech32;
use lloc\CardanoAddress\InvalidAddress;
use lloc\CardanoAddress\InvalidAddressReason;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class Bech32Test extends TestCase {

	/**
	 * Valid strings from the BIP-173 test vectors.
	 *
	 * @return array<string, array{string}>
	 */
	public static function valid_provider(): array {
		return array(
			'shortest'               => array( 'a12uel5l' ),
			'all characters'         => array( 'abcdef1qpzry9x8gf2tvdw0s3jn54khce6mua7lmqqqxw' ),
			'separator in hrp'       => array( 'split1checkupstagehandshakeupstreamerranterredcaperred2y9e3w' ),
			'empty data, symbol hrp' => array( '?1ezyfcl' ),
		);
	}

	#[DataProvider( 'valid_provider' )]
	public function test_decode_and_encode_round_trip( string $bech32 ): void {
		$decoded = Bech32::decode( $bech32 );

		$this->assertSame( $bech32, Bech32::encode( $decoded['hrp'], $decoded['data'] ) );
	}

	public function test_decode_accepts_uppercase(): void {
		$this->assertSame( 'a', Bech32::decode( 'A12UEL5L' )['hrp'] );
	}

	/**
	 * @return array<string, array{string, InvalidAddressReason}>
	 */
	public static function invalid_provider(): array {
		return array(
			'mixed case'         => array( 'A12uel5l', InvalidAddressReason::BECH32_FORMAT ),
			'no separator'       => array( 'pzry9x0s0muk', InvalidAddressReason::BECH32_FORMAT ),
			'empty hrp'          => array( '1pzry9x0s0muk', InvalidAddressReason::BECH32_FORMAT ),
			'checksum too short' => array( 'a1qqqqq', InvalidAddressReason::BECH32_FORMAT ),
			'invalid character'  => array( 'a1b2uel5l', InvalidAddressReason::BECH32_FORMAT ),
			'flipped character'  => array( 'a12uel5m', InvalidAddressReason::BECH32_CHECKSUM ),
			'bech32m checksum'   => array( 'a1lqfn3a', InvalidAddressReason::BECH32_CHECKSUM ),
			'five padding bits'  => array( 'a1pv7wwwr', InvalidAddressReason::BECH32_FORMAT ),
			'non-zero padding'   => array( 'a1qpamnt9j', InvalidAddressReason::BECH32_FORMAT ),
			'too long'           => array( 'a1' . str_repeat( 'q', 127 ), InvalidAddressReason::TOO_LONG ),
		);
	}

	#[DataProvider( 'invalid_provider' )]
	public function test_decode_rejects( string $bech32, InvalidAddressReason $reason ): void {
		try {
			Bech32::decode( $bech32 );
			$this->fail( 'Expected InvalidAddress.' );
		} catch ( InvalidAddress $exception ) {
			$this->assertSame( $reason, $exception->reason );
		}
	}

	/**
	 * @return array<string, array{string}>
	 */
	public static function invalid_hrp_provider(): array {
		return array(
			'empty'            => array( '' ),
			'uppercase'        => array( 'ADDR' ),
			'trailing newline' => array( "addr\n" ),
		);
	}

	#[DataProvider( 'invalid_hrp_provider' )]
	public function test_encode_rejects_hrp( string $hrp ): void {
		try {
			Bech32::encode( $hrp, 'data' );
			$this->fail( 'Expected InvalidAddress.' );
		} catch ( InvalidAddress $exception ) {
			$this->assertSame( InvalidAddressReason::BECH32_FORMAT, $exception->reason );
		}
	}
}
