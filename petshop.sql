CREATE SCHEMA IF NOT EXISTS `petshop_db` DEFAULT CHARACTER SET utf8 ;
USE `petshop_db` ;

-- -----------------------------------------------------
-- Drop Tables if they exist to apply new schema
-- -----------------------------------------------------
DROP TABLE IF EXISTS `petshop_db`.`movimentacao`;
DROP TABLE IF EXISTS `petshop_db`.`produtos`;
DROP TABLE IF EXISTS `petshop_db`.`usuario`;

-- -----------------------------------------------------
-- Table `petshop_db`.`usuario`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `petshop_db`.`usuario` (
  `idusuario` INT NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(45) NULL,
  `usuario_nome` VARCHAR(45) NULL,
  `senha` VARCHAR(45) NULL,
  PRIMARY KEY (`idusuario`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `petshop_db`.`produtos`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `petshop_db`.`produtos` (
  `idprodutos` INT NOT NULL AUTO_INCREMENT,
  `genero` VARCHAR(45) NULL,
  `peso` VARCHAR(45) NULL,
  `data_validade` DATE NULL,
  `especie` VARCHAR(45) NULL,
  `porte_animal` VARCHAR(45) NULL,
  `marca` VARCHAR(45) NULL,
  `quantidade` INT NULL,
  `estoque_minimo` INT NULL,
  PRIMARY KEY (`idprodutos`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `petshop_db`.`movimentacao`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `petshop_db`.`movimentacao` (
  `idmovimentacao` INT NOT NULL AUTO_INCREMENT,
  `entrada` VARCHAR(45) NULL,
  `saida` VARCHAR(45) NULL,
  `usuario_idusuario` INT NOT NULL,
  `produtos_idprodutos` INT NOT NULL,
  `data_movimentacao` DATE NOT NULL,
  PRIMARY KEY (`idmovimentacao`),
  INDEX `fk_movimentacao_usuario_idx` (`usuario_idusuario` ASC),
  INDEX `fk_movimentacao_produtos1_idx` (`produtos_idprodutos` ASC),
  CONSTRAINT `fk_movimentacao_usuario`
    FOREIGN KEY (`usuario_idusuario`)
    REFERENCES `petshop_db`.`usuario` (`idusuario`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_movimentacao_produtos1`
    FOREIGN KEY (`produtos_idprodutos`)
    REFERENCES `petshop_db`.`produtos` (`idprodutos`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;

-- -----------------------------------------------------
-- População da tabela `usuario`
-- -----------------------------------------------------
INSERT INTO `petshop_db`.`usuario` (`idusuario`, `email`, `usuario_nome`, `senha`) VALUES 
(1, 'renan@email.com', 'Renan', '123'),
(2, 'admin@email.com', 'Administrador', 'admin'),
(3, 'gerente@email.com', 'Gerente', '456')
ON DUPLICATE KEY UPDATE `email` = VALUES(`email`), `usuario_nome` = VALUES(`usuario_nome`), `senha` = VALUES(`senha`);

-- -----------------------------------------------------
-- População da tabela `produtos`
-- -----------------------------------------------------
INSERT INTO `petshop_db`.`produtos` (`idprodutos`, `genero`, `peso`, `data_validade`, `especie`, `porte_animal`, `marca`, `quantidade`, `estoque_minimo`) VALUES
(1, 'Racao Golden', '10.1kg', '2027-12-31', 'Cao', 'Medio', 'Premier', 25, 5),
(2, 'Shampoo Pet', '500ml', '2026-08-15', 'Todos', 'Todos', 'PetClean', 12, 3),
(3, 'Antipulgas Frontline', '15g', '2028-01-20', 'Gato', 'Pequeno', 'Boehringer', 2, 4)
ON DUPLICATE KEY UPDATE `genero` = VALUES(`genero`), `peso` = VALUES(`peso`), `data_validade` = VALUES(`data_validade`), `especie` = VALUES(`especie`), `porte_animal` = VALUES(`porte_animal`), `marca` = VALUES(`marca`), `quantidade` = VALUES(`quantidade`), `estoque_minimo` = VALUES(`estoque_minimo`);

-- -----------------------------------------------------
-- População da tabela `movimentacao`
-- -----------------------------------------------------
INSERT INTO `petshop_db`.`movimentacao` (`idmovimentacao`, `entrada`, `saida`, `usuario_idusuario`, `produtos_idprodutos`, `data_movimentacao`) VALUES
(1, '25', '0', 1, 1, '2026-05-20'),
(2, '12', '0', 2, 2, '2026-05-21'),
(3, '5', '3', 3, 3, '2026-05-22')
ON DUPLICATE KEY UPDATE `entrada` = VALUES(`entrada`), `saida` = VALUES(`saida`), `usuario_idusuario` = VALUES(`usuario_idusuario`), `produtos_idprodutos` = VALUES(`produtos_idprodutos`), `data_movimentacao` = VALUES(`data_movimentacao`);
