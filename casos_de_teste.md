# Descritivo de Casos de Teste de Software

Este documento apresenta os casos de teste funcionais criados para validar a corretude e confiabilidade do Sistema de Controle de Estoque de Pet Shop.

## CT01: Autenticação de Usuário (Login)
* **Objetivo:** Verificar se o sistema realiza a autenticação com sucesso.
* **Passos:**
  1. Acessar `login.php`.
  2. Preencher o campo de e-mail com `renan@email.com` e senha com `123`.
  3. Clicar em "Enviar".
* **Resultado Esperado:** O usuário deve ser autenticado com sucesso e redirecionado para a página `dasboard.php`. O cabeçalho deve exibir "Olá, Renan".

## CT02: Falha na Autenticação (Login Inválido)
* **Objetivo:** Garantir o comportamento de tratamento de erro no login.
* **Passos:**
  1. Acessar `login.php`.
  2. Preencher o campo de e-mail com `email_inexistente@email.com` e senha com `senha_errada`.
  3. Clicar em "Enviar".
* **Resultado Esperado:** O sistema deve recarregar a página com o parâmetro `?erro` na URL. Um alerta vermelho com o texto "Deu ruim o Login" deve ser exibido.

## CT03: Proteção de Acesso Direto (Segurança)
* **Objetivo:** Validar se páginas internas bloqueiam acessos sem login ativo.
* **Passos:**
  1. Abrir uma aba anônima no navegador.
  2. Tentar acessar diretamente o endereço `dasboard.php` ou `cadastro_produto.php`.
* **Resultado Esperado:** O sistema deve barrar o acesso e redirecionar o usuário imediatamente para a tela `login.php`.

## CT04: Cadastro de Novo Produto (Sucesso)
* **Objetivo:** Validar o cadastro de um produto com preenchimento correto.
* **Passos:**
  1. Acessar `cadastro_produto.php`.
  2. Preencher os campos: Gênero/Nome = `Racao Royal Canin`, Peso = `15kg`, Validade = `2027-10-10`, Espécie = `Cao`, Porte = `Medio`, Marca = `Royal Canin`, Estoque Inicial = `10`, Estoque Mínimo = `3`.
  3. Clicar em "Cadastrar Produto".
* **Resultado Esperado:** Uma mensagem de sucesso verde "Produto cadastrado com sucesso!" deve ser exibida. O produto deve aparecer na tabela listada na parte inferior da tela.

## CT05: Validação de Campos Vazios no Cadastro
* **Objetivo:** Validar se o sistema bloqueia cadastros incompletos.
* **Passos:**
  1. Acessar `cadastro_produto.php`.
  2. Deixar o campo Gênero/Nome vazio. Preencher os outros.
  3. Clicar em "Cadastrar Produto".
* **Resultado Esperado:** O navegador deve emitir um alerta indicando que o campo é obrigatório (validação HTML5/JS), impedindo a submissão.

## CT06: Busca de Produto na Listagem
* **Objetivo:** Filtrar produtos por termo de busca.
* **Passos:**
  1. Acessar `cadastro_produto.php`.
  2. Digitar `Golden` no campo de pesquisa.
  3. Clicar em "Buscar".
* **Resultado Esperado:** A tabela de produtos deve recarregar listando apenas os produtos que possuem o termo "Golden" em suas especificações.

## CT07: Edição de Produto Existente
* **Objetivo:** Validar se o preenchimento e a gravação de alterações funcionam.
* **Passos:**
  1. Acessar `cadastro_produto.php`.
  2. Clicar no botão "Editar" de um produto na lista.
  3. O formulário deve carregar os dados do produto automaticamente.
  4. Alterar o peso do produto para `12kg`.
  5. Clicar em "Atualizar Produto".
* **Resultado Esperado:** O sistema salva as alterações, redireciona o usuário recarregando a tabela, e exibe o peso alterado de `12kg` na listagem.

## CT08: Registro de Movimentação de Entrada
* **Objetivo:** Registrar entrada e somar ao saldo do estoque.
* **Passos:**
  1. Acessar `gestao_estoque.php`.
  2. Selecionar o produto `Racao Golden` (Saldo atual: `25`).
  3. Escolher o tipo: `Entrada (Abastecimento)`.
  4. Inserir Quantidade = `5`.
  5. Inserir a data de hoje.
  6. Clicar em "Registrar Operação".
* **Resultado Esperado:** Exibir mensagem de sucesso. Na listagem de histórico, a nova entrada de 5 unidades deve aparecer no topo. O saldo de estoque no dropdown do produto deve passar para `30`.

## CT09: Registro de Movimentação de Saída com Alerta de Estoque Mínimo
* **Objetivo:** Reduzir o estoque e alertar quando este ficar abaixo do mínimo.
* **Passos:**
  1. Acessar `gestao_estoque.php`.
  2. Selecionar o produto `Shampoo Pet` (Saldo atual: `12`, Mínimo: `3`).
  3. Escolher o tipo: `Saída (Venda/Consumo)`.
  4. Inserir Quantidade = `10` (deixando o saldo restante em `2`, que é inferior a `3`).
  5. Clicar em "Registrar Operação".
* **Resultado Esperado:** O sistema deve gravar a saída com sucesso e exibir imediatamente um alerta popup (JavaScript) e um aviso visual (amarelo) contendo: "ATENÇÃO: O estoque do produto 'Shampoo Pet' ficou abaixo do mínimo configurado!".

## CT10: Impedir Saída Superior ao Estoque Disponível
* **Objetivo:** Impedir transações inválidas que resultariam em estoque negativo.
* **Passos:**
  1. Acessar `gestao_estoque.php`.
  2. Selecionar o produto `Antipulgas Frontline` (Saldo atual: `2`).
  3. Escolher o tipo: `Saída`.
  4. Inserir Quantidade = `5`.
  5. Clicar em "Registrar Operação".
* **Resultado Esperado:** O navegador emitirá um alerta no submit bloqueando o envio, ou o PHP retornará uma mensagem de erro vermelha: "Erro: Quantidade de saída superior ao estoque disponível". O saldo continuará em `2`.
