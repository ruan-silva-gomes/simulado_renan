# Lista de Requisitos Funcionais (RF)

Este documento descreve os Requisitos Funcionais do Sistema de Controle de Estoque para o Pet Shop.

## 1. Módulo de Autenticação (Login)
* **RF001 - Autenticação de Usuário:** O sistema deve permitir que gerentes e atendentes façam login utilizando e-mail e senha.
* **RF002 - Redirecionamento Pós-Autenticação:** O sistema deve redirecionar o usuário autenticado diretamente para o painel principal (Dashboard).
* **RF003 - Tratamento de Erro de Login:** O sistema deve validar as credenciais e, em caso de erro, exibir uma mensagem explicativa ("Deu ruim o Login") e manter o usuário na tela de login com o parâmetro de erro.
* **RF004 - Proteção de Rotas:** O sistema deve bloquear o acesso de usuários não autenticados a qualquer tela interna (Dashboard, Cadastro, Estoque), redirecionando-os para a tela de login.
* **RF005 - Encerramento de Sessão (Logout):** O sistema deve fornecer um botão de logout que destrói a sessão atual e redireciona o usuário para a tela de login.

## 2. Interface Principal (Dashboard)
* **RF006 - Exibição do Nome do Usuário:** O painel principal deve exibir o nome do usuário autenticado e ativo na sessão.
* **RF007 - Navegação Centralizada:** A dashboard deve fornecer atalhos de navegação rápidos e funcionais para a tela de Cadastro de Produtos e a tela de Gestão de Estoque.

## 3. Cadastro de Produtos
* **RF008 - Inserção de Novo Produto:** O sistema deve permitir o cadastro de produtos contendo: gênero/nome, peso/volume, data de validade, espécie indicada, porte do animal, marca/fabricante, quantidade em estoque inicial e limite mínimo para alertas.
* **RF009 - Edição de Produto:** O sistema deve permitir a alteração das informações de qualquer produto já cadastrado.
* **RF010 - Exclusão de Produto:** O sistema deve permitir a remoção física de um produto e, por consequência, suas movimentações históricas associadas.
* **RF011 - Validação de Dados de Cadastro:** O sistema deve validar no cliente (JS) e no servidor (PHP) se todos os campos obrigatórios foram informados e se os valores de estoque e estoque mínimo são numéricos e maiores/iguais a zero.
* **RF012 - Campo de Busca de Produtos:** O sistema deve disponibilizar um campo de pesquisa que permita filtrar os produtos listados por gênero/nome, marca, espécie ou porte.
* **RF013 - Listagem em Tempo Real:** A tela de cadastro deve listar em tempo real todos os produtos cadastrados com indicação visual crítica caso a quantidade esteja abaixo do mínimo.

## 4. Gestão de Estoque
* **RF014 - Listagem em Ordem Alfabética:** A tela de movimentação deve listar os produtos ativos em ordem alfabética (por gênero/nome) para fácil localização.
* **RF015 - Registro de Movimentações (Entrada e Saída):** O sistema deve permitir registrar operações de entrada (abastecimento) e saída (consumo/venda) para qualquer produto selecionado.
* **RF016 - Informação de Data e Quantidade:** O operador deve informar obrigatoriamente a data em que ocorreu a movimentação e a quantidade movimentada.
* **RF017 - Alertas de Estoque Mínimo:** Ao realizar uma movimentação de saída, o sistema deve verificar se a nova quantidade em estoque ficou menor do que o mínimo configurado para o produto. Se sim, deve exibir um alerta sonoro/visual em tela imediatamente.
* **RF018 - Bloqueio de Saldo Negativo:** O sistema deve impedir saídas de estoque cuja quantidade informada seja superior ao saldo atualmente disponível.
* **RF019 - Histórico de Rastreabilidade:** O sistema deve salvar cada entrada/saída em uma tabela de movimentação, registrando a data informada, a quantidade, o produto correspondente e o ID do usuário responsável pela ação.
