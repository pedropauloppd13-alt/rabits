<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php');
    exit();
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$altura = abs((float) str_replace(',', '.', trim($_POST['altura'] ?? '')));
$pesoCorporal = abs((float) str_replace(',', '.', trim($_POST['peso'] ?? '')));
$imagem = null;

if (isset($_FILES['pfp']) && $_FILES['pfp']['error'] !== UPLOAD_ERR_NO_FILE) {
    $arquivo = $_FILES['pfp'];
    $tamanhoMaximo = 8 * 1024 * 1024;

    if ($arquivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($arquivo['tmp_name'])) {
        exit('Falha ao receber a imagem.');
    }

    if ($arquivo['size'] < 1 || $arquivo['size'] > $tamanhoMaximo) {
        exit('A imagem deve ter até 8 MB.');
    }

    $tipo = (new finfo(FILEINFO_MIME_TYPE))->file($arquivo['tmp_name']);
    if (!in_array($tipo, ['image/jpeg', 'image/png'], true)) {
        exit('Envie uma imagem JPG ou PNG válida.');
    }

    $imagem = file_get_contents($arquivo['tmp_name']);
    if ($imagem === false || strlen($imagem) > $tamanhoMaximo) {
        exit('Não foi possível ler a imagem enviada.');
    }
}

if (empty($nome) || empty($email) || empty($altura) || empty($pesoCorporal)) {
    exit('Todos os campos são obrigatórios.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Email inválido.');
}


try {
    $sql = "UPDATE usuario
            SET nome = :nome,
                email = :email,
                altura = :altura,
                pesoCorporal = :pesoCorporal";
    if ($imagem !== null) {
        $sql .= ", pfp = :pfp";
    }
    $sql .= " WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':altura', $altura);
    $stmt->bindValue(':pesoCorporal', $pesoCorporal);
    $stmt->bindValue(':id', (int) $_SESSION['usuario_id'], PDO::PARAM_INT);
    if ($imagem !== null) {
        $stmt->bindValue(':pfp', $imagem, PDO::PARAM_LOB);
    }
    $stmt->execute();
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        exit('O email informado já está em uso por outro usuário.');
    }
    error_log($e->getMessage());
    exit('Erro ao atualizar perfil.');
}

$_SESSION['usuario_nome'] = $nome;
$_SESSION['usuario_email'] = $email;
$_SESSION['usuario_altura'] = $altura;
$_SESSION['usuario_peso'] = $pesoCorporal;

exit('sucesso');