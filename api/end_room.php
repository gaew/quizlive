<?php
require_once __DIR__.'/../app/db.php'; require_once __DIR__.'/../app/helpers.php';
$pin=$_POST['pin']??'';db()->prepare("UPDATE rooms SET status='ended',ended_at=NOW() WHERE pin=?")->execute([$pin]);redirect(urlp('teacher/room.php?pin='.$pin));
