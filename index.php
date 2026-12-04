<?php
declare(strict_types=1);
require __DIR__ . '/app/core.php';

$path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($path === 'health') { header('Content-Type: text/plain'); echo 'ok'; exit; }

function not_found(): void {
    http_response_code(404);
    render('notfound', ['title' => 'Page not found'], 'auth');
    exit;
}

try {
    if (cfg('db_host') === '') {
        http_response_code(503);
        render('error', ['title' => 'Setup needed', 'msg' => 'Database settings are missing. Add the DB_* environment variables in Render and redeploy.'], 'auth');
        exit;
    }

    switch (true) {
        case $path === '':
            redirect(current_user() ? '/user/dashboard' : '/login');

        case $path === 'login':
            if (current_user()) redirect('/user/dashboard');
            $error = '';
            $email = '';
            if ($method === 'POST') {
                $email = strtolower(trim((string) ($_POST['email'] ?? '')));
                $pass  = (string) ($_POST['password'] ?? '');
                $ip    = client_ip();
                $st = db()->prepare('SELECT COUNT(*) FROM ' . tbl('login_attempts') . ' WHERE ip = ? AND created_at > (NOW() - INTERVAL 15 MINUTE)');
                $st->execute([$ip]);
                if (!csrf_ok()) {
                    $error = 'Your session expired. Reload the page and try again.';
                } elseif ((int) $st->fetchColumn() >= 8) {
                    $error = 'Too many failed attempts. Wait 15 minutes and try again.';
                } else {
                    $st = db()->prepare('SELECT id, password_hash FROM ' . tbl('users') . ' WHERE email = ? AND status = "active"');
                    $st->execute([$email]);
                    $row = $st->fetch();
                    $hash = $row['password_hash'] ?? '$2y$10$usesomesillystringforsaltuQ8mO3sJmJq1pQe0mQ0p7QeZyC1xG';
                    if ($row && password_verify($pass, $hash)) {
                        login_user((int) $row['id']);
                        redirect('/user/dashboard');
                    }
                    db()->prepare('INSERT INTO ' . tbl('login_attempts') . ' (ip) VALUES (?)')->execute([$ip]);
                    $error = 'Email or password is incorrect.';
                }
            }
            render('login', ['title' => 'Log in', 'error' => $error, 'email' => $email], 'auth');
            exit;

        case $path === 'signup':
            if (current_user()) redirect('/user/dashboard');
            $error = '';
            $f = ['name' => '', 'email' => '', 'phone' => ''];
            if ($method === 'POST') {
                $f['name']  = trim((string) ($_POST['name'] ?? ''));
                $f['email'] = strtolower(trim((string) ($_POST['email'] ?? '')));
                $f['phone'] = trim((string) ($_POST['phone'] ?? ''));
                $pass  = (string) ($_POST['password'] ?? '');
                $pass2 = (string) ($_POST['password2'] ?? '');
                if (!csrf_ok()) {
                    $error = 'Your session expired. Reload the page and try again.';
                } elseif (mb_strlen($f['name']) < 2 || mb_strlen($f['name']) > 120) {
                    $error = 'Enter your full name.';
                } elseif (!filter_var($f['email'], FILTER_VALIDATE_EMAIL) || strlen($f['email']) > 190) {
                    $error = 'Enter a valid email address.';
                } elseif ($f['phone'] !== '' && !preg_match('/^\+?[0-9]{10,15}$/', $f['phone'])) {
                    $error = 'Phone number should be 10 to 15 digits.';
                } elseif (strlen($pass) < 8) {
                    $error = 'Password must be at least 8 characters.';
                } elseif ($pass !== $pass2) {
                    $error = 'The two passwords do not match.';
                } else {
                    $st = db()->prepare('SELECT id FROM ' . tbl('users') . ' WHERE email = ?');
                    $st->execute([$f['email']]);
                    if ($st->fetch()) {
                        $error = 'An account with this email already exists. Log in instead.';
                    } else {
                        db()->prepare('INSERT INTO ' . tbl('users') . ' (name, email, phone, password_hash) VALUES (?, ?, ?, ?)')
                            ->execute([$f['name'], $f['email'], $f['phone'] ?: null, password_hash($pass, PASSWORD_DEFAULT)]);
                        login_user((int) db()->lastInsertId());
                        redirect('/user/dashboard');
                    }
                }
            }
            render('signup', ['title' => 'Create account', 'error' => $error, 'f' => $f], 'auth');
            exit;

        case $path === 'logout' && $method === 'POST':
            if (csrf_ok()) { $_SESSION = []; session_destroy(); }
            redirect('/login');

        case $path === 'user' || $path === 'user/':
            redirect('/user/dashboard');

        case strncmp($path, 'user/', 5) === 0:
            $user = require_login();
            header('Cache-Control: no-store');
            $slug = substr($path, 5);
            if ($slug === 'dashboard') {
                $uid = (int) $user['id'];
                $st = db()->prepare('SELECT
                    COALESCE(SUM(CASE WHEN status="completed" THEN amount END),0) c_amt,
                    COALESCE(SUM(CASE WHEN status="completed" AND DATE(created_at)=CURDATE() THEN amount END),0) c_amt_t,
                    COALESCE(SUM(CASE WHEN status="pending" THEN amount END),0) p_amt,
                    COALESCE(SUM(CASE WHEN status="pending" AND DATE(created_at)=CURDATE() THEN amount END),0) p_amt_t,
                    SUM(status="completed") c_cnt,
                    SUM(status="completed" AND DATE(created_at)=CURDATE()) c_cnt_t,
                    SUM(status="pending") p_cnt,
                    SUM(status="pending" AND DATE(created_at)=CURDATE()) p_cnt_t
                    FROM ' . tbl('transactions') . ' WHERE user_id = ?');
                $st->execute([$uid]);
                $s = $st->fetch() ?: [];

                $st = db()->prepare('SELECT COUNT(*) FROM ' . tbl('invoices') . ' WHERE user_id = ? AND status = "unpaid"');
                $st->execute([$uid]);
                $unpaid = (int) $st->fetchColumn();

                $st = db()->prepare('SELECT method, DATE(created_at) d, SUM(amount) a FROM ' . tbl('transactions') . '
                    WHERE user_id = ? AND status = "completed" AND created_at >= (CURDATE() - INTERVAL 6 DAY)
                    GROUP BY method, DATE(created_at)');
                $st->execute([$uid]);
                $series = [];
                foreach ($st->fetchAll() as $r) {
                    $m = in_array($r['method'], ['bkash', 'nagad', 'rocket'], true) ? $r['method'] : 'other';
                    $series[$m][$r['d']] = ($series[$m][$r['d']] ?? 0) + (float) $r['a'];
                }

                $st = db()->prepare('SELECT id, method, trx_id, amount, status FROM ' . tbl('transactions') . '
                    WHERE user_id = ? AND status = "completed" ORDER BY id DESC LIMIT 10');
                $st->execute([$uid]);

                render('dashboard', [
                    'title' => 'Dashboard', 'user' => $user, 'active' => 'dashboard',
                    's' => $s, 'unpaid' => $unpaid, 'series' => $series, 'recent' => $st->fetchAll(),
                ]);
                exit;
            }
            $found = null;
            foreach (require __DIR__ . '/app/menu.php' as $items) {
                foreach ($items as $it) {
                    if ($it[1] === $slug) $found = $it[0];
                    foreach ($it[3] ?? [] as $ch) if ($ch[1] === $slug) $found = $it[0] . ' / ' . $ch[0];
                }
            }
            if ($found === null) not_found();
            render('soon', ['title' => $found, 'user' => $user, 'active' => $slug]);
            exit;

        default:
            not_found();
    }
} catch (PDOException $ex) {
    error_log('PAYNEX DB error: ' . $ex->getMessage());
    http_response_code(503);
    render('error', ['title' => 'Database unavailable', 'msg' => 'We could not reach the database. Check the DB_* settings in Render, then reload.'], 'auth');
}
