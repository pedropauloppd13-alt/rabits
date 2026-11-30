<?php

session_start();

if (!isset($_SESSION['usuario_id']) || (int) $_SESSION['usuario_id'] < 1) {
    header('Location: ../index.php');
    exit;
}

require_once __DIR__ . '/config/database.php';

$usuarioId = (int) $_SESSION['usuario_id'];

try {
    $pdo->beginTransaction();

    $sql = "SELECT DISTINCT af.atividade_id
            FROM atividade_has_fichatreino AS af
            INNER JOIN fichatreino AS f
                ON f.id = af.fichaTreino_id
            WHERE f.usuario_id = :usuario_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':usuario_id' => $usuarioId]);
    $atividades = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $sql = "DELETE FROM atividade_has_fichatreino
            WHERE fichaTreino_id IN (
                SELECT id
                FROM fichatreino
                WHERE usuario_id = :usuario_id
            )";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':usuario_id' => $usuarioId]);

    $stmt = $pdo->prepare(
        "DELETE FROM atividade
         WHERE id = :atividade_id
           AND NOT EXISTS (
               SELECT 1
               FROM atividade_has_fichatreino
               WHERE atividade_id = atividade.id
           )"
    );
    foreach ($atividades as $atividadeId) {
        $stmt->execute([':atividade_id' => $atividadeId]);
    }

    $sql = "DELETE FROM fichatreino WHERE usuario_id = :usuario_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':usuario_id' => $usuarioId]);

    $sql = "DELETE dias
            FROM dia_has_ofensiva AS dias
            INNER JOIN ofensiva AS o
                ON o.id = dias.ofensiva_id
            WHERE o.usuario_id = :usuario_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':usuario_id' => $usuarioId]);

    $sql = "DELETE FROM ofensiva WHERE usuario_id = :usuario_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':usuario_id' => $usuarioId]);

    $sql = "DELETE FROM usuario WHERE id = :usuario_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':usuario_id' => $usuarioId]);

    $pdo->commit();

    $_SESSION = [];
    session_destroy();

    header('Location: ../index.php');
    exit;
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    error_log($e->getMessage());
    http_response_code(500);
    exit('Não foi possível excluir a conta.');
}
