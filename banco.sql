-- -----------------------------------------------------
-- Schema banco_ppt
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema banco_ppt
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `banco_ppt` ;
USE `banco_ppt` ;

-- -----------------------------------------------------
-- Table `banco_ppt`.`cliente`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `banco_ppt`.`cliente` (
  `idcliente` INT NOT NULL,
  `nome` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `cidade` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`idcliente`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `banco_ppt`.`produto`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `banco_ppt`.`produto` (
  `idproduto` INT NOT NULL,
  `nome` VARCHAR(45) NOT NULL,
  `preco` DECIMAL(8,2) NOT NULL,
  `estoque` INT NOT NULL,
  `descricao` TEXT NULL,
  `foto` VARCHAR(200) NULL,
  PRIMARY KEY (`idproduto`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `banco_ppt`.`pedido`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `banco_ppt`.`pedido` (
  `idpedido` INT NOT NULL,
  `idproduto` INT NOT NULL,
  `idcliente` INT NOT NULL,
  `quantidade` INT NOT NULL,
  `data_pedido` TIMESTAMP NOT NULL,
  PRIMARY KEY (`idpedido`, `idproduto`, `idcliente`),
  INDEX `fk_cliente_has_produto_produto1_idx` (`idproduto` ASC) VISIBLE,
  INDEX `fk_cliente_has_produto_cliente_idx` (`idcliente` ASC) VISIBLE,
  CONSTRAINT `fk_cliente_has_produto_cliente`
    FOREIGN KEY (`idcliente`)
    REFERENCES `banco_ppt`.`cliente` (`idcliente`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_cliente_has_produto_produto1`
    FOREIGN KEY (`idproduto`)
    REFERENCES `banco_ppt`.`produto` (`idproduto`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;

-- -----------------------------------------------------
-- INSERTS: 10 registros para cada tabela
-- -----------------------------------------------------

-- Dados da tabela cliente
INSERT INTO `cliente` (`idcliente`, `nome`, `email`, `cidade`) VALUES
(1, 'Ana Souza', 'ana.souza@email.com', 'Ceres'),
(2, 'Bruno Lima', 'bruno.lima@email.com', 'Mara Rosa'),
(3, 'Carla Mendes', 'carla.mendes@email.com', 'Goiania'),
(4, 'Daniel Alves', 'daniel.alves@email.com', 'Anapolis'),
(5, 'Eduarda Costa', 'eduarda.costa@email.com', 'Rialma'),
(6, 'Felipe Santos', 'felipe.santos@email.com', 'Uruana'),
(7, 'Gabriela Rocha', 'gabriela.rocha@email.com', 'Itapaci'),
(8, 'Henrique Oliveira', 'henrique.oliveira@email.com', 'Rubiataba'),
(9, 'Isabela Ferreira', 'isabela.ferreira@email.com', 'Jaragua'),
(10, 'Joao Pedro', 'joao.pedro@email.com', 'Carmo do Rio Verde');

-- Dados da tabela produto (somente portas, porcas e tortas)
INSERT INTO `produto` (`idproduto`, `nome`, `preco`, `estoque`) VALUES
(1, 'Porta de carvalho', 250.00, 12),
(2, 'Porca sextavada de aço', 0.50, 500),
(3, 'Torta de limão', 45.00, 18),
(4, 'Porta de mogno', 320.00, 8),
(5, 'Porca borboleta', 0.75, 350),
(6, 'Torta de chocolate', 55.00, 15),
(7, 'Porta de pinus', 280.00, 20),
(8, 'Porca autotravante', 0.60, 420),
(9, 'Torta de morango', 40.00, 10),
(10, 'Porta de madeira maciça', 350.00, 6);

-- Dados da tabela pedido
INSERT INTO `pedido` (`idpedido`, `idproduto`, `idcliente`, `quantidade`, `data_pedido`) VALUES
(1, 1, 1, 1, '2026-11-01 09:15:00'),
(2, 2, 2, 20, '2026-11-02 10:30:00'),
(3, 3, 3, 2, '2026-11-03 11:45:00'),
(4, 4, 4, 1, '2026-11-04 13:00:00'),
(5, 5, 5, 50, '2026-11-05 14:20:00'),
(6, 6, 6, 1, '2026-11-06 15:35:00'),
(7, 7, 7, 2, '2026-11-07 08:50:00'),
(8, 8, 8, 30, '2026-11-08 16:10:00'),
(9, 9, 9, 3, '2026-11-09 17:25:00'),
(10, 10, 10, 1, '2026-11-10 18:40:00');



SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
