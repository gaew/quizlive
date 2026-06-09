<?php
require_once __DIR__.'/../app/db.php'; require_once __DIR__.'/../app/helpers.php';
$pin=$_GET['pin']??'';$pdo=db();$st=$pdo->prepare('SELECT * FROM rooms WHERE pin=?');$st->execute([$pin]);$room=$st->fetch();if(!$room) json_out(['ok'=>false]);
$currentQ=null;if($room['current_index']>0){$q=$pdo->prepare('SELECT q.* FROM room_questions rq JOIN questions q ON q.id=rq.question_id WHERE rq.room_id=? AND rq.sort_order=?');$q->execute([$room['id'],$room['current_index']]);$currentQ=$q->fetch();}
$answers=[];if($currentQ){$a=$pdo->prepare('SELECT s.nickname,a.selected_option,a.is_correct,a.answered_at FROM answers a JOIN students s ON s.id=a.student_id WHERE a.room_id=? AND a.question_id=? ORDER BY a.answered_at ASC');$a->execute([$room['id'],$currentQ['id']]);$answers=$a->fetchAll();}
$r=$pdo->prepare('SELECT s.nickname, COALESCE(SUM(a.is_correct),0) correct_count, COUNT(a.id) answered_count, MIN(a.answered_at) first_answer FROM students s LEFT JOIN answers a ON a.student_id=s.id WHERE s.room_id=? GROUP BY s.id ORDER BY correct_count DESC, first_answer ASC');$r->execute([$room['id']]);
$students=$pdo->prepare('SELECT id,nickname,joined_at FROM students WHERE room_id=? ORDER BY joined_at ASC');$students->execute([$room['id']]);
json_out(['ok'=>true,'room'=>$room,'question'=>$currentQ,'answers'=>$answers,'ranking'=>$r->fetchAll(),'students'=>$students->fetchAll()]);
