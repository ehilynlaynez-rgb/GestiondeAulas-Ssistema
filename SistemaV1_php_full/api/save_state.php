<?php
require_once __DIR__ . '/../db_connect.php';
header('Content-Type: application/json');

$body = json_decode(file_get_contents('php://input'), true);
if(!$body){
    echo json_encode(['success'=>false,'error'=>'Invalid JSON']); exit;
}
$aulas = $body['aulas'] ?? [];
$logs = $body['logs'] ?? [];

try {
    $pdo->beginTransaction();
    $pdo->exec('DELETE FROM recursos');
    $pdo->exec('DELETE FROM aulas');
    $insA = $pdo->prepare('INSERT INTO aulas (id, module, name, color, extra) VALUES (?, ?, ?, ?, ?)');
    $insR = $pdo->prepare('INSERT INTO recursos (id, aula_id, nombre, cantidad, danado, origenAula) VALUES (?, ?, ?, ?, ?, ?)');
    foreach($aulas as $a){
        $insA->execute([$a['id'],$a['module'] ?? 0,$a['name'] ?? $a['id'],$a['color'] ?? null, json_encode($a['extra'] ?? [])]);
        foreach($a['recursos'] ?? [] as $r){
            $insR->execute([$r['id'],$a['id'],$r['nombre'] ?? '', $r['cantidad'] ?? 0, $r['danado'] ? 1 : 0, $r['origenAula'] ?? '']);
        }
    }
    $pdo->exec('DELETE FROM logs');
    $insL = $pdo->prepare('INSERT INTO logs (id, ts, text) VALUES (?, ?, ?)');
    foreach($logs as $l){
        $insL->execute([$l['id'] ?? uniqid('log_'), $l['ts'] ?? date('c'), $l['text'] ?? '']);
    }
    $pdo->commit();
    echo json_encode(['success'=>true]);
} catch(Exception $e){
    $pdo->rollBack();
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}
?>