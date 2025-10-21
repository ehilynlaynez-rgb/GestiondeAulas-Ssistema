<?php
require_once __DIR__ . '/../db_connect.php';
header('Content-Type: application/json');

try {
    $stmt = $pdo->query('SELECT * FROM aulas ORDER BY module, id');
    $aulas = [];
    while($r = $stmt->fetch()){
        $sth = $pdo->prepare('SELECT * FROM recursos WHERE aula_id = ?');
        $sth->execute([$r['id']]);
        $rec = $sth->fetchAll();
        $r['recursos'] = $rec;
        $aulas[] = $r;
    }
    $logs = $pdo->query('SELECT * FROM logs ORDER BY ts DESC LIMIT 200')->fetchAll();
    echo json_encode(['success'=>true,'aulas'=>$aulas,'logs'=>$logs]);
} catch(Exception $e){
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}
?>