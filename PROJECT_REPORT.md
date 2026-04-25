# Relatório Técnico — Projeto Smart HR

Este documento fornece uma visão completa de tudo que foi implementado no sistema **Smart HR**, desde a arquitetura de backend até o sistema de design frontend.

---

## 1. Visão Geral do Projeto
O **Smart HR** é uma solução moderna para Gestão de Recursos Humanos e Controle de Jornada. Desenvolvido para atender aos requisitos de um desafio técnico, o sistema foca em usabilidade, segurança e precisão no registro de ponto.

### Core Stack:
- **Framework:** Laravel 11
- **Linguagem:** PHP 8.3
- **Frontend:** Blade, Tailwind CSS, Vanilla JS
- **Estilização:** Sistema de Design Premium Dark (Glassmorphism)
- **Banco de Dados:** MySQL
- **Autenticação:** Laravel Breeze

---

## 2. Arquitetura do Banco de Dados
A modelagem foi projetada para ser simples, porém robusta, garantindo a integridade dos dados e a facilidade de expansão.

### Entidades Principais:
1.  **Users (Funcionários/RH):**
    - Armazena dados de perfil (Nome, CPF, Endereço, Cargo, Data de Admissão).
    - Distingue papéis através da coluna `role` (`hr` ou `employee`).
2.  **TimeRecords (Ponto Eletrônico):**
    - Relacionamento de 1:N com a tabela `users`.
    - Colunas para os 4 marcos temporais: `clock_in`, `lunch_out`, `lunch_in`, `clock_out`.
    - Coluna `total_hours` para cache de cálculo diário.

---

## 3. Lógica de Negócio e Backend

### Controle de Acesso (RBAC)
- O sistema utiliza um middleware personalizado `IsHR` para proteger rotas administrativas.
- **Funcionário:** Acesso apenas ao seu próprio ponto e dashboard pessoal.
- **Gestor de RH:** Acesso ao painel geral, cadastro de funcionários e visualização de todos os registros.

### Sistema de Registro de Ponto Sequencial
A lógica foi implementada no `TimeRecordController` para garantir a ordem correta conforme exigido:
1.  **Entrada** → 2. **Saída Almoço** → 3. **Volta Almoço** → 4. **Saída Final**
- O sistema detecta automaticamente o próximo passo baseado nos registros do dia (`Carbon::today()`).
- O botão na interface é dinâmico, trocando o texto e a ação conforme o progresso do funcionário.

### Cálculo Automático de Horas
Fórmula implementada: `(Saída Almoço - Entrada) + (Saída Final - Volta Almoço)`.
O cálculo é realizado assim que o quarto batimento (`clock_out`) é registrado, utilizando a biblioteca `Carbon` para precisão.

---

## 4. Design e Experiência do Usuário (UI/UX)

O projeto recebeu um tratamento visual "Premium Dark Theme", focado em interfaces corporativas modernas.

### Elementos de Design:
- **Glassmorphism:** Uso de `backdrop-filter: blur(16px)` e fundos semi-transparentes (`rgba`) para criar profundidade.
- **Paleta de Cores:** Fundo Slate Dark (`#0f172a`), cores de destaque em Indigo e Cyan.
- **Micro-interações:**
    - Efeitos de *hover* em cards com leve subida e brilho periférico.
    - Botão de "Bater Ponto" com animação de pulsação suave (`pulse-glow`).
    - *Progress Steps* visuais no dashboard para mostrar o status da jornada do dia.
- **Responsividade:** Layout totalmente adaptável para dispositivos móveis, com ajustes em tipografia e espaçamento via `media queries`.

---

## 5. Funcionalidades Implementadas

### Para o Gestor de RH:
- **Dashboard Geral:** Métricas de total de funcionários e monitoramento de atividades.
- **Gestão de Funcionários:** Lista completa e formulário de cadastro com validação de CPF e E-mail.
- **Relatório de Ponto:** Visualização consolidada de todos os registros da equipe.

### Para o Funcionário:
- **Dashboard Pessoal:** Relógio em tempo real, status da jornada atual e histórico de batimentos.
- **Registro Simples:** Interface de um clique para marcar o ponto.
- **Histórico:** Visualização das horas trabalhadas nos dias anteriores.

---

## 6. Segurança e Melhores Práticas
- **FormRequests:** Validação centralizada para entrada de dados.
- **Mass Assignment:** Configuração correta de `$fillable` nos Models para prevenir injeções indesejadas.
- **Environment:** Configuração via `.env` para facilidade de deploy em diferentes ambientes.
- **Database Seeding:** Inclui um usuário RH padrão (`hr@smart.com`) para validação imediata.

---

## 7. Instruções de Instalação e Execução
1.  Clone o repositório.
2.  Instale as dependências: `composer install` e `npm install`.
3.  Configure o `.env` com seu banco de dados MySQL.
4.  Gere a chave: `php artisan key:generate`.
5.  Execute as migrações e seeders: `php artisan migrate --seed`.
6.  Inicie o servidor e o pipeline de assets: `php artisan serve` e `npm run dev`.

---

**Relatório gerado por Antigravity (IA) — 13 de Abril de 2026.**
