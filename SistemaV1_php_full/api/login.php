<?php
require_once __DIR__ . '/../db_connect.php';
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);
$user = $data['username'] ?? '';
$pass = $data['password'] ?? '';
if(!$user || !$pass){ echo json_encode(['success'=>false,'error'=>'Missing']); exit; }
$stmt = $pdo->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ? LIMIT 1');
try{
    $stmt->execute([$user]);
    $u = $stmt->fetch();
    if(!$u || !password_verify($pass, $u['password_hash'])){
        echo json_encode(['success'=>false,'error'=>'Invalid credentials']); exit;
    }
    $token = bin2hex(random_bytes(16));
    $sth = $pdo->prepare('INSERT INTO sessions (token, user_id, username, role, created_at) VALUES (?, ?, ?, ?, NOW())');
    $sth->execute([$token, $u['id'], $u['username'], $u['role']]);
    echo json_encode(['success'=>true,'token'=>$token,'username'=>$u['username'],'role'=>$u['role']]);
} catch(Exception $e){
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}
?>