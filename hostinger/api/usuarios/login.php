<?php
require '../config.php';
session_start();
header('Content-Type: application/json; charset=utf-8');

$usuario = trim($_POST['usuario'] ?? '');
$senha = $_POST['senha'] ?? '';

if (!$usuario || !$senha) {
    echo json_encode(['status'=>'error','message'=>'Dados incompletos']); exit;
}

$stmt = $conn->prepare('SELECT id,senha,nome FROM usuarios WHERE usuario = ? OR email = ? LIMIT 1');
$stmt->bind_param('ss',$usuario,$usuario);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) { echo json_encode(['status'=>'error','message'=>'Usuário não encontrado']); exit; }
$row = $res->fetch_assoc();
if (password_verify($senha, $row['senha'])) {
    $_SESSION['usuario_id'] = $row['id'];
    $_SESSION['usuario_nome'] = $row['nome'];
    echo json_encode(['status'=>'ok','message'=>'Login OK']);
} else {
    echo json_encode(['status'=>'error','message'=>'Senha incorreta']);
}
?>