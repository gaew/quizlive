<?php
require_once __DIR__.'/../app/db.php'; require_once __DIR__.'/../app/helpers.php';
$quizId=(int)($_POST['quiz_set_id']??0); if($quizId<=0) die('กรุณาเลือกชุดข้อสอบ'); $pdo=db();
$st=$pdo->prepare('SELECT * FROM quiz_sets WHERE id=? AND is_active=1');$st->execute([$quizId]);$quiz=$st->fetch(); if(!$quiz) die('ไม่พบชุดข้อสอบ');
$q=$pdo->prepare('SELECT q.id FROM quiz_set_questions qq JOIN questions q ON q.id=qq.question_id WHERE qq.quiz_set_id=? AND q.is_active=1 ORDER BY qq.sort_order');$q->execute([$quizId]);$qids=$q->fetchAll(); if(!$qids) die('ชุดข้อสอบนี้ยังไม่มีคำถาม');
do{$pin=room_pin();$chk=$pdo->prepare('SELECT id FROM rooms WHERE pin=?');$chk->execute([$pin]);}while($chk->fetch());
$pdo->beginTransaction();$st=$pdo->prepare("INSERT INTO rooms(pin,quiz_set_id,title,status) VALUES(?,?,?,'waiting')");$st->execute([$pin,$quizId,$quiz['title']]);$roomId=(int)$pdo->lastInsertId();
$st=$pdo->prepare('INSERT INTO room_questions(room_id,question_id,sort_order) VALUES(?,?,?)');$i=1;foreach($qids as $row){$st->execute([$roomId,(int)$row['id'],$i++]);}$pdo->commit();redirect(urlp('teacher/room.php?pin='.$pin));
