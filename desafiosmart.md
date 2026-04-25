Desafio Técnico — SMART
Sistema de RH e Controle de Jornada
1. Objetivo
Desenvolver um sistema web simples para gestão de funcionários e controle de
jornada de trabalho, utilizando Laravel.
Este desafio tem como objetivo avaliar:
•
•
•
•
•
•
Lógica de programação
Organização de código
Conhecimento em Laravel
Capacidade de modelagem de dados
Implementação de regras de negócio
Clareza na estruturação do projeto
Mais importante do que finalizar todas as funcionalidades é demonstrar boa estrutura
de código e raciocínio na construção da aplicação.
2. Contexto do Problema
Uma empresa precisa de um sistema interno de RH para gerenciar seus funcionários e
acompanhar a jornada de trabalho diária.
O sistema deverá permitir:
•
•
•
•
Cadastro de funcionários
Registro de ponto
Visualização de horas trabalhadas
Acompanhamento da jornada pelos gestores de RH3. Tipos de Usuário
O sistema terá dois tipos de usuário.
3.1 Funcionário
Pode:
•
•
•
Registrar seus horários de trabalho
Visualizar suas horas trabalhadas
Visualizar seu histórico de registros
Não pode:
•
Visualizar dados de outros funcionários
3.2 Gestor de RH
Pode:
•
•
•
Cadastrar funcionários
Visualizar todos os registros de ponto
Acessar um painel geral com informações da equipe
4. Tecnologias Esperadas
Utilize preferencialmente:
•
•
•
•
•
PHP
Laravel (versão mais recente estável)
HTML / CSS / JavaScript
Banco de dados relacional (MySQL, PostgreSQL, etc.)
Git
Ferramentas adicionais podem ser utilizadas livremente.5. Autenticação
O sistema deve possuir:
•
•
•
Registro de usuários
Login
Logout
Sugestão:
Laravel Breeze
ou outra solução de autenticação do Laravel.
6. Cadastro de Funcionários
O sistema deve permitir o cadastro de funcionários.
Cada funcionário deve possuir:
•
•
•
•
•
•
Nome
E-mail
CPF
Endereço
Cargo
Data de admissão
Esses funcionários devem poder acessar o sistema para registrar sua jornada.
7. Registro de Jornada de Trabalho
Funcionários devem poder registrar seus horários de trabalho utilizando botões de
registro de ponto.
Cada dia de trabalho deve possuir os seguintes registros:
1.
2.
3.
4.
Entrada
Saída para almoço
Retorno do almoço
Saída final
Os horários devem ser registrados automaticamente com data e hora atuais do
sistema.8. Regras de Negócio
O sistema deve implementar as seguintes regras.
8.1 Um registro por funcionário por dia
Cada funcionário deve possuir apenas um registro de jornada por dia.
8.2 Ordem correta dos registros
Os registros devem seguir obrigatoriamente a sequência:
Entrada → Saída almoço → Volta almoço → Saída final
Não deve ser possível registrar um horário fora da ordem correta.
8.3 Cálculo automático de horas trabalhadas
O sistema deve calcular automaticamente as horas trabalhadas no dia.
Regra de cálculo:
Horas trabalhadas =
(clock_out - clock_in) - (lunch_in - lunch_out)
9. Listagens
9.1 Lista de Funcionários
Exibir:
•
•
•
Nome
Cargo
Data de admissão9.2 Lista de Registros de Ponto
Exibir:
•
•
•
•
•
Funcionário
Data
Horário de entrada
Horário de saída
Total de horas trabalhadas
10. Dashboard
O sistema deve possuir um painel de visualização de informações.
10.1 Dashboard do Gestor de RH
Sugestões de informações:
•
•
•
Total de funcionários
Registros de ponto do dia
Horas trabalhadas por funcionário
10.2 Dashboard do Funcionário
Exibir informações do próprio usuário, como:
•
•
•
Horas trabalhadas no dia
Último registro realizado
Histórico recente de jornadas
11. Validações
Os dados devem ser validados no backend utilizando recursos do Laravel.
Exemplos de validações:
•
•
•
Campos obrigatórios
Formato de e-mail
Impedir registros duplicados de jornada no mesmo dia12. Boas Práticas Esperadas
Durante a implementação, esperamos ver:
•
•
•
•
•
•
Código organizado
Uso adequado de Models, Controllers e Migrations
Relacionamentos bem definidos entre entidades
Separação de responsabilidades
Validações no backend
Uso correto do Eloquent
13. Diferenciais
Caso deseje ir além, você pode implementar melhorias como:
•
•
•
•
Uso de AJAX para registrar ponto sem recarregar a página
Interface mais amigável
Filtros nas tabelas
Uso de DataTables
14. Bônus (Opcional)
Funcionalidades extras que agregam valor:
•
•
•
•
•
Cálculo de horas extras
Controle de carga horária mensal
Exportação de dados (CSV ou PDF)
Dashboard com métricas mais avançadas
Edição de registros de ponto pelo gestor de RH
15. Ponto Mais Importante
Mais importante do que completar todas as funcionalidades é demonstrar:
•
•
•
•
Boa modelagem de banco de dados
Organização do código
Implementação clara das regras de negócio
Estrutura lógica da aplicação
Explique suas decisões no README do projeto.16. Entrega
O desafio deve ser entregue através de um repositório público no GitHub.
O repositório deve conter:
•
•
•
Código-fonte completo
Histórico de commits
Arquivo README.md
17. README.md
O README deve conter:
Instruções para rodar o projeto
Exemplo:
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
Tecnologias utilizadas
Liste as principais ferramentas utilizadas.
Decisões técnicas
Explique brevemente:
•
•
•
Como modelou o banco de dados
Onde implementou as regras de negócio
Como organizou o projeto18. Critérios de Avaliação
Modelagem de dados
Regras de negócio
Organização de código
Funcionalidade
Git + Documentação
19. Pontos Extras
•
•
•
•
Interface bem estruturada
Uso de AJAX
Funcionalidades extras bem implementadas
Organização avançada da aplicação
20. Observações Importantes
•
•
•
Não é necessário implementar tudo.
Priorize qualidade ao invés de quantidade.
Explique suas decisões técnicas no README.
