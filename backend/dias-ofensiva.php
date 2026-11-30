<?php

session_start();
require_once __DIR__ . '/config/database.php';
try { 
    $sql = "SELECT dia_treino FROM dia_has_ofensiva WHERE 
        ofensiva_id = (SELECT id FROM ofensiva WHERE usuario_id = :usuario_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':usuario_id' => $_SESSION['usuario_id']]);
    $dias_ofensiva = $stmt->fetchAll(PDO::FETCH_ASSOC);
    exit(json_encode(['success' => true, 'data' => $dias_ofensiva]));
} catch (PDOException $e) {
    exit(json_encode(['success' => false, 'message' => 'Erro ao buscar os dias da ofensiva.']));
}