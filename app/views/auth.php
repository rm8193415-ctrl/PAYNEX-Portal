<!doctype html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? '') ?> · <?= e(cfg('app_name', 'PAYNEX')) ?></title>
<meta name="robots" content="noindex">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/app.css?v=<?= (int) @filemtime(__DIR__ . '/../../assets/app.css') ?>">
<script>try{var t=localStorage.getItem('pxTheme');if(t)document.documentElement.dataset.theme=t}catch(e){}</script>
</head>
<body class="authbody">
<main class="authwrap">
  <a href="/" class="authlogo"><?= logo() ?></a>
  <?= $content ?>
</main>
</body>
</html>
