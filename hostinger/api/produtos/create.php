<?php
require '../config.php';
header('Content-Type: application/json; charset=utf-8');
$nome = $_POST['nome'] ?? ''; $preco = $_POST['preco'] ?? 0; $estoque = $_POST['estoque'] ?? 0;
if (!$nome) { echo json_encode(['status'=>'error','message'=>'nome obrigatório']); exit; }
$stmt = $conn->prepare('INSERT INTO produtos (nome,preco,estoque) VALUES (?,?,?)');
$stmt->bind_param('sdi',$nome,$preco,$estoque);
if ($stmt->execute()) echo json_encode(['status'=>'ok','id'=>$stmt->insert_id]); else echo json_encode(['status'=>'error','message'=>$stmt->error]);
?>