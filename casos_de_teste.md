# Casos de Teste do Sistema

Escrevi estes casos de teste para validar se as funcionalidades do sistema de estoque do Pet Shop estão funcionando como planejado. Cada caso descreve o que fazer e qual o comportamento esperado do sistema.

---

## CT01: Login no Sistema
* **O que testar:** Ver se o login funciona com a senha correta.
* **Passos:**
  1. Entrar na tela `login.php`.
  2. Digitar o e-mail `renan@email.com` e a senha `123`.
  3. Clicar em "Enviar".
* **Resultado Esperado:** O sistema entra com sucesso, vai para a página `dasboard.php` e mostra "Olá, Renan" no topo.

## CT02: Login com Dados Errados
* **O que testar:** Ver se o sistema barra um login inválido.
* **Passos:**
  1. Entrar na tela `login.php`.
  2. Colocar o e-mail `email_inexistente@email.com` e a senha `senha_errada`.
  3. Clicar em "Enviar".
* **Resultado Esperado:** A página recarrega com o parâmetro `?erro` na URL e exibe o alerta em vermelho: "Deu ruim o Login".

## CT03: Acesso Direto sem Login (Segurança)
* **O que testar:** Garantir que ninguém consegue entrar nas páginas internas sem estar logado.
* **Passos:**
  1. Abrir uma aba anônima.
  2. Tentar acessar direto o link `dasboard.php` ou `cadastro_produto.php`.
* **Resultado Esperado:** O sistema bloqueia o acesso e joga o usuário de volta para a tela de `login.php`.

## CT04: Cadastro de Produto com Sucesso
* **O que testar:** Cadastrar um produto preenchendo todos os campos corretamente.
* **Passos:**
  1. Ir para a tela `cadastro_produto.php`.
  2. Preencher: Nome = `Racao Royal Canin`, Peso = `15kg`, Validade = `2027-10-10`, Espécie = `Cao`, Porte = `Medio`, Marca = `Royal Canin`, Estoque Inicial = `10`, Estoque Mínimo = `3`.
  3. Clicar em "Cadastrar Produto".
* **Resultado Esperado:** Aparece a mensagem verde "Produto cadastrado com sucesso!" e o produto é listado na tabela embaixo.

## CT05: Cadastro com Campo Vazio
* **O que testar:** Ver se o sistema impede o cadastro se faltar alguma informação obrigatória.
* **Passos:**
  1. Ir para a tela `cadastro_produto.php`.
  2. Deixar o campo de Nome/Gênero em branco, preenchendo o resto.
  3. Clicar em "Cadastrar Produto".
* **Resultado Esperado:** O navegador exibe um alerta de campo obrigatório e não deixa enviar o formulário.

## CT06: Buscar Produto na Tabela
* **O que testar:** Filtrar os produtos na listagem pelo campo de pesquisa.
* **Passos:**
  1. Ir para a tela `cadastro_produto.php`.
  2. Digitar `Golden` no campo de busca.
  3. Clicar em "Buscar".
* **Resultado Esperado:** A tabela recarrega mostrando apenas os produtos que têm "Golden" no nome, marca, etc.

## CT07: Editar Produto
* **O que testar:** Alterar as informações de um produto que já está cadastrado.
* **Passos:**
  1. Ir para `cadastro_produto.php`.
  2. Clicar no botão "Editar" de algum produto da lista.
  3. Verificar se o formulário carregou os dados dele.
  4. Mudar o peso para `12kg`.
  5. Clicar em "Atualizar Produto".
* **Resultado Esperado:** O sistema grava a alteração, atualiza a tabela e mostra o novo peso de `12kg`.

## CT08: Entrada de Estoque (Abastecimento)
* **O que testar:** Dar entrada em um produto e ver se o saldo aumenta.
* **Passos:**
  1. Ir para a tela `gestao_estoque.php`.
  2. Selecionar `Racao Golden` (que tem 25 unidades atualmente).
  3. Escolher o tipo: `Entrada (Abastecimento)`.
  4. Colocar Quantidade = `5`.
  5. Colocar a data atual.
  6. Clicar em "Registrar Operação".
* **Resultado Esperado:** Mostra mensagem de sucesso. A entrada de 5 itens aparece no topo do histórico e o saldo do produto vai para `30`.

## CT09: Saída de Estoque com Alerta de Estoque Mínimo
* **O que testar:** Registrar uma saída e ver se o sistema alerta que o estoque ficou abaixo do mínimo.
* **Passos:**
  1. Ir para a tela `gestao_estoque.php`.
  2. Selecionar `Shampoo Pet` (Saldo atual: `12`, Mínimo: `3`).
  3. Escolher o tipo: `Saída (Venda/Consumo)`.
  4. Colocar Quantidade = `10` (sobrando apenas 2 no estoque).
  5. Clicar em "Registrar Operação".
* **Resultado Esperado:** A saída é registrada e o sistema exibe um alerta em tela (popup JavaScript ou aviso em amarelo) avisando: "ATENÇÃO: O estoque do produto 'Shampoo Pet' ficou abaixo do mínimo configurado!".

## CT10: Tentar retirar mais do que tem no Estoque
* **O que testar:** Impedir que o estoque fique negativo.
* **Passos:**
  1. Ir para a tela `gestao_estoque.php`.
  2. Selecionar `Antipulgas Frontline` (Saldo atual: `2`).
  3. Escolher o tipo: `Saída`.
  4. Colocar Quantidade = `5`.
  5. Clicar em "Registrar Operação".
* **Resultado Esperado:** O sistema bloqueia a operação (por validação no HTML ou mensagem de erro em vermelho do PHP): "Erro: Quantidade de saída superior ao estoque disponível". O saldo deve continuar em `2`.
