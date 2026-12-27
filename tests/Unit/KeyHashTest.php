<?php

declare(strict_types=1);

namespace lloc\CardanoAddress\Tests\Unit;

use lloc\CardanoAddress\Address;
use lloc\CardanoAddress\Bech32;
use lloc\CardanoAddress\KeyHash;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class KeyHashTest extends TestCase {

	public function test_payment_key_hash_matches_cip19_vector(): void {
		$key     = Bech32::decode( Cip19Vectors::PAYMENT_KEY )['data'];
		$address = Address::from_bech32( Cip19Vectors::MAINNET['type-06'] );

		$this->assertSame( $address->payment?->hash, KeyHash::from_public_key( $key ) );
	}

	public function test_stake_key_hash_matches_cip19_vector(): void {
		$key     = Bech32::decode( Cip19Vectors::STAKE_KEY )['data'];
		$address = Address::from_bech32( Cip19Vectors::MAINNET['type-14'] );

		$this->assertSame( $address->stake?->hash, KeyHash::from_public_key( $key ) );
	}

	/**
	 * @return array<string, array{int}>
	 */
	public static function wrong_key_length_provider(): array {
		return array(
			'empty'         => array( 0 ),
			'one too short' => array( 31 ),
			'one too long'  => array( 33 ),
		);
	}

	#[DataProvider( 'wrong_key_length_provider' )]
	public function test_rejects_wrong_key_length( int $length ): void {
		$this->expectException( \InvalidArgumentException::class );

		KeyHash::from_public_key( str_repeat( "\0", $length ) );
	}
}
