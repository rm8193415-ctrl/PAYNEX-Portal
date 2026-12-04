<?php
$n = fn($k) => (float) ($s[$k] ?? 0);
$i = fn($k) => (int) ($s[$k] ?? 0);

// ---- 7-day chart ----
$days = [];
for ($d = 6; $d >= 0; $d--) $days[] = date('Y-m-d', strtotime("-$d day"));
$cols  = ['bkash' => '#D6246E', 'nagad' => '#F37021', 'rocket' => '#8A3FD1', 'other' => '#5B6B73'];
$names = ['bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket', 'other' => 'Other'];
$max = 1.0;
foreach ($series as $m) foreach ($m as $a) $max = max($max, (float) $a);
$mag = 10 ** floor(log10($max));
$max = ceil($max / $mag) * $mag;
$W = 420; $H = 220; $pl = 46; $pr = 12; $pt = 12; $pb = 28;
$px = fn($k) => $pl + $k * ($W - $pl - $pr) / 6;
$py = fn($v) => $pt + ($H - $pt - $pb) * (1 - $v / $max);
?>
<div class="pagehead">
  <h1>Dashboard</h1>
  <p class="muted">Hi <?= e(explode(' ', trim($user['name']))[0]) ?>, here is where your account stands today.</p>
</div>

<div class="stats">
  <article class="stat wallet">
    <div class="sicon"><?= icon('wallet', 22) ?></div>
    <div class="sbody">
      <span class="slabel">Wallet balance</span>
      <strong class="sval"><?= money($user['wallet_balance']) ?></strong>
    </div>
    <a class="btn amber" href="/user/add-funds">Add funds</a>
  </article>

  <article class="stat t-green">
    <div class="sicon"><?= icon('receipt') ?></div>
    <div class="sbody"><span class="slabel">Completed amount</span><strong class="sval"><?= money($n('c_amt')) ?></strong>
      <span class="chip ok">Today <?= money($n('c_amt_t')) ?></span></div>
  </article>

  <article class="stat t-red">
    <div class="sicon"><?= icon('clock') ?></div>
    <div class="sbody"><span class="slabel">Pending amount</span><strong class="sval"><?= money($n('p_amt')) ?></strong>
      <span class="chip warn">Today <?= money($n('p_amt_t')) ?></span></div>
  </article>

  <article class="stat t-blue">
    <div class="sicon"><?= icon('db') ?></div>
    <div class="sbody"><span class="slabel">Stored data</span><strong class="sval">0</strong></div>
  </article>

  <article class="stat t-green">
    <div class="sicon"><?= icon('check') ?></div>
    <div class="sbody"><span class="slabel">Completed transactions</span><strong class="sval"><?= $i('c_cnt') ?></strong>
      <span class="chip ok">Today <?= $i('c_cnt_t') ?></span></div>
  </article>

  <article class="stat t-red">
    <div class="sicon"><?= icon('swap') ?></div>
    <div class="sbody"><span class="slabel">Awaiting processing</span><strong class="sval"><?= $i('p_cnt') ?></strong>
      <span class="chip warn">Today <?= $i('p_cnt_t') ?></span></div>
  </article>

  <article class="stat t-blue">
    <div class="sicon"><?= icon('file') ?></div>
    <div class="sbody"><span class="slabel">Unpaid invoices</span><strong class="sval"><?= (int) $unpaid ?></strong></div>
  </article>
</div>

<section class="panel">
  <div class="panelhead"><h2>Transaction report</h2><span class="muted">Last 7 days</span></div>
  <svg class="chart" viewBox="0 0 <?= $W ?> <?= $H ?>" role="img" aria-label="Completed amount per payment method over the last 7 days">
    <?php for ($g = 0; $g <= 4; $g++): $v = $max * $g / 4; $y = $py($v); ?>
      <line x1="<?= $pl ?>" x2="<?= $W - $pr ?>" y1="<?= round($y, 1) ?>" y2="<?= round($y, 1) ?>" class="grid"/>
      <text x="<?= $pl - 6 ?>" y="<?= round($y + 3, 1) ?>" text-anchor="end" class="tick"><?= number_format($v, $v < 10 && $v != floor($v) ? 1 : 0) ?></text>
    <?php endfor; ?>
    <?php foreach ($days as $k => $day): ?>
      <text x="<?= round($px($k), 1) ?>" y="<?= $H - 8 ?>" text-anchor="middle" class="tick"><?= e(date('d M', strtotime($day))) ?></text>
    <?php endforeach; ?>
    <?php foreach ($cols as $m => $c):
      $pts = [];
      foreach ($days as $k => $day) $pts[] = round($px($k), 1) . ',' . round($py((float) ($series[$m][$day] ?? 0)), 1);
    ?>
      <polyline points="<?= implode(' ', $pts) ?>" fill="none" stroke="<?= $c ?>" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/>
    <?php endforeach; ?>
  </svg>
  <ul class="legend">
    <?php foreach ($cols as $m => $c): ?><li><i style="background:<?= $c ?>"></i><?= e($names[$m]) ?></li><?php endforeach; ?>
  </ul>
</section>

<section class="panel">
  <div class="panelhead"><h2>Last 10 completed transactions</h2><a href="/user/transactions/completed">View all</a></div>
  <div class="tablewrap">
    <table>
      <thead><tr><th>#</th><th>Method</th><th>TrxID</th><th class="r">Amount</th><th>Status</th></tr></thead>
      <tbody>
      <?php if (!$recent): ?>
        <tr><td colspan="5" class="emptycell">No completed transactions yet. They show up here once a payment is verified.</td></tr>
      <?php else: foreach ($recent as $r): ?>
        <tr>
          <td><?= (int) $r['id'] ?></td>
          <td><?= e(ucfirst($r['method'])) ?></td>
          <td><?= e($r['trx_id']) ?></td>
          <td class="r"><?= money($r['amount']) ?></td>
          <td><span class="chip ok"><?= e(ucfirst($r['status'])) ?></span></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>
