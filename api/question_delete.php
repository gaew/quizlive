<?php
require_once __DIR__.'/../app/db.php'; require_once __DIR__.'/../app/helpers.php';
$id=(int)($_POST['id']??0); if($id>0){$st=db()->prepare('UPDATE questions SET is_active=0 WHERE id=?');$st->execute([$id]);} redirect(urlp('teacher/questions.php?deleted=1'));
