<?php

session_start();
require_once __DIR__ . '/config/database.php';
if(isset($_GET['retornar']) && $_GET['retornar'] === 'dias') {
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

}
elseif(isset($_GET["retornar"]) && trim($_GET["retornar"]) === "intervalo"){
    if(isset($_GET["num"]) && intval($_GET["num"])>0 && intval($_GET["num"])<8){
        try {
            $sql = "UPDATE ofensiva SET intervaloDias = :intervaloDias 
                    WHERE usuario_id = :usuario_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':intervaloDias' => $_GET["num"],
                ':usuario_id' => $_SESSION["usuario_id"]
            ]);
            $_SESSION['ofensiva_intervalo'] = $_GET['num'];
            exit(json_encode(['success'=> true]));
        } catch (PDOException $e) {
            exit(json_encode(['success' => false, 'message' => 'Erro ao atualizar ofensiva.']));
        }}
    else{
        exit(json_encode(['success' => false]));
    }
    
}
elseif(isset($_GET["retornar"]) && trim($_GET["retornar"]) === "get-intervalo"){
    exit(json_encode(['val' => $_SESSION["ofensiva_intervalo"], 'success' => true]));
}