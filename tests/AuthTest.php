<?php

use PHPUnit\Framework\TestCase;

class AuthTest extends TestCase
{

    /*
    ------------------------------------
    Test 3

    Credential Hash Integrity

    ------------------------------------
    */

    public function testPasswordHashIntegrity()
    {

        $password = "admin123";

        $hash = password_hash(

            $password,

            PASSWORD_ARGON2ID

        );

        $this->assertTrue(

            password_verify(

                $password,

                $hash

            )

        );

    }

}