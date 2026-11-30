<?php

session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php');
    exit();
}

try{

    $sql = "SELECT pfp FROM usuario 
            WHERE id = :usuario_id;";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':usuario_id' => $_SESSION['usuario_id']]);
    $pfp = $stmt->fetchColumn();
    if ($pfp === false || $pfp === null || $pfp === '') {
        header('Location: ../images/Profile_avatar_placeholder_large.png');
        exit;
    }
    else{
        $tipo = (new finfo(FILEINFO_MIME_TYPE))->buffer($pfp);

        if (!in_array($tipo, ['image/jpeg', 'image/png'], true)) {
            http_response_code(415);
            exit;
        }

        header('Content-Type: ' . $tipo);
        header('X-Content-Type-Options: nosniff');
        echo $pfp;
    }

}catch(PDOException $e){
    error_log("Erro ao acessar pfp.");
}