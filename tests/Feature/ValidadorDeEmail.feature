# ------------------------------------------------------------
# PERGUNTAS SOBRE BDD
# ------------------------------------------------------------
# 1️⃣ O que é o BDD?
# O BDD (Behavior-Driven Development), ou Desenvolvimento Orientado por Comportamento,
# é uma prática que descreve como o sistema deve se comportar,
# usando cenários reais escritos em linguagem natural (como Gherkin),
# compreensível por todos os envolvidos no projeto.
#
# 2️⃣ Qual a principal diferença entre TDD e BDD?
# O TDD foca em testar o código (funções e métodos),
# enquanto o BDD foca em testar o comportamento do sistema,
# simulando situações reais de uso do ponto de vista do usuário.
# ------------------------------------------------------------

Funcionalidade: Validação de e-mails
  Para garantir que apenas e-mails corretos sejam aceitos no sistema
  Como um módulo de cadastro de usuários
  Quero validar se o endereço de e-mail informado é válido

  Cenário: E-mail válido
    Dado que o usuário informou o e-mail "usuario@exemplo.com"
    Quando o sistema validar o e-mail
    Então o resultado deve ser "válido"

  Cenário: E-mail inválido
    Dado que o usuário informou o e-mail "email-invalido"
    Quando o sistema validar o e-mail
    Então o resultado deve ser "inválido"
