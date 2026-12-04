#!/bin/sh
# Rebuild app/config.php from environment variables on every start.
php <<'PHP'
<?php
$cfg = [
  'db_host'   => (string) getenv('DB_HOST'),
  'db_port'   => (string) (getenv('DB_PORT') ?: '3306'),
  'db_user'   => (string) getenv('DB_USER'),
  'db_pass'   => (string) getenv('DB_PASS'),
  'db_name'   => (string) getenv('DB_NAME'),
  'db_prefix' => (string) (getenv('DB_PREFIX') ?: 'paynex_'),
  'app_name'  => (string) (getenv('APP_NAME') ?: 'PAYNEX'),
];
file_put_contents('/var/www/html/app/config.php', "<?php\nreturn " . var_export($cfg, true) . ";\n");
PHP
chown www-data:www-data /var/www/html/app/config.php
exec apache2-foreground
