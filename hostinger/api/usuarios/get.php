<?php
require '../config.php';
header('Content-Type: application/json; charset=utf-8');

$res = $conn->query('SELECT id,nome,email,usuario,criado_em FROM usuarios ORDER BY id DESC');
$out = [];
while($r = $res->fetch_assoc()) $out[] = $r;
echo json_encode($out);
?>