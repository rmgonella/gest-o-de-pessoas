<?php
// simples roteador para /api/pessoas e /api/pessoas/{id}
require __DIR__ . '/pessoas.php';
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// Ajuste caso o projeto esteja em subpasta: tenta localizar 'api' no path
$parts = array_values(array_filter(explode('/', $uri), function($v){return $v!=='';}));
if(count($parts) < 2 || $parts[0] !== 'api' || $parts[1] !== 'pessoas'){
  http_response_code(404);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode(['error'=>'Not found']);
  exit;
}
$id = $parts[2] ?? null;
handlePessoas($method, $id);
