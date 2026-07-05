<?php

use PHPUnit\Framework\TestCase;

class CryptoVaultTest extends TestCase
{

    private string $key;

    protected function setUp(): void
    {
        $this->key = hash(
            'sha256',
            'MySuperSecureMedicalVaultKey2026',
            true
        );
    }

    /*
    ------------------------------------------------
    Test 1
    Untampered Cryptographic Lifecycle
    ------------------------------------------------
    */

    public function testEncryptionAndDecryption()
    {

        $plaintext = json_encode([

            "patient_name"=>"John Doe",

            "illness_history"=>"Diabetes"

        ]);

        $iv = random_bytes(12);

        $cipher = openssl_encrypt(

            $plaintext,

            'aes-256-gcm',

            $this->key,

            OPENSSL_RAW_DATA,

            $iv,

            $tag

        );

        $decrypted = openssl_decrypt(

            $cipher,

            'aes-256-gcm',

            $this->key,

            OPENSSL_RAW_DATA,

            $iv,

            $tag

        );

        $this->assertEquals(

            $plaintext,

            $decrypted

        );

    }

    /*
    ------------------------------------------------
    Test 2
    Tampered Ciphertext
    ------------------------------------------------
    */

    public function testTamperedCiphertextThrowsException()
    {

        $plaintext = "Sensitive Record";

        $iv = random_bytes(12);

        $cipher = openssl_encrypt(

            $plaintext,

            'aes-256-gcm',

            $this->key,

            OPENSSL_RAW_DATA,

            $iv,

            $tag

        );

        /*
        Modify ciphertext
        */

        $cipher[0] = chr(ord($cipher[0]) ^ 1);

        $decrypted = openssl_decrypt(

            $cipher,

            'aes-256-gcm',

            $this->key,

            OPENSSL_RAW_DATA,

            $iv,

            $tag

        );

        $this->assertFalse($decrypted);

    }

}