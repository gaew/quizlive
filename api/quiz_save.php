<?php
require_once __DIR__.'/../app/db.php'; require_once __DIR__.'/../app/helpers.php';
$id=(int)($_POST['id']??0); $title=trim($_POST['title']??''); $desc=trim($_POST['description']??''); $qids=$_POST['question_ids']??[];
if($title==='') die('กรุณาระบุชื่อชุดข้อสอบ'); if(!is_array($qids)||count($qids)===0) die('กรุณาเลือกคำถามอย่างน้อย 1 ข้อ');
$pdo=db(); $pdo->beginTransaction();
if($id>0){$pdo->prepare('UPDATE quiz_sets SET title=?,description=? WHERE id=?')->execute([$title,$desc,$id]);$pdo->prepare('DELETE FROM quiz_set_questions WHERE quiz_set_id=?')->execute([$id]);$quizId=$id;}
else{$st=$pdo->prepare('INSERT INTO quiz_sets(title,description) VALUES(?,?)');$st->execute([$title,$desc]);$quizId=(int)$pdo->lastInsertId();}
$st=$pdo->prepare('INSERT INTO quiz_set_questions(quiz_set_id,question_id,sort_order) VALUES(?,?,?)');$i=1;foreach($qids as $qid){$st->execute([$quizId,(int)$qid,$i++]);}$pdo->commit();redirect(urlp('teacher/quizzes.php?saved=1'));
