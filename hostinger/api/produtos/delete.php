<?php
require '../config.php';
header('Content-Type: application/json; charset=utf-8');
$id=intval($_POST['id']??0);
if(!$id){ echo json_encode(['status'=>'error','message'=>'id obrigatorio']); exit; }
$stmt=$conn->prepare('DELETE FROM produtos WHERE id=?'); $stmt->bind_param('i',$id);
if($stmt->execute()) echo json_encode(['status'=>'ok']); else echo json_encode(['status'=>'error','message'=>$stmt->error]);
?>