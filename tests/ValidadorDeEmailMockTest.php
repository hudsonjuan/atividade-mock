<?php



require_once __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\ValidadorDeEmail;
use App\ServicoDeEmail;

class ValidadorDeEmailMockTest extends TestCase
{
    /**
     * Testa que o e-mail válido dispara o envio de confirmação.
     */
    public function testDeveEnviarEmailDeConfirmacaoQuandoEmailForValido()
    {
        $servicoMock = $this->createMock(ServicoDeEmail::class);
        $servicoMock->expects($this->once())
                    ->method('enviarConfirmacao')
                    ->with($this->equalTo('usuario@exemplo.com'));

        $validador = new ValidadorDeEmail($servicoMock);
        $resultado = $validador->validarEEnviar('usuario@exemplo.com');

        $this->assertTrue($resultado);
    }

    /**
     * Testa que um e-mail inválido não dispara o envio de confirmação.
     */
    public function testNaoDeveEnviarEmailQuandoEmailForInvalido()
    {
        $servicoMock = $this->createMock(ServicoDeEmail::class);
        $servicoMock->expects($this->never())
                    ->method('enviarConfirmacao');

        $validador = new ValidadorDeEmail($servicoMock);
        $resultado = $validador->validarEEnviar('email-invalido');

        $this->assertFalse($resultado);
    }
}
