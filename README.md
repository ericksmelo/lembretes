# Sistema de Lembretes WhatsApp

Sistema simples para gerenciar lembretes e enviar mensagens via WhatsApp usando Evolution API.

## Funcionalidades

- Login fixo (erickmello16@gmail.com / Edom@252810)
- CRUD de pessoas (nome, telefone)
- CRUD de lembretes (anotação, data, frequência)
- Envio automático de mensagens WhatsApp
- Lembretes recorrentes (diária, semanal, mensal)

## Tecnologias

- PHP 8.2
- MySQL
- Evolution API
- Docker

## Instalação

### Usando Docker

1. Build da imagem:
```bash
docker build -t lembretes-wapp .
```

2. Executar container:
```bash
docker run -d -p 8080:80 --name lembretes lembretes-wapp
```

3. Acessar aplicação:
```
http://localhost:8080
```

### Configuração do Banco de Dados

Execute o script SQL em `database.sql` no seu servidor MySQL:

```bash
mysql -h easypanel.melosistemas.com.br -P 9000 -u lembretes -p lembretes < database.sql
```

## Cron Job

O sistema processa lembretes automaticamente todos os dias às 8h da manhã. Para testar manualmente:

```bash
php cron/processar_lembretes.php
```

## Estrutura do Projeto

```
lembretes-wapp/
├── public/           # Arquivos públicos
│   ├── index.php     # Dashboard
│   ├── login.php     # Tela de login
│   ├── pessoas.php   # CRUD de pessoas
│   ├── lembretes.php # CRUD de lembretes
│   ├── logout.php    # Logout
│   └── css/          # Estilos
├── includes/         # Arquivos de configuração
│   ├── config.php    # Configurações gerais
│   ├── header.php    # Header do sistema
│   └── whatsapp.php  # Integração WhatsApp
├── cron/             # Jobs agendados
│   └── processar_lembretes.php
├── database.sql      # Script SQL
└── Dockerfile        # Configuração Docker
```

## Credenciais

**Login:**
- Email: erickmello16@gmail.com
- Senha: Edom@252810

**Banco de Dados:**
- Host: easypanel.melosistemas.com.br:9000
- Database: lembretes
- User: lembretes
- Password: Edom@252810

**Evolution API:**
- URL: https://evolutionapi.melosistemas.com.br/manager
- Instance: erick
- API Key: 33CC82602F89-4ABF-8999-5A29A7798117
