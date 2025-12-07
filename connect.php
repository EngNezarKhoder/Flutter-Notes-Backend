<?php

$env = parse_ini_file(__DIR__ . "/.env");

$dsn = "mysql:host=" . $env['DB_HOST'] . ";dbname=" . $env['DB_NAME'];
$username = $env['DB_USER'];
$password = $env['DB_PASS'];
$options = [PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES UTF8"];

try {
  $con = new PDO($dsn, $username, $password, $options);
  $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  header("Access-Control-Allow-Origin: *");
  header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With, Access-Control-Allow-Origin");
  header("Access-Control-Allow-Methods: POST, OPTIONS , GET");
  include "functions.php";
  checkAuthenticate();
} catch (PDOException $e) {
  echo $e->getMessage();
}
