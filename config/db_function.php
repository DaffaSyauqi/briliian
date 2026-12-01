<?php
function db_function() {
  $ip_host = getenv('DB_HOST') ?: 'mysql';
  $dbuser = getenv('DB_USER') ?: 'root';
  $dbpass = getenv('DB_PASS');
  $dbname = getenv('DB_NAME') ?: 'brillian';

  if ($dbpass === false) {
    $dbpass = '';
  }

  mysqli_report(MYSQLI_REPORT_OFF);
  $conn = new mysqli($ip_host, $dbuser, $dbpass, $dbname);
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
  return $conn;
}
