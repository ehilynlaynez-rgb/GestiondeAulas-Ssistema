<?php
require_once __DIR__ . '/../db_connect.php';
header('Content-Type: application/json');
if(empty($_FILES['photo']) || empty($_POST['recurso_id'])){
    echo json_encode(['success'=>false,'error'=>'Missing file or recurso_id']); exit;
}
$recurso = $_POST['recurso_id'];
$uploaddir = __DIR__ . '/../uploads/';
if(!is_dir($uploaddir)) mkdir($uploaddir, 0755, true);
$fname = uniqid('photo_') . '_' . basename($_FILES['photo']['name']);
$target = $uploaddir . $fname;
if(move_uploaded_file($_FILES['photo']['tmp_name'], $target)){
    $stmt = $pdo->prepare('INSERT INTO fotos (recurso_id, filename, created_at) VALUES (?, ?, NOW())');
    $stmt->execute([$recurso, $fname]);
    echo json_encode(['success'=>true,'filename'=>$fname]);
} else {
    echo json_encode(['success'=>false,'error'=>'Upload failed']);
}
?>