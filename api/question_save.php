<?php
require_once __DIR__.'/../app/db.php'; require_once __DIR__.'/../app/helpers.php';
$id=(int)($_POST['id']??0); $data=[trim($_POST['question_text']??''),trim($_POST['option_a']??''),trim($_POST['option_b']??''),trim($_POST['option_c']??''),trim($_POST['option_d']??''),$_POST['correct_option']??'A'];
if(in_array('',array_slice($data,0,5),true)) die('กรุณากรอกข้อมูลให้ครบ');
if($id>0){$st=db()->prepare('UPDATE questions SET question_text=?,option_a=?,option_b=?,option_c=?,option_d=?,correct_option=? WHERE id=?');$st->execute([...$data,$id]);}
else{$st=db()->prepare('INSERT INTO questions(question_text,option_a,option_b,option_c,option_d,correct_option) VALUES(?,?,?,?,?,?)');$st->execute($data);} redirect(urlp('teacher/questions.php?saved=1'));
