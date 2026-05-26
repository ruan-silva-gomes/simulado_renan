# Estrutura do Banco de Dados (DER)

Desenhei a modelagem do banco de dados `petshop_db` para guardar as informações de usuários, produtos e histórico de movimentações do pet shop. Abaixo está a descrição das tabelas e o diagrama visual.

## 1. Tabelas do Banco de Dados

### Tabela: `usuario` (Quem acessa o sistema)
* **idusuario** (INT, PK, Auto Increment) - ID do funcionário.
* **email** (VARCHAR(45)) - E-mail usado no login.
* **usuario_nome** (VARCHAR(45)) - Nome que aparece no painel.
* **senha** (VARCHAR(45)) - Senha de acesso.

### Tabela: `produtos` (Itens do estoque)
* **idprodutos** (INT, PK, Auto Increment) - ID do produto.
* **genero** (VARCHAR(45)) - Nome/categoria do produto (ex: Ração Golden).
* **peso** (VARCHAR(45)) - Peso ou volume (ex: 15kg).
* **data_validade** (DATE) - Validade do produto.
* **especie** (VARCHAR(45)) - Para qual animal serve (ex: Cão).
* **porte_animal** (VARCHAR(45)) - Porte indicado (ex: Médio).
* **marca** (VARCHAR(45)) - Marca do fabricante.
* **quantidade** (INT) - Quantidade atual no estoque.
* **estoque_minimo** (INT) - Quantidade mínima para gerar alertas de compra.

### Tabela: `movimentacao` (Histórico de entradas e saídas)
* **idmovimentacao** (INT, PK, Auto Increment) - ID da operação.
* **entrada** (VARCHAR(45)) - Quantidade que entrou (ou 0 se for saída).
* **saida** (VARCHAR(45)) - Quantidade que saiu (ou 0 se for entrada).
* **usuario_idusuario** (INT, FK) - Quem realizou a movimentação.
* **produtos_idprodutos** (INT, FK) - Qual produto foi alterado.
* **data_movimentacao** (DATE) - Data em que a operação aconteceu.

---

## 2. Diagrama ER (Mermaid)

```mermaid
erDiagram
    USUARIO {
        int idusuario PK
        string email
        string usuario_nome
        string senha
    }
    PRODUTOS {
        int idprodutos PK
        string genero
        string peso
        date data_validade
        string especie
        string porte_animal
        string marca
        int quantidade
        int estoque_minimo
    }
    MOVIMENTACAO {
        int idmovimentacao PK
        string entrada
        string saida
        int usuario_idusuario FK
        int produtos_idprodutos FK
        date data_movimentacao
    }

    USUARIO ||--o{ MOVIMENTACAO : "registra"
    PRODUTOS ||--o{ MOVIMENTACAO : "sofre"
```

## 3. Como os dados se relacionam (Regras)
1. **Relação Usuário -> Movimentação (1:N):** Cada movimentação do sistema é vinculada obrigatoriamente a um usuário logado. Um usuário pode fazer várias movimentações.
2. **Relação Produto -> Movimentação (1:N):** Cada movimentação é de um único produto, mas um produto pode ter várias movimentações registradas na história dele.
3. **Exclusões no Banco:** Para não quebrar o histórico de estoque, se eu precisar excluir um produto, o banco garante que as movimentações antigas dele também sejam limpas para manter a integridade referencial.
