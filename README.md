# Bora lá

O Bora lá é um sistema escolar para criação, divulgação e participação em
eventos da região. O projeto foi desenvolvido em PHP puro, com orientação a
objetos, arquitetura MVC e banco de dados MySQL.

## Como funciona

O usuário realiza o cadastro, aceita os termos de uso e acessa o sistema por
meio do login. Depois, pode consultar os eventos disponíveis, criar seus
próprios eventos, confirmar participação e consultar seu histórico.

O criador também pode cancelar seus eventos. Eventos cancelados não aparecem
como disponíveis para novas participações. O sistema não permite criar eventos
com início anterior ao momento atual.

O criador define os dados do evento, o custo informativo, o limite de
participantes e se deseja exibir seu nome como organizador. O sistema não
realiza pagamentos.

## Principais recursos utilizados

- Classes e métodos para aplicar orientação a objetos;
- Separação entre `Model`, `Controller` e `View`;
- `PDO` e consultas preparadas para acesso ao MySQL;
- Sessões PHP para controlar o login;
- `password_hash()` e `password_verify()` para proteger senhas;
- Validações de formulário, idade mínima e datas de eventos;
- Funções auxiliares para escapar dados exibidos no HTML;
- Comentários no código para explicar métodos como `renderizar()` e o uso de
  `compact()`.

## XAMPP e MySQL

O projeto foi preparado para execução local pelo XAMPP. É necessário iniciar o
Apache e o MySQL pelo painel do XAMPP. Depois, importe o arquivo
[`Storage/schema.sql`](Storage/schema.sql) no phpMyAdmin.

As configurações da conexão estão em
[`Configuracao/configuracao.php`](Configuracao/configuracao.php), e a conexão
com o banco é centralizada em [`Configuracao/Banco.php`](Configuracao/Banco.php).

## Estrutura resumida

- `Controller/`: recebe as requisições e coordena as regras da aplicação;
- `Model/`: contém as classes que acessam e manipulam os dados;
- `View/`: contém as páginas HTML exibidas ao usuário;
- `Configuracao/`: configurações gerais e conexão com o banco;
- `Storage/`: estrutura inicial do banco de dados;
- `public/`: estilos CSS.

## Execução

Com o projeto dentro da pasta `htdocs` do XAMPP, acesse:

```text
http://localhost/projetos/sistema/login.php
```
