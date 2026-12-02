-- =====================================================
-- Povoamento do banco `rabits`
-- Pode ser executado mesmo com dados existentes: nenhum id
-- fixo é usado, e os usuários só são inseridos se o email
-- ainda não existir (email é UNIQUE).
-- =====================================================
USE `rabits`;

-- A coluna `senha` recebe um valor provisório. Veja o final do
-- arquivo para trocar por um hash real gerado pelo PHP.
SET @senha := 'TROCAR_POR_HASH';

-- -----------------------------------------------------
-- usuario
-- -----------------------------------------------------
INSERT IGNORE INTO `usuario` (`nome`, `dataNascimento`, `senha`, `pesoCorporal`, `altura`, `email`) VALUES
('Ana Souza',      '1998-03-14', @senha, 62.5, 1.65, 'ana.souza@rabits.com'),
('Bruno Lima',     '1995-07-22', @senha, 82.0, 1.80, 'bruno.lima@rabits.com'),
('Carla Mendes',   '2001-11-05', @senha, 58.3, 1.60, 'carla.mendes@rabits.com'),
('Diego Ferreira', '1990-01-30', @senha, 90.4, 1.77, 'diego.ferreira@rabits.com'),
('Eduarda Rocha',  '1999-09-18', @senha, 67.0, 1.70, 'eduarda.rocha@rabits.com');

SET @u1 := (SELECT id FROM usuario WHERE email = 'ana.souza@rabits.com');
SET @u2 := (SELECT id FROM usuario WHERE email = 'bruno.lima@rabits.com');
SET @u3 := (SELECT id FROM usuario WHERE email = 'carla.mendes@rabits.com');
SET @u4 := (SELECT id FROM usuario WHERE email = 'diego.ferreira@rabits.com');
SET @u5 := (SELECT id FROM usuario WHERE email = 'eduarda.rocha@rabits.com');

-- -----------------------------------------------------
-- atividade (20 exercícios, ids consecutivos a partir de @a0)
-- colunas: series, nome, tempoDescansoSegundos, peso, repeticoes, tempo, descricao
-- -----------------------------------------------------
INSERT INTO `atividade` (`series`, `nome`, `tempoDescansoSegundos`, `peso`, `repeticoes`, `tempo`, `descricao`) VALUES
(4, 'Supino reto',            90, 40.0, 10, NULL, 'Deitado no banco, empurre a barra até estender os braços.'),
(3, 'Supino inclinado',       90, 30.0, 12, NULL, 'Banco inclinado a 30°, foco na parte superior do peitoral.'),
(3, 'Crucifixo com halteres', 60, 12.0, 12, NULL, 'Abertura lateral com leve flexão dos cotovelos.'),
(4, 'Agachamento livre',      120, 60.0, 8,  NULL, 'Barra apoiada nas costas, descer até 90° de flexão do joelho.'),
(3, 'Leg press 45°',          90, 120.0, 12, NULL, 'Empurre a plataforma sem travar os joelhos.'),
(3, 'Cadeira extensora',      60, 35.0, 15, NULL, 'Extensão de joelhos com controle na descida.'),
(3, 'Mesa flexora',           60, 30.0, 12, NULL, 'Flexão de joelhos deitado de bruços.'),
(4, 'Levantamento terra',     120, 70.0, 6,  NULL, 'Mantenha a coluna neutra e a barra próxima ao corpo.'),
(4, 'Puxada frontal',         75, 45.0, 10, NULL, 'Puxe a barra até a altura do queixo.'),
(3, 'Remada curvada',         75, 40.0, 10, NULL, 'Tronco inclinado, puxe a barra em direção ao abdômen.'),
(3, 'Rosca direta',           60, 20.0, 12, NULL, 'Flexão de cotovelos com barra reta.'),
(3, 'Tríceps corda',          60, 25.0, 12, NULL, 'Extensão de cotovelos na polia alta.'),
(4, 'Desenvolvimento ombros', 90, 20.0, 10, NULL, 'Halteres acima da cabeça, sentado.'),
(3, 'Elevação lateral',       60, 8.0,  15, NULL, 'Eleve os halteres até a altura dos ombros.'),
(3, 'Abdominal supra',        45, NULL, 20, NULL, 'Flexão de tronco com os pés apoiados no chão.'),
(3, 'Prancha isométrica',     45, NULL, NULL, 60, 'Mantenha o corpo alinhado apoiado nos antebraços.'),
(1, 'Esteira - corrida leve', 0,  NULL, NULL, 1200, 'Corrida em ritmo confortável por 20 minutos.'),
(1, 'Bicicleta ergométrica',  0,  NULL, NULL, 1800, 'Pedalada contínua em intensidade moderada.'),
(3, 'Panturrilha em pé',      45, 50.0, 20, NULL, 'Elevação de calcanhares na máquina.'),
(3, 'Afundo com halteres',    75, 14.0, 12, NULL, 'Passo à frente alternado, joelho a 90°.');

SET @a0 := LAST_INSERT_ID();   -- id do 1º exercício acima; os demais são @a0 + 1, + 2, ...

-- -----------------------------------------------------
-- fichatreino + atividade_has_fichatreino
-- -----------------------------------------------------

-- Ana: Treino A (peito/tríceps) e Treino B (pernas)
INSERT INTO `fichatreino` (`nome`, `usuario_id`) VALUES ('Treino A - Peito e Tríceps', @u1);
SET @f := LAST_INSERT_ID();
INSERT INTO `atividade_has_fichatreino` (`atividade_id`, `fichaTreino_id`, `ordem`) VALUES
(@a0 + 0, @f, 1), (@a0 + 1, @f, 2), (@a0 + 2, @f, 3), (@a0 + 11, @f, 4);

INSERT INTO `fichatreino` (`nome`, `usuario_id`) VALUES ('Treino B - Pernas', @u1);
SET @f := LAST_INSERT_ID();
INSERT INTO `atividade_has_fichatreino` (`atividade_id`, `fichaTreino_id`, `ordem`) VALUES
(@a0 + 3, @f, 1), (@a0 + 4, @f, 2), (@a0 + 5, @f, 3), (@a0 + 6, @f, 4), (@a0 + 18, @f, 5);

-- Bruno: Full body e Cardio
INSERT INTO `fichatreino` (`nome`, `usuario_id`) VALUES ('Full Body', @u2);
SET @f := LAST_INSERT_ID();
INSERT INTO `atividade_has_fichatreino` (`atividade_id`, `fichaTreino_id`, `ordem`) VALUES
(@a0 + 3, @f, 1), (@a0 + 0, @f, 2), (@a0 + 9, @f, 3), (@a0 + 12, @f, 4), (@a0 + 15, @f, 5);

INSERT INTO `fichatreino` (`nome`, `usuario_id`) VALUES ('Cardio', @u2);
SET @f := LAST_INSERT_ID();
INSERT INTO `atividade_has_fichatreino` (`atividade_id`, `fichaTreino_id`, `ordem`) VALUES
(@a0 + 16, @f, 1), (@a0 + 17, @f, 2);

-- Carla: Costas e Bíceps; Glúteos e Pernas
INSERT INTO `fichatreino` (`nome`, `usuario_id`) VALUES ('Costas e Bíceps', @u3);
SET @f := LAST_INSERT_ID();
INSERT INTO `atividade_has_fichatreino` (`atividade_id`, `fichaTreino_id`, `ordem`) VALUES
(@a0 + 8, @f, 1), (@a0 + 9, @f, 2), (@a0 + 7, @f, 3), (@a0 + 10, @f, 4);

INSERT INTO `fichatreino` (`nome`, `usuario_id`) VALUES ('Glúteos e Pernas', @u3);
SET @f := LAST_INSERT_ID();
INSERT INTO `atividade_has_fichatreino` (`atividade_id`, `fichaTreino_id`, `ordem`) VALUES
(@a0 + 19, @f, 1), (@a0 + 4, @f, 2), (@a0 + 6, @f, 3), (@a0 + 18, @f, 4);

-- Diego: Ombros e Abdômen
INSERT INTO `fichatreino` (`nome`, `usuario_id`) VALUES ('Ombros e Abdômen', @u4);
SET @f := LAST_INSERT_ID();
INSERT INTO `atividade_has_fichatreino` (`atividade_id`, `fichaTreino_id`, `ordem`) VALUES
(@a0 + 12, @f, 1), (@a0 + 13, @f, 2), (@a0 + 14, @f, 3), (@a0 + 15, @f, 4);

-- Eduarda: Iniciante
INSERT INTO `fichatreino` (`nome`, `usuario_id`) VALUES ('Iniciante', @u5);
SET @f := LAST_INSERT_ID();
INSERT INTO `atividade_has_fichatreino` (`atividade_id`, `fichaTreino_id`, `ordem`) VALUES
(@a0 + 17, @f, 1), (@a0 + 4, @f, 2), (@a0 + 8, @f, 3), (@a0 + 14, @f, 4), (@a0 + 15, @f, 5);

-- -----------------------------------------------------
-- ofensiva (1 por usuário - usuario_id é UNIQUE)
-- colunas: recorde, intervaloDias, usuario_id, ofensivaAtual
-- -----------------------------------------------------
INSERT IGNORE INTO `ofensiva` (`recorde`, `intervaloDias`, `usuario_id`, `ofensivaAtual`) VALUES
(14, 1, @u1, 5),
(30, 2, @u2, 3),
(7,  1, @u3, 7),
(21, 3, @u4, 2),
(4,  1, @u5, 4);

SET @o1 := (SELECT id FROM ofensiva WHERE usuario_id = @u1);
SET @o2 := (SELECT id FROM ofensiva WHERE usuario_id = @u2);
SET @o3 := (SELECT id FROM ofensiva WHERE usuario_id = @u3);
SET @o4 := (SELECT id FROM ofensiva WHERE usuario_id = @u4);
SET @o5 := (SELECT id FROM ofensiva WHERE usuario_id = @u5);

-- -----------------------------------------------------
-- dia_has_ofensiva (dias treinados, coerentes com ofensivaAtual)
-- -----------------------------------------------------
INSERT INTO `dia_has_ofensiva` (`dia_treino`, `ofensiva_id`) VALUES
-- Ana: 5 dias seguidos
('2026-11-26 07:10:00', @o1), ('2026-11-27 07:05:00', @o1), ('2026-11-28 08:00:00', @o1),
('2026-11-29 09:30:00', @o1), ('2026-11-30 07:15:00', @o1),
-- Bruno: a cada 2 dias
('2026-11-26 18:30:00', @o2), ('2026-11-28 18:45:00', @o2), ('2026-11-30 19:00:00', @o2),
-- Carla: 7 dias seguidos
('2026-11-24 06:40:00', @o3), ('2026-11-25 06:35:00', @o3), ('2026-11-26 06:50:00', @o3),
('2026-11-27 06:45:00', @o3), ('2026-11-28 07:20:00', @o3), ('2026-11-29 08:10:00', @o3),
('2026-11-30 06:40:00', @o3),
-- Diego: a cada 3 dias
('2026-11-25 20:00:00', @o4), ('2026-11-28 20:10:00', @o4),
-- Eduarda: 4 dias seguidos
('2026-11-27 17:30:00', @o5), ('2026-11-28 17:40:00', @o5),
('2026-11-29 17:25:00', @o5), ('2026-11-30 17:35:00', @o5);

-- =====================================================
-- SENHAS
-- Os 5 usuários foram criados com a senha provisória 'TROCAR_POR_HASH'.
-- Gere um hash real no PHP e rode o UPDATE abaixo:
--
--   php -r 'echo password_hash("senha123", PASSWORD_DEFAULT);'
--
--   UPDATE usuario SET senha = '<hash gerado>'
--   WHERE email LIKE '%@rabits.com' AND senha = 'TROCAR_POR_HASH';
-- =====================================================
