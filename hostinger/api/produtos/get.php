<?php
require '../config.php';
header('Content-Type: application/json; charset=utf-8');
$res = $conn->query('SELECT * FROM produtos ORDER BY id DESC');
$out=[]; while($r=$res->fetch_assoc()) $out[]=$r; echo json_encode($out);
?>