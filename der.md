# Modelagem do Banco de Dados - Diagrama de Entidades e Relacionamentos (DER)

Este documento descreve as entidades, atributos e relacionamentos lógicos do banco de dados `petshop_db`.

## 1. Representação Textual das Entidades

### Entidade: `usuario` (Funcionários do Pet Shop)
* **idusuario** (INT, PK, Auto Increment) - Identificador único do funcionário.
* **email** (VARCHAR(45)) - E-mail de usuário usado para realizar login.
* **usuario_nome** (VARCHAR(45)) - Nome de exibição amigável do funcionário.
* **senha** (VARCHAR(45)) - Senha de acesso criptografada ou em texto simples.

### Entidade: `produtos` (Itens do Estoque)
* **idprodutos** (INT, PK, Auto Increment) - Identificador único do produto.
* **genero** (VARCHAR(45)) - Nome do produto ou categoria (ex: Ração Golden).
* **peso** (VARCHAR(45)) - Peso líquido ou volume (ex: 10.1kg).
* **data_validade** (DATE) - Data limite de validade do produto.
* **especie** (VARCHAR(45)) - Espécie recomendada (ex: Cão, Gato).
* **porte_animal** (VARCHAR(45)) - Porte do animal indicado (ex: Médio).
* **marca** (VARCHAR(45)) - Fabricante do produto (ex: Premier).
* **quantidade** (INT) - Quantidade física atualmente em estoque.
* **estoque_minimo** (INT) - Quantidade mínima exigida para alertar abastecimento.

### Entidade: `movimentacao` (Histórico de Entradas/Saídas)
* **idmovimentacao** (INT, PK, Auto Increment) - Identificador único da transação.
* **entrada** (VARCHAR(45)) - Quantidade de itens que entraram (0 se for saída).
* **saida** (VARCHAR(45)) - Quantidade de itens que saíram (0 se for entrada).
* **usuario_idusuario** (INT, FK) - ID do funcionário responsável pela operação.
* **produtos_idprodutos** (INT, FK) - ID do produto que sofreu a alteração de saldo.
* **data_movimentacao** (DATE) - Data informada da ocorrência da movimentação.

---

## 2. Diagrama de Relacionamentos (Mermaid)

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

## 3. Regras de Integridade
1. **Relacionamento Usuário -> Movimentação (1:N):** Um funcionário pode registrar nenhuma ou várias movimentações de estoque. Cada movimentação está associada obrigatoriamente a um único usuário.
2. **Relacionamento Produto -> Movimentação (1:N):** Um produto pode passar por nenhuma ou várias movimentações de entrada/saída. Cada movimentação é atrelada a exatamente um produto.
3. **Restrição de Exclusão (ON DELETE NO ACTION / CASCADE):** Para manter a rastreabilidade financeira e de estoque, exclusões são controladas. No script fornecido, caso o usuário queira remover um produto diretamente, o sistema garante a exclusão prévia de seus históricos associados de movimentação.
