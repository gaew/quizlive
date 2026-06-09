<?php
function page_header(string $title): void { ?>
<!doctype html><html lang="th"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= h(urlp('assets/style.css')) ?>" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg bg-dark navbar-dark"><div class="container">
<a class="navbar-brand fw-bold" href="<?= h(urlp('teacher/')) ?>">QuizLive V2</a>
<div class="navbar-nav">
<a class="nav-link" href="<?= h(urlp('teacher/questions.php')) ?>">คำถาม</a>
<a class="nav-link" href="<?= h(urlp('teacher/quizzes.php')) ?>">ชุดข้อสอบ</a>
<a class="nav-link" href="<?= h(urlp('teacher/rooms.php')) ?>">เปิดห้อง</a>
<a class="nav-link" href="<?= h(urlp('teacher/history.php')) ?>">ประวัติ</a>
<a class="nav-link" href="<?= h(urlp('student/join.php')) ?>">นักเรียน</a>
</div></div></nav><main class="container py-4">
<?php }
function page_footer(): void { ?></main></body></html><?php }
