# 🏢 RH Smart - Sistema de Gestão de RH e Controle de Jornada

Um **sistema web moderno** para **gestão de funcionários** e **controle de ponto eletrônico**, desenvolvido com Laravel 12 e PHP 8.2. Rápido, seguro e com uma interface intuitiva.

![Laravel](https://img.shields.io/badge/Laravel-12.57-red) ![PHP](https://img.shields.io/badge/PHP-8.2-blue) ![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange) ![Tailwind](https://img.shields.io/badge/Tailwind_CSS-3.0-38B2AC)

---

## 📚 Índice Rápido

- [O que é?](#-o-que-é-o-rh-smart)
- [Requisitos](#-requisitos-do-sistema)
- [Instalação Rápida](#-instalação-rápida-windows)
- [Instalação Completa](#-instalação-detalhada)
- [Como Usar](#-como-usar)
- [Troubleshooting](#-troubleshooting)
- [Arquitetura](#-arquitetura)

---

## 🎯 O que é o RH Smart?

O **RH Smart** é a solução completa para:

### ✅ Funcionários
- Registrar pontos (entrada, almoço, volta, saída)
- Visualizar horas trabalhadas automáticamente
- Consultar histórico de registros
- Gerenciar perfil pessoal

### ✅ Gestores de RH
- Cadastrar e gerenciar funcionários
- Ver dashboard com métricas gerais
- Acompanhar registros de ponto de toda a equipe
- Gerar relatórios de jornada

---

## 📦 Requisitos do Sistema

### Antes de começar, você precisa ter:

| Componente | Versão | Windows | macOS | Linux |
|-----------|--------|---------|-------|-------|
| **PHP** | 8.2+ | ✅ | ✅ | ✅ |
| **MySQL** | 8.0+ | ✅ | ✅ | ✅ |
| **Composer** | 2.0+ | ✅ | ✅ | ✅ |
| **Node.js** | 18+ | ✅ | ✅ | ✅ |
| **npm** | 8.0+ | ✅ | ✅ | ✅ |

### 🪟 **Windows com XAMPP** (Recomendado)
- [XAMPP 8.2+](https://www.apachefriends.org/) (já vem com Apache, PHP, MySQL)
- [Composer](https://getcomposer.org/download/)
- [Node.js](https://nodejs.org/) (versão LTS)

### 🍎 **macOS**
```bash
brew install php@8.2 mysql node composer
```

### 🐧 **Ubuntu/Debian**
```bash
sudo apt update
sudo apt install php8.2 php8.2-mysql php8.2-zip composer nodejs npm mysql-server
```

---

## ⚡ Instalação Rápida (Windows)

Se você já tem XAMPP com PHP 8.2 e MySQL rodando:

```bash
# 1. Navegue até o projeto
cd C:\xampp\htdocs\RH-Smart-main

# 2. Instale tudo de uma vez
composer install
npm install
copy .env.example .env
php artisan key:generate

# 3. Configure o banco (crie em http://localhost/phpmyadmin)
# Nome: rh_smart

# 4. Execute as migrações
php artisan migrate --seed

# 5. Rode dois terminais:
# Terminal 1:
php artisan serve

# Terminal 2:
npm run dev

# 6. Acesse: http://localhost:8000
```

**Credenciais de teste:**
- Email: `hr@smart.com`
- Senha: `password`

---

## 📖 Instalação Detalhada

### **PASSO 1: Clonar o Projeto**

```bash
# Com Git:
git clone https://github.com/seu-usuario/RH-Smart-main.git
cd RH-Smart-main

# OU extrair o ZIP manualmente
```

---

### **PASSO 2: Instalar Dependências PHP**

```bash
composer install
```

⏳ Pode levar alguns minutos (vai baixar ~110 pacotes)

**Resultado esperado:**
```
✓ 110 packages installed successfully
```

---

### **PASSO 3: Instalar Dependências Frontend**

```bash
npm install
```

---

### **PASSO 4: Criar Arquivo de Configuração**

```bash
# Windows (PowerShell):
Copy-Item .env.example .env

# macOS/Linux:
cp .env.example .env
```

---

### **PASSO 5: Gerar Chave de Segurança**

```bash
php artisan key:generate
```

Você verá: ✅ `Application key set successfully.`

---

### **PASSO 6: Criar o Banco de Dados**

#### **Opção A: MySQL via XAMPP** (Recomendado Windows)

1. Abra XAMPP Control Panel
2. Clique em **Start** para Apache e MySQL
3. Acesse [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
4. Clique em **Novo** (esquerda)
5. Digite: `rh_smart`
6. Codificação: `utf8mb4_unicode_ci`
7. Clique em **Criar**

Edite `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rh_smart
DB_USERNAME=root
DB_PASSWORD=
```

#### **Opção B: SQLite** (Mais fácil, sem instalar MySQL)

Edite `.env`:
```env
DB_CONNECTION=sqlite
```

O banco será criado automaticamente!

---

### **PASSO 7: Executar Migrações**

```bash
# Criar as tabelas
php artisan migrate

# Popular com dados de teste (opcional)
php artisan db:seed
```

---

### **PASSO 8: Executar o Projeto**

Abra **dois terminais** na pasta do projeto:

**Terminal 1 - Servidor Laravel:**
```bash
php artisan serve
```

Você verá:
```
Laravel development server started: http://127.0.0.1:8000
```

**Terminal 2 - Compilar Assets:**
```bash
npm run dev
```

Você verá:
```
  VITE v5.0.0  ready in 250 ms
```

---

### **PASSO 9: Acessar a Aplicação**

Abra seu navegador e acesse: **http://localhost:8000**

---

## 👤 Como Usar

### **Primeiro Acesso**

1. Clique em **Login**
2. Use:
   - **Email:** `hr@smart.com`
   - **Senha:** `password`

---

### **Painel do Gestor de RH**

#### 📊 **Dashboard (Início)**
- Total de funcionários cadastrados
- Quantos registraram ponto hoje
- Horas totais trabalhadas
- Gráficos e métricas em tempo real

#### 👥 **Funcionários - Cadastrar**
1. Clique em **Funcionários** no menu
2. Clique em **Novo Funcionário**
3. Preencha:
   - Nome completo
   - Email (único no sistema)
   - CPF
   - Endereço completo
   - Cargo/Posição
   - Data de admissão
   - Senha (mínimo 8 caracteres)
4. Clique em **Salvar**

#### 📋 **Registros - Consultar Ponto**
1. Clique em **Registros** no menu
2. Escolha a data e o funcionário (opcional)
3. Visualize:
   - Entrada e saída do almoço
   - Volta e saída final
   - Horas trabalhadas calculadas automaticamente

---

### **Painel do Funcionário**

#### 📱 **Dashboard Pessoal**
Ao fazer login, você vê:
- Relógio digital em tempo real
- Status atual da jornada (qual batimento é o próximo)
- Últimos 10 registros

#### ⏱️ **Registrar Ponto** (4 passos sequenciais)

| Etapa | Botão | Hora de Exemplo | Descrição |
|-------|-------|-----------------|-----------|
| 1️⃣ | 🔵 Entrada | 08:00 | Clique ao chegar |
| 2️⃣ | 🟡 Saída Almoço | 12:00 | Clique antes de ir almoçar |
| 3️⃣ | 🟢 Volta Almoço | 13:00 | Clique ao retornar |
| 4️⃣ | 🔴 Saída Final | 17:30 | Clique ao sair |

**Como funciona:**
- Clique no botão visível
- Aguarde 1-2 segundos
- A hora é registrada automaticamente
- O botão muda para o próximo passo
- Após a saída final, o sistema calcula as horas automaticamente

#### 📊 **Horas Trabalhadas**
Após registrar a **Saída Final**, o sistema calcula:

```
Horas = (Saída Almoço - Entrada) + (Saída Final - Volta Almoço)
Exemplo: (12:00 - 08:00) + (17:30 - 13:00) = 8h 30min
```

#### 🔐 **Perfil**
Clique no nome/avatar (canto superior direito):
- Atualizar dados pessoais
- Alterar senha
- Excluir conta

---

## 🗂️ Estrutura do Projeto

```
RH-Smart-main/
│
├── 📁 app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HRController.php           # Lógica do painel RH
│   │   │   ├── TimeRecordController.php   # Registro de ponto
│   │   │   └── ProfileController.php      # Perfil do usuário
│   │   ├── Middleware/
│   │   │   └── IsHR.php                   # Protege rotas administrativas
│   │   └── Requests/
│   │       └── ProfileUpdateRequest.php   # Validação de dados
│   │
│   └── Models/
│       ├── User.php                       # Usuário (Funcionário/RH)
│       └── TimeRecord.php                 # Registro diário de ponto
│
├── 📁 database/
│   ├── migrations/                        # Estrutura das tabelas
│   │   ├── users_table.php
│   │   └── time_records_table.php
│   └── seeders/                           # Dados iniciais
│       └── DatabaseSeeder.php
│
├── 📁 resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── dashboard.blade.php
│       ├── hr/                            # Painel administrativo
│       │   ├── dashboard.blade.php
│       │   ├── employees.blade.php
│       │   ├── create_employee.blade.php
│       │   └── records.blade.php
│       ├── auth/                          # Autenticação
│       │   ├── login.blade.php
│       │   ├── register.blade.php
│       │   └── ...
│       └── components/                    # Componentes reutilizáveis
│           ├── nav-link.blade.php
│           ├── button.blade.php
│           └── ...
│
├── 📁 routes/
│   ├── web.php                            # Rotas principais
│   ├── auth.php                           # Rotas de autenticação
│   └── console.php                        # Comandos CLI
│
├── 📁 public/
│   └── index.php                          # Arquivo de entrada
│
├── 📁 storage/
│   ├── app/                               # Arquivos da aplicação
│   ├── logs/                              # Logs
│   └── framework/
│
├── .env                                   # Variáveis de ambiente
├── .env.example                           # Template do .env
├── composer.json                          # Dependências PHP
├── package.json                           # Dependências Node.js
└── README.md                              # Este arquivo!
```

---

## 🔧 Variáveis de Ambiente (.env)

Edite para personalizar:

```bash
APP_NAME="RH Smart"                    # Nome da aplicação
APP_ENV=local                          # local, staging, production
APP_DEBUG=true                         # true (dev), false (prod)
APP_URL=http://localhost:8000          # URL da aplicação

# Banco de Dados
DB_CONNECTION=mysql                    # mysql, sqlite, pgsql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rh_smart
DB_USERNAME=root
DB_PASSWORD=

# Email (opcional)
MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@rhsmart.com
```

---

## 🐛 Troubleshooting

### ❌ "Class 'ZipArchive' not found"
**Problema:** Extensão ZIP do PHP não está habilitada

**Solução:**
1. Abra `C:\xampp\php\php.ini`
2. Procure por: `;extension=zip`
3. Remova o `;` do início: `extension=zip`
4. Reinicie Apache e MySQL no XAMPP

---

### ❌ "SQLSTATE[HY000] General error: 1030"
**Problema:** Banco de dados não foi criado ou não conecta

**Solução:**
```bash
# Resetar banco e recriar
php artisan migrate:fresh --seed
```

---

### ❌ "npm: command not found"
**Problema:** Node.js não está instalado

**Solução:**
1. [Download Node.js LTS](https://nodejs.org/)
2. Instale seguindo o instalador
3. Reinicie o terminal
4. Rode novamente: `npm install`

---

### ❌ "composer: command not found"
**Problema:** Composer não está no PATH do sistema

**Solução:**
1. [Instale Composer](https://getcomposer.org/doc/00-intro.md#installation-windows)
2. Adicione ao PATH do Windows (geralmente automático)
3. Reinicie o terminal

---

### ❌ "Port 8000 is already in use"
**Problema:** Outro aplicativo está usando a porta 8000

**Solução:**
```bash
# Use outra porta
php artisan serve --port=8001

# Acesse: http://localhost:8001
```

---

### ❌ "Permission denied" (macOS/Linux)
**Problema:** Permissões incorretas nas pastas

**Solução:**
```bash
chmod -R 755 storage bootstrap/cache
sudo chown -R $(whoami) storage bootstrap/cache
```

---

### ❌ "Assets (CSS/JS) não carregam"
**Problema:** Assets não foram compilados

**Solução:**
```bash
# Compile os assets
npm run dev

# OU para produção:
npm run build
```

---

### ❌ "Login não funciona"
**Solução:**
```bash
# Resetar o banco e recriar com usuário padrão
php artisan migrate:fresh --seed

# Email: hr@smart.com
# Senha: password
```

---

## 🔐 Segurança

### ⚠️ Importante em Produção:

1. **Altere APP_KEY:** Já vem com `php artisan key:generate`
2. **APP_DEBUG=false:** Nunca deixe `true` em produção
3. **Variáveis Confidenciais:** Nunca compartilhe `.env`
4. **Senhas Padrão:** Mude `hr@smart.com` e sua senha
5. **CORS:** Configure `ALLOWED_HOSTS` para domínios autorizados
6. **HTTPS:** Use SSL/TLS em produção

---

## 📊 Modelos de Dados

### **Tabela: users**
```
id (int) PRIMARY KEY
name (string)
email (string) UNIQUE
password (string) - Criptografada
cpf (string)
address (string)
position (string)
hire_date (date)
role (enum: 'employee', 'hr')
email_verified_at (datetime)
remember_token (string)
created_at (timestamp)
updated_at (timestamp)
```

### **Tabela: time_records**
```
id (int) PRIMARY KEY
user_id (int) FOREIGN KEY → users.id
date (date)
clock_in (time)
lunch_out (time)
lunch_in (time)
clock_out (time)
total_hours (decimal)
created_at (timestamp)
updated_at (timestamp)
```

---

## 🚀 Próximos Passos (Opcional)

Depois que tudo funcionar, você pode adicionar:

1. **Relatórios em PDF**
   ```bash
   composer require barryvdh/laravel-dompdf
   ```

2. **Integração com Email**
   - Notificações de registros
   - Alertas de atraso

3. **Exportar para Excel**
   ```bash
   composer require laravel/excel
   ```

4. **Autenticação 2FA**
   - Google Authenticator
   - SMS codes

5. **Dashboard com Gráficos**
   - Chart.js
   - Dash Analytics

---

## 📞 Suporte Rápido

Se algo não funcionar:

1. Limpe o cache:
   ```bash
   php artisan cache:clear
   php artisan config:clear
   ```

2. Verifique o arquivo `.env`

3. Resetar banco (cuidado, apaga tudo):
   ```bash
   php artisan migrate:fresh --seed
   ```

4. Verifique se Apache e MySQL estão rodando

---

## 📜 Licença

Projeto licenciado sob MIT License. Veja [LICENSE](LICENSE) para detalhes.

---

## 👥 Autor

Desenvolvido como solução para o **Desafio Técnico SMART** de Gestão de RH.

**Tech Stack:** Laravel 12 | PHP 8.2 | MySQL 8.0+ | Tailwind CSS 3.0

---

## 📝 Versão do Projeto

**v1.0.0** • Atualizado em 25 de Abril de 2026

---

**Tudo pronto? Comece agora:** [Instalação Rápida](#-instalação-rápida-windows) ⬆️

---
