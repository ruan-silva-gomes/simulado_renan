# Infraestrutura e Ambiente do Sistema

Aqui listei o que é necessário para rodar o sistema de estoque do Pet Shop, desde o ambiente de desenvolvimento local até os requisitos mínimos de hardware e rede se formos subir isso para produção.

## 1. O que usei para Desenvolver (Ambiente Local)
* **Servidor Web:** Apache (incluso no XAMPP).
* **PHP:** Versão 7.4 ou superior (estou usando extensões `mysqli` e `session`).
* **Banco de Dados:** MySQL ou MariaDB.
* **Ferramenta:** Painel do XAMPP para rodar o Apache e MySQL facilmente.

## 2. Requisitos de Hardware (Para hospedar em um servidor interno)
* **Processador:** Dual-Core 2.0 GHz ou melhor.
* **Memória RAM:** Pelo menos 4 GB.
* **Armazenamento:** 20 GB de espaço livre (se for SSD, melhor para o banco responder mais rápido).

## 3. Requisitos para o Cliente (Computadores do Pet Shop)
* **Acesso:** Qualquer computador, notebook ou tablet conectado na mesma rede.
* **Navegador:** Qualquer navegador moderno com JavaScript ativado (Chrome, Firefox, Edge, etc.).
* **Tela:** Resolução mínima de 1024x768 (o design é responsivo e se ajusta bem).

## 4. Rede e Segurança
* **Protocolo:** HTTP para testar localmente. Em produção, o ideal é usar HTTPS com certificado SSL.
* **Portas do Servidor:**
  - Porta `80` (HTTP) ou `443` (HTTPS) liberadas para o pessoal acessar.
  - Porta `3306` (MySQL) bloqueada para acessos externos, deixando apenas o PHP local acessar o banco por segurança.
* **Backups:** É bom rodar backups diários da tabela usando `mysqldump` para não perder os dados.
