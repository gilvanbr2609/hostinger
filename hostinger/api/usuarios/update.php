<?php
require '../config.php';
header('Content-Type: application/json; charset=utf-8');

$id = intval($_POST['id'] ?? 0);
$nome = $_POST['nome'] ?? null;
$email = $_POST['email'] ?? null;
$usuario = $_POST['usuario'] ?? null;
$senha = $_POST['senha'] ?? null;

if (!$id) { echo json_encode(['status'=>'error','message'=>'id obrigatório']); exit; }

if ($senha) {
    $hash = password_hash($senha,PASSWORD_DEFAULT);
    $stmt = $conn->prepare('UPDATE usuarios SET nome=?,email=?,usuario=?,senha=? WHERE id=?');
    $stmt->bind_param('ssssi',$nome,$email,$usuario,$hash,$id);
} else {
    $stmt = $conn->prepare('UPDATE usuarios SET nome=?,email=?,usuario=? WHERE id=?');
    $stmt->bind_param('sssi',$nome,$email,$usuario,$id);
}
if ($stmt->execute()) echo json_encode(['status'=>'ok']);
else echo json_encode(['status'=>'error','message'=>$stmt->error]);
?>