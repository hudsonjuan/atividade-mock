<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../src/ValidadorDeEmail.php';

class ValidadorDeEmailTest extends TestCase
{
    public function testEmailValido($email)
    {
        $validador = new ValidadorDeEmail();
        $this->assertTrue($validador->ehValido('usuario@exemplo.com'));
    }

    public function testEmailInvalido()
    {
        $validador = new ValidadorDeEmail();
        $this->assertFalse($validador->ehValido('email-invalido'));
    }
}
