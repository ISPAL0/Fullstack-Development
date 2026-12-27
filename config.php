<?php
if (PHP_SAPI === 'cli-server') {
  $host = '127.0.0.1;port=3307'; // php -S on your computer, through the tunnel
} else {
  $host = 'localhost';           // on the server
}
$db      = 'np03cs4a250227';
$user    = 'np03cs4a250227';
$pass    = 'VFcphfAbCuoEyC';      // from your login email
$charset = 'utf8mb4';
$dsn     = "mysql:host=$host;dbname=$db;charset=$charset";
