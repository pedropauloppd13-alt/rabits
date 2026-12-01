-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema rabits
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `rabits` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ;
USE `rabits` ;

-- -----------------------------------------------------
-- Table `rabits`.`atividade`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `rabits`.`atividade` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `series` INT(10) UNSIGNED NULL DEFAULT NULL,
  `nome` VARCHAR(100) NOT NULL,
  `tempoDescansoSegundos` INT(10) UNSIGNED NULL DEFAULT NULL,
  `peso` FLOAT UNSIGNED NULL DEFAULT NULL,
  `repeticoes` INT(10) UNSIGNED NULL DEFAULT NULL,
  `tempo` INT(10) UNSIGNED NULL DEFAULT NULL,
  `descricao` TEXT NULL DEFAULT NULL,
  PRIMARY KEY (`id`))
ENGINE = InnoDB
AUTO_INCREMENT = 12
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `rabits`.`usuario`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `rabits`.`usuario` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(100) NOT NULL,
  `dataNascimento` DATE NULL DEFAULT NULL,
  `senha` VARCHAR(255) NOT NULL,
  `pesoCorporal` FLOAT UNSIGNED NULL DEFAULT NULL,
  `altura` FLOAT UNSIGNED NULL DEFAULT NULL,
  `email` VARCHAR(100) NOT NULL,
  `pfp` MEDIUMBLOB NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `email_UNIQUE` (`email` ASC) VISIBLE)
ENGINE = InnoDB
AUTO_INCREMENT = 55
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `rabits`.`fichatreino`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `rabits`.`fichatreino` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(100) NOT NULL,
  `usuario_id` INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_fichaTreino_usuario1_idx` (`usuario_id` ASC) VISIBLE,
  CONSTRAINT `fk_fichaTreino_usuario1`
    FOREIGN KEY (`usuario_id`)
    REFERENCES `rabits`.`usuario` (`id`))
ENGINE = InnoDB
AUTO_INCREMENT = 20
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `rabits`.`atividade_has_fichatreino`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `rabits`.`atividade_has_fichatreino` (
  `atividade_id` INT(11) NOT NULL,
  `fichaTreino_id` INT(11) NOT NULL,
  `ordem` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`atividade_id`, `fichaTreino_id`),
  INDEX `fk_atividade_has_fichaTreino_fichaTreino1_idx` (`fichaTreino_id` ASC) VISIBLE,
  INDEX `fk_atividade_has_fichaTreino_atividade1_idx` (`atividade_id` ASC) VISIBLE,
  CONSTRAINT `fk_atividade_has_fichaTreino_atividade1`
    FOREIGN KEY (`atividade_id`)
    REFERENCES `rabits`.`atividade` (`id`),
  CONSTRAINT `fk_atividade_has_fichaTreino_fichaTreino1`
    FOREIGN KEY (`fichaTreino_id`)
    REFERENCES `rabits`.`fichatreino` (`id`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `rabits`.`ofensiva`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `rabits`.`ofensiva` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `recorde` INT(10) UNSIGNED NULL DEFAULT 0,
  `intervaloDias` INT(10) UNSIGNED NOT NULL DEFAULT 1,
  `usuario_id` INT(11) NOT NULL,
  `ofensivaAtual` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  INDEX `fk_ofensiva_usuario1_idx` (`usuario_id` ASC) VISIBLE,
  UNIQUE INDEX `usuario_id_UNIQUE` (`usuario_id` ASC) VISIBLE,
  CONSTRAINT `fk_ofensiva_usuario1`
    FOREIGN KEY (`usuario_id`)
    REFERENCES `rabits`.`usuario` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `rabits`.`dia_has_ofensiva`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `rabits`.`dia_has_ofensiva` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `dia_treino` DATETIME NOT NULL,
  `ofensiva_id` INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_dia_has_ofensiva_ofensiva1_idx` (`ofensiva_id` ASC) VISIBLE,
  CONSTRAINT `fk_dia_has_ofensiva_ofensiva1`
    FOREIGN KEY (`ofensiva_id`)
    REFERENCES `rabits`.`ofensiva` (`id`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS; 
