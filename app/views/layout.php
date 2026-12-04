<?php
$menu = require __DIR__ . '/../menu.php';
$active = $active ?? '';
$first = explode(' ', trim($user['name']))[0];
?><!doctype html>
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
<body>
<div class="shell">
  <aside class="side" id="side" aria-label="Main menu">
    <div class="sidehead">
      <a href="/user/dashboard"><?= logo() ?></a>
      <button class="iconbtn sideclose" type="button" data-close aria-label="Close menu"><?= icon('close') ?></button>
    </div>
    <nav>
      <?php foreach ($menu as $group => $items): ?>
        <p class="grp"><?= e($group) ?></p>
        <?php foreach ($items as $it):
          [$label, $slug, $ic] = $it; $kids = $it[3] ?? [];
          $isOn = $active === $slug || strncmp($active, $slug . '/', strlen($slug) + 1) === 0;
          if ($kids): ?>
            <details class="navgrp"<?= $isOn ? ' open' : '' ?>>
              <summary class="navlink<?= $isOn ? ' on' : '' ?>"><?= icon($ic) ?><span><?= e($label) ?></span><i class="chev"><?= icon('chev', 16) ?></i></summary>
              <?php foreach ($kids as $k): ?>
                <a class="sublink<?= $active === $k[1] ? ' on' : '' ?>" href="/user/<?= e($k[1]) ?>"><?= e($k[0]) ?></a>
              <?php endforeach; ?>
            </details>
          <?php else: ?>
            <a class="navlink<?= $isOn ? ' on' : '' ?>" href="/user/<?= e($slug) ?>"><?= icon($ic) ?><span><?= e($label) ?></span></a>
          <?php endif;
        endforeach;
      endforeach; ?>
    </nav>
    <form method="post" action="/logout" class="logout">
      <?= csrf_field() ?>
      <button type="submit" class="navlink"><?= icon('logout') ?><span>Log out</span></button>
    </form>
  </aside>
  <div class="scrim" data-close></div>

  <div class="main">
    <header class="top">
      <button class="iconbtn menubtn" type="button" id="menubtn" aria-label="Open menu" aria-controls="side"><?= icon('menu') ?></button>
      <div class="topright">
        <button class="iconbtn" type="button" id="themebtn" aria-label="Switch light or dark theme"><?= icon('sun') ?></button>
        <span class="me" title="<?= e($user['email']) ?>"><span class="avatar"><?= e(mb_strtoupper(mb_substr($first, 0, 1))) ?></span><span class="mename"><?= e($first) ?></span></span>
      </div>
    </header>
    <main class="page"><?= $content ?></main>
  </div>
</div>
<script src="/assets/app.js?v=<?= (int) @filemtime(__DIR__ . '/../../assets/app.js') ?>"></script>
</body>
</html>
