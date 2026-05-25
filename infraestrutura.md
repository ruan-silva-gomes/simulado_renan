# Lista de Requisitos de Infraestrutura

Este documento descreve os requisitos de hardware, software e rede necessários para implantar, hospedar e executar o Sistema de Controle de Estoque para o Pet Shop.

## 1. Ambiente de Desenvolvimento / Servidor Local (XAMPP)
* **Servidor Web:** Apache HTTP Server 2.4 ou superior.
* **Interpretador PHP:** PHP 7.4, 8.0 ou 8.1+ (com suporte às extensões `mysqli` e `session`).
* **Sistema Gerenciador de Banco de Dados (SGBD):** MySQL 5.7+ ou MariaDB 10.4+.
* **Ferramenta de Configuração:** Painel de controle do XAMPP (Windows), WampServer ou Docker (com imagem `php:apache` e `mysql`).

## 2. Requisitos de Hardware Mínimos (Servidor de Hospedagem Interno)
* **Processador:** Dual-Core 2.0 GHz ou superior.
* **Memória RAM:** 4 GB de memória RAM dedicada.
* **Armazenamento:** 20 GB de espaço em disco livre (SSD recomendado para maior performance em leitura/escrita do banco de dados).

## 3. Requisitos do Cliente (Estações de Trabalho do Pet Shop)
* **Dispositivo:** Computador desktop, notebook ou tablet.
* **Navegador Web:** Navegadores modernos com suporte a HTML5, CSS3 e JavaScript habilitados. Exemplos:
  * Google Chrome (v90 ou superior)
  * Mozilla Firefox (v85 ou superior)
  * Microsoft Edge (v90 ou superior)
* **Resolução de Tela Mínima:** 1024x768 pixels (layout responsivo otimizado para desktops e telas médias).

## 4. Requisitos de Rede e Segurança
* **Protocolo de Comunicação:** HTTP/1.1 para ambiente local. HTTPS recomendado para implantação em produção (uso de certificado SSL/TLS).
* **Portas de Rede:**
  * Porta `80` (HTTP) / `443` (HTTPS) para acesso externo ao servidor web.
  * Porta `3306` (MySQL) - deve permanecer fechada/bloqueada para conexões de fora do servidor local por questões de segurança.
* **Backup de Dados:** Rotina configurada de backup diário (Dump automático via `mysqldump`) para o arquivo `petshop.sql`.
