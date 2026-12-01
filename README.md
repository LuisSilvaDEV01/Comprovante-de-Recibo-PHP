# Comprovante de Recibo PHP

Projeto acadêmico em **HTML**, **CSS**, **JavaScript** e **PHP** com formulário de contato, página de comprovante de envio e exercícios práticos com formulários e `$_POST`.

Desenvolvido por [Luís Otávio](https://github.com/LuisSilvaDEV01) — atividade de PROGRAMAÇÃO II.

## Sobre o projeto

A proposta deste trabalho foi criar um formulário de contato baseado no tutorial da DevMedia, enviar os dados via `POST` para uma página de recibo em PHP e, em seguida, aplicar os mesmos conceitos em quatro algoritmos: verificador de idade, conversor de moedas, analisador de notas e contador de caracteres e palavras.

## Funcionalidades

### Parte 1 — Formulário de contato e recibo

- Formulário com nome, telefone, e-mail e mensagem
- Validação básica com HTML5 (`required`, `type="email"`)
- Estilização com CSS3
- Alerta de confirmação com JavaScript
- Envio dos dados para `recibo.php` via `$_POST`
- Comprovante com título, data/hora, nome e mensagem

### Parte 2 — Algoritmos em PHP

- **Verificador de idade:** calcula a idade e informa se é maior ou menor de idade
- **Conversor de moedas:** converte reais para dólar, euro ou libra com taxas fixas
- **Analisador de notas:** calcula a média de três notas e define aprovação, recuperação ou reprovação
- **Contador de caracteres e palavras:** conta caracteres (com e sem espaços) e palavras de um texto

## Como usar

1. Coloque a pasta do projeto no diretório do servidor local (`www` do Laragon, `htdocs` do XAMPP, etc.)
2. Inicie o Apache/Nginx com suporte a PHP
3. Acesse no navegador, por exemplo:
   - `http://localhost/Atividade4/ContatoForm.html`
   - `http://localhost/Atividade4/idade.php`
   - `http://localhost/Atividade4/moedas.php`
   - `http://localhost/Atividade4/notas.php`
   - `http://localhost/Atividade4/contador.php`

> Os arquivos `.php` precisam ser abertos pelo servidor local. Abrir direto com `file://` não processa o PHP.

## Estrutura do projeto

```
├── ContatoForm.html    # Formulário de contato
├── ContatoEstilo.css   # Estilos do formulário
├── JavaScript1.js      # Alerta de envio
├── recibo.php          # Comprovante de envio (POST)
├── idade.php           # Verificador de idade
├── moedas.php          # Conversor de moedas
├── notas.php           # Analisador de notas
├── contador.php        # Contador de caracteres e palavras
└── README.md
```

## Tecnologias

- HTML5
- CSS3
- JavaScript (Vanilla)
- PHP
- Git e GitHub

## Observações

- Projeto com fins acadêmicos
- As taxas de conversão de moedas são fixas e definidas no código
- Considera 18 anos como limite de maioridade

## Autor

**Luís Otávio**  
GitHub: [LuisSilvaDEV01](https://github.com/LuisSilvaDEV01)

Curso de Sistemas de Informação - Universidade Estadual de Montes Claros
