<?php
require '../config.php';
header('Content-Type: application/json; charset=utf-8');

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$usuario = trim($_POST['usuario'] ?? '');
$senha = $_POST['senha'] ?? '';

if (!$nome || !$email || !$usuario || !$senha) {
    echo json_encode(['status'=>'error','message'=>'Preencha todos os campos']);
    exit;
}

// check existing
$stmt = $conn->prepare('SELECT id FROM usuarios WHERE usuario = ? OR email = ?');
$stmt->bind_param('ss', $usuario, $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo json_encode(['status'=>'error','message'=>'Usuário ou email já cadastrado']);
    exit;
}
$stmt->close();

$hash = password_hash($senha, PASSWORD_DEFAULT);
$ins = $conn->prepare('INSERT INTO usuarios (nome,email,usuario,senha) VALUES (?,?,?,?)');
$ins->bind_param('ssss',$nome,$email,$usuario,$hash);
if ($ins->execute()) {
    echo json_encode(['status'=>'ok','id'=>$ins->insert_id]);
} else {
    echo json_encode(['status'=>'error','message'=>$ins->error]);
}
?>