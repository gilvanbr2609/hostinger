<?php
require '../config.php';
header('Content-Type: application/json; charset=utf-8');
$id=intval($_POST['id']??0); $nome=$_POST['nome']??''; $preco=$_POST['preco']??0; $estoque=$_POST['estoque']??0;
if(!$id){ echo json_encode(['status'=>'error','message'=>'id obrigatorio']); exit; }
$stmt=$conn->prepare('UPDATE produtos SET nome=?,preco=?,estoque=? WHERE id=?');
$stmt->bind_param('sdii',$nome,$preco,$estoque,$id);
if($stmt->execute()) echo json_encode(['status'=>'ok']); else echo json_encode(['status'=>'error','message'=>$stmt->error]);
?>