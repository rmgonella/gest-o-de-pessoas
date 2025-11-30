<?php
// Retorna instancia PDO
function getPDO(){
  $cfg = include __DIR__ . '/../config/config.php';
  $host = $cfg['db_host'] ?? 'localhost';
  $name = $cfg['db_name'] ?? 'gestao_pessoas';
  $user = $cfg['db_user'] ?? 'root';
  $pass = $cfg['db_pass'] ?? '';
  $charset = $cfg['db_charset'] ?? 'utf8mb4';
  $dsn = "mysql:host={$host};dbname={$name};charset={$charset}";
  $options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ];
  return new PDO($dsn, $user, $pass, $options);
}
