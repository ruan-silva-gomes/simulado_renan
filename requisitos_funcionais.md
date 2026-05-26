# Requisitos Funcionais do Sistema

Esta é a lista com tudo o que o sistema de controle de estoque do Pet Shop precisa fazer na prática. Organizei por módulos para ficar mais fácil de entender.

## 1. Login e Segurança (Autenticação)
* **RF001 - Fazer Login:** O sistema deve permitir o login de gerentes e atendentes usando e-mail e senha cadastrados.
* **RF002 - Redirecionamento após Login:** Assim que o usuário logar, ele deve ir direto para a Dashboard (tela principal).
* **RF003 - Erro de Login:** Se a senha ou e-mail estiverem errados, o sistema deve mostrar o aviso "Deu ruim o Login" e continuar na tela de login.
* **RF004 - Bloquear Páginas Internas:** Se alguém tentar entrar na Dashboard ou nas telas de cadastro/estoque direto pela URL sem estar logado, o sistema deve chutar de volta para a tela de login.
* **RF005 - Botão de Logout:** O usuário deve conseguir deslogar do sistema clicando em um botão que destrói a sessão e volta para o login.

## 2. Painel Principal (Dashboard)
* **RF006 - Mostrar Nome do Usuário:** O topo do painel principal precisa exibir o nome de quem está logado.
* **RF007 - Menu de Navegação:** A Dashboard deve ter atalhos fáceis para a tela de Cadastro de Produtos e para a Gestão de Estoque.

## 3. Cadastro de Produtos
* **RF008 - Cadastrar Novo Produto:** O sistema deve salvar: nome do produto, peso, validade, espécie, porte do animal, marca, estoque inicial e estoque mínimo.
* **RF009 - Editar Produto:** Deve ser possível alterar qualquer informação de um produto já cadastrado.
* **RF010 - Excluir Produto:** Deve ser possível apagar um produto e também o histórico de movimentações dele automaticamente.
* **RF011 - Validar Campos:** O sistema não pode deixar cadastrar se faltar algum campo. O estoque e o estoque mínimo precisam ser números válidos maiores ou iguais a zero.
* **RF012 - Buscar Produtos:** Criar um campo de busca para filtrar a tabela de produtos por nome, marca, espécie ou porte.
* **RF013 - Lista de Produtos cadastrados:** Exibir a tabela com todos os produtos na mesma tela de cadastro e destacar visualmente (ex: cor vermelha/amarela) os que estiverem com estoque abaixo do mínimo.

## 4. Gestão e Movimentações de Estoque
* **RF014 - Lista de Produtos em Ordem Alfabética:** No formulário de movimentação, o campo de seleção de produtos deve listar as opções em ordem alfabética.
* **RF015 - Registrar Entrada e Saída:** Deve ser possível registrar entradas (quando chega mais mercadoria) e saídas (vendas ou perdas).
* **RF016 - Informar Data e Quantidade:** Toda movimentação precisa obrigatoriamente ter a quantidade e a data informadas.
* **RF017 - Alerta de Estoque Mínimo:** Quando for feita uma saída e a quantidade restante ficar abaixo do estoque mínimo do produto, o sistema precisa mostrar um alerta visual/popup na hora.
* **RF018 - Bloquear Estoque Negativo:** O sistema não pode deixar registrar uma saída maior do que a quantidade que temos disponível em estoque.
* **RF019 - Histórico de Movimentações:** Salvar tudo na tabela de movimentações contendo a data, quantidade, produto e o usuário que fez o registro.
