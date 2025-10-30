<?php

namespace App;

/**
 * Classe que valida e envia e-mails usando um serviço externo.
 */
class ValidadorDeEmail
{
    private ServicoDeEmail $servicoDeEmail;

    public function __construct(ServicoDeEmail $servicoDeEmail)
    {
        $this->servicoDeEmail = $servicoDeEmail;
    }

    /**
     * Valida o e-mail e envia confirmação se for válido.
     */
    public function validarEEnviar(string $email): bool
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->servicoDeEmail->enviarConfirmacao($email);
            return true;
        }

        return false;
    }
}
