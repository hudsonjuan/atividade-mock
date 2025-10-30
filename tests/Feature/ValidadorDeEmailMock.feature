# ------------------------------------------------------------
# ATIVIDADE DE TESTE COM MOCK - BDD
# ------------------------------------------------------------
# Funcionalidade: Validação e envio de e-mail
# Como um sistema de cadastro de usuários
# Quero validar o e-mail informado
# E enviar uma confirmação apenas se o e-mail for válido
# ------------------------------------------------------------

Funcionalidade: Validação e envio de e-mails
  Para garantir que apenas e-mails válidos recebam confirmação
  Como um módulo de cadastro de usuários
  Quero simular o envio usando o paradigma de mock

  Cenário: E-mail válido
    Dado que o usuário informou o e-mail "usuario@exemplo.com"
    Quando o sistema validar o e-mail
    Então deve chamar o método "enviarConfirmacao" uma vez

  Cenário: E-mail inválido
    Dado que o usuário informou o e-mail "email-invalido"
    Quando o sistema validar o e-mail
    Então o método "enviarConfirmacao" não deve ser chamado
