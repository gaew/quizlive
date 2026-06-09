<?php
require_once __DIR__.'/../app/db.php'; require_once __DIR__.'/../app/helpers.php';
$pin=$_POST['pin']??'';$pdo=db();$st=$pdo->prepare('SELECT * FROM rooms WHERE pin=?');$st->execute([$pin]);$room=$st->fetch();if(!$room) json_out(['ok'=>false,'error'=>'room not found']);
$c=$pdo->prepare('SELECT COUNT(*) c FROM room_questions WHERE room_id=?');$c->execute([$room['id']]);$total=(int)$c->fetch()['c'];$next=(int)$room['current_index']+1;
if($next>$total){$pdo->prepare("UPDATE rooms SET status='ended',ended_at=NOW() WHERE id=?")->execute([$room['id']]);json_out(['ok'=>true,'ended'=>true]);}
$pdo->prepare("UPDATE rooms SET status='question',current_index=?,started_at=IFNULL(started_at,NOW()) WHERE id=?")->execute([$next,$room['id']]);
$q=$pdo->prepare('SELECT q.* FROM room_questions rq JOIN questions q ON q.id=rq.question_id WHERE rq.room_id=? AND rq.sort_order=?');$q->execute([$room['id'],$next]);json_out(['ok'=>true,'ended'=>false,'current_index'=>$next,'question'=>$q->fetch()]);
