<?php

session_start();

require_once __DIR__ . '/config/database.php';

header('Content-Type: application/json; charset=utf-8');

function atualiza_ofensiva(){
    global $pdo;
    try {
        $sql = "SELECT id FROM ofensiva WHERE usuario_id = :usuario_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':usuario_id' => $_SESSION['usuario_id']]);
        $ofensiva_id = $stmt->fetchColumn();
    } catch (PDOException $e) {
        responder(false, 'Erro ao buscar a ofensiva do usuário.');
    }

    try { 
        $sql = "SELECT * FROM dia_has_ofensiva WHERE dia_treino >= CURDATE()
        AND dia_treino < CURDATE() + INTERVAL 1 DAY 
        AND ofensiva_id = :ofensiva_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':ofensiva_id' => $ofensiva_id]);
        if ($stmt->rowCount() > 0) {
        } else {
            $sql = "INSERT INTO dia_has_ofensiva (dia_treino, ofensiva_id) VALUES (CURDATE(), :ofensiva_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':ofensiva_id' => $ofensiva_id]);

            $sql = "SELECT * FROM dia_has_ofensiva WHERE dia_treino > CURDATE()- 
            INTERVAL (SELECT intervaloDias FROM ofensiva WHERE id = :ofensiva_id) DAY AND ofensiva_id = :ofensiva_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':ofensiva_id' => $ofensiva_id]);
            if( $stmt->rowCount() > 0) {
                $sql = "UPDATE ofensiva SET ofensivaAtual = ofensivaAtual + 1 WHERE id = :ofensiva_id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':ofensiva_id' => $ofensiva_id]);
                $sql = "UPDATE ofensiva SET recorde = ofensivaAtual WHERE id = :ofensiva_id AND ofensivaAtual >= recorde";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':ofensiva_id' => $ofensiva_id]);
            } else {
                $sql = "UPDATE ofensiva SET ofensivaAtual = 0 WHERE id = :ofensiva_id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':ofensiva_id' => $ofensiva_id]);
            }
        } 
    } catch (PDOException $e) {
        responder(false, 'Erro ao atualizar os dias da ofensiva.');
    }

    
}

//FUNÇÃO DE RESPOSTA
function responder($sucesso, $mensagem, $dados = []) {
    echo json_encode(array_merge([
        'sucesso' => $sucesso,
        'mensagem' => $mensagem
    ], $dados));
    exit;
}

//VERIFICAR LOGIN
$usuario_id = $_SESSION['usuario_id'] ?? null;

if (!$usuario_id) {
    http_response_code(401);
    responder(false, 'Usuário não autenticado.');
}

//RECEBER ID DA FICHA
$ficha_id = filter_input(INPUT_GET, 'ficha_id', FILTER_VALIDATE_INT);

if (!$ficha_id || $ficha_id <= 0) {
    http_response_code(400);
    responder(false, 'Ficha inválida.' . $ficha_id);
}

try {

    //BUSCAR FICHA DO USUÁRIO
    $sql = "SELECT id, nome
            FROM fichaTreino
            WHERE id = :id
            AND usuario_id = :usuario_id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $ficha_id,
        ':usuario_id' => $usuario_id
    ]);

    $ficha = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ficha) {
        http_response_code(404);
        responder(false, 'Ficha não encontrada.' . $ficha_id);
    }


    //BUSCAR ATIVIDADES DA FICHA
    $sql = "SELECT
            ativ.id,
            ativ.nome,
            ativ.descricao,
            ativ.series,
            ativ.repeticoes,
            ativ.tempoDescansoSegundos,
            ativ.tempo,
            ativ.peso,
            ativft.ordem

            FROM atividade_has_fichaTreino ativft

            INNER JOIN atividade ativ
                ON ativ.id = ativft.atividade_id

            WHERE ativft.fichaTreino_id = :ficha_id
            ORDER BY ativft.ordem ASC, ativ.id ASC";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':ficha_id' => $ficha_id
    ]);

    $atividades = $stmt->fetchAll(PDO::FETCH_ASSOC);

    atualiza_ofensiva();

    // RETORNAR RESULTADO
    responder(true, 'Atividades carregadas.', [
        'ficha' => $ficha,
        'atividades' => $atividades
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    responder(false, 'Erro ao carregar as atividades.' . $e->getMessage());
} catch (RuntimeException $e) {
    http_response_code(404);
    responder(false, 'Ficha não encontrada.' . $ficha_id);
}

?>
