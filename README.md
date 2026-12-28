# Cardano Address

Read and check Cardano wallet addresses in PHP. Tells you whether an address
is valid and for which network, which keys it belongs to, and which stake
address it has: the one value that stays the same for a whole wallet account.
Pure PHP, no dependencies.

Used by [Cardano Signature Verifier](https://github.com/lloc/cardano-signature-verifier)
and [Cardano Wallet Login](https://github.com/lloc/cardano-wallet-login), a
WordPress plugin.

## Table of Contents

* [Installation](#installation)
* [Usage](#usage)
* [What it does not do](#what-it-does-not-do)
* [Copyright and License](#copyright-and-license)
* [Contributing](#contributing)

## Installation

```shell
composer require lloc/cardano-address
```

Requires PHP 8.3 or later with the `sodium` extension (bundled with PHP).

## Usage

`Address` parses Shelley-era Cardano addresses from Bech32 or raw bytes:

```php
use lloc\CardanoAddress\Address;
use lloc\CardanoAddress\InvalidAddress;

try {
    $address = Address::from_bech32('addr1qx2fxv2umy...');
} catch (InvalidAddress $exception) {
    // $exception->reason is an InvalidAddressReason enum
}

$address->type;                            // AddressType::BASE
$address->is_mainnet();                    // true
$address->payment?->hash;                  // 28 raw bytes
$address->reward_address()?->to_bech32();  // stake1u...
```

- Types: base, pointer, enterprise and reward addresses, mainnet and testnet.
  Byron addresses are rejected.
- The Bech32 prefix must match the network: `addr_test` and `stake_test`
  exactly when the network id is `0`.
- `reward_address()` derives the stake address of a base address. Pointer and
  enterprise addresses have none.
- `signing_credential()` is the credential whose key signs for the address:
  the payment credential, or the stake credential of a reward address.
- `KeyHash::from_public_key()` returns the Blake2b-224 hash of an Ed25519 key,
  to compare a public key with a credential.
- `Bech32` implements BIP-173 (not Bech32m), capped at 128 characters instead
  of 90, because Cardano base addresses are longer.

## What it does not do

- Resolve pointer addresses: that needs chain data.
- Governance prefixes such as `drep` or `cc_hot`.
- Derive addresses from keys (BIP32-Ed25519).

The design and its decisions are in the
[address spec](https://github.com/lloc/cardano-signature-verifier/blob/main/docs/specs/address.md)
of `lloc/cardano-signature-verifier`, which uses this package.

## Copyright and License

This package is [free software](https://www.gnu.org/philosophy/free-sw.en.html) distributed under
the terms of the GNU General Public License version 2 or (at your option) any later version. For the
full license, see [LICENSE](./LICENSE).

## Contributing

All feedback, bug reports and pull requests are welcome.
